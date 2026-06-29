<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AgendamentoEnvio;
use App\Models\FolhaSalario;
use App\Models\Recibo;
use App\Models\Funcionario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReceiptMail;
use App\Mail\SalarySheetMail;

class ProcessarAgendamentos extends Command
{
    protected $signature = 'agendamentos:processar {--force : Ignora o dia e hora e processa todos os agendamentos activos}';
    protected $description = 'Envia folhas de salário e recibos agendados para o dia e hora actuais';

    public function handle()
    {
        $hoje = now();
        $this->info("A processar agendamentos para o dia {$hoje->format('d/m/Y')} às {$hoje->format('H:i')}...");

        $agendamentos = AgendamentoEnvio::with('empresa')
            ->where('ativo', true)
            ->when(! $this->option('force'), function ($q) use ($hoje) {
                $diaHoje    = (int) $hoje->format('j');
                $ultimoDia  = (int) $hoje->format('t');
                $eUltimoDia = $diaHoje === $ultimoDia;
                $horaAtual  = $hoje->format('H:i');

                $q->where(function ($q2) use ($diaHoje, $eUltimoDia) {
                    // Dia exacto OU dia 31 se for o último dia do mês
                    $q2->where('dia_envio', $diaHoje)
                       ->orWhere(function ($q3) use ($eUltimoDia) {
                           if ($eUltimoDia) {
                               $q3->where('dia_envio', 31);
                           } else {
                               $q3->whereRaw('0 = 1');
                           }
                       });
                })
                // Hora: compara apenas HH:MM (ignora segundos)
                ->whereRaw("DATE_FORMAT(hora_envio, '%H:%i') = ?", [$horaAtual]);
            })
            ->get();

        if ($agendamentos->isEmpty()) {
            $this->info('Nenhum agendamento para este momento.');
            return 0;
        }

        foreach ($agendamentos as $agendamento) {
            $this->info("→ Processando: [{$agendamento->tipo}] {$agendamento->empresa->nome}");

            try {
                if ($agendamento->tipo === 'folha') {
                    $this->enviarFolha($agendamento);
                } else {
                    $this->enviarRecibos($agendamento);
                }

                $agendamento->update([
                    'ultimo_envio' => now(),
                    'ultimo_erro'  => null,
                ]);

                $this->info("   ✓ Enviado com sucesso.");

            } catch (\Throwable $e) {
                $agendamento->update(['ultimo_erro' => $e->getMessage()]);
                $this->error("   ✗ Erro: " . $e->getMessage());
            }
        }

        $this->info('Processamento concluído.');
        return 0;
    }

    /* ──────────────────────────────────────
       Envia a Folha de Salário do mês anterior
    ────────────────────────────────────── */
    private function enviarFolha(AgendamentoEnvio $agendamento): void
    {
        $mes     = now()->subMonth()->format('Y-m');
        $mesDate = $mes . '-01';

        $folha = FolhaSalario::with('itens.funcionario')
            ->where('empresa_id', $agendamento->empresa_id)
            ->where('mes', $mesDate)
            ->first();

        if (! $folha) {
            throw new \RuntimeException(
                "Folha de salário de {$mes} não encontrada para a empresa {$agendamento->empresa->nome}."
            );
        }

        $pdf = Pdf::loadView('folhas-salario.pdf', [
            'empresa'      => $agendamento->empresa,
            'funcionarios' => $folha->itens->map(fn($item) => [
                'nome'              => $item->funcionario->nome,
                'categoria'         => $item->funcionario->cargo ?? '—',
                'salario_base'      => (float) $item->salario_base,
                'transporte'        => (float) $item->sub_transporte,
                'alimentacao'       => (float) $item->sub_alimentacao,
                'abono'             => (float) $item->abono_falta,
                'horas_extras_perc' => (float) $item->horas_extras_perc,
                'horas_extras_val'  => (float) $item->horas_extras_val,
                'faltas'            => (float) $item->faltas,
                'desc_faltas'       => (float) $item->desc_faltas,
                'outros_descontos'  => (float) $item->outros_descontos,
                'bruto'             => (float) $item->salario_bruto,
                'inss3'             => (float) $item->inss_3,
                'inss8'             => (float) $item->inss_8,
                'irt'               => (float) $item->irt,
                'liquido'           => (float) $item->salario_liquido,
            ]),
            'mesLabel' => $this->mesLabel($mes),
            'totais'   => $this->totaisFolha($folha),
        ])->setPaper('a3', 'landscape');

        $caminho = sys_get_temp_dir() . '/folha_' . uniqid() . '.pdf';
        file_put_contents($caminho, $pdf->output());

        foreach ($agendamento->emailsArray() as $email) {
            Mail::to($email)->send(new SalarySheetMail(
                $agendamento->empresa, $folha, $caminho
            ));
        }

        @unlink($caminho);
    }

