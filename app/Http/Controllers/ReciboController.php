<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Funcionario;
use App\Models\Recibo;
use App\Models\FolhaSalario;
use App\Models\FolhaSalarioItem;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReceiptMail;

class ReciboController extends Controller
{
    /* ─────────────────────────────────────────
       LISTAGEM
    ───────────────────────────────────────── */
    public function index()
    {
        $recibos = Recibo::with(['empresa', 'funcionario'])
            ->orderBy('mes', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('recibos.index', compact('recibos'));
    }

    /* ─────────────────────────────────────────
       FORMULÁRIO DE CRIAÇÃO
    ───────────────────────────────────────── */
    public function create()
    {
        $empresas = Empresa::with([
            'funcionarios' => fn($q) => $q->where('ativo', true)->orderBy('nome'),
        ])->orderBy('nome')->get();

        $empresasJson = $empresas->map(fn($e) => [
            'id' => $e->id,
            'nome' => $e->nome,
            'nif' => $e->nif ?? '',
            'logotipo' => $e->logo ? asset('storage/' . $e->logo) : null,
            'contribuinte' => $e->contribuinte ?? $e->nif ?? '',
            'email' => $e->email ?? '',
            'telefone' => $e->telefone ?? '',
            'telemovel' => $e->telemovel ?? '',
            'endereco' => $e->endereco ?? $e->morada ?? '',
            'conta_bancaria' => $e->conta_bancaria ?? '',
            'funcionarios' => $e->funcionarios->map(fn($f) => [
                'id' => $f->id,
                'nome' => $f->nome,
                'funcao' => $f->cargo ?? $f->categoria ?? '—',
                'inss' => $f->inss ?? '',
                'salario_base' => (float) ($f->salario ?? 0),
                'sub_transporte' => (float) ($f->sub_transporte ?? 0),
                'sub_alimentacao' => (float) ($f->sub_alimentacao ?? 0),
                'abono' => (float) ($f->abono_falta ?? 0),
                'irt' => (float) ($f->irt ?? 0),
            ]),
        ]);

        return view('recibos.create', compact('empresas', 'empresasJson'));
    }

    /* ─────────────────────────────────────────
       BUSCAR DADOS DA FOLHA DE SALÁRIO (AJAX)
    ───────────────────────────────────────── */
    public function dadosFolha(Request $request)
    {
        $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'funcionario_id' => 'required|exists:funcionarios,id',
            'mes' => 'required|date_format:Y-m',
        ]);

        $mesDate = $request->mes . '-01';

        // Tenta encontrar o item na folha de salário guardada
        $folha = FolhaSalario::where('empresa_id', $request->empresa_id)
            ->where('mes', $mesDate)
            ->first();

        if ($folha) {
            $item = FolhaSalarioItem::with('funcionario')
                ->where('folha_salario_id', $folha->id)
                ->where('funcionario_id', $request->funcionario_id)
                ->first();

            if ($item) {
                return response()->json([
                    'fonte' => 'folha',
                    'item_id' => $item->id,
                    'salario_base' => (float) $item->salario_base,
                    'horas_extras' => (float) $item->horas_extras_val,
                    'sub_transporte' => (float) $item->sub_transporte,
                    'sub_alimentacao' => (float) $item->sub_alimentacao,
                    'abono_familia' => (float) $item->abono_falta,
                    'vales' => 0,
                    'faltas' => (float) $item->desc_faltas,
                    'irt' => (float) $item->irt,
                    'inss_3' => (float) $item->inss_3,
                    'outros_descontos' => (float) $item->outros_descontos,
                ]);
            }
        }

