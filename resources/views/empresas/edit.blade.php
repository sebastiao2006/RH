@extends('layouts.app')

@section('title', 'Editar ' . $empresa->nome)

@section('content')

<style>
    /* ── Tokens (consistentes com show/index) ── */
    :root {
        --blue: #4361ee;
        --blue-light: #eef0ff;
        --blue-dark: #3451d1;
        --text-dark: #1a1a2e;
        --text-mid: #6a6a8a;
        --text-muted: #8a8a9a;
        --border: #f0f0f5;
        --border-strong: #e8e8f0;
        --surface: #ffffff;
        --bg: #f8f9ff;
        --red: #e74c3c;
        --red-light: #fff0f0;
        --green: #2e7d32;
        --green-light: #e8f5e9;
        --radius-card: 16px;
        --radius-btn: 10px;
        --shadow-card: 0 2px 16px rgba(80,80,120,.08);
    }

    /* ── Breadcrumb ── */
    .edit-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .8rem;
        color: var(--text-muted);
        margin-bottom: 20px;
    }
    .edit-breadcrumb a { color: var(--blue); text-decoration: none; font-weight: 600; }
    .edit-breadcrumb a:hover { text-decoration: underline; }
    .edit-breadcrumb svg { color: var(--border-strong); }

    /* ── Page header ── */
    .edit-header {
        background: var(--surface);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        padding: 24px 32px;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .edit-header-icon {
        width: 48px; height: 48px;
        background: var(--blue-light);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: var(--blue);
        flex-shrink: 0;
    }
    .edit-header-text h1 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0 0 2px;
    }
    .edit-header-text p {
        font-size: .8rem;
        color: var(--text-muted);
        margin: 0;
    }

    /* ── Notificação de erro ── */
    .edit-alert-error {
        background: var(--red-light);
        border: 1px solid #fbb;
        color: #c0392b;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: .875rem;
    }
    .edit-alert-error ul { margin: 6px 0 0 18px; padding: 0; }
    .edit-alert-error li { margin-bottom: 2px; }

    /* ── Card ── */
    .e-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .e-card-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .e-card-header-icon {
        width: 34px; height: 34px;
        background: var(--blue-light);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        color: var(--blue);
        flex-shrink: 0;
    }
    .e-card-header h3 {
        font-size: .95rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }
    .e-card-body { padding: 28px 32px; }

    /* ── Grid de campos ── */
    .e-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px 24px;
    }
    .e-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px 24px;
    }
    .e-col-full { grid-column: 1 / -1; }

    @media (max-width: 820px) {
        .e-grid-2,
        .e-grid-3 { grid-template-columns: 1fr; }
        .e-col-full { grid-column: 1; }
    }

    /* ── Campo ── */
    .e-field { display: flex; flex-direction: column; gap: 6px; }
    .e-label {
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--text-mid);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .e-label .req { color: var(--red); font-size: .8rem; line-height: 1; }
    .e-input,
    .e-select,
    .e-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--border-strong);
        border-radius: 10px;
        font-size: .875rem;
        color: var(--text-dark);
        background: var(--surface);
        font-family: inherit;
        transition: border-color .2s, box-shadow .2s;
        box-sizing: border-box;
        outline: none;
    }
    .e-input:focus,
    .e-select:focus,
    .e-textarea:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
    }
    .e-input.is-invalid,
    .e-select.is-invalid,
    .e-textarea.is-invalid {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(231,76,60,.1);
    }
    .e-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a8a9a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
    .e-textarea { resize: vertical; min-height: 100px; line-height: 1.6; }
    .e-error-msg {
        font-size: .75rem;
        color: var(--red);
        font-weight: 500;
    }
    .e-hint {
        font-size: .73rem;
        color: var(--text-muted);
    }

    /* ── Upload de logo ── */
    .e-logo-row {
        display: flex;
        align-items: flex-start;
        gap: 24px;
        flex-wrap: wrap;
    }
    .e-logo-preview {
        width: 80px; height: 80px;
        border-radius: 18px;
        background: var(--blue-light);
        border: 2px solid #e0e3ff;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
    }
    .e-logo-preview img {
        width: 100%; height: 100%;
        object-fit: cover;
    }
    .e-logo-initials {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--blue);
        text-transform: uppercase;
    }
    .e-logo-controls { flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 10px; }
    .e-file-input-wrap { position: relative; }
    .e-file-input-wrap input[type="file"] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .e-file-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        background: var(--bg);
        border: 1.5px dashed var(--border-strong);
        border-radius: 10px;
        font-size: .8rem;
        font-weight: 600;
        color: var(--text-mid);
        cursor: pointer;
        transition: background .2s, border-color .2s;
        white-space: nowrap;
    }
    .e-file-btn:hover { background: var(--blue-light); border-color: var(--blue); color: var(--blue); }
    .e-file-name { font-size: .75rem; color: var(--text-muted); }
    .e-remove-logo {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .75rem;
        font-weight: 600;
        color: var(--red);
        background: var(--red-light);
        border: none;
        border-radius: 8px;
        padding: 5px 12px;
        cursor: pointer;
        font-family: inherit;
        transition: background .2s;
    }
    .e-remove-logo:hover { background: #fddede; }

    /* ── Actions bar ── */
    .e-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        padding: 20px 32px;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
    }
    .s-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: var(--radius-btn);
        font-size: .875rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
        font-family: inherit;
        white-space: nowrap;
    }
    .s-btn-primary { background: var(--blue); color: #fff; box-shadow: 0 4px 12px rgba(67,97,238,.3); }
    .s-btn-primary:hover { background: var(--blue-dark); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(67,97,238,.4); }
    .s-btn-ghost { background: transparent; color: var(--text-mid); border: 1.5px solid var(--border-strong); }
    .s-btn-ghost:hover { background: var(--bg); color: var(--text-dark); }

    @media (max-width: 640px) {
        .e-card-body { padding: 20px; }
        .e-actions { justify-content: stretch; }
        .s-btn { flex: 1; justify-content: center; }
        .edit-header { padding: 20px; }
    }
</style>

{{-- Breadcrumb --}}
<div class="edit-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
    <a href="{{ route('empresas.show', $empresa) }}">{{ $empresa->nome }}</a>
    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
    <span>Editar</span>
</div>

{{-- Erros de validação --}}
@if ($errors->any())
    <div class="edit-alert-error">
        <strong>Corrija os seguintes erros:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Page header --}}
<div class="edit-header">
    <div class="edit-header-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
        </svg>
    </div>
    <div class="edit-header-text">
        <h1>Editar Empresa</h1>
        <p>A atualizar os dados de <strong>{{ $empresa->nome }}</strong></p>
    </div>
</div>

<form method="POST" action="{{ route('empresas.update', $empresa) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- ── Secção 1: Identificação ── --}}
    <div class="e-card">
        <div class="e-card-header">
            <div class="e-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
            <h3>Identificação</h3>
        </div>
        <div class="e-card-body">
            <div class="e-grid-2">

                {{-- Nome --}}
                <div class="e-field e-col-full">
                    <label class="e-label" for="nome">
                        Nome da Empresa <span class="req">*</span>
                    </label>
                    <input type="text" id="nome" name="nome"
                           class="e-input @error('nome') is-invalid @enderror"
                           value="{{ old('nome', $empresa->nome) }}"
                           placeholder="Nome da empresa" required>
                    @error('nome')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- NIF --}}
                <div class="e-field">
                    <label class="e-label" for="nif">
                        NIF <span class="req">*</span>
                    </label>
                    <input type="text" id="nif" name="nif"
                           class="e-input @error('nif') is-invalid @enderror"
                           value="{{ old('nif', $empresa->nif) }}"
                           placeholder="Ex: 123456789" required>
                    @error('nif')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- INSS --}}
                <div class="e-field">
                    <label class="e-label" for="inss">INSS</label>
                    <input type="text" id="inss" name="inss"
                           class="e-input @error('inss') is-invalid @enderror"
                           value="{{ old('inss', $empresa->inss) }}"
                           placeholder="Número de INSS (opcional)">
                    @error('inss')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Representante --}}
                <div class="e-field">
                    <label class="e-label" for="representante">
                        Representante <span class="req">*</span>
                    </label>
                    <input type="text" id="representante" name="representante"
                           class="e-input @error('representante') is-invalid @enderror"
                           value="{{ old('representante', $empresa->representante) }}"
                           placeholder="Nome do representante legal" required>
                    @error('representante')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Regime Fiscal --}}
                <div class="e-field">
                    <label class="e-label" for="regime">
                        Regime Fiscal <span class="req">*</span>
                    </label>
                    <select id="regime" name="regime"
                            class="e-select @error('regime') is-invalid @enderror" required>
                        <option value="">Selecionar regime…</option>
                        <option value="simplificado" {{ old('regime', $empresa->regime) === 'simplificado' ? 'selected' : '' }}>Simplificado</option>
                        <option value="geral"        {{ old('regime', $empresa->regime) === 'geral'        ? 'selected' : '' }}>Geral</option>
                    </select>
                    @error('regime')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- ── Secção 2: Contactos ── --}}
    <div class="e-card">
        <div class="e-card-header">
            <div class="e-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.91 11.5 19.79 19.79 0 0 1 1.88 2.88 2 2 0 0 1 3.86 1h3a2 2 0 0 1 2 1.72 12.05 12.05 0 0 0 .65 2.59 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.05 12.05 0 0 0 2.59.65A2 2 0 0 1 21.5 16"/>
                </svg>
            </div>
            <h3>Contactos</h3>
        </div>
        <div class="e-card-body">
            <div class="e-grid-2">

                {{-- Email --}}
                <div class="e-field">
                    <label class="e-label" for="email">
                        Email <span class="req">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           class="e-input @error('email') is-invalid @enderror"
                           value="{{ old('email', $empresa->email) }}"
                           placeholder="empresa@exemplo.com" required>
                    @error('email')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Telefone --}}
                <div class="e-field">
                    <label class="e-label" for="telefone">
                        Telefone <span class="req">*</span>
                    </label>
                    <input type="text" id="telefone" name="telefone"
                           class="e-input @error('telefone') is-invalid @enderror"
                           value="{{ old('telefone', $empresa->telefone) }}"
                           placeholder="Ex: +244 900 000 000" required>
                    @error('telefone')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Website --}}
                <div class="e-field">
                    <label class="e-label" for="website">Website</label>
                    <input type="url" id="website" name="website"
                           class="e-input @error('website') is-invalid @enderror"
                           value="{{ old('website', $empresa->website) }}"
                           placeholder="https://empresa.com">
                    @error('website')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- ── Secção 3: Localização ── --}}
    <div class="e-card">
        <div class="e-card-header">
            <div class="e-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h3>Localização</h3>
        </div>
        <div class="e-card-body">
            <div class="e-grid-3">

                {{-- Localização --}}
                <div class="e-field e-col-full">
                    <label class="e-label" for="localizacao">
                        Localização <span class="req">*</span>
                    </label>
                    <input type="text" id="localizacao" name="localizacao"
                           class="e-input @error('localizacao') is-invalid @enderror"
                           value="{{ old('localizacao', $empresa->localizacao) }}"
                           placeholder="Cidade / Município" required>
                    @error('localizacao')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Morada --}}
                <div class="e-field" style="grid-column: 1 / span 2;">
                    <label class="e-label" for="morada">Morada</label>
                    <input type="text" id="morada" name="morada"
                           class="e-input @error('morada') is-invalid @enderror"
                           value="{{ old('morada', $empresa->morada) }}"
                           placeholder="Rua, número, andar…">
                    @error('morada')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

                {{-- Código Postal --}}
                <div class="e-field">
                    <label class="e-label" for="codigo_postal">Código Postal</label>
                    <input type="text" id="codigo_postal" name="codigo_postal"
                           class="e-input @error('codigo_postal') is-invalid @enderror"
                           value="{{ old('codigo_postal', $empresa->codigo_postal) }}"
                           placeholder="Ex: 1000-001">
                    @error('codigo_postal')<span class="e-error-msg">{{ $message }}</span>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- ── Secção 4: Logótipo ── --}}
    <div class="e-card">
        <div class="e-card-header">
            <div class="e-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21 15 16 10 5 21"/>
                </svg>
            </div>
            <h3>Logótipo</h3>
        </div>
        <div class="e-card-body">
            <div class="e-logo-row">

                {{-- Preview --}}
                <div class="e-logo-preview" id="logo-preview-wrap">
                    @if ($empresa->logo)
                        <img id="logo-preview-img"
                             src="{{ asset('storage/' . $empresa->logo) }}"
                             alt="{{ $empresa->nome }}">
                    @else
                        <span class="e-logo-initials" id="logo-preview-initials">
                            {{ mb_substr($empresa->nome, 0, 2) }}
                        </span>
                    @endif
                </div>

                {{-- Controlos --}}
                <div class="e-logo-controls">
                    <div class="e-file-input-wrap">
                        <div class="e-file-btn" id="file-btn-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="16 16 12 12 8 16"/>
                                <line x1="12" y1="12" x2="12" y2="21"/>
                                <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
                            </svg>
                            Carregar nova imagem
                        </div>
                        <input type="file" id="logo" name="logo"
                               accept="image/jpg,image/jpeg,image/png,image/webp"
                               onchange="handleLogoChange(this)">
                    </div>
                    <span class="e-file-name" id="file-name-display">
                        JPG, PNG ou WebP · máx. 2 MB
                    </span>
                    @error('logo')<span class="e-error-msg">{{ $message }}</span>@enderror

                    @if ($empresa->logo)
                        <div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.8rem;color:var(--text-mid);cursor:pointer;">
                                <input type="checkbox" name="remover_logo" value="1"
                                       id="remover_logo"
                                       style="accent-color:var(--red);width:15px;height:15px;"
                                       onchange="toggleRemoveLogo(this)">
                                Remover logótipo atual
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Secção 5: Observações ── --}}
    <div class="e-card">
        <div class="e-card-header">
            <div class="e-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <h3>Observações</h3>
        </div>
        <div class="e-card-body">
            <div class="e-field">
                <label class="e-label" for="observacoes">Notas internas</label>
                <textarea id="observacoes" name="observacoes"
                          class="e-textarea @error('observacoes') is-invalid @enderror"
                          placeholder="Informações adicionais sobre a empresa…">{{ old('observacoes', $empresa->observacoes) }}</textarea>
                @error('observacoes')<span class="e-error-msg">{{ $message }}</span>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="e-actions">
            <a href="{{ route('empresas.show', $empresa) }}" class="s-btn s-btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Cancelar
            </a>
            <button type="submit" class="s-btn s-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Guardar alterações
            </button>
        </div>
    </div>

