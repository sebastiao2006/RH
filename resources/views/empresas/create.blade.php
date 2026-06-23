@extends('layouts.app')

@section('title', 'Nova Empresa')

@section('content')

<style>
    /* ── Página ── */
    .emp-page-header {
        margin-bottom: 28px;
    }
    .emp-page-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 4px;
    }
    .emp-page-header p {
        font-size: .875rem;
        color: #8a8a9a;
        margin: 0;
    }

    /* ── Card ── */
    .emp-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(80,80,120,.08);
        overflow: hidden;
        margin-bottom: 32px;
    }
    .emp-card-header {
        padding: 20px 28px;
        border-bottom: 1px solid #f0f0f5;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .emp-card-header h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
    }
    .emp-card-header .header-icon {
        width: 36px;
        height: 36px;
        background: #eef0ff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4361ee;
        font-size: 1rem;
    }
    .emp-card-body {
        padding: 28px;
    }

    /* ── Alertas ── */
    .emp-alert {
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 24px;
        font-size: .875rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .emp-alert-danger {
        background: #fff0f0;
        border: 1px solid #ffd5d5;
        color: #c0392b;
    }
    .emp-alert-success {
        background: #f0fff4;
        border: 1px solid #b7ebc8;
        color: #1e7e34;
    }
    .emp-alert ul {
        margin: 6px 0 0 16px;
        padding: 0;
    }
    .emp-alert-icon {
        font-size: 1.1rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    /* ── Secção de upload ── */
    .emp-logo-section {
        display: flex;
        align-items: center;
        gap: 28px;
        background: #f8f9ff;
        border: 1.5px dashed #c5caff;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 28px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }
    .emp-logo-section:hover {
        border-color: #4361ee;
        background: #f0f2ff;
    }
    .emp-logo-preview {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        background: #fff;
        border: 1.5px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .emp-logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }
    .emp-logo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        color: #9098c0;
    }
    .emp-logo-placeholder svg {
        width: 32px;
        height: 32px;
    }
    .emp-logo-placeholder span {
        font-size: .75rem;
        text-align: center;
    }
    .emp-logo-info h6 {
        font-size: .95rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 6px;
    }
    .emp-logo-info p {
        font-size: .8rem;
        color: #8a8a9a;
        margin: 0 0 12px;
    }
    .emp-logo-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #4361ee;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }
    .emp-logo-btn:hover { background: #3451d1; }

    /* ── Separador de secção ── */
    .emp-section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
    }
    .emp-section-label span {
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #8a8a9a;
        white-space: nowrap;
    }
    .emp-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #f0f0f5;
    }

    /* ── Grid de campos ── */
    .emp-grid {
        display: grid;
        gap: 20px;
        margin-bottom: 20px;
    }
    .emp-grid-2 { grid-template-columns: 1fr 1fr; }
    .emp-grid-3 { grid-template-columns: 2fr 1fr 1fr; }
    .emp-grid-4 { grid-template-columns: 1fr 1fr 1fr 1fr; }

    /* ── Campo individual ── */
    .emp-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .emp-field label {
        font-size: .8rem;
        font-weight: 700;
        color: #4a4a6a;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .emp-field label .req {
        color: #e74c3c;
        margin-left: 2px;
    }
    .emp-field input,
    .emp-field select {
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
    .emp-field input::placeholder { color: #b0b0c8; }
    .emp-field input:focus,
    .emp-field select:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
    }
    .emp-field input.is-invalid,
    .emp-field select.is-invalid {
        border-color: #e74c3c;
        box-shadow: 0 0 0 3px rgba(231,76,60,.1);
    }
    .emp-field .field-error {
        font-size: .78rem;
        color: #e74c3c;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .emp-field .field-hint {
        font-size: .78rem;
        color: #8a8a9a;
    }

    /* ── Select customizado ── */
    .emp-field select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238a8a9a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 36px;
        cursor: pointer;
    }

    /* ── Badge de regime ── */
    .regime-badges {
        display: flex;
        gap: 10px;
        margin-top: 2px;
    }
    .regime-badge input[type="radio"] { display: none; }
    .regime-badge label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        cursor: pointer;
        font-size: .875rem;
        font-weight: 600;
        color: #6a6a8a;
        text-transform: none;
        letter-spacing: 0;
        transition: all .2s;
        background: #fff;
    }
    .regime-badge label .dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #ccc;
        display: inline-block;
        transition: all .2s;
        flex-shrink: 0;
    }
    .regime-badge input[type="radio"]:checked + label {
        border-color: #4361ee;
        background: #eef0ff;
        color: #4361ee;
    }
    .regime-badge input[type="radio"]:checked + label .dot {
        border-color: #4361ee;
        background: #4361ee;
        box-shadow: inset 0 0 0 2px #fff;
    }

    /* ── Botões ── */
    .emp-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid #f0f0f5;
        margin-top: 8px;
    }
    .emp-btn {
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
    .emp-btn-primary {
        background: #4361ee;
        color: #fff;
        box-shadow: 0 4px 12px rgba(67,97,238,.3);
    }
    .emp-btn-primary:hover {
        background: #3451d1;
        box-shadow: 0 6px 18px rgba(67,97,238,.4);
        transform: translateY(-1px);
    }
    .emp-btn-secondary {
        background: #f4f5f9;
        color: #6a6a8a;
    }
    .emp-btn-secondary:hover {
        background: #e8e9f0;
        color: #1a1a2e;
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .emp-grid-2,
        .emp-grid-3,
        .emp-grid-4 { grid-template-columns: 1fr; }
        .emp-logo-section { flex-direction: column; text-align: center; }
        .regime-badges { flex-direction: column; }
    }
</style>

{{-- Cabeçalho da página --}}
<div class="emp-page-header">
    <h3>Nova Empresa</h3>
    <p>Preencha os dados para cadastrar uma nova empresa no sistema</p>
</div>

<div class="emp-card">
    <div class="emp-card-header">
        <div class="header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
            </svg>
        </div>
        <h4>Dados da Empresa</h4>
    </div>

    <div class="emp-card-body">

        {{-- Alertas --}}
        @if ($errors->any())
            <div class="emp-alert emp-alert-danger">
                <span class="emp-alert-icon">✕</span>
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

        @if (session('success'))
            <div class="emp-alert emp-alert-success">
                <span class="emp-alert-icon">✓</span>
                <div><strong>{{ session('success') }}</strong></div>
            </div>
        @endif

        <form action="{{ route('empresas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- LOGOTIPO --}}
            <div class="emp-logo-section" onclick="document.getElementById('logo-input').click()">
                <div class="emp-logo-preview" id="logo-preview-box">
                    <img id="logo-preview-img" src="" alt="Logo">
                    <div class="emp-logo-placeholder" id="logo-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                        <span>Logotipo</span>
                    </div>
                </div>
                <div class="emp-logo-info">
                    <h6>Logotipo da Empresa</h6>
                    <p>Formatos aceites: JPG, PNG, WEBP · Máximo 2MB</p>
                    <button type="button" class="emp-logo-btn" onclick="event.stopPropagation(); document.getElementById('logo-input').click()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                        Escolher imagem
                    </button>
                    <input type="file" id="logo-input" name="logo" accept="image/*"
                           style="display:none" onchange="previewLogo(this)">
                    @error('logo')
                        <p style="color:#e74c3c;font-size:.78rem;margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- IDENTIFICAÇÃO --}}
            <div class="emp-section-label"><span>Identificação</span></div>

            <div class="emp-grid emp-grid-3">
                <div class="emp-field">
                    <label>Nome da Empresa <span class="req">*</span></label>
                    <input type="text" name="nome"
                           placeholder="Ex: Empresa XYZ Lda."
                           value="{{ old('nome') }}"
                           class="{{ $errors->has('nome') ? 'is-invalid' : '' }}">
                    @error('nome')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
                <div class="emp-field">
                    <label>NIF <span class="req">*</span></label>
                    <input type="text" name="nif"
                           placeholder="Ex: 5000123456"
                           value="{{ old('nif') }}"
                           class="{{ $errors->has('nif') ? 'is-invalid' : '' }}">
                    @error('nif')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
                <div class="emp-field">
                    <label>INSS</label>
                    <input type="text" name="inss"
                           placeholder="Ex: 100234567"
                           value="{{ old('inss') }}"
                           class="{{ $errors->has('inss') ? 'is-invalid' : '' }}">
                    @error('inss')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- CONTACTO --}}
            <div class="emp-section-label"><span>Contacto</span></div>

            <div class="emp-grid emp-grid-2">
                <div class="emp-field">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" name="email"
                           placeholder="empresa@exemplo.com"
                           value="{{ old('email') }}"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                    @error('email')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
                <div class="emp-field">
                    <label>Telefone <span class="req">*</span></label>
                    <input type="text" name="telefone"
                           placeholder="Ex: +244 923 000 000"
                           value="{{ old('telefone') }}"
                           class="{{ $errors->has('telefone') ? 'is-invalid' : '' }}">
                    @error('telefone')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="emp-grid emp-grid-2">
                <div class="emp-field">
                    <label>Localização <span class="req">*</span></label>
                    <input type="text" name="localizacao"
                           placeholder="Ex: Luanda, Angola"
                           value="{{ old('localizacao') }}"
                           class="{{ $errors->has('localizacao') ? 'is-invalid' : '' }}">
                    @error('localizacao')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
                <div class="emp-field">
                    <label>Representante Legal <span class="req">*</span></label>
                    <input type="text" name="representante"
                           placeholder="Ex: João Manuel da Silva"
                           value="{{ old('representante') }}"
                           class="{{ $errors->has('representante') ? 'is-invalid' : '' }}">
                    @error('representante')
                        <span class="field-error">✕ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- REGIME FISCAL --}}
            <div class="emp-section-label"><span>Regime Fiscal</span></div>

            <div class="emp-field" style="margin-bottom: 8px;">
                <div class="regime-badges">
                    <div class="regime-badge">
                        <input type="radio" name="regime" id="regime-simplificado"
                               value="simplificado" {{ old('regime') == 'simplificado' ? 'checked' : '' }}>
                        <label for="regime-simplificado">
                            <span class="dot"></span>
                            Simplificado
                        </label>
                    </div>
                    <div class="regime-badge">
                        <input type="radio" name="regime" id="regime-geral"
                               value="geral" {{ old('regime') == 'geral' ? 'checked' : '' }}>
                        <label for="regime-geral">
                            <span class="dot"></span>
                            Geral
                        </label>
                    </div>
                </div>
                @error('regime')
                    <span class="field-error" style="margin-top:6px;">✕ {{ $message }}</span>
                @enderror
            </div>

            {{-- BOTÕES --}}
            <div class="emp-actions">
                <button type="submit" class="emp-btn emp-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    Cadastrar Empresa
                </button>
                <a href="{{ route('empresas.index') }}" class="emp-btn emp-btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('logo-preview-img');
            const placeholder = document.getElementById('logo-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush