<?php

namespace App\Http\Controllers;

use App\Mail\SalarySheetMail;
use App\Mail\PaymentReceiptMail;
use App\Models\Empresa;
use App\Models\Funcionario;
use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class EmailController extends Controller
{
    public function enviarFolhaSalario(Request $request, int $id)
    {/* dd('chegou aqui', $id, $request->all()); */
        $empresa = Empresa::with('funcionarios')->findOrFail($id);

        if (empty($empresa->email)) {
            return redirect()->back()
                ->with('error', 'A empresa não possui e-mail cadastrado.');
        }

        $folhaId = $request->input('folha_id');
        $folha = \App\Models\FolhaSalario::with('itens.funcionario')
            ->where('empresa_id', $id)
            ->when($folhaId, fn($q) => $q->where('id', $folhaId))
            ->latest()
            ->firstOrFail();

        $funcionarios = $folha->itens->map(fn($item) => [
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
        ]);

        $totais = [
            'base'  => $funcionarios->sum('salario_base'),
            'trans' => $funcionarios->sum('transporte'),
            'alim'  => $funcionarios->sum('alimentacao'),
            'abono' => $funcionarios->sum('abono'),
            'hex'   => $funcionarios->sum('horas_extras_val'),
            'bruto' => $funcionarios->sum('bruto'),
            'inss3' => $funcionarios->sum('inss3'),
            'inss8' => $funcionarios->sum('inss8'),
            'irt'   => $funcionarios->sum('irt'),
            'faltas'=> $funcionarios->sum('faltas'),
            'dfalt' => $funcionarios->sum('desc_faltas'),
            'outros'=> $funcionarios->sum('outros_descontos'),
            'liq'   => $funcionarios->sum('liquido'),
        ];

        $mesLabel = \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y');

        // Cria o log ANTES de enviar
        $log = EmailLog::create([
            'tipo'               => 'folha_salario',
            'destinatario_email' => $empresa->email,
            'destinatario_nome'  => $empresa->nome,
            'assunto'            => 'Folha de Salário — ' . $mesLabel,
            'status'             => 'pendente',
            'enviado_por'        => auth()->id(),
            'referencia_type'    => \App\Models\FolhaSalario::class,
            'referencia_id'      => $folha->id,
        ]);

        try {
            $pdf = Pdf::loadView('folhas-salario.pdf', compact(
                'empresa', 'funcionarios', 'mesLabel', 'totais', 'folha'
            ))->setPaper('a3', 'landscape');

            $nomeArquivo = 'folha_salario_' . $empresa->id . '_' . now()->format('YmdHis') . '.pdf';
            $caminho = storage_path('app/temp/' . $nomeArquivo);

            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            file_put_contents($caminho, $pdf->output());

            Mail::to($empresa->email)->send(
                new SalarySheetMail($empresa, $folha, $caminho)
            );

            if (file_exists($caminho)) unlink($caminho);

            // Actualiza log para enviado
            $log->update([
                'status'     => 'enviado',
                'enviado_em' => now(),
                'nome_anexo' => 'folha-salario-' . $empresa->nome . '.pdf',
            ]);

            return redirect()->back()
                ->with('success', 'Folha de ' . $mesLabel . ' enviada para ' . $empresa->email . '.');

        } catch (\Throwable $e) {
            if (isset($caminho) && file_exists($caminho)) unlink($caminho);

            // Actualiza log para falhou
            $log->update([
                'status' => 'falhou',
                'erro'   => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Erro ao enviar a folha de salário: ' . $e->getMessage());
        }
    }

    public function enviarReciboPagamento(Request $request, int $id)
    {
        $funcionario = Funcionario::with('empresa')->findOrFail($id);

        $emailDestino = $funcionario->email ?? $funcionario->empresa->email ?? null;

        if (empty($emailDestino)) {
            return redirect()->back()
                ->with('error', 'O funcionário não possui e-mail cadastrado.');
        }

        $reciboId = $request->input('recibo_id');
        $recibo = \App\Models\Recibo::with(['empresa', 'funcionario'])
            ->where('funcionario_id', $id)
            ->when($reciboId, fn($q) => $q->where('id', $reciboId))
            ->latest()
            ->first();

        if (!$recibo) {
            return redirect()->back()
                ->with('error', 'Nenhum recibo encontrado para este funcionário.');
        }

        $mesLabel = $recibo->mes->translatedFormat('F Y');

        // Cria o log ANTES de enviar
        $log = EmailLog::create([
            'tipo'               => 'recibo',
            'destinatario_email' => $emailDestino,
            'destinatario_nome'  => $funcionario->nome,
            'assunto'            => 'Recibo de Vencimento — ' . $mesLabel,
            'status'             => 'pendente',
            'enviado_por'        => auth()->id(),
            'referencia_type'    => \App\Models\Recibo::class,
            'referencia_id'      => $recibo->id,
        ]);

        try {
            $pdf = Pdf::loadView('recibos.pdf', compact('recibo'))
                ->setPaper([0, 0, 595, 842], 'portrait');

            $nomeArquivo = 'recibo_' . $funcionario->id . '_' . now()->format('YmdHis') . '.pdf';
            $caminho = storage_path('app/temp/' . $nomeArquivo);

            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            file_put_contents($caminho, $pdf->output());

            Mail::to($emailDestino)->send(
                new PaymentReceiptMail($recibo, $funcionario, $caminho)
            );

            if (file_exists($caminho)) unlink($caminho);

            // Actualiza log para enviado
            $log->update([
                'status'     => 'enviado',
                'enviado_em' => now(),
                'nome_anexo' => 'recibo-' . $funcionario->nome . '-' . $recibo->mes->format('Y-m') . '.pdf',
            ]);

            return redirect()->back()
                ->with('success', 'Recibo enviado com sucesso para ' . $emailDestino . '.');

        } catch (\Throwable $e) {
            if (isset($caminho) && file_exists($caminho)) unlink($caminho);

            // Actualiza log para falhou
            $log->update([
                'status' => 'falhou',
                'erro'   => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Erro ao enviar o recibo: ' . $e->getMessage());
        }
    }
}