@extends('layouts.app')

@section('title', 'Novo Agendamento')

@section('content')
    <style>
        :root {
            --af-navy: #1a3c5e;
            --af-navy-lt: #2a5080;
            --af-accent: #3B82F6;
            --af-green: #10B981;
            --af-red: #EF4444;
            --af-bg: #F0F4F9;
            --af-surface: #FFFFFF;
            --af-border: #E2E8F0;
            --af-text: #1E293B;
            --af-muted: #64748B;
            --af-subtle: #94A3B8;
            --af-radius: 10px;
            --af-radius-sm: 6px;
            --af-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        }

        .af-page {
            background: var(--af-bg);
            min-height: 100vh;
            padding: 2rem 1.5rem 3rem;
            max-width: 680px;
            margin: 0 auto;
            font-family: 'Inter', system-ui, sans-serif;
        }

        /* Cabeçalho */
        .af-header {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .af-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: var(--af-radius-sm);
            border: 1px solid var(--af-border);
            background: var(--af-surface);
            color: var(--af-muted);
            text-decoration: none;
            margin-top: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
            transition: border-color .15s, color .15s, background .15s;
        }

        .af-back:hover {
            border-color: var(--af-accent);
            color: var(--af-accent);
            background: #EFF6FF;
            text-decoration: none;
        }

        .af-back svg {
            width: 18px !important;
            height: 18px !important;
            max-width: 18px !important;
            max-height: 18px !important;
            display: block;
        }

        .af-eyebrow {
            display: flex;
            align-items: center;
            gap: .4rem;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--af-accent);
            margin-bottom: .3rem;
        }

        .af-eyebrow svg {
            width: 13px !important;
            height: 13px !important;
            max-width: 13px !important;
            max-height: 13px !important;
            display: inline-block;
        }

        .af-title {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--af-text);
            letter-spacing: -.02em;
            margin: 0 0 .2rem;
        }

        .af-subtitle {
            font-size: .82rem;
            color: var(--af-muted);
            margin: 0;
        }

        /* Alerta erros */
        .af-alert {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            padding: .9rem 1.1rem;
            border-radius: var(--af-radius-sm);
            font-size: .83rem;
            margin-bottom: 1.25rem;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        .af-alert svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .af-alert__list {
            margin: 0;
            padding-left: 1rem;
        }

        .af-alert__list li {
            margin-bottom: .15rem;
        }

        /* Card */
        .af-card {
            background: var(--af-surface);
            border-radius: var(--af-radius);
            border: 1px solid var(--af-border);
            box-shadow: var(--af-shadow);
            overflow: hidden;
        }

        /* Secções */
        .af-section {
            padding: 1.5rem 1.75rem;
            border-bottom: 1px solid var(--af-border);
        }

        .af-section:last-of-type {
            border-bottom: none;
        }

        .af-section-label {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--af-subtle);
            margin-bottom: 1.1rem;
        }

        .af-section-label svg {
            width: 13px !important;
            height: 13px !important;
            max-width: 13px !important;
            max-height: 13px !important;
            display: inline-block;
        }

        /* Campos */
        .af-field {
            margin-bottom: 1.1rem;
        }

        .af-field:last-child {
            margin-bottom: 0;
        }

        .af-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--af-text);
            margin-bottom: .4rem;
        }

        .af-label .req {
            color: var(--af-red);
            margin-left: 2px;
        }

        .af-input,
        .af-select {
            width: 100%;
            padding: .6rem .85rem;
            font-size: .875rem;
            color: var(--af-text);
            background: var(--af-surface);
            border: 1px solid var(--af-border);
            border-radius: var(--af-radius-sm);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            appearance: none;
            -webkit-appearance: none;
            box-sizing: border-box;
            font-family: inherit;
        }

        .af-input::placeholder {
            color: var(--af-subtle);
        }

        .af-input:focus,
        .af-select:focus {
            border-color: var(--af-accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
        }

        .af-input.is-invalid,
        .af-select.is-invalid {
            border-color: var(--af-red);
        }

        .af-select-wrap {
            position: relative;
        }

        .af-select-wrap::after {
            content: '';
            position: absolute;
            right: .85rem;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid var(--af-muted);
            pointer-events: none;
        }

        .af-select-wrap .af-select {
            padding-right: 2.5rem;
            cursor: pointer;
        }

        .af-hint {
            font-size: .76rem;
            color: var(--af-muted);
            margin-top: .35rem;
            display: flex;
            align-items: flex-start;
            gap: .3rem;
        }

        .af-hint svg {
            width: 12px !important;
            height: 12px !important;
            max-width: 12px !important;
            max-height: 12px !important;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .af-invalid {
            font-size: .76rem;
            color: var(--af-red);
            margin-top: .3rem;
        }

        /* Radio cards */
        .af-radio-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }

        .af-radio-card {
            position: relative;
        }

        .af-radio-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .af-radio-card__label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .5rem;
            padding: 1rem .75rem;
            border: 2px solid var(--af-border);
            border-radius: var(--af-radius);
            cursor: pointer;
            text-align: center;
            background: #FAFBFD;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }

        .af-radio-card__label:hover {
            border-color: var(--af-accent);
            background: #EFF6FF;
        }

        .af-radio-card input:checked+.af-radio-card__label {
            border-color: var(--af-navy);
            background: #EFF6FF;
            box-shadow: 0 0 0 3px rgba(26, 60, 94, .1);
        }

        .af-radio-card__icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .af-radio-card__icon--folha {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .af-radio-card__icon--recibo {
            background: #D1FAE5;
            color: #065F46;
        }

        .af-radio-card__icon svg {
            width: 20px !important;
            height: 20px !important;
            max-width: 20px !important;
            max-height: 20px !important;
            display: block;
        }

        .af-radio-card__title {
            font-size: .82rem;
            font-weight: 600;
            color: var(--af-text);
        }

        .af-radio-card__desc {
            font-size: .72rem;
            color: var(--af-muted);
        }

        /* Format pills */
        .af-format-group {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }

        .af-format-pill {
            position: relative;
        }

        .af-format-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .af-format-pill__label {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .9rem;
            border: 1.5px solid var(--af-border);
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
            color: var(--af-muted);
            cursor: pointer;
            background: #FAFBFD;
            transition: all .15s;
        }

        .af-format-pill__label:hover {
            border-color: var(--af-accent);
            color: var(--af-accent);
        }

        .af-format-pill input:checked+.af-format-pill__label {
            background: var(--af-navy);
            border-color: var(--af-navy);
            color: #fff;
        }

        .af-format-pill__label svg {
            width: 13px !important;
            height: 13px !important;
            max-width: 13px !important;
            max-height: 13px !important;
            display: inline-block;
        }

        /* Dia */
        .af-dia-wrap {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .af-dia-input {
            width: 100px;
        }

        .af-dia-preview {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            color: var(--af-muted);
        }

        .af-dia-preview__num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--af-navy);
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Toggle */
        .af-toggle-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .9rem 1rem;
            background: #FAFBFD;
            border: 1px solid var(--af-border);
            border-radius: var(--af-radius-sm);
        }

        .af-toggle-title {
            font-size: .875rem;
            font-weight: 600;
            color: var(--af-text);
            display: block;
        }

        .af-toggle-desc {
            font-size: .75rem;
            color: var(--af-muted);
        }

        .af-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .af-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .af-switch__track {
            position: absolute;
            inset: 0;
            background: #CBD5E1;
            border-radius: 999px;
            cursor: pointer;
            transition: background .2s;
        }

        .af-switch__track::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff;
            top: 3px;
            left: 3px;
            transition: transform .2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
        }

        .af-switch input:checked+.af-switch__track {
            background: var(--af-green);
        }

        .af-switch input:checked+.af-switch__track::after {
            transform: translateX(20px);
        }

        /* Rodapé */
        .af-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .6rem;
            padding: 1.1rem 1.75rem;
            background: #FAFBFD;
            border-top: 1px solid var(--af-border);
        }

        .af-btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .6rem 1.2rem;
            border-radius: var(--af-radius-sm);
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .15s;
            font-family: inherit;
        }

        .af-btn svg {
            width: 15px !important;
            height: 15px !important;
            max-width: 15px !important;
            max-height: 15px !important;
            display: inline-block;
        }

        .af-btn--primary {
            background: var(--af-navy);
            color: #fff;
            box-shadow: 0 2px 6px rgba(26, 60, 94, .25);
        }

        .af-btn--primary:hover {
            background: var(--af-navy-lt);
            transform: translateY(-1px);
            color: #fff;
            text-decoration: none;
        }

        .af-btn--ghost {
            background: transparent;
            color: var(--af-muted);
            border: 1px solid var(--af-border);
        }

        .af-btn--ghost:hover {
            background: #F1F5F9;
            color: var(--af-text);
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .af-page {
                padding: 1rem 1rem 2rem;
            }

            .af-radio-group {
                grid-template-columns: 1fr;
            }

            .af-title {
                font-size: 1.2rem;
            }

            .af-footer {
                flex-direction: column-reverse;
            }

            .af-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="af-page">

        <div class="af-header">
            <a href="{{ route('agendamentos.index') }}" class="af-back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </a>
            <div>
                <div class="af-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <line x1="12" y1="14" x2="12" y2="18" />
                        <line x1="10" y1="16" x2="14" y2="16" />
                    </svg>
                    Automações
                </div>
                <h1 class="af-title">Novo Agendamento</h1>
                <p class="af-subtitle">Configure o envio automático mensal</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="af-alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <ul class="af-alert__list">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="af-card">
            <form action="{{ route('agendamentos.store') }}" method="POST" novalidate>
                @csrf

                {{-- 1. Empresa --}}
                <div class="af-section">
                    <div class="af-section-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        Empresa
                    </div>
                    <div class="af-field">
                        <label class="af-label" for="empresa_id">Empresa <span class="req">*</span></label>
                        <div class="af-select-wrap">
                            <select id="empresa_id" name="empresa_id"
                                class="af-select @error('empresa_id') is-invalid @enderror" required>
                                <option value="">Seleccione uma empresa…</option>
                                @foreach ($empresas as $emp)
                                    <option value="{{ $emp->id }}"
                                        {{ old('empresa_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('empresa_id')
                            <div class="af-invalid">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="af-field">
    <label class="af-label" for="hora_envio">Hora de envio <span class="req">*</span></label>
    <input type="time" id="hora_envio" name="hora_envio"
           class="af-input @error('hora_envio') is-invalid @enderror"
           value="{{ old('hora_envio', '08:00') }}" required
           style="max-width: 160px;">
    <div class="af-hint">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Hora exacta em que o email será enviado.
    </div>
    @error('hora_envio')<div class="af-invalid">{{ $message }}</div>@enderror
</div>
                </div>

                {{-- 2. Tipo --}}
                <div class="af-section">
                    <div class="af-section-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                        O que enviar
                    </div>
                    <div class="af-field">
                        <label class="af-label">Tipo de documento <span class="req">*</span></label>
                        <div class="af-radio-group">
                            <div class="af-radio-card">
                                <input type="radio" id="tipoFolha" name="tipo" value="folha"
                                    {{ old('tipo', 'folha') === 'folha' ? 'checked' : '' }}>
                                <label class="af-radio-card__label" for="tipoFolha">
                                    <span class="af-radio-card__icon af-radio-card__icon--folha">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" y1="13" x2="8" y2="13" />
                                            <line x1="16" y1="17" x2="8" y2="17" />
                                        </svg>
                                    </span>
                                    <span class="af-radio-card__title">Folha de Salário</span>
                                    <span class="af-radio-card__desc">PDF, Excel ou Word</span>
                                </label>
                            </div>
                            <div class="af-radio-card">
                                <input type="radio" id="tipoRecibo" name="tipo" value="recibo"
                                    {{ old('tipo') === 'recibo' ? 'checked' : '' }}>
                                <label class="af-radio-card__label" for="tipoRecibo">
                                    <span class="af-radio-card__icon af-radio-card__icon--recibo">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 11 12 14 22 4" />
                                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                        </svg>
                                    </span>
                                    <span class="af-radio-card__title">Recibos</span>
                                    <span class="af-radio-card__desc">Um por funcionário</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="af-field" id="bloco-formato">
                        <label class="af-label">Formato do ficheiro</label>
                        <div class="af-format-group">
                            <div class="af-format-pill">
                                <input type="radio" id="fmtPdf" name="formato" value="pdf"
                                    {{ old('formato', 'pdf') === 'pdf' ? 'checked' : '' }}>
                                <label class="af-format-pill__label" for="fmtPdf">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                    PDF
                                </label>
                            </div>
                            <div class="af-format-pill">
                                <input type="radio" id="fmtExcel" name="formato" value="excel"
                                    {{ old('formato') === 'excel' ? 'checked' : '' }}>
                                <label class="af-format-pill__label" for="fmtExcel">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <line x1="3" y1="9" x2="21" y2="9" />
                                        <line x1="3" y1="15" x2="21" y2="15" />
                                        <line x1="9" y1="3" x2="9" y2="21" />
                                    </svg>
                                    Excel
                                </label>
                            </div>
                            <div class="af-format-pill">
                                <input type="radio" id="fmtWord" name="formato" value="word"
                                    {{ old('formato') === 'word' ? 'checked' : '' }}>
                                <label class="af-format-pill__label" for="fmtWord">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="8" y1="13" x2="16" y2="13" />
                                        <line x1="8" y1="17" x2="16" y2="17" />
                                    </svg>
                                    Word
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Quando --}}
                <div class="af-section">
                    <div class="af-section-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        Quando enviar
                    </div>
                    <div class="af-field">
                        <label class="af-label" for="dia_envio">Dia do mês <span class="req">*</span></label>
                        <div class="af-dia-wrap">
                            <input type="number" id="dia_envio" name="dia_envio" min="1" max="31"
                                class="af-input af-dia-input @error('dia_envio') is-invalid @enderror"
                                value="{{ old('dia_envio', 1) }}" required>
                            <div class="af-dia-preview">
                                <span class="af-dia-preview__num" id="dia-num">{{ old('dia_envio', 1) }}</span>
                                de cada mês
                            </div>
                        </div>
                        <div class="af-hint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Valores entre 1 e 31. O valor <strong>31</strong> significa sempre o <strong>último dia do
                                mês</strong>.
                        </div>
                        @error('dia_envio')
                            <div class="af-invalid">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- 4. Email --}}
                <div class="af-section">
                    <div class="af-section-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        Destinatários
                    </div>
                    <div class="af-field">
                        <label class="af-label" for="email_destino">Email(s) <span class="req">*</span></label>
                        <input type="text" id="email_destino" name="email_destino"
                            class="af-input @error('email_destino') is-invalid @enderror"
                            value="{{ old('email_destino') }}" placeholder="gestao@empresa.com, rh@empresa.com">
                        <div class="af-hint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Separe vários emails por vírgula. Para recibos, o email do funcionário tem prioridade.
                        </div>
                        @error('email_destino')
                            <div class="af-invalid">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- 5. Estado --}}
                <div class="af-section">
                    <div class="af-toggle-wrap">
                        <div>
                            <span class="af-toggle-title">Agendamento activo</span>
                            <span class="af-toggle-desc">Quando desactivado, o envio automático é suspenso</span>
                        </div>
                        <label class="af-switch">
                            <input type="checkbox" name="ativo" id="ativo" value="1" checked>
                            <span class="af-switch__track"></span>
                        </label>
                    </div>
                </div>

                <div class="af-footer">
                    <a href="{{ route('agendamentos.index') }}" class="af-btn af-btn--ghost">Cancelar</a>
                    <button type="submit" class="af-btn af-btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        Guardar Agendamento
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const radios = document.querySelectorAll('input[name="tipo"]');
            const bloco = document.getElementById('bloco-formato');
            const diaInput = document.getElementById('dia_envio');
            const diaNum = document.getElementById('dia-num');

            function toggleFormato() {
                const tipo = document.querySelector('input[name="tipo"]:checked')?.value;
                bloco.style.display = tipo === 'folha' ? '' : 'none';
            }
            radios.forEach(r => r.addEventListener('change', toggleFormato));
            toggleFormato();

            if (diaInput && diaNum) {
                diaInput.addEventListener('input', function() {
                    const v = parseInt(this.value);
                    diaNum.textContent = (!isNaN(v) && v >= 1 && v <= 28) ? v : '?';
                });
            }
        })();
    </script>
@endsection
