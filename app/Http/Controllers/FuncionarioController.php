<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Recibo;                        // ← ADICIONA
use Barryvdh\DomPDF\Facade\Pdf;              // ← ADICIONA
use Illuminate\Support\Facades\Mail;          // ← ADICIONA
use App\Mail\PaymentReceiptMail;

class FuncionarioController extends Controller
{
    // ── Listar ────────────────────────────────────
    public function index(Request $request)
    {
        $query = Funcionario::with('empresa');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nome', 'like', "%{$q}%")
                    ->orWhere('bi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('empresa_id'))
            $query->where('empresa_id', $request->empresa_id);

        if ($request->filled('tipo_contrato'))
            $query->where('tipo_contrato', $request->tipo_contrato);

        return view('funcionarios.index', [
            'funcionarios' => $query->latest()->paginate(15)->withQueryString(),
            'empresas' => \App\Models\Empresa::orderBy('nome')->get(),
            'totalFuncionarios' => \App\Models\Funcionario::count(),
            'totalEfetivos' => \App\Models\Funcionario::where('tipo_contrato', 'efetivo')->count(),
            'totalAPrazo' => \App\Models\Funcionario::where('tipo_contrato', 'a_prazo')->count(),
            'totalEmpresas' => \App\Models\Empresa::count(),
        ]);
    }

    // ── Formulário de criação ──────────────────────
    public function create()
    {
        $empresas = Empresa::orderBy('nome')->get();

        return view('funcionarios.create', compact('empresas'));
    }

    // ── Guardar ───────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'nome' => 'required|string|max:255',
            'bi' => 'required|string|max:30|unique:funcionarios,bi',
            'nif' => 'nullable|string|max:20',
            'data_nascimento' => 'required|date|before:today',
            'genero' => 'required|in:masculino,feminino',
            'nacionalidade' => 'nullable|string|max:60',
            'email' => 'nullable|email|max:255|unique:funcionarios,email',
            'telefone' => 'required|string|max:30',
            'endereco' => 'nullable|string|max:255',
            'cargo' => 'required|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'data_admissao' => 'required|date',
            'tipo_contrato' => 'required|in:efetivo,a_prazo,prestacao,estagiario',
            'salario' => 'required|numeric|min:0',
            'inss' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'empresa_id.required' => 'Selecione uma empresa.',
            'empresa_id.exists' => 'A empresa selecionada não existe.',
            'nome.required' => 'O nome é obrigatório.',
            'bi.required' => 'O BI / Passaporte é obrigatório.',
            'bi.unique' => 'Este BI já está registado no sistema.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'genero.required' => 'Selecione o género.',
            'telefone.required' => 'O telefone é obrigatório.',
            'cargo.required' => 'O cargo é obrigatório.',
            'data_admissao.required' => 'A data de admissão é obrigatória.',
            'tipo_contrato.required' => 'Selecione o tipo de contrato.',
            'salario.required' => 'O salário base é obrigatório.',
            'salario.numeric' => 'O salário deve ser um valor numérico.',
            'email.unique' => 'Este email já está registado.',
            'foto.image' => 'O ficheiro deve ser uma imagem.',
            'foto.max' => 'A foto não pode ter mais de 2MB.',
            'password.min' => 'A password deve ter pelo menos 6 caracteres.',
            'password.confirmed' => 'As passwords não coincidem.',
        ]);

        // Upload da foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('funcionarios/fotos', 'public');
        }

        // Hash da password (se fornecida)
        $password = $request->filled('password')
            ? Hash::make($request->password)
            : null;

        Funcionario::create([
            'empresa_id' => $request->empresa_id,
            'nome' => $request->nome,
            'bi' => $request->bi,
            'nif' => $request->nif,
            'data_nascimento' => $request->data_nascimento,
            'genero' => $request->genero,
            'nacionalidade' => $request->nacionalidade ?? 'Angolana',
            'email' => $request->email,
            'telefone' => $request->telefone,
            'endereco' => $request->endereco,
            'cargo' => $request->cargo,
            'departamento' => $request->departamento,
            'data_admissao' => $request->data_admissao,
            'tipo_contrato' => $request->tipo_contrato,
            'salario' => $request->salario,
            'inss' => $request->inss,
            'foto' => $fotoPath,
            'password' => $password,
        ]);

        return redirect()->route('funcionarios.index')
            ->with('success', 'Funcionário cadastrado com sucesso!');
    }

    // ── Ver detalhes ───────────────────────────────
    public function show(Funcionario $funcionario)
    {
        return view('funcionarios.show', compact('funcionario'));
    }

    // ── Formulário de edição ──────────────────────
    public function edit(Funcionario $funcionario)
    {
        $empresas = Empresa::orderBy('nome')->get();
        return view('funcionarios.edit', compact('funcionario', 'empresas'));
    }

    // ── Actualizar ────────────────────────────────
    public function update(Request $request, Funcionario $funcionario)
    {
        $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'nome' => 'required|string|max:255',
            'bi' => 'required|string|max:30|unique:funcionarios,bi,' . $funcionario->id,
            'nif' => 'nullable|string|max:20',
            'data_nascimento' => 'required|date|before:today',
            'genero' => 'required|in:masculino,feminino',
            'nacionalidade' => 'nullable|string|max:60',
            'email' => 'nullable|email|max:255|unique:funcionarios,email,' . $funcionario->id,
            'telefone' => 'required|string|max:30',
            'endereco' => 'nullable|string|max:255',
            'cargo' => 'required|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'data_admissao' => 'required|date',
            'tipo_contrato' => 'required|in:efetivo,a_prazo,prestacao,estagiario',
            'salario' => 'required|numeric|min:0',
            'inss' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->except(['foto', 'password', 'password_confirmation', '_token', '_method']);

        if ($request->hasFile('foto')) {
            if ($funcionario->foto) {
                Storage::disk('public')->delete($funcionario->foto);
            }
            $data['foto'] = $request->file('foto')->store('funcionarios/fotos', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $funcionario->update($data);

        return redirect()->route('funcionarios.index')
            ->with('success', 'Funcionário actualizado com sucesso!');
    }

    // ── Eliminar ──────────────────────────────────
    public function destroy(Funcionario $funcionario)
    {
        if ($funcionario->foto) {
            Storage::disk('public')->delete($funcionario->foto);
        }
        $funcionario->delete();

        return redirect()->route('funcionarios.index')
            ->with('success', 'Funcionário eliminado com sucesso!');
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

        try {
            // Gera o PDF e guarda em ficheiro temporário
            $pdf = Pdf::loadView('recibos.pdf', compact('recibo'))
                ->setPaper([0, 0, 595, 842], 'portrait');

            $caminho = tempnam(sys_get_temp_dir(), 'recibo_') . '.pdf';
            file_put_contents($caminho, $pdf->output());

            // Envia usando o Mailable correcto
            Mail::to($email, $funcionario->nome)
                ->send(new PaymentReceiptMail($recibo, $funcionario, $caminho));

            // Apaga o ficheiro temporário
            @unlink($caminho);

            return back()->with('success', 'Recibo enviado para ' . $email);

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao enviar o recibo: ' . $e->getMessage());
        }
    }


}