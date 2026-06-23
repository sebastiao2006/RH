<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $empresas = Empresa::query()
            ->when($request->search, fn($q) => $q->where('nome', 'like', "%{$request->search}%"))
            ->when($request->regime, fn($q) => $q->where('regime', $request->regime))
            ->paginate(15); // ← tem de ser paginate, não get()

        return view('empresas.index', compact('empresas'));
    }

    public function create()
    {
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'nif' => 'required|string|unique:empresas,nif',
            'inss' => 'nullable|string|max:100',
            'telefone' => 'required|string|max:20',
            'email' => 'required|email|unique:empresas,email',
            'localizacao' => 'required|string|max:255',
            'representante' => 'required|string|max:255',
            'regime' => 'required|in:simplificado,geral',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nome.required' => 'O nome da empresa é obrigatório.',
            'nif.required' => 'O NIF é obrigatório.',
            'nif.unique' => 'Este NIF já está registado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'email.required' => 'O email é obrigatório.',
            'email.unique' => 'Este email já está registado.',
            'localizacao.required' => 'A localização é obrigatória.',
            'representante.required' => 'O representante é obrigatório.',
            'regime.required' => 'O regime é obrigatório.',
            'logo.image' => 'O ficheiro deve ser uma imagem.',
            'logo.max' => 'A imagem não pode ter mais de 2MB.',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Empresa::create($data);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa cadastrada com sucesso!');
    }

    public function show($id)
    {
        $empresa = Empresa::findOrFail($id);
        return view('empresas.show', compact('empresa'));
    }

    public function edit($id)
    {
        $empresa = Empresa::findOrFail($id);
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('empresas.index');
    }

    public function destroy($id)
    {
        $empresa = Empresa::findOrFail($id);
        $empresa->delete();
        return redirect()->route('empresas.index')
            ->with('success', 'Empresa removida com sucesso!');
    }

    public function funcionarios()
    {
        return $this->hasMany(Funcionario::class);
    }

}