@extends('layouts.app')

@section('title', 'Recibos de Vencimento')

@section('content')
<style>
    :root {
        --primary: #1a3c5e;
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
    }
    .main-card-header-left {
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem; color: var(--text);
    }

    /* ── Search / filter bar ── */
    .filter-bar {
        display: flex; gap: .6rem; align-items: center;
    }
    .filter-input {
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: .38rem .75rem .38rem 2rem;
        font-size: .8rem;
        color: var(--text);
        width: 200px;
        background: #f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%236b7a8d' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zm-5.242 1.656a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z'/%3E%3C/svg%3E") no-repeat .65rem center;
        outline: none;
        transition: border-color .15s;
    }
    .filter-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,60,94,.08); }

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
    .data-table thead th:first-child { border-radius: 0; }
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
    .func-name { font-weight: 600; color: var(--text); }
    .func-id   { font-size: .72rem; color: var(--muted); }

    .mes-pill {
        display: inline-block;
        padding: .18rem .6rem;
        background: #f1f5f9;
        border-radius: 5px;
        font-size: .78rem;
        font-weight: 600;
        color: var(--text);
    }

    .value-pos  { font-weight: 700; color: var(--text); }
    .value-neg  { font-weight: 600; color: #dc3545; }
    .value-net  { font-weight: 700; color: #0f766e; font-size: .9rem; }

    .date-text { font-size: .75rem; color: var(--muted); }

    /* ── Action buttons ── */
/* ── Action buttons (substitui .btn-icon) ── */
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
.btn-act:hover            { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }
.btn-act.view:hover       { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }
.btn-act.pdf:hover        { background: #fef2f2; border-color: #dc3545; color: #dc3545; }
.btn-act.mail:hover       { background: #f0fdf4; border-color: #16a34a; color: #16a34a; }
.btn-act.del:hover        { background: #fef2f2; border-color: #dc3545; color: #dc3545; }
.btn-act.disabled         { opacity: .35; cursor: not-allowed; pointer-events: none; }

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

.divider { width: 1px; height: 16px; background: var(--border); margin: 0 2px; flex-shrink: 0; }}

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
        .filter-input { width: 100%; }
    }
</style>

<div class="container-fluid py-4" style="max-width:1400px">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-receipt me-2" style="color:var(--primary)"></i>Recibos de Vencimento</h1>
            <p class="page-sub">Listagem de todos os recibos gerados</p>
        </div>
        <a href="{{ route('recibos.create') }}" class="btn-new">
            <i class="bi bi-plus-lg"></i> Novo Recibo
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="alert-success-custom">
        <span><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#166534;font-size:1rem;line-height:1">×</button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert-success-custom" style="background:#fef2f2; border-color:#fecaca; border-left-color:#dc3545; color:#991b1b;">
        <span><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#991b1b;font-size:1rem;line-height:1">×</button>
    </div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8eef5">
                <i class="bi bi-receipt" style="color:var(--primary)"></i>
            </div>
            <div>
                <div class="stat-label">Total Recibos</div>
                <div class="stat-value">{{ $recibos->total() }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4">
                <i class="bi bi-cash-stack" style="color:#16a34a"></i>
            </div>
            <div>
                <div class="stat-label">Total Bruto</div>
                <div class="stat-value" style="color:#16a34a">
                    {{ number_format($recibos->sum('total_remuneracoes'), 0, ',', '.') }} Kz
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef2f2">
                <i class="bi bi-dash-circle" style="color:#dc3545"></i>
            </div>
            <div>
                <div class="stat-label">Total Descontos</div>
                <div class="stat-value" style="color:#dc3545">
                    {{ number_format($recibos->sum('total_descontos'), 0, ',', '.') }} Kz
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdfa">
                <i class="bi bi-wallet2" style="color:#0f766e"></i>
            </div>
            <div>
                <div class="stat-label">Total Líquido</div>
                <div class="stat-value" style="color:#0f766e">
                    {{ number_format($recibos->sum('liquido'), 0, ',', '.') }} Kz
                </div>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="main-card">
        <div class="main-card-header">
            <div class="main-card-header-left">
                <i class="bi bi-list-ul" style="color:var(--primary)"></i>
                Todos os Recibos
            </div>
            <div class="filter-bar">
                <input type="text" class="filter-input" placeholder="Pesquisar funcionário…"
                       oninput="filtrarTabela(this.value)">
                <select class="filter-select" onchange="filtrarMes(this.value)">
                    <option value="">Todos os meses</option>
                    @foreach($recibos->unique('mes')->pluck('mes') as $m)
                        <option value="{{ $m }}">
                            {{ \Carbon\Carbon::parse($m)->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="tbl-recibos">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Empresa</th>
                        <th>Funcionário</th>
                        <th>Mês</th>
                        <th class="text-end">Salário Bruto</th>
                        <th class="text-end">Descontos</th>
                        <th class="text-end">Líquido a Pagar</th>
                        <th class="text-center" style="width:130px">Gerado em</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recibos as $r)
                    <tr data-nome="{{ strtolower($r->funcionario->nome ?? '') }}"
                        data-mes="{{ $r->mes }}">
                        <td class="td-id">{{ $r->id }}</td>
                        <td>
                            <span class="empresa-badge">
                                <i class="bi bi-building" style="font-size:.7rem"></i>
                                {{ $r->empresa->nome ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <div class="func-name">{{ $r->funcionario->nome ?? '—' }}</div>
                            <div class="func-id">ID {{ $r->funcionario_id }}</div>
                        </td>
                        <td>
                            <span class="mes-pill">
                                {{ \Carbon\Carbon::parse($r->mes)->translatedFormat('M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="value-pos">{{ number_format($r->total_remuneracoes, 2, ',', '.') }}</span>
                            <span style="font-size:.72rem;color:var(--muted)"> Kz</span>
                        </td>
                        <td class="text-end">
                            <span class="value-neg">{{ number_format($r->total_descontos, 2, ',', '.') }}</span>
                            <span style="font-size:.72rem;color:var(--muted)"> Kz</span>
                        </td>
                        <td class="text-end">
                            <span class="value-net">{{ number_format($r->liquido, 2, ',', '.') }}</span>
                            <span style="font-size:.72rem;color:#0f766e"> Kz</span>
                        </td>
                        <td class="text-center date-text">
                            {{ $r->gerado_em ? $r->gerado_em->format('d/m/Y') : '—' }}<br>
                            <span style="font-size:.68rem">{{ $r->gerado_em ? $r->gerado_em->format('H:i') : '' }}</span>
                        </td>
                        <td>
                            <div class="actions">

                                {{-- Ver --}}
                                <a href="{{ route('recibos.show', $r->id) }}" class="btn-act view" title="">
                                    <i class="bi bi-eye"></i>
                                    <span class="tooltip">Ver recibo</span>
                                </a>

                                {{-- PDF --}}
                                <a href="{{ route('recibos.pdf', $r->id) }}" class="btn-act pdf" target="_blank" title="">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span class="tooltip">Exportar PDF</span>
                                </a>

                                <div class="divider"></div>

                                {{-- Enviar e-mail --}}
                                @php $emailRecibo = $r->funcionario->email ?? $r->empresa->email ?? null; @endphp
                                <form action="{{ route('funcionario.enviar-recibo', $r->funcionario_id) }}" method="POST" style="display:contents"
                                    onsubmit="return confirm('Enviar recibo de {{ $r->funcionario->nome ?? 'este funcionário' }} para {{ $emailRecibo ?? '' }}?')">
                                    @csrf
                                    <input type="hidden" name="recibo_id" value="{{ $r->id }}">
                                    <button type="submit" class="btn-act mail {{ $emailRecibo ? '' : 'disabled' }}" {{ $emailRecibo ? '' : 'disabled' }}>
                                        <i class="bi bi-send"></i>
                                        <span class="tooltip">{{ $emailRecibo ? 'Enviar por e-mail' : 'Sem e-mail cadastrado' }}</span>
                                    </button>
                                </form>

                                <div class="divider"></div>

                                {{-- Eliminar --}}
                                <form action="{{ route('recibos.destroy', $r->id) }}" method="POST" style="display:contents"
                                    onsubmit="return confirm('Eliminar este recibo?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-act del">
                                        <i class="bi bi-trash"></i>
                                        <span class="tooltip">Eliminar</span>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>Nenhum recibo gerado ainda.</p>
                                <a href="{{ route('recibos.create') }}" class="btn-new" style="display:inline-flex">
                                    <i class="bi bi-plus-lg"></i> Gerar primeiro recibo
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recibos->hasPages())
        <div style="padding:.875rem 1.25rem; border-top:1px solid var(--border)">
            {{ $recibos->links() }}
        </div>
        @endif
    </div>

</div>

<script>
function filtrarTabela(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tbl-recibos tbody tr[data-nome]').forEach(tr => {
        tr.style.display = tr.dataset.nome.includes(q) ? '' : 'none';
    });
}
function filtrarMes(m) {
    document.querySelectorAll('#tbl-recibos tbody tr[data-mes]').forEach(tr => {
        tr.style.display = (!m || tr.dataset.mes === m) ? '' : 'none';
    });
}
</script>
@endsection