</form>

@endsection

@push('scripts')
<script>
    function handleLogoChange(input) {
        const file = input.files[0];
        if (!file) return;

        // Atualizar nome do ficheiro
        document.getElementById('file-name-display').textContent = file.name;

        // Preview em tempo real
        const reader = new FileReader();
        reader.onload = function(e) {
            const wrap = document.getElementById('logo-preview-wrap');
            // Remover iniciais se existirem
            const initials = document.getElementById('logo-preview-initials');
            if (initials) initials.style.display = 'none';

            let img = document.getElementById('logo-preview-img');
            if (!img) {
                img = document.createElement('img');
                img.id = 'logo-preview-img';
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
                wrap.appendChild(img);
            }
            img.src = e.target.result;
            img.style.display = 'block';

            // Desmarcar "remover logo" se existia
            const rem = document.getElementById('remover_logo');
            if (rem) rem.checked = false;
        };
        reader.readAsDataURL(file);
    }

    function toggleRemoveLogo(checkbox) {
        const img = document.getElementById('logo-preview-img');
        const initials = document.getElementById('logo-preview-initials');
        if (checkbox.checked) {
            if (img) img.style.opacity = '0.3';
            if (initials) initials.style.opacity = '0.3';
        } else {
            if (img) img.style.opacity = '1';
            if (initials) initials.style.opacity = '1';
        }
    }
</script>
@endpush