        // Fallback: dados cadastrais do funcionário
        $f = Funcionario::findOrFail($request->funcionario_id);
        return response()->json([
            'fonte' => 'funcionario',
            'item_id' => null,
            'salario_base' => (float) ($f->salario ?? 0),
            'horas_extras' => 0,
            'sub_transporte' => (float) ($f->sub_transporte ?? 0),
            'sub_alimentacao' => (float) ($f->sub_alimentacao ?? 0),
            'abono_familia' => (float) ($f->abono_falta ?? 0),
            'vales' => 0,
            'faltas' => 0,
            'irt' => (float) ($f->irt ?? 0),
            'inss_3' => (float) ($f->salario ?? 0) * 0.03,
            'outros_descontos' => 0,
        ]);
    }

    /* ─────────────────────────────────────────
       GUARDAR RECIBO
    ───────────────────────────────────────── */
    public function store(Request $request)
    {
        $data = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'funcionario_id' => 'required|exists:funcionarios,id',
            'mes' => 'required|date_format:Y-m',
            'fecho_ponto' => 'nullable|date',
            'modo_pagamento' => 'nullable|string|max:255',
            'conta_bancaria' => 'nullable|string|max:255',
            'folha_salario_item_id' => 'nullable|integer',

            // Remunerações
            'salario_base' => 'required|numeric|min:0',
            'horas_extras' => 'nullable|numeric|min:0',
            'sub_transporte' => 'nullable|numeric|min:0',
            'sub_alimentacao' => 'nullable|numeric|min:0',
            'premio_assiduidade' => 'nullable|numeric|min:0',
            'premio_produtividade' => 'nullable|numeric|min:0',
            'abono_familia' => 'nullable|numeric|min:0',

            // Descontos
            'vales' => 'nullable|numeric|min:0',
            'faltas' => 'nullable|numeric|min:0',
            'dias_nao_trabalhados' => 'nullable|numeric|min:0',
            'irt' => 'nullable|numeric|min:0',
            'inss_3' => 'nullable|numeric|min:0',
            'outros_descontos' => 'nullable|numeric|min:0',
        ]);

        // Calcular totais
        $totalRem = array_sum([
            $data['salario_base'],
            $data['horas_extras'] ?? 0,
            $data['sub_transporte'] ?? 0,
            $data['sub_alimentacao'] ?? 0,
            $data['premio_assiduidade'] ?? 0,
            $data['premio_produtividade'] ?? 0,
            $data['abono_familia'] ?? 0,
        ]);

        $totalDesc = array_sum([
            $data['vales'] ?? 0,
            $data['faltas'] ?? 0,
            $data['dias_nao_trabalhados'] ?? 0,
            $data['irt'] ?? 0,
            $data['inss_3'] ?? 0,
            $data['outros_descontos'] ?? 0,
        ]);

        $liquido = $totalRem - $totalDesc;

        $recibo = Recibo::updateOrCreate(
            [
                'empresa_id' => $data['empresa_id'],
                'funcionario_id' => $data['funcionario_id'],
                'mes' => $data['mes'] . '-01',
            ],
            [
                'folha_salario_item_id' => $data['folha_salario_item_id'] ?? null,
                'fecho_ponto' => $data['fecho_ponto'] ?? null,
                'modo_pagamento' => $data['modo_pagamento'] ?? 'Transferência Bancária',
                'conta_bancaria' => $data['conta_bancaria'] ?? null,

                'salario_base' => $data['salario_base'],
                'horas_extras' => $data['horas_extras'] ?? 0,
                'sub_transporte' => $data['sub_transporte'] ?? 0,
                'sub_alimentacao' => $data['sub_alimentacao'] ?? 0,
                'premio_assiduidade' => $data['premio_assiduidade'] ?? 0,
                'premio_produtividade' => $data['premio_produtividade'] ?? 0,
                'abono_familia' => $data['abono_familia'] ?? 0,
                'total_remuneracoes' => $totalRem,

                'vales' => $data['vales'] ?? 0,
                'faltas' => $data['faltas'] ?? 0,
                'dias_nao_trabalhados' => $data['dias_nao_trabalhados'] ?? 0,
                'irt' => $data['irt'] ?? 0,
                'inss_3' => $data['inss_3'] ?? 0,
                'outros_descontos' => $data['outros_descontos'] ?? 0,
                'total_descontos' => $totalDesc,

                'liquido' => $liquido,
                'gerado_em' => now(),
            ]
        );

        return response()->json(['success' => true, 'recibo_id' => $recibo->id]);
    }

    /* ─────────────────────────────────────────
       VER / PRÉ-VISUALIZAR
    ───────────────────────────────────────── */
    public function show($id)
    {
        $recibo = Recibo::with(['empresa', 'funcionario'])->findOrFail($id);
        return view('recibos.show', compact('recibo'));
    }

    /* ─────────────────────────────────────────
       EXPORTAR PDF
    ───────────────────────────────────────── */
    public function exportarPdf($id)
    {
        $recibo = Recibo::with(['empresa', 'funcionario'])->findOrFail($id);

        $pdf = Pdf::loadView('recibos.pdf', compact('recibo'))
            ->setPaper([0, 0, 595, 842], 'portrait'); // A4 portrait

        $nome = 'recibo-' . $recibo->funcionario->nome . '-' . $recibo->mes->format('Y-m');
        return $pdf->download($nome . '.pdf');
    }

    /* ─────────────────────────────────────────
       APAGAR
    ───────────────────────────────────────── */
    public function destroy($id)
    {
        Recibo::findOrFail($id)->delete();
        return redirect()->route('recibos.index')->with('success', 'Recibo eliminado.');
    }


public function enviarRecibo(Request $request, $funcionarioId)
{
    $request->validate(['recibo_id' => 'required|exists:recibos,id']);

    $funcionario = Funcionario::findOrFail($funcionarioId);
    $recibo = Recibo::with(['empresa', 'funcionario'])->findOrFail($request->recibo_id);

    $email = $funcionario->email ?? $recibo->empresa->email ?? null;

    if (!$email) {
        return back()->with('error', 'Nenhum e-mail cadastrado para este funcionário.');
    }

    $mesLabel = $recibo->mes->translatedFormat('F Y');

    $log = \App\Models\EmailLog::create([
        'tipo'               => 'recibo',
        'destinatario_email' => $email,
        'destinatario_nome'  => $funcionario->nome,
        'assunto'            => 'Recibo de Vencimento — ' . $mesLabel,
        'status'             => 'pendente',
        'enviado_por'        => auth()->id(),
        'referencia_type'    => Recibo::class,
        'referencia_id'      => $recibo->id,
    ]);

    try {
        $pdf = Pdf::loadView('recibos.pdf', compact('recibo'))
            ->setPaper([0, 0, 595, 842], 'portrait');

        $caminho = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'recibo_' . uniqid() . '.pdf';
        file_put_contents($caminho, $pdf->output());

        Mail::to($email, $funcionario->nome)
            ->send(new PaymentReceiptMail($recibo, $funcionario, $caminho));

        @unlink($caminho);

        $log->update([
            'status'     => 'enviado',
            'enviado_em' => now(),
            'nome_anexo' => 'recibo-' . $funcionario->nome . '-' . $recibo->mes->format('Y-m') . '.pdf',
        ]);

        return back()->with('success', 'Recibo enviado para ' . $email);

    } catch (\Throwable $e) {
        if (isset($caminho) && file_exists($caminho)) @unlink($caminho);

        $log->update([
            'status' => 'falhou',
            'erro'   => $e->getMessage(),
        ]);

        return back()->with('error', 'Erro ao enviar o recibo: ' . $e->getMessage());
    }
}

}