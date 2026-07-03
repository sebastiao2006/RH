@extends('layouts.app')

@section('title', 'Faturas')

@section('content')
<style>
    :root {
        --primary: #0153b4;
        --primary-light: #e8eef5;
        --border: #dde3ea;
        --bg: #f0f3f7;
        --text: #1e293b;
        --muted: #6b7a8d;
    }

    body { background: var(--bg); }

    /* ── Page header ── */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .page-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }
    .page-sub {
        font-size: .8rem;
        color: var(--muted);
        margin: .15rem 0 0;
    }

    /* ── Stats cards ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .875rem;
        margin-bottom: 1.25rem;
    }
    .stat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: .875rem;
    }
    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .stat-label { font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
    .stat-value { font-size: 1.15rem; font-weight: 700; color: var(--text); line-height: 1.2; }

    /* ── Main card ── */
    .main-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
    }
    .main-card-header {
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .main-card-header-left {
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem; color: var(--text);
    }

    /* ── Filter bar ── */
    .filter-bar {
        display: flex; gap: .6rem; align-items: center; flex-wrap: wrap;
    }
    .filter-select {
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: .38rem .65rem;
        font-size: .8rem;
        color: var(--text);
        background: #f8fafc;
        outline: none;
        cursor: pointer;
        transition: border-color .15s;
    }
    .filter-select:focus { border-color: var(--primary); }
    .filter-input[type="month"] {
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: .38rem .65rem;
        font-size: .8rem;
        color: var(--text);
        background: #f8fafc;
        outline: none;
        transition: border-color .15s;
    }
    .filter-input[type="month"]:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(1,83,180,.08); }

    /* ── Table ── */
    .data-table { width: 100%; border-collapse: collapse; font-size: .845rem; }
    .data-table thead th {
        background: var(--primary);
        color: #fff;
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: .75rem 1rem;
        white-space: nowrap;
        border: none;
    }
    .data-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background .12s;
    }
    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: #f8fafc; }
    .data-table td {
        padding: .75rem 1rem;
        color: var(--text);
        vertical-align: middle;
    }

    .td-id { color: var(--muted); font-size: .78rem; font-weight: 600; }

    .empresa-badge {
        display: inline-flex; align-items: center; gap: .35rem;
        font-size: .78rem; font-weight: 600;
        background: var(--primary-light);
        color: var(--primary);
        padding: .2rem .6rem;
        border-radius: 5px;
    }

    .mes-pill {
        display: inline-block;
        padding: .18rem .6rem;
        background: #f1f5f9;
        border-radius: 5px;
        font-size: .78rem;
        font-weight: 600;
        color: var(--text);
    }

    .value-net { font-weight: 700; color: #0f766e; font-size: .9rem; }
    .date-text { font-size: .78rem; color: var(--muted); }

    .badge {
        display: inline-block; font-size: .7rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .05em; padding: .3rem .65rem; border-radius: 999px;
    }
    .badge-emitida  { background: var(--primary-light); color: var(--primary); }
    .badge-rascunho { background: #f1f5f9; color: var(--muted); }
    .badge-paga     { background: #f0fdf4; color: #16a34a; }
    .badge-anulada  { background: #fef2f2; color: #dc3545; }

    /* ── Action buttons ── */
    .actions { display: flex; align-items: center; gap: 4px; justify-content: flex-end; }
    .btn-act {
        width: 28px; height: 28px;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 14px; cursor: pointer;
        color: var(--muted);
        text-decoration: none;
        transition: all .15s;
        position: relative;
    }
    .btn-act:hover      { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }
    .btn-act.view:hover { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }
    .btn-act.edit:hover { background: #f0fdf4; border-color: #16a34a; color: #16a34a; }

    .tooltip {
        position: absolute;
        bottom: calc(100% + 6px); left: 50%;
        transform: translateX(-50%);
        background: #1e293b; color: #fff;
        font-size: 10px; padding: 3px 7px;
        border-radius: 4px; white-space: nowrap;
        pointer-events: none;
        opacity: 0; transition: opacity .15s; z-index: 10;
    }
    .btn-act:hover .tooltip { opacity: 1; }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 3.5rem 1rem;
        color: var(--muted);
    }
    .empty-state i { font-size: 2.5rem; display: block; margin-bottom: .75rem; opacity: .4; }
    .empty-state p { margin: 0 0 1rem; font-size: .875rem; }

    /* ── New button ── */
    .btn-new {
        display: inline-flex; align-items: center; gap: .4rem;
        background: var(--primary); color: #fff;
        border: none; border-radius: 7px;
        padding: .5rem 1rem;
        font-size: .845rem; font-weight: 600;
        text-decoration: none;
        transition: opacity .15s;
        white-space: nowrap;
    }
    .btn-new:hover { opacity: .88; color: #fff; }

    /* ── Alert ── */
    .alert-success-custom {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-left: 4px solid #22c55e;
        border-radius: 8px;
        padding: .65rem 1rem;
        font-size: .845rem;
        color: #166534;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1rem;
    }

    /* ── Pagination override ── */
    .pagination { gap: .25rem; }
    .page-link  { border-radius: 6px !important; border: 1px solid var(--border); font-size: .8rem; color: var(--text); }
    .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

    @media (max-width: 1024px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .stats-row { grid-template-columns: 1fr 1fr; }
        .filter-bar { flex-wrap: wrap; }
    }
</style>

<div class="container-fluid py-4" style="max-width:1400px">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-file-earmark-text me-2" style="color:var(--primary)"></i>Faturas</h1>
            <p class="page-sub">Listagem de todas as faturas emitidas</p>
        </div>
        <a href="{{ route('faturas.create') }}" class="btn-new">
            <i class="bi bi-plus-lg"></i> Emitir Fatura
        </a>
    </div>

    {{-- Alert --}}
    @if (session('sucesso'))
    <div class="alert-success-custom">
        <span><i class="bi bi-check-circle me-2"></i>{{ session('sucesso') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#166534;font-size:1rem;line-height:1">×</button>
    </div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8eef5">
                <i class="bi bi-file-earmark-text" style="color:var(--primary)"></i>
            </div>
            <div>
                <div class="stat-label">Total Faturas</div>
                <div class="stat-value">{{ $faturas->total() }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4">
                <i class="bi bi-check-circle" style="color:#16a34a"></i>
            </div>
            <div>
                <div class="stat-label">Emitidas</div>
                <div class="stat-value" style="color:#16a34a">
                    {{ $faturas->where('estado', 'emitida')->count() }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9ec">
                <i class="bi bi-cash-coin" style="color:#B8863B"></i>
            </div>
            <div>
                <div class="stat-label">Pagas</div>
                <div class="stat-value" style="color:#B8863B">
                    {{ $faturas->where('estado', 'paga')->count() }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdfa">
                <i class="bi bi-wallet2" style="color:#0f766e"></i>
            </div>
            <div>
                <div class="stat-label">Total (Kz)</div>
                <div class="stat-value" style="color:#0f766e">
                    {{ number_format($faturas->sum('total_kz'), 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="main-card">
        <div class="main-card-header">
            <div class="main-card-header-left">
                <i class="bi bi-list-ul" style="color:var(--primary)"></i>
                Todas as Faturas
            </div>
            <form method="GET" class="filter-bar">
                <select name="empresa_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">Todas as empresas</option>
                    @foreach ($empresas as $empresa)
                        <option value="{{ $empresa->id }}" {{ request('empresa_id') == $empresa->id ? 'selected' : '' }}>
                            {{ $empresa->nome }}
                        </option>
                    @endforeach
                </select>
                <input type="month" name="mes_referencia" class="filter-input" value="{{ request('mes_referencia') }}" onchange="this.form.submit()">
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:70px">Nº</th>
                        <th>Empresa</th>
                        <th>Mês Ref.</th>
                        <th>Data Emissão</th>
                        <th class="text-end">Total (Kz)</th>
                        <th class="text-center">Estado</th>
                        <th class="text-end" style="width:90px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faturas as $fatura)
                        <tr>
                            <td class="td-id">{{ $fatura->numero }}</td>
                            <td>
                                <span class="empresa-badge">
                                    <i class="bi bi-building" style="font-size:.7rem"></i>
                                    {{ $fatura->empresa->nome }}
                                </span>
                            </td>
                            <td><span class="mes-pill">{{ $fatura->mes_referencia }}</span></td>
                            <td class="date-text">{{ $fatura->data_emissao->format('Y-m-d') }}</td>
                            <td class="text-end">
                                <span class="value-net">{{ number_format($fatura->total_kz, 2, ',', '.') }}</span>
                                <span style="font-size:.72rem;color:var(--muted)"> Kz</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-{{ $fatura->estado }}">{{ ucfirst($fatura->estado) }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('faturas.show', $fatura) }}" class="btn-act view" title="">
                                        <i class="bi bi-eye"></i>
                                        <span class="tooltip">Ver fatura</span>
                                    </a>
                                    <a href="{{ route('faturas.edit', $fatura) }}" class="btn-act edit" title="">
                                        <i class="bi bi-pencil"></i>
                                        <span class="tooltip">Editar</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Nenhuma fatura emitida ainda.</p>
                                    <a href="{{ route('faturas.create') }}" class="btn-new" style="display:inline-flex">
                                        <i class="bi bi-plus-lg"></i> Emitir primeira fatura
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($faturas->hasPages())
        <div style="padding:.875rem 1.25rem; border-top:1px solid var(--border)">
            {{ $faturas->links() }}
        </div>
        @endif
    </div>

</div>
@endsection