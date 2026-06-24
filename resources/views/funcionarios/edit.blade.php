@extends('layouts.app')

@section('title', 'Editar — ' . $funcionario->nome)

@section('main-class', 'users chart-page')

@section('content')

<style>
    /* ── Reutiliza o mesmo sistema visual ── */
    .ef-breadcrumb {
        display:flex; align-items:center; gap:6px;
        font-size:.8rem; color:#8a8a9a; margin-bottom:20px; flex-wrap:wrap;
    }
    .ef-breadcrumb a { color:#4361ee; text-decoration:none; font-weight:600; }
    .ef-breadcrumb a:hover { text-decoration:underline; }
    .ef-breadcrumb span { color:#c0c0d8; }

    .ef-page-header { margin-bottom:28px; }
    .ef-page-header h3 { font-size:1.4rem; font-weight:800; color:#1a1a2e; margin:0 0 4px; }
    .ef-page-header p  { font-size:.875rem; color:#8a8a9a; margin:0; }

    /* Card */
    .ef-card {
        background:#fff; border-radius:16px;
        box-shadow:0 2px 16px rgba(80,80,120,.08); overflow:hidden; margin-bottom:24px;
    }
    .ef-card-header {
        padding:16px 24px; border-bottom:1px solid #f0f0f5;
        display:flex; align-items:center; gap:10px;
    }
    .ef-card-header h4 { font-size:.95rem; font-weight:700; color:#1a1a2e; margin:0; }
    .ef-card-icon {
        width:34px; height:34px; border-radius:9px;
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .ef-card-icon.blue   { background:#eef0ff; color:#4361ee; }
    .ef-card-icon.green  { background:#e8f5e9; color:#2e7d32; }
    .ef-card-icon.amber  { background:#fff8e1; color:#b45309; }
    .ef-card-icon.purple { background:#ede7f6; color:#6d28d9; }

    /* Form layout */
    .ef-form-body { padding:24px; }
    .ef-grid {
        display:grid; grid-template-columns:1fr 1fr; gap:18px 24px;
    }
    .ef-grid.cols-3 { grid-template-columns:1fr 1fr 1fr; }
    @media(max-width:700px){ .ef-grid, .ef-grid.cols-3 { grid-template-columns:1fr; } }
    .ef-col-full { grid-column:1 / -1; }

    /* Campos */
    .ef-field { display:flex; flex-direction:column; gap:6px; }
    .ef-label {
        font-size:.78rem; font-weight:700; color:#4a4a6a;
        text-transform:uppercase; letter-spacing:.05em;
    }
    .ef-label .req { color:#e74c3c; margin-left:2px; }
    .ef-input, .ef-select, .ef-textarea {
        padding:10px 14px; border:1.5px solid #e8e8f0; border-radius:10px;
        font-size:.875rem; color:#1a1a2e; background:#fafbff;
        outline:none; transition:border-color .2s, box-shadow .2s;
        font-family:inherit; width:100%; box-sizing:border-box;
    }
    .ef-input::placeholder, .ef-textarea::placeholder { color:#b0b0c8; }
    .ef-input:focus, .ef-select:focus, .ef-textarea:focus {
        border-color:#4361ee; box-shadow:0 0 0 3px rgba(67,97,238,.12); background:#fff;
    }
    .ef-input.is-invalid, .ef-select.is-invalid { border-color:#e74c3c; }
    .ef-error { font-size:.78rem; color:#e74c3c; font-weight:600; margin-top:2px; }
    .ef-textarea { resize:vertical; min-height:80px; }
    .ef-hint { font-size:.75rem; color:#8a8a9a; margin-top:2px; }

    /* Foto preview */
    .ef-foto-wrap {
        display:flex; align-items:center; gap:20px; flex-wrap:wrap;
    }
    .ef-foto-preview {
        width:72px; height:72px; border-radius:50%;
        background:#eef0ff; border:2px solid #d4d8ff;
        display:flex; align-items:center; justify-content:center;
        overflow:hidden; flex-shrink:0;
        font-size:1.4rem; font-weight:800; color:#4361ee; text-transform:uppercase;
    }
    .ef-foto-preview img { width:100%; height:100%; object-fit:cover; }
    .ef-foto-upload { flex:1; min-width:200px; }
    .ef-foto-input {
        display:block; width:100%; padding:9px 14px;
        border:1.5px dashed #c4c8f0; border-radius:10px;
        font-size:.82rem; color:#6a6a8a; background:#fafbff;
        cursor:pointer; box-sizing:border-box; font-family:inherit;
    }
    .ef-foto-input:focus { outline:none; border-color:#4361ee; }

    /* Secção title */
    .ef-section-title {
        font-size:.72rem; font-weight:800; color:#8a8a9a;
        text-transform:uppercase; letter-spacing:.1em;
        margin:0 0 16px; padding-bottom:10px; border-bottom:1px solid #f0f0f5;
        grid-column:1 / -1;
    }

    /* Botões */
    .ef-actions {
        display:flex; align-items:center; justify-content:flex-end;
        gap:10px; padding:18px 24px; border-top:1px solid #f0f0f5; flex-wrap:wrap;
    }
    .ef-btn {
        display:inline-flex; align-items:center; gap:8px;
        padding:11px 24px; border-radius:10px; font-size:.875rem;
        font-weight:700; border:none; cursor:pointer; text-decoration:none;
        transition:all .2s; font-family:inherit;
    }
    .ef-btn-primary { background:#4361ee; color:#fff; box-shadow:0 4px 12px rgba(67,97,238,.28); }
    .ef-btn-primary:hover { background:#3451d1; transform:translateY(-1px); }
    .ef-btn-secondary { background:#f4f5f9; color:#6a6a8a; }
    .ef-btn-secondary:hover { background:#e8e9f0; color:#1a1a2e; }

    /* Alert */
    .ef-alert-danger {
        background:#fff0f0; border:1px solid #ffd5d5; color:#c0392b;
        border-radius:10px; padding:14px 18px; margin-bottom:20px;
        font-size:.875rem;
    }
    .ef-alert-danger ul { margin:8px 0 0 18px; padding:0; }
    .ef-alert-danger li { margin-bottom:4px; }
</style>

{{-- Breadcrumb --}}
<div class="ef-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <span>›</span>
    <a href="{{ route('funcionarios.index') }}">Funcionários</a>
    <span>›</span>
    <a href="{{ route('funcionarios.show', $funcionario->id) }}">{{ $funcionario->nome }}</a>
    <span>›</span>
    Editar
</div>

{{-- Page header --}}
<div class="ef-page-header">
    <h3>Editar Funcionário</h3>
    <p>Actualize os dados de <strong>{{ $funcionario->nome }}</strong></p>
</div>

{{-- Erros globais --}}
@if ($errors->any())
    <div class="ef-alert-danger">
        <strong>Por favor corrija os seguintes erros:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('funcionarios.update', $funcionario->id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- ── 1. Dados Pessoais ── --}}
    <div class="ef-card">
        <div class="ef-card-header">
            <div class="ef-card-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <h4>Dados Pessoais</h4>
        </div>
        <div class="ef-form-body">
            <div class="ef-grid">

                {{-- Foto --}}
                <div class="ef-field ef-col-full">
                    <label class="ef-label">Foto</label>
                    <div class="ef-foto-wrap">
                        <div class="ef-foto-preview" id="fotoPreview">
                            @if ($funcionario->foto)
                                <img src="{{ asset('storage/' . $funcionario->foto) }}"
                                     alt="{{ $funcionario->nome }}" id="previewImg">
                            @else
                                <span id="previewInitials">{{ mb_substr($funcionario->nome, 0, 2) }}</span>
                            @endif
                        </div>
                        <div class="ef-foto-upload">
                            <input type="file" name="foto" id="fotoInput"
                                   accept="image/jpg,image/jpeg,image/png,image/webp"
                                   class="ef-foto-input {{ $errors->has('foto') ? 'is-invalid' : '' }}"
                                   onchange="previewFoto(this)">
                            <div class="ef-hint">JPG, PNG ou WEBP · máx. 2MB. Deixe em branco para manter a foto actual.</div>
                            @error('foto') <div class="ef-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Nome --}}
                <div class="ef-field ef-col-full">
                    <label class="ef-label" for="nome">Nome completo <span class="req">*</span></label>
                    <input type="text" id="nome" name="nome" class="ef-input {{ $errors->has('nome') ? 'is-invalid' : '' }}"
                           value="{{ old('nome', $funcionario->nome) }}" placeholder="Nome completo do funcionário">
                    @error('nome') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- BI --}}
                <div class="ef-field">
                    <label class="ef-label" for="bi">BI / Passaporte <span class="req">*</span></label>
                    <input type="text" id="bi" name="bi" class="ef-input {{ $errors->has('bi') ? 'is-invalid' : '' }}"
                           value="{{ old('bi', $funcionario->bi) }}" placeholder="000000000LA000">
                    @error('bi') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- NIF --}}
                <div class="ef-field">
                    <label class="ef-label" for="nif">NIF</label>
                    <input type="text" id="nif" name="nif" class="ef-input {{ $errors->has('nif') ? 'is-invalid' : '' }}"
                           value="{{ old('nif', $funcionario->nif) }}" placeholder="Número de identificação fiscal">
                    @error('nif') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Data nascimento --}}
                <div class="ef-field">
                    <label class="ef-label" for="data_nascimento">Data de Nascimento <span class="req">*</span></label>
                    <input type="date" id="data_nascimento" name="data_nascimento"
                           class="ef-input {{ $errors->has('data_nascimento') ? 'is-invalid' : '' }}"
                           value="{{ old('data_nascimento', $funcionario->data_nascimento) }}">
                    @error('data_nascimento') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Género --}}
                <div class="ef-field">
                    <label class="ef-label" for="genero">Género <span class="req">*</span></label>
                    <select id="genero" name="genero" class="ef-select {{ $errors->has('genero') ? 'is-invalid' : '' }}">
                        <option value="">Selecione...</option>
                        <option value="masculino" {{ old('genero', $funcionario->genero) == 'masculino' ? 'selected' : '' }}>Masculino</option>
                        <option value="feminino"  {{ old('genero', $funcionario->genero) == 'feminino'  ? 'selected' : '' }}>Feminino</option>
                    </select>
                    @error('genero') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Nacionalidade --}}
                <div class="ef-field">
                    <label class="ef-label" for="nacionalidade">Nacionalidade</label>
                    <input type="text" id="nacionalidade" name="nacionalidade"
                           class="ef-input {{ $errors->has('nacionalidade') ? 'is-invalid' : '' }}"
                           value="{{ old('nacionalidade', $funcionario->nacionalidade) }}" placeholder="Ex: Angolana">
                    @error('nacionalidade') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- INSS --}}
                <div class="ef-field">
                    <label class="ef-label" for="inss">Número INSS</label>
                    <input type="text" id="inss" name="inss" class="ef-input {{ $errors->has('inss') ? 'is-invalid' : '' }}"
                           value="{{ old('inss', $funcionario->inss) }}" placeholder="Número de segurança social">
                    @error('inss') <div class="ef-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ── 2. Contactos ── --}}
    <div class="ef-card">
        <div class="ef-card-header">
            <div class="ef-card-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.89 12 19.79 19.79 0 0 1 1.75 3.18 2 2 0 0 1 3.73 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.69a16 16 0 0 0 6.29 6.29l1.06-1.06a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
            </div>
            <h4>Contactos</h4>
        </div>
        <div class="ef-form-body">
            <div class="ef-grid">
                {{-- Telefone --}}
                <div class="ef-field">
                    <label class="ef-label" for="telefone">Telefone <span class="req">*</span></label>
                    <input type="text" id="telefone" name="telefone"
                           class="ef-input {{ $errors->has('telefone') ? 'is-invalid' : '' }}"
                           value="{{ old('telefone', $funcionario->telefone) }}" placeholder="+244 9XX XXX XXX">
                    @error('telefone') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Email --}}
                <div class="ef-field">
                    <label class="ef-label" for="email">Email</label>
                    <input type="email" id="email" name="email"
                           class="ef-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ old('email', $funcionario->email) }}" placeholder="email@empresa.ao">
                    @error('email') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Endereço --}}
                <div class="ef-field ef-col-full">
                    <label class="ef-label" for="endereco">Endereço</label>
                    <textarea id="endereco" name="endereco" class="ef-textarea {{ $errors->has('endereco') ? 'is-invalid' : '' }}"
                              placeholder="Rua, bairro, município...">{{ old('endereco', $funcionario->endereco) }}</textarea>
                    @error('endereco') <div class="ef-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ── 3. Dados Profissionais ── --}}
    <div class="ef-card">
        <div class="ef-card-header">
            <div class="ef-card-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
            <h4>Dados Profissionais</h4>
        </div>
        <div class="ef-form-body">
            <div class="ef-grid">
                {{-- Empresa --}}
                <div class="ef-field">
                    <label class="ef-label" for="empresa_id">Empresa <span class="req">*</span></label>
                    <select id="empresa_id" name="empresa_id"
                            class="ef-select {{ $errors->has('empresa_id') ? 'is-invalid' : '' }}">
                        <option value="">Selecione a empresa...</option>
                        @foreach ($empresas as $emp)
                            <option value="{{ $emp->id }}"
                                {{ old('empresa_id', $funcionario->empresa_id) == $emp->id ? 'selected' : '' }}>
                                {{ $emp->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('empresa_id') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Cargo --}}
                <div class="ef-field">
                    <label class="ef-label" for="cargo">Cargo <span class="req">*</span></label>
                    <input type="text" id="cargo" name="cargo"
                           class="ef-input {{ $errors->has('cargo') ? 'is-invalid' : '' }}"
                           value="{{ old('cargo', $funcionario->cargo) }}" placeholder="Ex: Gestor de Projecto">
                    @error('cargo') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Departamento --}}
                <div class="ef-field">
                    <label class="ef-label" for="departamento">Departamento</label>
                    <input type="text" id="departamento" name="departamento"
                           class="ef-input {{ $errors->has('departamento') ? 'is-invalid' : '' }}"
                           value="{{ old('departamento', $funcionario->departamento) }}" placeholder="Ex: Recursos Humanos">
                    @error('departamento') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Tipo contrato --}}
                <div class="ef-field">
                    <label class="ef-label" for="tipo_contrato">Tipo de Contrato <span class="req">*</span></label>
                    <select id="tipo_contrato" name="tipo_contrato"
                            class="ef-select {{ $errors->has('tipo_contrato') ? 'is-invalid' : '' }}">
                        <option value="">Selecione...</option>
                        <option value="efetivo"    {{ old('tipo_contrato', $funcionario->tipo_contrato) == 'efetivo'    ? 'selected' : '' }}>Efetivo</option>
                        <option value="a_prazo"    {{ old('tipo_contrato', $funcionario->tipo_contrato) == 'a_prazo'    ? 'selected' : '' }}>A Prazo</option>
                        <option value="prestacao"  {{ old('tipo_contrato', $funcionario->tipo_contrato) == 'prestacao'  ? 'selected' : '' }}>Prestação de Serviço</option>
                        <option value="estagiario" {{ old('tipo_contrato', $funcionario->tipo_contrato) == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                    </select>
                    @error('tipo_contrato') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Data admissão --}}
                <div class="ef-field">
                    <label class="ef-label" for="data_admissao">Data de Admissão <span class="req">*</span></label>
                    <input type="date" id="data_admissao" name="data_admissao"
                           class="ef-input {{ $errors->has('data_admissao') ? 'is-invalid' : '' }}"
                           value="{{ old('data_admissao', $funcionario->data_admissao) }}">
                    @error('data_admissao') <div class="ef-error">{{ $message }}</div> @enderror
                </div>

                {{-- Salário --}}
                <div class="ef-field">
                    <label class="ef-label" for="salario">Salário Base (Kz) <span class="req">*</span></label>
                    <input type="number" id="salario" name="salario" step="0.01" min="0"
                           class="ef-input {{ $errors->has('salario') ? 'is-invalid' : '' }}"
                           value="{{ old('salario', $funcionario->salario) }}" placeholder="0.00">
                    @error('salario') <div class="ef-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ── 4. Acesso ao Sistema ── --}}
    <div class="ef-card">
        <div class="ef-card-header">
            <div class="ef-card-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h4>Acesso ao Sistema <span style="font-size:.75rem;font-weight:400;color:#8a8a9a;margin-left:6px;">(opcional)</span></h4>
        </div>
        <div class="ef-form-body">
            <div class="ef-grid">
                <div class="ef-field">
                    <label class="ef-label" for="password">Nova Password</label>
                    <input type="password" id="password" name="password"
                           class="ef-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                           placeholder="Deixe em branco para não alterar" autocomplete="new-password">
                    <div class="ef-hint">Mínimo 6 caracteres. Deixe em branco para manter a password actual.</div>
                    @error('password') <div class="ef-error">{{ $message }}</div> @enderror
                </div>
                <div class="ef-field">
                    <label class="ef-label" for="password_confirmation">Confirmar Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="ef-input" placeholder="Repita a nova password" autocomplete="new-password">
                </div>
            </div>
        </div>
    </div>

    {{-- Acções --}}
    <div class="ef-actions" style="background:#fff;border-radius:12px;box-shadow:0 2px 16px rgba(80,80,120,.08);">
        <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="ef-btn ef-btn-secondary">
            Cancelar
        </a>
        <button type="submit" class="ef-btn ef-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
            </svg>
            Guardar Alterações
        </button>
    </div>
</form>

<script>
function previewFoto(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('fotoPreview');
        preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
}
</script>

@endsection