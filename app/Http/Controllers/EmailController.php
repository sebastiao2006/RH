<?php

namespace App\Http\Controllers;

use App\Mail\SalarySheetMail;
use App\Mail\PaymentReceiptMail;
use App\Models\Empresa;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class EmailController extends Controller
{
    // -------------------------------------------------------------------------
    // FOLHA DE SALÁRIO
    // -------------------------------------------------------------------------

    /**
     * POST /empresa/{id}/enviar-folha
     *
     * Gera o PDF da folha de salário da empresa e envia por e-mail.
     * Usa a mesma lógica de geração de PDF já existente no sistema.
     */
    public function enviarFolhaSalario(Request $request, int $id)
    {
        $empresa = Empresa::with('funcionarios')->findOrFail($id);

        if (empty($empresa->email)) {
            return redirect()->back()
                ->with('error', 'A empresa não possui e-mail cadastrado.');
        }

        // Carrega a folha pelo ID enviado no form (input hidden folha_id)
        $folhaId = $request->input('folha_id');
        $folha   = \App\Models\FolhaSalario::with('itens.funcionario')
                        ->where('empresa_id', $id)
                        ->when($folhaId, fn($q) => $q->where('id', $folhaId))
                        ->latest()
                        ->firstOrFail();

        // Monta $funcionarios igual ao FolhaSalarioController::exportar()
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

        // Totais
        $totais = [
            'base'        => $funcionarios->sum('salario_base'),
            'trans'       => $funcionarios->sum('transporte'),
            'alim'        => $funcionarios->sum('alimentacao'),
            'abono'       => $funcionarios->sum('abono'),
            'hex'         => $funcionarios->sum('horas_extras_val'),
            'bruto'       => $funcionarios->sum('bruto'),
            'inss3'       => $funcionarios->sum('inss3'),
            'inss8'       => $funcionarios->sum('inss8'),
            'irt'         => $funcionarios->sum('irt'),
            'faltas'      => $funcionarios->sum('faltas'),
            'dfalt'       => $funcionarios->sum('desc_faltas'),
            'outros'      => $funcionarios->sum('outros_descontos'),
            'liq'         => $funcionarios->sum('liquido'),
        ];

        // Etiqueta do mês
        $mesLabel = \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y');

        try {
            $pdf = Pdf::loadView('folhas-salario.pdf', compact(
                'empresa', 'funcionarios', 'mesLabel', 'totais', 'folha'
            ))->setPaper('a3', 'landscape');

            $nomeArquivo = 'folha_salario_' . $empresa->id . '_' . now()->format('YmdHis') . '.pdf';
            $caminho     = storage_path('app/temp/' . $nomeArquivo);

            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            file_put_contents($caminho, $pdf->output());

            Mail::to($empresa->email)->send(
                new SalarySheetMail($empresa, $folha, $caminho)
            );

            if (file_exists($caminho)) {
                unlink($caminho);
            }

            return redirect()->back()
                ->with('success', 'Folha de ' . $mesLabel . ' enviada para ' . $empresa->email . '.');

        } catch (\Exception $e) {
            if (isset($caminho) && file_exists($caminho)) {
                unlink($caminho);
            }

            return redirect()->back()
                ->with('error', 'Erro ao enviar a folha de salário: ' . $e->getMessage());
        }
    }

    // -------------------------------------------------------------------------
    // RECIBO DE PAGAMENTO
    // -------------------------------------------------------------------------

    /**
     * POST /funcionario/{id}/enviar-recibo
     *
     * Gera o PDF do recibo de pagamento do funcionário e envia por e-mail.
     * Usa a mesma lógica de geração de PDF já existente no sistema.
     */
    public function enviarReciboPagamento(Request $request, int $id)
    {
        // 1. Carrega o funcionário com os relacionamentos necessários
        $funcionario = Funcionario::with('empresa')->findOrFail($id);

        // 2. Validação: funcionário tem e-mail cadastrado?
        //    Se o seu sistema envia para o e-mail da empresa, ajuste conforme necessário.
        $emailDestino = $funcionario->email ?? $funcionario->empresa->email ?? null;

        if (empty($emailDestino)) {
            return redirect()->back()
                ->with('error', 'O funcionário não possui e-mail cadastrado. Cadastre um e-mail antes de enviar.');
        }

        // 3. Carrega o recibo mais recente do funcionário
        //    Adapte o relacionamento/model ao nome real usado no seu sistema.
        $recibo = $funcionario->recibos()
            ->latest()
            ->first();

        if (!$recibo) {
            return redirect()->back()
                ->with('error', 'Nenhum recibo encontrado para este funcionário. Gere o recibo antes de enviar.');
        }

        try {
            // 4. Gera o PDF usando a mesma view já existente no sistema
            //    Altere 'recibo_pagamento' pelo nome real da sua view de PDF.
            $pdf = Pdf::loadView('pdf.recibo_pagamento', [
                'funcionario' => $funcionario,
                'recibo'      => $recibo,
            ]);

            // 5. Salva o PDF temporariamente no disco
            $nomeArquivo = 'recibo_' . $funcionario->id . '_' . now()->format('YmdHis') . '.pdf';
            $caminho     = storage_path('app/temp/' . $nomeArquivo);

            // Garante que o diretório temporário existe
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            file_put_contents($caminho, $pdf->output());

            // 6. Envia o e-mail com o PDF anexado
            Mail::to($emailDestino)->send(
                new PaymentReceiptMail($funcionario, $recibo, $caminho)
            );

            // 7. Remove o arquivo temporário
            if (file_exists($caminho)) {
                unlink($caminho);
            }

            return redirect()->back()
                ->with('success', 'Recibo enviado com sucesso para ' . $emailDestino . '.');

        } catch (\Exception $e) {
            // Remove arquivo temporário em caso de erro
            if (isset($caminho) && file_exists($caminho)) {
                unlink($caminho);
            }

            return redirect()->back()
                ->with('error', 'Erro ao enviar o recibo: ' . $e->getMessage());
        }
    }
}