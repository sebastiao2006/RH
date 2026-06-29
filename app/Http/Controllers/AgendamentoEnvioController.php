<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AgendamentoEnvio;
use App\Models\Empresa;

class AgendamentoEnvioController extends Controller
{
    /* ── Listagem ── */
    public function index()
    {
        $agendamentos = AgendamentoEnvio::with('empresa')
            ->orderBy('empresa_id')
            ->orderBy('tipo')
            ->paginate(20);

        return view('agendamentos.index', compact('agendamentos'));
    }

    /* ── Formulário de criação ── */
    public function create()
    {
        $empresas = Empresa::orderBy('nome')->get();
        return view('agendamentos.create', compact('empresas'));
    }

    /* ── Guardar novo agendamento ── */
    public function store(Request $request)
    {
        $data = $request->validate([
            'empresa_id'    => 'required|exists:empresas,id',
            'tipo'          => 'required|in:folha,recibo',
            'dia_envio' => 'required|integer|min:1|max:31',
            'hora_envio' => 'required|date_format:H:i',
            'email_destino' => 'required|string|max:500',
            'formato'       => 'required_if:tipo,folha|in:pdf,excel,word',
            'ativo'         => 'nullable|boolean',
        ]);

        // Valida cada email individualmente
        $emails = array_filter(array_map('trim', explode(',', $data['email_destino'])));
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return back()
                    ->withInput()
                    ->withErrors(['email_destino' => "Email inválido: {$email}"]);
            }
        }

        AgendamentoEnvio::create([
            'empresa_id'    => $data['empresa_id'],
            'tipo'          => $data['tipo'],
            'dia_envio'     => $data['dia_envio'],
            'email_destino' => implode(', ', $emails),
            'formato'       => $data['formato'] ?? 'pdf',
            'ativo'         => $request->boolean('ativo', true),
        ]);

        return redirect()
            ->route('agendamentos.index')
            ->with('success', 'Agendamento criado com sucesso!');
    }

    /* ── Formulário de edição ── */
    public function edit($id)
    {
        $agendamento = AgendamentoEnvio::findOrFail($id);
        $empresas    = Empresa::orderBy('nome')->get();
        return view('agendamentos.edit', compact('agendamento', 'empresas'));
    }

    /* ── Actualizar ── */
    public function update(Request $request, $id)
    {
        $agendamento = AgendamentoEnvio::findOrFail($id);

        $data = $request->validate([
            'empresa_id'    => 'required|exists:empresas,id',
            'tipo'          => 'required|in:folha,recibo',
            'dia_envio' => 'required|integer|min:1|max:31',
            'hora_envio' => 'required|date_format:H:i',
            'email_destino' => 'required|string|max:500',
            'formato'       => 'required_if:tipo,folha|in:pdf,excel,word',
            'ativo'         => 'nullable|boolean',
        ]);

        $emails = array_filter(array_map('trim', explode(',', $data['email_destino'])));
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return back()
                    ->withInput()
                    ->withErrors(['email_destino' => "Email inválido: {$email}"]);
            }
        }

        $agendamento->update([
            'empresa_id'    => $data['empresa_id'],
            'tipo'          => $data['tipo'],
            'dia_envio'     => $data['dia_envio'],
            'email_destino' => implode(', ', $emails),
            'formato'       => $data['formato'] ?? 'pdf',
            'ativo'         => $request->boolean('ativo', true),
        ]);

        return redirect()
            ->route('agendamentos.index')
            ->with('success', 'Agendamento actualizado!');
    }

    /* ── Activar / Desactivar rápido (toggle AJAX) ── */
    public function toggleAtivo($id)
    {
        $agendamento = AgendamentoEnvio::findOrFail($id);
        $agendamento->update(['ativo' => !$agendamento->ativo]);
        return response()->json(['ativo' => $agendamento->ativo]);
    }

    /* ── Apagar ── */
    public function destroy($id)
    {
        AgendamentoEnvio::findOrFail($id)->delete();
        return redirect()
            ->route('agendamentos.index')
            ->with('success', 'Agendamento eliminado.');
    }
}