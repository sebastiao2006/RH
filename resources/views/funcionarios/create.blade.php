@extends('layouts.app')

@section('title', 'Dashboard')

@section('main-class', 'users chart-page')

@section('content')

<style>
    /* ── Página ── */
    .fn-page-header {
        margin-bottom: 28px;
    }
    .fn-page-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 4px;
    }
    .fn-page-header p {
        font-size: .875rem;
        color: #8a8a9a;
        margin: 0;
    }

    /* ── Breadcrumb ── */
    .fn-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: .8rem;
        color: #8a8a9a;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .fn-breadcrumb a {
        color: #4361ee;
        text-decoration: none;
        font-weight: 600;
    }
    .fn-breadcrumb a:hover { text-decoration: underline; }
    .fn-breadcrumb span { color: #c0c0d8; }

    /* ── Card ── */
    .fn-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(80,80,120,.08);
        overflow: hidden;
        margin-bottom: 28px;
    }
    .fn-card-header {
        padding: 20px 28px;
        border-bottom: 1px solid #f0f0f5;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .fn-card-header h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
    }
    .fn-card-header .header-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .fn-card-header .header-icon.blue  { background: #eef0ff; color: #4361ee; }
    .fn-card-header .header-icon.green { background: #e8f5e9; color: #2e7d32; }
    .fn-card-body { padding: 28px; }

    /* ── Empresa selector ── */
    .fn-empresa-selector {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 8px;
    }
    .fn-empresa-option input[type="radio"] { display: none; }
    .fn-empresa-option label {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border: 1.5px solid #e8e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all .2s;
        background: #fff;
    }
    .fn-empresa-option label:hover {
        border-color: #4361ee;
        background: #fafbff;
    }
    .fn-empresa-option input[type="radio"]:checked + label {
        border-color: #4361ee;
        background: #eef0ff;
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
    }
    .fn-empresa-avatar {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #f0f0f8;
        border: 1.5px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .fn-empresa-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .fn-empresa-avatar-initials {
        font-size: .8rem;
        font-weight: 700;
        color: #4361ee;
        text-transform: uppercase;
    }
    .fn-empresa-info {
        min-width: 0;
    }
    .fn-empresa-info strong {
        display: block;
        font-size: .875rem;
        font-weight: 700;
        color: #1a1a2e;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .fn-empresa-info span {
        font-size: .75rem;
        color: #8a8a9a;
    }
    .fn-empresa-check {
        margin-left: auto;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid #d0d0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all .2s;
    }
    .fn-empresa-option input[type="radio"]:checked + label .fn-empresa-check {
        border-color: #4361ee;
        background: #4361ee;
    }
    .fn-empresa-option input[type="radio"]:checked + label .fn-empresa-check::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #fff;
        display: block;
    }

    /* ── Aviso sem empresas ── */
    .fn-no-empresas {
        padding: 32px;
        text-align: center;
        background: #f8f9ff;
        border-radius: 12px;
        border: 1.5px dashed #c5caff;
    }
    .fn-no-empresas p {
        color: #6a6a8a;
        font-size: .875rem;
        margin: 0 0 12px;
    }

    /* ── Alertas ── */
    .fn-alert {
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 24px;
        font-size: .875rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .fn-alert-danger  { background: #fff0f0; border: 1px solid #ffd5d5; color: #c0392b; }
    .fn-alert-success { background: #f0fff4; border: 1px solid #b7ebc8; color: #1e7e34; }
    .fn-alert ul { margin: 6px 0 0 16px; padding: 0; }

    /* ── Separador ── */
    .fn-section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
    }
    .fn-section-label span {
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #8a8a9a;
        white-space: nowrap;
    }
    .fn-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #f0f0f5;
    }

    /* ── Grid ── */
    .fn-grid   { display: grid; gap: 20px; margin-bottom: 20px; }
    .fn-grid-2 { grid-template-columns: 1fr 1fr; }
    .fn-grid-3 { grid-template-columns: 1fr 1fr 1fr; }

    /* ── Campo ── */
    .fn-field { display: flex; flex-direction: column; gap: 6px; }
    .fn-field label {
        font-size: .8rem;
        font-weight: 700;
        color: #4a4a6a;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .fn-field label .req { color: #e74c3c; margin-left: 2px; }
    .fn-field input,
    .fn-field select {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        font-size: .9rem;
        color: #1a1a2e;
        background: #fff;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        box-sizing: border-box;
        font-family: inherit;
    }
    .fn-field input::placeholder { color: #b0b0c8; }
    .fn-field input:focus,
    .fn-field select:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
    }
    .fn-field input.is-invalid,
    .fn-field select.is-invalid {
        border-color: #e74c3c;
        box-shadow: 0 0 0 3px rgba(231,76,60,.1);
    }
    .fn-field .field-error {
        font-size: .78rem;
        color: #e74c3c;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .fn-field .field-hint {
        font-size: .78rem;
        color: #8a8a9a;
    }
    .fn-field select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238a8a9a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 36px;
        cursor: pointer;
    }

    /* ── Foto do funcionário ── */
    .fn-foto-section {
        display: flex;
        align-items: center;
        gap: 24px;
        background: #f8f9ff;
        border: 1.5px dashed #c5caff;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 28px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }
    .fn-foto-section:hover { border-color: #4361ee; background: #f0f2ff; }
    .fn-foto-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #fff;
        border: 1.5px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .fn-foto-preview img { width: 100%; height: 100%; object-fit: cover; display: none; }
    .fn-foto-placeholder { color: #9098c0; }
    .fn-foto-info h6 {
        font-size: .9rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 4px;
    }
    .fn-foto-info p { font-size: .78rem; color: #8a8a9a; margin: 0 0 10px; }
    .fn-foto-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #4361ee;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
        font-family: inherit;
    }
    .fn-foto-btn:hover { background: #3451d1; }

    /* ── Género (radio) ── */
    .fn-radio-group {
        display: flex;
        gap: 10px;
        margin-top: 2px;
    }
    .fn-radio-opt input[type="radio"] { display: none; }
    .fn-radio-opt label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        cursor: pointer;
        font-size: .875rem;
        font-weight: 600;
        color: #6a6a8a;
        text-transform: none;
        letter-spacing: 0;
        transition: all .2s;
    }
    .fn-radio-opt label .dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #ccc;
        display: inline-block;
        transition: all .2s;
        flex-shrink: 0;
    }
    .fn-radio-opt input[type="radio"]:checked + label {
        border-color: #4361ee;
        background: #eef0ff;
        color: #4361ee;
    }
    .fn-radio-opt input[type="radio"]:checked + label .dot {
        border-color: #4361ee;
        background: #4361ee;
        box-shadow: inset 0 0 0 2px #fff;
    }

    /* ── Botões finais ── */
    .fn-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid #f0f0f5;
        margin-top: 8px;
    }
    .fn-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 28px;
        border-radius: 10px;
        font-size: .9rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
        font-family: inherit;
    }
    .fn-btn-primary {
        background: #4361ee;
        color: #fff;
        box-shadow: 0 4px 12px rgba(67,97,238,.3);
    }
    .fn-btn-primary:hover {
        background: #3451d1;
        box-shadow: 0 6px 18px rgba(67,97,238,.4);
        transform: translateY(-1px);
    }
    .fn-btn-secondary {
        background: #f4f5f9;
        color: #6a6a8a;
    }
    .fn-btn-secondary:hover { background: #e8e9f0; color: #1a1a2e; }

    /* ── Empresa selecionada (preview após escolha) ── */
    .fn-empresa-selected-bar {
        display: none;
        align-items: center;
        gap: 12px;
        background: #eef0ff;
        border: 1.5px solid #c5caff;
        border-radius: 12px;
        padding: 12px 16px;
        margin-top: 16px;
        font-size: .875rem;
    }
    .fn-empresa-selected-bar.visible { display: flex; }
    .fn-empresa-selected-bar strong { color: #1a1a2e; }
    .fn-empresa-selected-bar span { color: #6a6a8a; font-size: .78rem; }
    .fn-empresa-selected-bar svg { color: #4361ee; flex-shrink: 0; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .fn-grid-2,
        .fn-grid-3 { grid-template-columns: 1fr; }
        .fn-foto-section { flex-direction: column; text-align: center; }
        .fn-radio-group { flex-wrap: wrap; }
        .fn-empresa-selector { grid-template-columns: 1fr; }
    }
</style>

{{-- Breadcrumb --}}
<div class="fn-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <span>›</span>
    <a href="{{ route('funcionarios.index') }}">Funcionários</a>
    <span>›</span>
    Novo Funcionário
</div>

{{-- Cabeçalho --}}
<div class="fn-page-header">
    <h3>Novo Funcionário</h3>
    <p>Selecione a empresa e preencha os dados do funcionário</p>
</div>

<form action="{{ route('funcionarios.store') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- ═══════════════════════════════════════
     PASSO 1 — SELECIONAR EMPRESA
════════════════════════════════════════ --}}
<div class="fn-card">
    <div class="fn-card-header">
        <div class="header-icon blue">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2"/>
                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
            </svg>
        </div>
        <h4>1. Selecionar Empresa</h4>
    </div>
    <div class="fn-card-body">

        @if ($errors->any())
            <div class="fn-alert fn-alert-danger">
                <span>✕</span>
                <div>
                    <strong>Corrija os erros antes de continuar:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if ($empresas->isEmpty())
            <div class="fn-no-empresas">
                <p>Não existe nenhuma empresa cadastrada. Crie uma empresa primeiro.</p>
                <a href="{{ route('empresas.create') }}" class="fn-btn fn-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Criar Empresa
                </a>
            </div>
        @else
            <div class="fn-empresa-selector">
                @foreach ($empresas as $empresa)
                    <div class="fn-empresa-option">
                        <input type="radio"
                               name="empresa_id"
                               id="emp-{{ $empresa->id }}"
                               value="{{ $empresa->id }}"
                               {{ old('empresa_id') == $empresa->id ? 'checked' : '' }}
                               onchange="updateEmpresaBar(this, '{{ addslashes($empresa->nome) }}', '{{ $empresa->nif }}')">
                        <label for="emp-{{ $empresa->id }}">
                            <div class="fn-empresa-avatar">
                                @if ($empresa->logo)
                                    <img src="{{ asset('storage/' . $empresa->logo) }}" alt="{{ $empresa->nome }}">
                                @else
                                    <span class="fn-empresa-avatar-initials">{{ mb_substr($empresa->nome, 0, 2) }}</span>
                                @endif
                            </div>
                            <div class="fn-empresa-info">
                                <strong>{{ $empresa->nome }}</strong>
                                <span>NIF: {{ $empresa->nif }}</span>
                            </div>
                            <div class="fn-empresa-check"></div>
                        </label>
                    </div>
                @endforeach
            </div>

            {{-- Bar de empresa selecionada --}}
            <div class="fn-empresa-selected-bar" id="empresa-selected-bar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <div>
                    <strong id="bar-empresa-nome">—</strong>
                    <span id="bar-empresa-nif"></span>
                </div>
            </div>

            @error('empresa_id')
                <span class="field-error" style="font-size:.78rem;color:#e74c3c;display:flex;gap:4px;margin-top:10px;">
                    ✕ {{ $message }}
                </span>
            @enderror
        @endif

    </div>
</div>

{{-- ═══════════════════════════════════════
     PASSO 2 — DADOS DO FUNCIONÁRIO
════════════════════════════════════════ --}}
<div class="fn-card">
    <div class="fn-card-header">
        <div class="header-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <h4>2. Dados do Funcionário</h4>
    </div>
    <div class="fn-card-body">

        {{-- Foto --}}
        <div class="fn-foto-section" onclick="document.getElementById('foto-input').click()">
            <div class="fn-foto-preview" id="foto-preview-box">
                <img id="foto-preview-img" src="" alt="Foto">
                <div class="fn-foto-placeholder" id="foto-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
            </div>
            <div class="fn-foto-info">
                <h6>Foto do Funcionário</h6>
                <p>Formatos aceites: JPG, PNG, WEBP · Máximo 2MB</p>
                <button type="button" class="fn-foto-btn"
                        onclick="event.stopPropagation(); document.getElementById('foto-input').click()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    Escolher foto
                </button>
                <input type="file" id="foto-input" name="foto" accept="image/*"
                       style="display:none" onchange="previewFoto(this)">
                @error('foto')
                    <p style="color:#e74c3c;font-size:.78rem;margin-top:6px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- IDENTIFICAÇÃO --}}
        <div class="fn-section-label"><span>Identificação</span></div>

        <div class="fn-grid fn-grid-3">
            <div class="fn-field">
                <label>Nome Completo <span class="req">*</span></label>
                <input type="text" name="nome" placeholder="Ex: João Manuel da Silva"
                       value="{{ old('nome') }}"
                       class="{{ $errors->has('nome') ? 'is-invalid' : '' }}">
                @error('nome')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>BI / Passaporte <span class="req">*</span></label>
                <input type="text" name="bi" placeholder="Ex: 004567890LA041"
                       value="{{ old('bi') }}"
                       class="{{ $errors->has('bi') ? 'is-invalid' : '' }}">
                @error('bi')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>NIF</label>
                <input type="text" name="nif" placeholder="Ex: 5001234567"
                       value="{{ old('nif') }}"
                       class="{{ $errors->has('nif') ? 'is-invalid' : '' }}">
                @error('nif')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
        </div>

        <div class="fn-grid fn-grid-3">
            <div class="fn-field">
                <label>Data de Nascimento <span class="req">*</span></label>
                <input type="date" name="data_nascimento"
                       value="{{ old('data_nascimento') }}"
                       class="{{ $errors->has('data_nascimento') ? 'is-invalid' : '' }}">
                @error('data_nascimento')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Género <span class="req">*</span></label>
                <div class="fn-radio-group">
                    <div class="fn-radio-opt">
                        <input type="radio" name="genero" id="gen-m" value="masculino"
                               {{ old('genero') == 'masculino' ? 'checked' : '' }}>
                        <label for="gen-m"><span class="dot"></span> Masculino</label>
                    </div>
                    <div class="fn-radio-opt">
                        <input type="radio" name="genero" id="gen-f" value="feminino"
                               {{ old('genero') == 'feminino' ? 'checked' : '' }}>
                        <label for="gen-f"><span class="dot"></span> Feminino</label>
                    </div>
                </div>
                @error('genero')<span class="field-error" style="margin-top:4px;">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Nacionalidade</label>
                <input type="text" name="nacionalidade" placeholder="Ex: Angolana"
                       value="{{ old('nacionalidade', 'Angolana') }}"
                       class="{{ $errors->has('nacionalidade') ? 'is-invalid' : '' }}">
                @error('nacionalidade')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
        </div>

        {{-- CONTACTO --}}
        <div class="fn-section-label"><span>Contacto</span></div>

        <div class="fn-grid fn-grid-3">
            <div class="fn-field">
                <label>Email</label>
                <input type="email" name="email" placeholder="funcionario@exemplo.com"
                       value="{{ old('email') }}"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Telefone <span class="req">*</span></label>
                <input type="text" name="telefone" placeholder="Ex: +244 923 000 000"
                       value="{{ old('telefone') }}"
                       class="{{ $errors->has('telefone') ? 'is-invalid' : '' }}">
                @error('telefone')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Endereço</label>
                <input type="text" name="endereco" placeholder="Ex: Bairro Miramar, Luanda"
                       value="{{ old('endereco') }}"
                       class="{{ $errors->has('endereco') ? 'is-invalid' : '' }}">
                @error('endereco')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
        </div>

        {{-- CARGO E CONTRATO --}}
        <div class="fn-section-label"><span>Cargo & Contrato</span></div>

        <div class="fn-grid fn-grid-3">
            <div class="fn-field">
                <label>Cargo / Função <span class="req">*</span></label>
                <input type="text" name="cargo" placeholder="Ex: Contabilista"
                       value="{{ old('cargo') }}"
                       class="{{ $errors->has('cargo') ? 'is-invalid' : '' }}">
                @error('cargo')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Departamento</label>
                <input type="text" name="departamento" placeholder="Ex: Financeiro"
                       value="{{ old('departamento') }}"
                       class="{{ $errors->has('departamento') ? 'is-invalid' : '' }}">
                @error('departamento')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Data de Admissão <span class="req">*</span></label>
                <input type="date" name="data_admissao"
                       value="{{ old('data_admissao', date('Y-m-d')) }}"
                       class="{{ $errors->has('data_admissao') ? 'is-invalid' : '' }}">
                @error('data_admissao')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
        </div>

        <div class="fn-grid fn-grid-3">
            <div class="fn-field">
                <label>Tipo de Contrato <span class="req">*</span></label>
                <select name="tipo_contrato" class="{{ $errors->has('tipo_contrato') ? 'is-invalid' : '' }}">
                    <option value="">Selecionar…</option>
                    <option value="efetivo"      {{ old('tipo_contrato') == 'efetivo'      ? 'selected' : '' }}>Efetivo</option>
                    <option value="a_prazo"      {{ old('tipo_contrato') == 'a_prazo'      ? 'selected' : '' }}>A Prazo</option>
                    <option value="prestacao"    {{ old('tipo_contrato') == 'prestacao'    ? 'selected' : '' }}>Prestação de Serviços</option>
                    <option value="estagiario"   {{ old('tipo_contrato') == 'estagiario'   ? 'selected' : '' }}>Estagiário</option>
                </select>
                @error('tipo_contrato')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Salário Base (Kz) <span class="req">*</span></label>
                <input type="number" name="salario" placeholder="Ex: 150000"
                       min="0" step="0.01"
                       value="{{ old('salario') }}"
                       class="{{ $errors->has('salario') ? 'is-invalid' : '' }}">
                @error('salario')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>INSS do Funcionário</label>
                <input type="text" name="inss" placeholder="Ex: 100234567"
                       value="{{ old('inss') }}"
                       class="{{ $errors->has('inss') ? 'is-invalid' : '' }}">
                @error('inss')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
        </div>

        {{-- ACESSO AO SISTEMA --}}
        <div class="fn-section-label"><span>Acesso ao Sistema</span></div>

        <div class="fn-grid fn-grid-2">
            <div class="fn-field">
                <label>Password</label>
                <input type="password" name="password" placeholder="Deixe em branco para não criar acesso"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <span class="field-hint">Opcional — só preencha se o funcionário tiver login no sistema.</span>
                @error('password')<span class="field-error">✕ {{ $message }}</span>@enderror
            </div>
            <div class="fn-field">
                <label>Confirmar Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="Repita a password">
            </div>
        </div>

        {{-- BOTÕES --}}
        <div class="fn-actions">
            <button type="submit" class="fn-btn fn-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Guardar Funcionário
            </button>
            <a href="{{ route('funcionarios.index') }}" class="fn-btn fn-btn-secondary">Cancelar</a>
        </div>

    </div>
</div>

</form>

@endsection

@push('scripts')
<script>
/* Preview da foto */
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('foto-preview-img');
            img.src = e.target.result;
            img.style.display = 'block';
            document.getElementById('foto-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* Bar de empresa selecionada */
function updateEmpresaBar(radio, nome, nif) {
    const bar  = document.getElementById('empresa-selected-bar');
    document.getElementById('bar-empresa-nome').textContent = nome;
    document.getElementById('bar-empresa-nif').textContent  = '  NIF: ' + nif;
    bar.classList.add('visible');
}

/* Restaurar bar se houver old('empresa_id') após submit com erro */
document.addEventListener('DOMContentLoaded', function () {
    const checked = document.querySelector('input[name="empresa_id"]:checked');
    if (checked) {
        const label = checked.nextElementSibling;
        const nome  = label.querySelector('.fn-empresa-info strong').textContent.trim();
        const nif   = label.querySelector('.fn-empresa-info span').textContent.replace('NIF: ', '').trim();
        updateEmpresaBar(checked, nome, nif);
    }
});
</script>
@endpush 