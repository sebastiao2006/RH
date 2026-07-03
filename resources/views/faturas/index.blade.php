@extends('layouts.app')

@section('content')
<div class="fatura-page">
<style>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap');

.fatura-page {
    --bg: #F5F6F3;
    --surface: #FFFFFF;
    --ink: #1F2A24;
    --ink-soft: #5C6B62;
    --line: #DCE2DC;
    --accent: #2F6F52;
    --accent-dark: #1F4D38;
    --accent-bg: #EAF3EC;
    --gold: #B8863B;
    --gold-bg: #FBF3E1;
    --danger: #B3392C;
    --danger-bg: #FBEAE7;
    --radius: 6px;
    font-family: 'Inter', sans-serif;
    color: var(--ink);
    background: var(--bg);
    padding: 2.5rem clamp(1rem, 4vw, 3rem);
    max-width: 1180px;
    margin: 0 auto;
}
.fatura-page h1, .fatura-page h2, .fatura-page h3, .fatura-page h4, .fatura-page h5, .fatura-page h6 {
    font-family: 'Lora', serif;
    color: var(--ink);
    margin: 0;
}
.fatura-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
    padding-bottom: 1.1rem;
    border-bottom: 2px solid var(--ink);
}
.fatura-page .page-header h3 { font-size: 1.65rem; letter-spacing: .01em; }
.fatura-page .alert {
    padding: .85rem 1.1rem; border-radius: var(--radius); margin-bottom: 1.5rem;
    font-size: .92rem; border: 1px solid transparent;
}
.fatura-page .alert-success { background: var(--accent-bg); border-color: #BEDFCB; color: var(--accent-dark); }
.fatura-page .btn {
    display: inline-flex; align-items: center; gap: .4rem; font-family: 'Inter', sans-serif;
    font-size: .87rem; font-weight: 600; padding: .6rem 1.1rem; border-radius: 4px;
    border: 1px solid transparent; cursor: pointer; text-decoration: none;
    transition: all .15s ease; line-height: 1.1;
}
.fatura-page .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
.fatura-page .btn-primary:hover { background: var(--accent-dark); border-color: var(--accent-dark); }
.fatura-page .btn-outline { background: transparent; color: var(--ink); border-color: var(--line); }
.fatura-page .btn-outline:hover { border-color: var(--ink); }
.fatura-page .btn-accent-outline { color: var(--accent-dark); border-color: #BEDFCB; background: transparent; }
.fatura-page .btn-accent-outline:hover { background: var(--accent-bg); }
.fatura-page .btn-sm { padding: .35rem .65rem; font-size: .78rem; }
.fatura-page .filter-bar { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
.fatura-page .filter-bar .field { min-width: 220px; display: flex; flex-direction: column; gap: .35rem; }
.fatura-page label {
    font-size: .74rem; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ink-soft); font-weight: 600;
}
.fatura-page .input, .fatura-page select, .fatura-page input[type="month"] {
    font-family: 'Inter', sans-serif; font-size: .92rem; padding: .55rem .7rem;
    border: 1px solid var(--line); border-radius: 4px; background: var(--surface);
    color: var(--ink); width: 100%;
}
.fatura-page .input:focus, .fatura-page select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-bg); }
.fatura-page table { width: 100%; border-collapse: collapse; font-size: .89rem; }
.fatura-page thead th {
    text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ink-soft); font-weight: 600; padding: .8rem .75rem; border-bottom: 2px solid var(--ink);
}
.fatura-page tbody td { padding: .75rem; border-bottom: 1px solid var(--line); vertical-align: middle; }
.fatura-page tbody tr:hover { background: #FAFBF9; }
.fatura-page .num { font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums; }
.fatura-page .actions-col { text-align: right; white-space: nowrap; }
.fatura-page .empty-row td { text-align: center; color: var(--ink-soft); padding: 2.5rem; font-style: italic; }
.fatura-page .badge {
    display: inline-block; font-family: 'Inter', sans-serif; font-size: .7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .05em; padding: .3rem .65rem; border-radius: 999px;
}
.fatura-page .badge-emitida { background: var(--accent-bg); color: var(--accent-dark); }
.fatura-page .badge-rascunho { background: #EEEEEC; color: var(--ink-soft); }
.fatura-page .badge-paga { background: var(--gold-bg); color: var(--gold); }
.fatura-page .badge-anulada { background: var(--danger-bg); color: var(--danger); }
.fatura-page .pagination-wrap { margin-top: 1.75rem; }
@media (max-width: 640px) {
    .fatura-page { padding: 1.5rem 1rem; }
    .fatura-page .page-header { flex-direction: column; align-items: flex-start; }
}
</style>

<div class="page-header">
    <h3>Faturas</h3>
    <a href="{{ route('faturas.create') }}" class="btn btn-primary">+ Emitir Fatura</a>
</div>

@if (session('sucesso'))
    <div class="alert alert-success">{{ session('sucesso') }}</div>
@endif

<form method="GET" class="filter-bar">
    <div class="field">
        <label>Empresa</label>
        <select name="empresa_id" class="input" onchange="this.form.submit()">
            <option value="">-- todas as empresas --</option>
            @foreach ($empresas as $empresa)
                <option value="{{ $empresa->id }}" {{ request('empresa_id') == $empresa->id ? 'selected' : '' }}>
                    {{ $empresa->nome }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Mês de Referência</label>
        <input type="month" name="mes_referencia" class="input" value="{{ request('mes_referencia') }}" onchange="this.form.submit()">
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Nº</th>
            <th>Empresa</th>
            <th>Mês Ref.</th>
            <th>Data Emissão</th>
            <th>Total (Kz)</th>
            <th>Estado</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($faturas as $fatura)
            <tr>
                <td>{{ $fatura->numero }}</td>
                <td>{{ $fatura->empresa->nome }}</td>
                <td>{{ $fatura->mes_referencia }}</td>
                <td>{{ $fatura->data_emissao->format('Y-m-d') }}</td>
                <td class="num">{{ number_format($fatura->total_kz, 2, ',', '.') }}</td>
                <td><span class="badge badge-{{ $fatura->estado }}">{{ ucfirst($fatura->estado) }}</span></td>
                <td class="actions-col">
                    <a href="{{ route('faturas.show', $fatura) }}" class="btn btn-outline btn-sm">Ver</a>
                    <a href="{{ route('faturas.edit', $fatura) }}" class="btn btn-accent-outline btn-sm">Editar</a>
                </td>
            </tr>
        @empty
            <tr class="empty-row"><td colspan="7">Nenhuma fatura emitida ainda.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="pagination-wrap">
    {{ $faturas->links() }}
</div>
</div>
@endsection