@extends('layouts.app')

@section('title', 'Funcionários')

@section('main-class', 'users chart-page')

@section('content')

<style>
    /* ── Página ── */
    .fn-page-header {
        margin-bottom: 28px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .fn-page-header-text h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 4px;
    }
    .fn-page-header-text p {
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

    /* ── Botão ── */
    .fn-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 22px;
        border-radius: 10px;
        font-size: .875rem;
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
        padding: 8px 16px;
        font-size: .8rem;
    }
    .fn-btn-secondary:hover { background: #e8e9f0; color: #1a1a2e; }
    .fn-btn-danger {
        background: #fff0f0;
        color: #c0392b;
        padding: 8px 16px;
        font-size: .8rem;
    }
    .fn-btn-danger:hover { background: #ffe0e0; }

    /* ── Stats ── */
    .fn-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .fn-stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(80,80,120,.07);
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .fn-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
    .fn-stat-icon.blue  { background: #eef0ff; color: #4361ee; }
    .fn-stat-icon.green { background: #e8f5e9; color: #2e7d32; }
    .fn-stat-icon.amber { background: #fff8e1; color: #f59e0b; }
    .fn-stat-icon.rose  { background: #fff0f0; color: #e74c3c; }
    .fn-stat-info strong {
        display: block;
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a1a2e;
        line-height: 1.1;
    }
    .fn-stat-info span {
        font-size: .75rem;
        color: #8a8a9a;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    /* ── Card ── */
    .fn-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(80,80,120,.08);
        overflow: hidden;
        margin-bottom: 28px;
    }
    .fn-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f0f0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .fn-card-header-left {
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

    /* ── Filtros / pesquisa ── */
    .fn-filters {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .fn-search-wrap {
        position: relative;
    }
    .fn-search-wrap svg {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #b0b0c8;
        pointer-events: none;
    }
    .fn-search-wrap input {
        padding: 9px 14px 9px 34px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        font-size: .875rem;
        color: #1a1a2e;
        background: #fafbff;
        outline: none;
        width: 240px;
        transition: border-color .2s, box-shadow .2s;
        font-family: inherit;
    }
    .fn-search-wrap input::placeholder { color: #b0b0c8; }
    .fn-search-wrap input:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
        background: #fff;
    }
    .fn-select-filter {
        padding: 9px 32px 9px 12px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        font-size: .875rem;
        color: #4a4a6a;
        background: #fafbff;
        outline: none;
        cursor: pointer;
        font-family: inherit;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238a8a9a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        transition: border-color .2s;
    }
    .fn-select-filter:focus { border-color: #4361ee; }

    /* ── Tabela ── */
    .fn-table-wrap { overflow-x: auto; }
    table.fn-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .875rem;
    }
    .fn-table thead th {
        padding: 12px 16px;
        text-align: left;
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #8a8a9a;
        background: #f8f9ff;
        border-bottom: 1.5px solid #f0f0f5;
        white-space: nowrap;
    }
    .fn-table thead th:first-child { border-radius: 0; padding-left: 24px; }
    .fn-table thead th:last-child  { text-align: right; padding-right: 24px; }
    .fn-table tbody tr {
        border-bottom: 1px solid #f5f5fa;
        transition: background .15s;
    }
    .fn-table tbody tr:last-child { border-bottom: none; }
    .fn-table tbody tr:hover { background: #fafbff; }
    .fn-table tbody td {
        padding: 14px 16px;
        color: #2a2a4a;
        vertical-align: middle;
    }
    .fn-table tbody td:first-child { padding-left: 24px; }
    .fn-table tbody td:last-child  { padding-right: 24px; text-align: right; }

    /* ── Funcionário célula ── */
    .fn-worker-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .fn-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #eef0ff;
        border: 2px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        font-size: .75rem;
        font-weight: 800;
        color: #4361ee;
        text-transform: uppercase;
    }
    .fn-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .fn-worker-name {
        font-weight: 700;
        color: #1a1a2e;
        font-size: .875rem;
        line-height: 1.2;
    }
    .fn-worker-bi {
        font-size: .75rem;
        color: #8a8a9a;
    }

    /* ── Empresa pill ── */
    .fn-empresa-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0f2ff;
        border: 1px solid #d4d8ff;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: .75rem;
        font-weight: 700;
        color: #4361ee;
        white-space: nowrap;
    }
    .fn-empresa-pill-avatar {
        width: 18px;
        height: 18px;
        border-radius: 4px;
        background: #dde0ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .55rem;
        font-weight: 800;
        color: #4361ee;
        overflow: hidden;
        flex-shrink: 0;
    }
    .fn-empresa-pill-avatar img { width: 100%; height: 100%; object-fit: cover; }

    /* ── Badge de contrato ── */
    .fn-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .fn-badge-efetivo     { background: #e8f5e9; color: #2e7d32; }
    .fn-badge-a_prazo     { background: #fff8e1; color: #b45309; }
    .fn-badge-prestacao   { background: #ede7f6; color: #6d28d9; }
    .fn-badge-estagiario  { background: #e3f2fd; color: #1565c0; }

    /* ── Cargo texto ── */
    .fn-cargo {
        font-weight: 600;
        color: #2a2a4a;
    }
    .fn-dep {
        font-size: .75rem;
        color: #8a8a9a;
    }

    /* ── Salário ── */
    .fn-salario {
        font-weight: 700;
        color: #1a1a2e;
        white-space: nowrap;
    }

    /* ── Ações ── */
    .fn-row-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }
    .fn-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .15s;
        text-decoration: none;
        flex-shrink: 0;
    }
    .fn-action-btn.view   { background: #eef0ff; color: #4361ee; }
    .fn-action-btn.edit   { background: #fff8e1; color: #b45309; }
    .fn-action-btn.delete { background: #fff0f0; color: #c0392b; }
    .fn-action-btn:hover  { filter: brightness(.92); transform: scale(1.08); }

    /* ── Empty state ── */
    .fn-empty {
        padding: 64px 32px;
        text-align: center;
    }
    .fn-empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #f0f2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #9098c0;
    }
    .fn-empty h5 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 8px;
    }
    .fn-empty p {
        font-size: .875rem;
        color: #8a8a9a;
        margin: 0 0 24px;
    }

    /* ── Paginação ── */
    .fn-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px;
        border-top: 1px solid #f0f0f5;
        gap: 12px;
        flex-wrap: wrap;
    }
    .fn-pagination-info {
        font-size: .8rem;
        color: #8a8a9a;
    }
    .fn-pagination-links {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .fn-pagination-links a,
    .fn-pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        border-radius: 8px;
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none;
        color: #6a6a8a;
        padding: 0 8px;
        transition: all .15s;
    }
    .fn-pagination-links a:hover   { background: #f0f2ff; color: #4361ee; }
    .fn-pagination-links span.active { background: #4361ee; color: #fff; }
    .fn-pagination-links span.disabled { color: #c0c0d8; cursor: default; }

    /* ── Alerta flash ── */
    .fn-alert {
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: .875rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .fn-alert-success { background: #f0fff4; border: 1px solid #b7ebc8; color: #1e7e34; }
    .fn-alert-danger  { background: #fff0f0; border: 1px solid #ffd5d5; color: #c0392b; }

    /* ── Responsive ── */
    @media (max-width: 900px) {
        .fn-table thead th:nth-child(4),
        .fn-table tbody td:nth-child(4) { display: none; }
    }
    @media (max-width: 700px) {
        .fn-table thead th:nth-child(3),
        .fn-table tbody td:nth-child(3),
        .fn-table thead th:nth-child(5),
        .fn-table tbody td:nth-child(5) { display: none; }
        .fn-search-wrap input { width: 180px; }
    }
    @media (max-width: 480px) {
        .fn-stats-row { grid-template-columns: 1fr 1fr; }
        .fn-filters { gap: 8px; }
    }
</style>

{{-- Breadcrumb --}}
<div class="fn-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <span>›</span>
    Funcionários
</div>

{{-- Cabeçalho --}}
<div class="fn-page-header">
    <div class="fn-page-header-text">
        <h3>Funcionários</h3>
        <p>Gerencie todos os colaboradores das suas empresas</p>
    </div>
    <a href="{{ route('funcionarios.create') }}" class="fn-btn fn-btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Novo Funcionário
    </a>
</div>

{{-- Flash messages --}}
@if (session('success'))
    <div class="fn-alert fn-alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="fn-alert fn-alert-danger">
        <span>✕</span>
        {{ session('error') }}
    </div>
@endif

{{-- Stats --}}
<div class="fn-stats-row">
    <div class="fn-stat-card">
        <div class="fn-stat-icon blue">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="fn-stat-info">
            <strong>{{ $totalFuncionarios }}</strong>
            <span>Total</span>
        </div>
    </div>
    <div class="fn-stat-card">
        <div class="fn-stat-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div class="fn-stat-info">
            <strong>{{ $totalEfetivos }}</strong>
            <span>Efetivos</span>
        </div>
    </div>
    <div class="fn-stat-card">
        <div class="fn-stat-icon amber">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div class="fn-stat-info">
            <strong>{{ $totalAPrazo }}</strong>
            <span>A Prazo</span>
        </div>
    </div>
    <div class="fn-stat-card">
        <div class="fn-stat-icon rose">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2"/>
                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
            </svg>
        </div>
        <div class="fn-stat-info">
            <strong>{{ $totalEmpresas }}</strong>
            <span>Empresas</span>
        </div>
    </div>
</div>

{{-- Tabela --}}
<div class="fn-card">
    <div class="fn-card-header">
        <div class="fn-card-header-left">
            <div class="header-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <h4>Lista de Funcionários</h4>
        </div>
        <div class="fn-filters">
            {{-- Pesquisa --}}
            <form method="GET" action="{{ route('funcionarios.index') }}" style="display:contents">
                <div class="fn-search-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="q" placeholder="Pesquisar funcionário…"
                           value="{{ request('q') }}" onchange="this.form.submit()">
                </div>

                {{-- Filtro empresa --}}
                <select name="empresa_id" class="fn-select-filter" onchange="this.form.submit()">
                    <option value="">Todas as empresas</option>
                    @foreach ($empresas as $emp)
                        <option value="{{ $emp->id }}" {{ request('empresa_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->nome }}
                        </option>
                    @endforeach
                </select>

                {{-- Filtro contrato --}}
                <select name="tipo_contrato" class="fn-select-filter" onchange="this.form.submit()">
                    <option value="">Todos os contratos</option>
                    <option value="efetivo"    {{ request('tipo_contrato') == 'efetivo'    ? 'selected' : '' }}>Efetivo</option>
                    <option value="a_prazo"    {{ request('tipo_contrato') == 'a_prazo'    ? 'selected' : '' }}>A Prazo</option>
                    <option value="prestacao"  {{ request('tipo_contrato') == 'prestacao'  ? 'selected' : '' }}>Prestação</option>
                    <option value="estagiario" {{ request('tipo_contrato') == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                </select>
            </form>
        </div>
    </div>

    @if ($funcionarios->isEmpty())
        <div class="fn-empty">
            <div class="fn-empty-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <h5>Nenhum funcionário encontrado</h5>
            <p>
                @if (request('q') || request('empresa_id') || request('tipo_contrato'))
                    Tente ajustar os filtros de pesquisa.
                @else
                    Ainda não existe nenhum funcionário. Comece por criar o primeiro.
                @endif
            </p>
            @if (!request('q') && !request('empresa_id') && !request('tipo_contrato'))
                <a href="{{ route('funcionarios.create') }}" class="fn-btn fn-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Criar Primeiro Funcionário
                </a>
            @endif
        </div>
    @else
        <div class="fn-table-wrap">
            <table class="fn-table">
                <thead>
                    <tr>
                        <th>Funcionário</th>
                        <th>Empresa</th>
                        <th>Cargo</th>
                        <th>Contrato</th>
                        <th>Salário Base</th>
                        <th>Admissão</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($funcionarios as $fn)
                        <tr>
                            {{-- Funcionário --}}
                            <td>
                                <div class="fn-worker-cell">
                                    <div class="fn-avatar">
                                        @if ($fn->foto)
                                            <img src="{{ asset('storage/' . $fn->foto) }}" alt="{{ $fn->nome }}">
                                        @else
                                            {{ mb_substr($fn->nome, 0, 2) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fn-worker-name">{{ $fn->nome }}</div>
                                        <div class="fn-worker-bi">BI: {{ $fn->bi }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Empresa --}}
                            <td>
                                @if ($fn->empresa)
                                    <span class="fn-empresa-pill">
                                        <span class="fn-empresa-pill-avatar">
                                            @if ($fn->empresa->logo)
                                                <img src="{{ asset('storage/' . $fn->empresa->logo) }}" alt="">
                                            @else
                                                {{ mb_substr($fn->empresa->nome, 0, 2) }}
                                            @endif
                                        </span>
                                        {{ $fn->empresa->nome }}
                                    </span>
                                @else
                                    <span style="color:#c0c0d8;font-size:.8rem;">—</span>
                                @endif
                            </td>

                            {{-- Cargo --}}
                            <td>
                                <div class="fn-cargo">{{ $fn->cargo }}</div>
                                @if ($fn->departamento)
                                    <div class="fn-dep">{{ $fn->departamento }}</div>
                                @endif
                            </td>

                            {{-- Tipo contrato --}}
                            <td>
                                @php
                                    $badges = [
                                        'efetivo'   => 'efetivo',
                                        'a_prazo'   => 'a_prazo',
                                        'prestacao' => 'prestacao',
                                        'estagiario'=> 'estagiario',
                                    ];
                                    $labels = [
                                        'efetivo'   => 'Efetivo',
                                        'a_prazo'   => 'A Prazo',
                                        'prestacao' => 'Prestação',
                                        'estagiario'=> 'Estagiário',
                                    ];
                                @endphp
                                <span class="fn-badge fn-badge-{{ $fn->tipo_contrato }}">
                                    {{ $labels[$fn->tipo_contrato] ?? $fn->tipo_contrato }}
                                </span>
                            </td>

                            {{-- Salário --}}
                            <td>
                                <span class="fn-salario">
                                    {{ number_format($fn->salario, 2, ',', '.') }} Kz
                                </span>
                            </td>

                            {{-- Data admissão --}}
                            <td style="color:#6a6a8a;white-space:nowrap;font-size:.82rem;">
                                {{ \Carbon\Carbon::parse($fn->data_admissao)->format('d/m/Y') }}
                            </td>

                            {{-- Ações --}}
                            <td>
                                <div class="fn-row-actions">
                                    <a href="{{ route('funcionarios.show', $fn->id) }}"
                                       class="fn-action-btn view" title="Ver detalhes">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('funcionarios.edit', $fn->id) }}"
                                       class="fn-action-btn edit" title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('funcionarios.destroy', $fn->id) }}"
                                          method="POST" style="display:inline"
                                          onsubmit="return confirm('Eliminar {{ addslashes($fn->nome) }}? Esta ação não pode ser desfeita.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="fn-action-btn delete" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                <path d="M10 11v6"/><path d="M14 11v6"/>
                                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if ($funcionarios->hasPages())
            <div class="fn-pagination">
                <span class="fn-pagination-info">
                    A mostrar {{ $funcionarios->firstItem() }}–{{ $funcionarios->lastItem() }}
                    de {{ $funcionarios->total() }} funcionários
                </span>
                <div class="fn-pagination-links">
                    {{-- Anterior --}}
                    @if ($funcionarios->onFirstPage())
                        <span class="disabled">‹</span>
                    @else
                        <a href="{{ $funcionarios->previousPageUrl() }}">‹</a>
                    @endif

                    @foreach ($funcionarios->getUrlRange(1, $funcionarios->lastPage()) as $page => $url)
                        @if ($page == $funcionarios->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Próximo --}}
                    @if ($funcionarios->hasMorePages())
                        <a href="{{ $funcionarios->nextPageUrl() }}">›</a>
                    @else
                        <span class="disabled">›</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>

@endsection