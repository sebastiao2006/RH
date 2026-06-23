@extends('layouts.app')

@section('title', 'Empresas')

@section('content')

<style>
    /* ── Página ── */
    .emp-page-header {
        margin-bottom: 28px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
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
        padding: 18px 28px;
        border-bottom: 1px solid #f0f0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .emp-card-header-left {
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
        flex-shrink: 0;
    }

    /* ── Barra de pesquisa ── */
    .emp-search-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .emp-search-wrap {
        position: relative;
    }
    .emp-search-wrap svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #b0b0c8;
        pointer-events: none;
    }
    .emp-search-wrap input {
        padding: 9px 14px 9px 36px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        font-size: .875rem;
        color: #1a1a2e;
        background: #fff;
        outline: none;
        width: 240px;
        transition: border-color .2s, box-shadow .2s;
        font-family: inherit;
    }
    .emp-search-wrap input::placeholder { color: #b0b0c8; }
    .emp-search-wrap input:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67,97,238,.12);
    }
    .emp-filter-select {
        padding: 9px 34px 9px 12px;
        border: 1.5px solid #e8e8f0;
        border-radius: 10px;
        font-size: .875rem;
        color: #6a6a8a;
        background: #fff;
        outline: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238a8a9a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        cursor: pointer;
        font-family: inherit;
        transition: border-color .2s;
    }
    .emp-filter-select:focus {
        border-color: #4361ee;
    }

    /* ── Botão ── */
    .emp-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 20px;
        border-radius: 10px;
        font-size: .875rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
        font-family: inherit;
        white-space: nowrap;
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
    .emp-btn-ghost {
        background: transparent;
        color: #6a6a8a;
        border: 1.5px solid #e8e8f0;
    }
    .emp-btn-ghost:hover {
        background: #f4f5f9;
        color: #1a1a2e;
        border-color: #d0d0e0;
    }
    .emp-btn-danger-ghost {
        background: transparent;
        color: #c0392b;
        border: none;
        padding: 6px 10px;
    }
    .emp-btn-danger-ghost:hover {
        background: #fff0f0;
        border-radius: 8px;
    }
    .emp-btn-icon {
        background: transparent;
        color: #6a6a8a;
        border: none;
        padding: 6px 10px;
    }
    .emp-btn-icon:hover {
        background: #f4f5f9;
        color: #1a1a2e;
        border-radius: 8px;
    }

    /* ── Alertas ── */
    .emp-alert {
        border-radius: 10px;
        padding: 14px 18px;
        margin: 20px 28px;
        font-size: .875rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .emp-alert-success {
        background: #f0fff4;
        border: 1px solid #b7ebc8;
        color: #1e7e34;
    }
    .emp-alert-danger {
        background: #fff0f0;
        border: 1px solid #ffd5d5;
        color: #c0392b;
    }

    /* ── Tabela ── */
    .emp-table-wrap {
        overflow-x: auto;
    }
    table.emp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .875rem;
    }
    .emp-table thead tr {
        background: #f8f9ff;
        border-bottom: 1.5px solid #f0f0f5;
    }
    .emp-table thead th {
        padding: 12px 20px;
        text-align: left;
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #8a8a9a;
        white-space: nowrap;
    }
    .emp-table thead th:last-child {
        text-align: right;
    }
    .emp-table tbody tr {
        border-bottom: 1px solid #f4f5f9;
        transition: background .15s;
    }
    .emp-table tbody tr:last-child {
        border-bottom: none;
    }
    .emp-table tbody tr:hover {
        background: #fafbff;
    }
    .emp-table td {
        padding: 14px 20px;
        color: #1a1a2e;
        vertical-align: middle;
    }
    .emp-table td:last-child {
        text-align: right;
    }

    /* ── Célula de empresa (logo + nome) ── */
    .emp-cell-company {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .emp-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eef0ff;
        border: 1.5px solid #e0e3ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .emp-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .emp-avatar-initials {
        font-size: .8rem;
        font-weight: 700;
        color: #4361ee;
        text-transform: uppercase;
        letter-spacing: .02em;
    }
    .emp-cell-company-name {
        font-weight: 600;
        color: #1a1a2e;
        line-height: 1.3;
    }
    .emp-cell-company-nif {
        font-size: .78rem;
        color: #8a8a9a;
    }

    /* ── Badge de regime ── */
    .emp-regime-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .emp-regime-badge.simplificado {
        background: #e8f5e9;
        color: #2e7d32;
    }
    .emp-regime-badge.geral {
        background: #e8eaf6;
        color: #3949ab;
    }
    .emp-regime-badge .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* ── Acções da linha ── */
    .emp-row-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 2px;
    }

    /* ── Paginação ── */
    .emp-pagination-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 28px;
        border-top: 1px solid #f0f0f5;
        gap: 12px;
        flex-wrap: wrap;
    }
    .emp-pagination-info {
        font-size: .8rem;
        color: #8a8a9a;
    }
    .emp-pagination-links {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .emp-pagination-links a,
    .emp-pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        border-radius: 8px;
        font-size: .8rem;
        font-weight: 600;
        text-decoration: none;
        color: #6a6a8a;
        border: 1.5px solid transparent;
        transition: all .15s;
    }
    .emp-pagination-links a:hover {
        background: #f4f5f9;
        color: #1a1a2e;
    }
    .emp-pagination-links span.active {
        background: #4361ee;
        color: #fff;
        border-color: #4361ee;
    }
    .emp-pagination-links span.disabled {
        color: #c0c0d8;
        cursor: not-allowed;
    }

    /* ── Estado vazio ── */
    .emp-empty {
        padding: 64px 28px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        text-align: center;
    }
    .emp-empty-icon {
        width: 72px;
        height: 72px;
        background: #f4f5f9;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b0b0c8;
        margin-bottom: 4px;
    }
    .emp-empty h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
    }
    .emp-empty p {
        font-size: .875rem;
        color: #8a8a9a;
        margin: 0 0 8px;
    }

    /* ── Contagem total ── */
    .emp-count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef0ff;
        color: #4361ee;
        font-size: .72rem;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
        margin-left: 6px;
    }

    /* ── Modal de confirmação ── */
    .emp-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(10,10,30,.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(2px);
    }
    .emp-modal-overlay.active {
        display: flex;
    }
    .emp-modal {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(10,10,30,.2);
        padding: 32px;
        max-width: 400px;
        width: 90%;
        text-align: center;
    }
    .emp-modal-danger-icon {
        width: 56px;
        height: 56px;
        background: #fff0f0;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e74c3c;
        margin: 0 auto 16px;
    }
    .emp-modal h5 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 8px;
    }
    .emp-modal p {
        font-size: .875rem;
        color: #6a6a8a;
        margin: 0 0 24px;
    }
    .emp-modal-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    .emp-btn-danger {
        background: #e74c3c;
        color: #fff;
        box-shadow: 0 4px 12px rgba(231,76,60,.3);
    }
    .emp-btn-danger:hover {
        background: #c0392b;
        box-shadow: 0 6px 18px rgba(231,76,60,.4);
        transform: translateY(-1px);
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .emp-card-header { flex-direction: column; align-items: flex-start; }
        .emp-search-bar { width: 100%; }
        .emp-search-wrap input { width: 100%; }
        .emp-pagination-wrap { justify-content: center; }
        .emp-page-header { flex-direction: column; }
        .emp-table td, .emp-table th { padding: 12px 14px; }
    }
