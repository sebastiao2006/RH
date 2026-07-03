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
.fatura-page .page-header h3 { font-size: 1.65rem; letter-spacing: .01em; display: flex; align-items: center; gap: .75rem; }
.fatura-page .page-header .actions { display: flex; gap: .6rem; flex-wrap: wrap; }
.fatura-page .invoice-stamp {
    font-family: 'IBM Plex Mono', monospace; letter-spacing: .05em; border: 1.5px solid var(--gold);
    color: var(--gold); padding: .15rem .55rem; border-radius: 4px; font-size: .65rem;
    text-transform: uppercase; font-weight: 600; vertical-align: middle;
}
.fatura-page .alert {
    padding: .85rem 1.1rem; border-radius: var(--radius); margin-bottom: 1.5rem;
    font-size: .92rem; border: 1px solid transparent;
}
.fatura-page .alert-success { background: var(--accent-bg); border-color: #BEDFCB; color: var(--accent-dark); }
.fatura-page .card {
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    box-shadow: 0 1px 2px rgba(31,42,36,.04); margin-bottom: 1.75rem;
}
.fatura-page .card-body { padding: 1.5rem; }
.fatura-page .btn {
    display: inline-flex; align-items: center; gap: .4rem; font-family: 'Inter', sans-serif;
    font-size: .87rem; font-weight: 600; padding: .6rem 1.1rem; border-radius: 4px;
    border: 1px solid transparent; cursor: pointer; text-decoration: none;
    transition: all .15s ease; line-height: 1.1;
}
.fatura-page .btn-outline { background: transparent; color: var(--ink); border-color: var(--line); }
.fatura-page .btn-outline:hover { border-color: var(--ink); }
.fatura-page .btn-danger-outline { background: transparent; color: var(--danger); border-color: #E8B9B0; }
.fatura-page .btn-danger-outline:hover { background: var(--danger-bg); }
.fatura-page .btn-gold-outline { color: var(--gold); border-color: #E4CB9C; background: transparent; }
.fatura-page .btn-gold-outline:hover { background: var(--gold-bg); }
.fatura-page .btn-accent-outline { color: var(--accent-dark); border-color: #BEDFCB; background: transparent; }
.fatura-page .btn-accent-outline:hover { background: var(--accent-bg); }
.fatura-page .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
.fatura-page .btn-primary:hover { background: var(--accent-dark); border-color: var(--accent-dark); }
.fatura-page .info-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem 1.5rem;
}
.fatura-page .info-grid .label {
    font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--ink-soft);
    font-weight: 600; display: block; margin-bottom: .25rem;
}
.fatura-page .info-grid .value { font-size: .95rem; }
.fatura-page .info-grid.full { margin-top: 1.25rem; padding-top: 1.1rem; border-top: 1px solid var(--line); }
.fatura-page table { width: 100%; border-collapse: collapse; font-size: .89rem; margin-bottom: 1.75rem; }
.fatura-page thead th {
    text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ink-soft); font-weight: 600; padding: .7rem .75rem; border-bottom: 2px solid var(--ink);
}
.fatura-page tbody td { padding: .6rem .75rem; border-bottom: 1px solid var(--line); }
.fatura-page tbody tr:hover { background: #FAFBF9; }
.fatura-page .num { font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums; text-align: right; }
.fatura-page .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1.1rem 1.5rem; }
.fatura-page .summary-item .label {
    font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--ink-soft);
    font-weight: 600; display: block; margin-bottom: .25rem;
}
.fatura-page .summary-item .value { font-family: 'IBM Plex Mono', monospace; font-size: 1.05rem; font-variant-numeric: tabular-nums; }
.fatura-page .summary-item.total { grid-column: 1 / -1; padding-top: 1rem; border-top: 1px solid var(--line); margin-top: .5rem; }
.fatura-page .summary-item.total .value { font-size: 1.7rem; color: var(--accent-dark); font-weight: 600; }
.fatura-page .summary-item.total .label { color: var(--gold); }
@media (max-width: 640px) {
    .fatura-page { padding: 1.5rem 1rem; }
    .fatura-page .page-header { flex-direction: column; align-items: flex-start; }
}
</style>

@if (session('sucesso'))
    <div class="alert alert-success">{{ session('sucesso') }}</div>
@endif

<div class="page-header">
    <h3>Fatura {{ $fatura->numero }} <span class="invoice-stamp">Original</span></h3>
    <div class="actions">
        <a href="{{ route('faturas.pdf', $fatura) }}" class="btn btn-danger-outline">Baixar PDF</a>
        <a href="{{ route('faturas.word', $fatura) }}" class="btn btn-accent-outline">Baixar Word</a>
        <a href="{{ route('faturas.excel', $fatura) }}" class="btn btn-gold-outline">Baixar Excel</a>
        <a href="{{ route('faturas.edit', $fatura) }}" class="btn btn-primary">Editar</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="info-grid">
            <div><span class="label">Empresa</span><span class="value">{{ $fatura->empresa->nome }}</span></div>
            <div><span class="label">Mês Ref.</span><span class="value">{{ $fatura->mes_referencia_extenso }}</span></div>
            <div><span class="label">Emissão</span><span class="value">{{ $fatura->data_emissao->format('Y-m-d') }}</span></div>
            <div><span class="label">Vencimento</span><span class="value">{{ $fatura->data_vencimento->format('Y-m-d') }}</span></div>
        </div>
        <div class="info-grid full">
            <div style="grid-column: 1 / -1;"><span class="label">Observação</span><span class="value">{{ $fatura->observacao }}</span></div>
        </div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Cód.</th><th>Descrição</th><th>Preço Uni</th><th>Unid.</th>
            <th>Qtd</th><th>Desc.</th><th>Taxa %</th><th>Total S/Imp</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fatura->itens as $item)
            <tr>
                <td>{{ $item->cod_produto }}</td>
                <td>{{ $item->descricao }}</td>
                <td class="num">{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                <td>{{ $item->unidade }}</td>
                <td class="num">{{ number_format($item->quantidade, 2, ',', '.') }}</td>
                <td class="num">{{ number_format($item->desconto, 2, ',', '.') }}</td>
                <td class="num">{{ number_format($item->taxa_iva, 2, ',', '.') }}</td>
                <td class="num">{{ number_format($item->total_sem_imposto, 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="card">
    <div class="card-body">
        <div class="summary-grid">
            <div class="summary-item"><span class="label">Total Ilíquido</span><span class="value">{{ number_format($fatura->total_iliquido, 2, ',', '.') }} Kz</span></div>
            <div class="summary-item"><span class="label">Total Retenção na Fonte</span><span class="value">{{ number_format($fatura->valor_retencao_fonte, 2, ',', '.') }} Kz</span></div>
            <div class="summary-item"><span class="label">Total Sem Retenção</span><span class="value">{{ number_format($fatura->total_sem_retencao, 2, ',', '.') }} Kz</span></div>
            <div class="summary-item total"><span class="label">Total (Kz)</span><span class="value">{{ number_format($fatura->total_kz, 2, ',', '.') }}</span></div>
        </div>
    </div>
</div>
</div>
@endsection