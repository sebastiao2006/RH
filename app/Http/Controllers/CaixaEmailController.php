<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaixaEmailController extends Controller
{
    /**
     * Lista todos os emails enviados, com filtros e pesquisa.
     */
    public function index(Request $request): View
    {
        $query = EmailLog::query()
            ->with('enviadoPor')
            ->filtrarTipo($request->tipo)
            ->filtrarStatus($request->status)
            ->pesquisar($request->pesquisa)
            ->latest('enviado_em');

        $emails = $query->paginate(20)->withQueryString();

        // Estatísticas para os cartões de resumo
        $totais = [
            'total'   => EmailLog::count(),
            'enviados'=> EmailLog::where('status', 'enviado')->count(),
            'falhos'  => EmailLog::where('status', 'falhou')->count(),
            'hoje'    => EmailLog::whereDate('enviado_em', today())->count(),
        ];

        $tipos   = EmailLog::$tiposLabel;
        $statuses= EmailLog::$statusLabel;

        return view('caixa_email.index', compact('emails', 'totais', 'tipos', 'statuses'));
    }

    /**
     * Mostra o detalhe de um email enviado.
     */
    public function show(EmailLog $caixaEmail): View
    {
        $caixaEmail->load(['referencia', 'enviadoPor']);

        return view('caixa_email.show', compact('caixaEmail'));
    }

    /**
     * Remove um registo da caixa de email.
     */
    public function destroy(EmailLog $caixaEmail)
    {
        $caixaEmail->delete();

        return redirect()
            ->route('caixa-email.index')
            ->with('sucesso', 'Registo removido da caixa de email.');
    }
}