</style>

{{-- Cabeçalho --}}
<div class="emp-page-header">
    <div>
        <h3>Empresas</h3>
        <p>Gerencie todas as empresas cadastradas no sistema</p>
    </div>
    <a href="{{ route('empresas.create') }}" class="emp-btn emp-btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nova Empresa
    </a>
</div>

{{-- Notificações --}}
@if (session('success'))
    <div class="emp-alert emp-alert-success" style="margin: 0 0 20px; border-radius: 10px;">
        <span>✓</span>
        <strong>{{ session('success') }}</strong>
    </div>
@endif
@if (session('error'))
    <div class="emp-alert emp-alert-danger" style="margin: 0 0 20px; border-radius: 10px;">
        <span>✕</span>
        <strong>{{ session('error') }}</strong>
    </div>
@endif

<div class="emp-card">

    {{-- Header do card com pesquisa --}}
    <div class="emp-card-header">
        <div class="emp-card-header-left">
            <div class="header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
            <h4>
                Lista de Empresas
                <span class="emp-count-badge">{{ $empresas->total() }}</span>
            </h4>
        </div>

        <div class="emp-search-bar">
            <form action="{{ route('empresas.index') }}" method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
                <div class="emp-search-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="search" placeholder="Pesquisar empresa…"
                           value="{{ request('search') }}">
                </div>
                <select name="regime" class="emp-filter-select" onchange="this.form.submit()">
                    <option value="">Todos os regimes</option>
                    <option value="simplificado" {{ request('regime') === 'simplificado' ? 'selected' : '' }}>Simplificado</option>
                    <option value="geral" {{ request('regime') === 'geral' ? 'selected' : '' }}>Geral</option>
                </select>
                <button type="submit" class="emp-btn emp-btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    Filtrar
                </button>
                @if(request('search') || request('regime'))
                    <a href="{{ route('empresas.index') }}" class="emp-btn emp-btn-ghost">
                        Limpar
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Tabela --}}
    @if ($empresas->isEmpty())
        <div class="emp-empty">
            <div class="emp-empty-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                </svg>
            </div>
            <h5>
                @if(request('search') || request('regime'))
                    Nenhum resultado encontrado
                @else
                    Nenhuma empresa cadastrada
                @endif
            </h5>
            <p>
                @if(request('search') || request('regime'))
                    Tente ajustar os filtros de pesquisa.
                @else
                    Comece por adicionar a primeira empresa ao sistema.
                @endif
            </p>
            @if(!request('search') && !request('regime'))
                <a href="{{ route('empresas.create') }}" class="emp-btn emp-btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Adicionar Empresa
                </a>
            @endif
        </div>
    @else
        <div class="emp-table-wrap">
            <table class="emp-table">
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Localização</th>
                        <th>Regime</th>
                        <th>Representante</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($empresas as $empresa)
                        <tr>
                            {{-- Nome + NIF + avatar --}}
                            <td>
                                <div class="emp-cell-company">
                                    <div class="emp-avatar">
                                        @if ($empresa->logo)
                                            <img src="{{ asset('storage/' . $empresa->logo) }}"
                                                 alt="{{ $empresa->nome }}">
                                        @else
                                            <span class="emp-avatar-initials">
                                                {{ mb_substr($empresa->nome, 0, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="emp-cell-company-name">{{ $empresa->nome }}</div>
                                        <div class="emp-cell-company-nif">NIF: {{ $empresa->nif }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $empresa->email }}</td>
                            <td style="white-space:nowrap;">{{ $empresa->telefone }}</td>
                            <td>{{ $empresa->localizacao }}</td>
                            <td>
                                <span class="emp-regime-badge {{ $empresa->regime }}">
                                    <span class="dot"></span>
                                    {{ ucfirst($empresa->regime) }}
                                </span>
                            </td>
                            <td>{{ $empresa->representante }}</td>
                            <td>
                                <div class="emp-row-actions">
                                    {{-- Ver --}}
                                    <a href="{{ route('empresas.show', $empresa) }}"
                                       class="emp-btn emp-btn-icon"
                                       title="Ver detalhes">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>
                                    {{-- Editar --}}
                                    <a href="{{ route('empresas.edit', $empresa) }}"
                                       class="emp-btn emp-btn-icon"
                                       title="Editar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>
                                    {{-- Eliminar --}}
                                    <button type="button"
                                            class="emp-btn emp-btn-danger-ghost"
                                            title="Eliminar"
                                            onclick="confirmDelete({{ $empresa->id }}, '{{ addslashes($empresa->nome) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6"/><path d="M14 11v6"/>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if ($empresas->hasPages())
            <div class="emp-pagination-wrap">
                <span class="emp-pagination-info">
                    Mostrando {{ $empresas->firstItem() }}–{{ $empresas->lastItem() }}
                    de {{ $empresas->total() }} empresas
                </span>
                <div class="emp-pagination-links">
                    {{-- Anterior --}}
                    @if ($empresas->onFirstPage())
                        <span class="disabled">‹</span>
                    @else
                        <a href="{{ $empresas->previousPageUrl() . '&' . http_build_query(request()->except('page')) }}">‹</a>
                    @endif

                    {{-- Números --}}
                    @foreach ($empresas->getUrlRange(1, $empresas->lastPage()) as $page => $url)
                        @if ($page == $empresas->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url . '&' . http_build_query(request()->except('page')) }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Próxima --}}
                    @if ($empresas->hasMorePages())
                        <a href="{{ $empresas->nextPageUrl() . '&' . http_build_query(request()->except('page')) }}">›</a>
                    @else
                        <span class="disabled">›</span>
                    @endif
                </div>
            </div>
        @endif
    @endif

</div>

{{-- Form oculto para eliminar --}}
<form id="delete-form" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal de confirmação --}}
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
        <p id="delete-modal-text">Esta ação não pode ser desfeita.</p>
        <div class="emp-modal-actions">
            <button type="button" class="emp-btn emp-btn-ghost" onclick="closeModal()">Cancelar</button>
            <button type="button" class="emp-btn emp-btn-danger" onclick="submitDelete()">Eliminar</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let deleteTarget = null;

    function confirmDelete(id, nome) {
        deleteTarget = id;
        document.getElementById('delete-modal-text').textContent =
            'A empresa "' + nome + '" será eliminada permanentemente.';
        document.getElementById('delete-modal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('delete-modal').classList.remove('active');
        deleteTarget = null;
    }

    function submitDelete() {
        if (!deleteTarget) return;
        const form = document.getElementById('delete-form');
        form.action = '/empresas/' + deleteTarget;
        form.submit();
    }

    // Fechar ao clicar fora
    document.getElementById('delete-modal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Fechar com Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
</script>
@endpush