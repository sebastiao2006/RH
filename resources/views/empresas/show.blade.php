@extends('layouts.app')

@section('title', $empresa->nome)

@section('content')

<style>
    /* ── Tokens (consistentes com index) ── */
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
        --purple: #3949ab;
        --purple-light: #e8eaf6;
        --radius-card: 16px;
        --radius-btn: 10px;
        --shadow-card: 0 2px 16px rgba(80,80,120,.08);
    }

    /* ── Breadcrumb ── */
    .show-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .8rem;
        color: var(--text-muted);
        margin-bottom: 20px;
    }
    .show-breadcrumb a {
        color: var(--blue);
        text-decoration: none;
        font-weight: 600;
    }
    .show-breadcrumb a:hover { text-decoration: underline; }
    .show-breadcrumb svg { color: var(--border-strong); }

    /* ── Hero header ── */
    .show-hero {
        background: var(--surface);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        padding: 28px 32px;
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .show-hero-logo {
        width: 80px;
        height: 80px;
        border-radius: 18px;
        background: var(--blue-light);
        border: 2px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .show-hero-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .show-hero-logo-initials {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--blue);
        text-transform: uppercase;
        letter-spacing: .02em;
    }
    .show-hero-info { flex: 1; min-width: 200px; }
    .show-hero-info h1 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0 0 4px;
        line-height: 1.2;
    }
    .show-hero-info .nif-label {
        font-size: .8rem;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .show-hero-badges { display: flex; gap: 8px; flex-wrap: wrap; }
    .show-regime-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .show-regime-badge.simplificado { background: var(--green-light); color: var(--green); }
    .show-regime-badge.geral { background: var(--purple-light); color: var(--purple); }
    .show-regime-badge .dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: currentColor;
    }
    .show-hero-actions {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
        flex-wrap: wrap;
    }

    /* ── Botões (espelho do index) ── */
    .s-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 20px;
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
    .s-btn-danger { background: var(--red); color: #fff; box-shadow: 0 4px 12px rgba(231,76,60,.3); }
    .s-btn-danger:hover { background: #c0392b; transform: translateY(-1px); }

    /* ── Grid de 2 colunas ── */
    .show-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) {
        .show-grid { grid-template-columns: 1fr; }
    }

    /* ── Card genérico ── */
    .s-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        overflow: hidden;
    }
    .s-card-header {
        padding: 16px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .s-card-header-icon {
        width: 34px;
        height: 34px;
        background: var(--blue-light);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue);
        flex-shrink: 0;
    }
    .s-card-header h3 {
        font-size: .95rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        flex: 1;
    }
    .s-card-header .s-count {
        background: var(--blue-light);
        color: var(--blue);
        font-size: .7rem;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
    }
    .s-card-body { padding: 24px; }

    /* ── Lista de detalhe ── */
    .s-detail-list { display: flex; flex-direction: column; gap: 0; }
    .s-detail-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }
    .s-detail-item:last-child { border-bottom: none; padding-bottom: 0; }
    .s-detail-item:first-child { padding-top: 0; }
    .s-detail-icon {
        width: 32px;
        height: 32px;
        background: var(--bg);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        flex-shrink: 0;
        margin-top: 1px;
    }
    .s-detail-label {
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--text-muted);
        margin-bottom: 2px;
    }
    .s-detail-value {
        font-size: .875rem;
        color: var(--text-dark);
        font-weight: 500;
        word-break: break-word;
    }
    .s-detail-value a {
        color: var(--blue);
        text-decoration: none;
    }
    .s-detail-value a:hover { text-decoration: underline; }

    /* ── Tabela de funcionários ── */
    .s-table-wrap { overflow-x: auto; }
    table.s-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .875rem;
    }
    .s-table thead tr {
        background: var(--bg);
        border-bottom: 1.5px solid var(--border);
    }
    .s-table thead th {
        padding: 11px 20px;
        text-align: left;
        font-size: .68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
        white-space: nowrap;
    }
    .s-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }
    .s-table tbody tr:last-child { border-bottom: none; }
    .s-table tbody tr:hover { background: #fafbff; }
    .s-table td {
        padding: 13px 20px;
        color: var(--text-dark);
        vertical-align: middle;
    }
    .s-func-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--blue-light);
        border: 1.5px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .7rem;
        font-weight: 700;
        color: var(--blue);
        flex-shrink: 0;
        text-transform: uppercase;
    }
    .s-func-cell { display: flex; align-items: center; gap: 10px; }
    .s-func-name { font-weight: 600; color: var(--text-dark); line-height: 1.3; }
    .s-func-email { font-size: .78rem; color: var(--text-muted); }
    .s-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
    }
    .s-status-badge.ativo { background: var(--green-light); color: var(--green); }
    .s-status-badge.inativo { background: #f5f5f5; color: #9e9e9e; }
    .s-status-badge .dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

    /* ── Estado vazio ── */
    .s-empty {
        padding: 40px 24px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    .s-empty-icon {
        width: 56px; height: 56px;
        background: var(--bg);
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        color: #c0c0d8;
        margin-bottom: 4px;
    }
    .s-empty h5 { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    .s-empty p { font-size: .8rem; color: var(--text-muted); margin: 0; }

    /* ── Stats strip ── */
    .show-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) { .show-stats { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .show-stats { grid-template-columns: 1fr 1fr; } }
    .show-stat-card {
        background: var(--surface);
        border-radius: 12px;
        box-shadow: var(--shadow-card);
        padding: 20px 20px 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .show-stat-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 10px;
        font-size: 1rem;
    }
    .show-stat-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }
    .show-stat-label {
        font-size: .75rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ── Full-width card ── */
    .show-full { margin-bottom: 24px; }

    /* ── Modal ── */
    .emp-modal-overlay {
        position: fixed; inset: 0;
        background: rgba(10,10,30,.45);
        display: none; align-items: center; justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(2px);
    }
    .emp-modal-overlay.active { display: flex; }
    .emp-modal {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(10,10,30,.2);
        padding: 32px;
        max-width: 400px; width: 90%;
        text-align: center;
    }
    .emp-modal-danger-icon {
        width: 56px; height: 56px;
        background: var(--red-light); border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        color: var(--red);
        margin: 0 auto 16px;
    }
    .emp-modal h5 { font-size: 1.05rem; font-weight: 700; color: var(--text-dark); margin: 0 0 8px; }
    .emp-modal p { font-size: .875rem; color: var(--text-mid); margin: 0 0 24px; }
    .emp-modal-actions { display: flex; gap: 10px; justify-content: center; }

    @media (max-width: 640px) {
        .show-hero { flex-direction: column; align-items: flex-start; }
        .show-hero-actions { width: 100%; }
        .s-btn { flex: 1; justify-content: center; }
    }
</style>

{{-- Breadcrumb --}}
<div class="show-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
    <span>{{ $empresa->nome }}</span>
</div>

{{-- Notificações --}}
@if (session('success'))
    <div style="background:#f0fff4;border:1px solid #b7ebc8;color:#1e7e34;border-radius:10px;padding:14px 18px;margin-bottom:20px;font-size:.875rem;display:flex;gap:10px;align-items:center;">
        <span>✓</span> <strong>{{ session('success') }}</strong>
    </div>
@endif

{{-- Hero --}}
<div class="show-hero">
    <div class="show-hero-logo">
        @if ($empresa->logo)
            <img src="{{ asset('storage/' . $empresa->logo) }}" alt="{{ $empresa->nome }}">
        @else
            <span class="show-hero-logo-initials">{{ mb_substr($empresa->nome, 0, 2) }}</span>
        @endif
    </div>

    <div class="show-hero-info">
        <h1>{{ $empresa->nome }}</h1>
        <div class="nif-label">NIF: {{ $empresa->nif }}</div>
        <div class="show-hero-badges">
            <span class="show-regime-badge {{ $empresa->regime }}">
                <span class="dot"></span>
                {{ ucfirst($empresa->regime) }}
            </span>
        </div>
    </div>

    <div class="show-hero-actions">
        <a href="{{ route('empresas.edit', $empresa) }}" class="s-btn s-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Editar
        </a>
        <button type="button" class="s-btn s-btn-ghost"
                onclick="document.getElementById('delete-modal').classList.add('active')">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6"/><path d="M14 11v6"/>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
            Eliminar
        </button>
        <a href="{{ route('empresas.index') }}" class="s-btn s-btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Voltar
        </a>
    </div>
</div>

{{-- Stats strip --}}
<div class="show-stats">
    <div class="show-stat-card">
        <div class="show-stat-icon" style="background:#eef0ff;color:#4361ee;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="show-stat-value">{{ $empresa->funcionarios->count() ?? 0 }}</div>
        <div class="show-stat-label">Funcionários</div>
    </div>

    <div class="show-stat-card">
        <div class="show-stat-icon" style="background:#e8f5e9;color:#2e7d32;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div class="show-stat-value">{{ $empresa->funcionarios->where('status','ativo')->count() ?? 0 }}</div>
        <div class="show-stat-label">Ativos</div>
    </div>

    <div class="show-stat-card">
        <div class="show-stat-icon" style="background:#fff3e0;color:#e65100;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2"/>
                <line x1="8" y1="21" x2="16" y2="21"/>
                <line x1="12" y1="17" x2="12" y2="21"/>
            </svg>
        </div>
        <div class="show-stat-value">{{ ucfirst($empresa->regime) }}</div>
        <div class="show-stat-label">Regime Fiscal</div>
    </div>

    <div class="show-stat-card">
        <div class="show-stat-icon" style="background:#f3e5f5;color:#7b1fa2;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div class="show-stat-value">{{ $empresa->created_at->format('Y') }}</div>
        <div class="show-stat-label">Ano de Registo</div>
    </div>
</div>

{{-- Grid: Informação Geral + Contactos ── --}}
<div class="show-grid">

    {{-- Informação Geral --}}
    <div class="s-card">
        <div class="s-card-header">
            <div class="s-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
            <h3>Informação Geral</h3>
        </div>
        <div class="s-card-body">
            <div class="s-detail-list">

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2"/>
                            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Nome da Empresa</div>
                        <div class="s-detail-value">{{ $empresa->nome }}</div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                            <line x1="12" y1="12" x2="12.01" y2="12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">NIF</div>
                        <div class="s-detail-value">{{ $empresa->nif }}</div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Representante</div>
                        <div class="s-detail-value">{{ $empresa->representante ?? '—' }}</div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Regime Fiscal</div>
                        <div class="s-detail-value">
                            <span class="show-regime-badge {{ $empresa->regime }}">
                                <span class="dot"></span>
                                {{ ucfirst($empresa->regime) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Data de Registo</div>
                        <div class="s-detail-value">{{ $empresa->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>

                @if($empresa->updated_at && $empresa->updated_at->ne($empresa->created_at))
                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Última Atualização</div>
                        <div class="s-detail-value">{{ $empresa->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Contactos --}}
    <div class="s-card">
        <div class="s-card-header">
            <div class="s-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.91 11.5 19.79 19.79 0 0 1 1.88 2.88 2 2 0 0 1 3.86 1h3a2 2 0 0 1 2 1.72 12.05 12.05 0 0 0 .65 2.59 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.05 12.05 0 0 0 2.59.65A2 2 0 0 1 21.5 16"/>
                </svg>
            </div>
            <h3>Contactos & Localização</h3>
        </div>
        <div class="s-card-body">
            <div class="s-detail-list">

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Email</div>
                        <div class="s-detail-value">
                            <a href="mailto:{{ $empresa->email }}">{{ $empresa->email ?? '—' }}</a>
                        </div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.91 11.5 19.79 19.79 0 0 1 1.88 2.88 2 2 0 0 1 3.86 1h3a2 2 0 0 1 2 1.72 12.05 12.05 0 0 0 .65 2.59 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45 12.05 12.05 0 0 0 2.59.65A2 2 0 0 1 21.5 16"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Telefone</div>
                        <div class="s-detail-value">
                            <a href="tel:{{ $empresa->telefone }}">{{ $empresa->telefone ?? '—' }}</a>
                        </div>
                    </div>
                </div>

                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Localização</div>
                        <div class="s-detail-value">{{ $empresa->localizacao ?? '—' }}</div>
                    </div>
                </div>

                @if($empresa->morada)
                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Morada</div>
                        <div class="s-detail-value">{{ $empresa->morada }}</div>
                    </div>
                </div>
                @endif

                @if($empresa->website)
                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="2" y1="12" x2="22" y2="12"/>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Website</div>
                        <div class="s-detail-value">
                            <a href="{{ $empresa->website }}" target="_blank" rel="noopener">{{ $empresa->website }}</a>
                        </div>
                    </div>
                </div>
                @endif

                @if($empresa->codigo_postal)
                <div class="s-detail-item">
                    <div class="s-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <div class="s-detail-label">Código Postal</div>
                        <div class="s-detail-value">{{ $empresa->codigo_postal }}</div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

</div>

{{-- Observações (se existir) --}}
@if($empresa->observacoes)
<div class="show-full">
    <div class="s-card">
        <div class="s-card-header">
            <div class="s-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
            <h3>Observações</h3>
        </div>
        <div class="s-card-body">
            <p style="font-size:.875rem;color:#4a4a6a;line-height:1.7;margin:0;">{{ $empresa->observacoes }}</p>
        </div>
    </div>
</div>
@endif

{{-- Tabela de Funcionários --}}
<div class="show-full">
    <div class="s-card">
        <div class="s-card-header">
            <div class="s-card-header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <h3>Funcionários</h3>
            @if(isset($empresa->funcionarios) && $empresa->funcionarios->count() > 0)
                <span class="s-count">{{ $empresa->funcionarios->count() }}</span>
            @endif
        </div>

        @if(isset($empresa->funcionarios) && $empresa->funcionarios->count() > 0)
            <div class="s-table-wrap">
                <table class="s-table">
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Cargo</th>
                            <th>Departamento</th>
                            <th>Telefone</th>
                            <th>Estado</th>
                            <th>Desde</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($empresa->funcionarios as $func)
                            <tr>
                                <td>
                                    <div class="s-func-cell">
                                        <div class="s-func-avatar">
                                            {{ mb_substr($func->nome, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="s-func-name">{{ $func->nome }}</div>
                                            <div class="s-func-email">{{ $func->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $func->cargo ?? '—' }}</td>
                                <td>{{ $func->departamento ?? '—' }}</td>
                                <td style="white-space:nowrap;">{{ $func->telefone ?? '—' }}</td>
                                <td>
                                    <span class="s-status-badge {{ $func->status ?? 'ativo' }}">
                                        <span class="dot"></span>
                                        {{ ucfirst($func->status ?? 'ativo') }}
                                    </span>
                                </td>
                                <td style="color:#8a8a9a;font-size:.8rem;">
                                    {{ isset($func->data_admissao) ? \Carbon\Carbon::parse($func->data_admissao)->format('d/m/Y') : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="s-empty">
                <div class="s-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <h5>Sem funcionários registados</h5>
                <p>Esta empresa ainda não tem funcionários associados.</p>
            </div>
        @endif
    </div>
</div>

{{-- Form & Modal de Eliminar --}}
<form id="delete-form" method="POST" action="{{ route('empresas.destroy', $empresa) }}" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<div class="emp-modal-overlay" id="delete-modal">
    <div class="emp-modal">
        <div class="emp-modal-danger-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6"/><path d="M14 11v6"/>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
        </div>
        <h5>Eliminar empresa?</h5>
        <p>A empresa <strong>"{{ $empresa->nome }}"</strong> será eliminada permanentemente. Esta ação não pode ser desfeita.</p>
        <div class="emp-modal-actions">
            <button type="button" class="s-btn s-btn-ghost"
                    onclick="document.getElementById('delete-modal').classList.remove('active')">
                Cancelar
            </button>
            <button type="button" class="s-btn s-btn-danger"
                    onclick="document.getElementById('delete-form').submit()">
                Eliminar
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Fechar modal ao clicar fora
    document.getElementById('delete-modal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('active');
    });
    // Fechar com Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') document.getElementById('delete-modal').classList.remove('active');
    });
</script>
@endpush