    /* ──────────────────────────────────────
       Envia os Recibos de todos os funcionários
    ────────────────────────────────────── */
    private function enviarRecibos(AgendamentoEnvio $agendamento): void
    {
        $mes     = now()->subMonth()->format('Y-m');
        $mesDate = $mes . '-01';

        $recibos = Recibo::with(['empresa', 'funcionario'])
            ->where('empresa_id', $agendamento->empresa_id)
            ->where('mes', $mesDate)
            ->get();

        if ($recibos->isEmpty()) {
            throw new \RuntimeException(
                "Nenhum recibo de {$mes} encontrado para a empresa {$agendamento->empresa->nome}."
            );
        }

        foreach ($recibos as $recibo) {
            $emailFuncionario = $recibo->funcionario->email ?? null;
            $destinos = $emailFuncionario
                ? [$emailFuncionario]
                : $agendamento->emailsArray();

            $pdf = Pdf::loadView('recibos.pdf', compact('recibo'))
                ->setPaper([0, 0, 595, 842], 'portrait');

            $caminho = sys_get_temp_dir() . '/recibo_' . uniqid() . '.pdf';
            file_put_contents($caminho, $pdf->output());

            foreach ($destinos as $email) {
                Mail::to($email)->send(
                    new PaymentReceiptMail($recibo, $recibo->funcionario, $caminho)
                );
            }

            @unlink($caminho);
        }
    }

    /* ── Helpers ── */

    private function mesLabel(string $mes): string
    {
        [$ano, $num] = explode('-', $mes);
        $nomes = [
            '01' => 'Janeiro',  '02' => 'Fevereiro', '03' => 'Março',
            '04' => 'Abril',    '05' => 'Maio',       '06' => 'Junho',
            '07' => 'Julho',    '08' => 'Agosto',     '09' => 'Setembro',
            '10' => 'Outubro',  '11' => 'Novembro',   '12' => 'Dezembro',
        ];
        return ($nomes[$num] ?? $num) . ' ' . $ano;
    }

    private function totaisFolha(FolhaSalario $folha): array
    {
        return [
            'base'         => $folha->itens->sum('salario_base'),
            'transporte'   => $folha->itens->sum('sub_transporte'),
            'alimentacao'  => $folha->itens->sum('sub_alimentacao'),
            'abono'        => $folha->itens->sum('abono_falta'),
            'horas_extras' => $folha->itens->sum('horas_extras_val'),
            'bruto'        => $folha->itens->sum('salario_bruto'),
            'inss3'        => $folha->itens->sum('inss_3'),
            'inss8'        => $folha->itens->sum('inss_8'),
            'irt'          => $folha->itens->sum('irt'),
            'desc_faltas'  => $folha->itens->sum('desc_faltas'),
            'outros_desc'  => $folha->itens->sum('outros_descontos'),
            'liquido'      => $folha->itens->sum('salario_liquido'),
        ];
    }
}