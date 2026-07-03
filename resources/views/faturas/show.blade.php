@extends('layouts.app')

@section('title', 'Fatura ' . $fatura->numero)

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

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .page-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text);
        margin: 0;
        display: flex;
        align-items: center;
        gap: .6rem;
    }
    .page-sub { font-size: .8rem; color: var(--muted); margin: .15rem 0 0; }

    .invoice-stamp {
        font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
        border: 1.5px solid #B8863B; color: #B8863B; padding: .15rem .55rem; border-radius: 999px;
    }

    .header-actions { display: flex; gap: .5rem; flex-wrap: wrap; }
    .btn-pill {
        display: inline-flex; align-items: center; gap: .4rem;
        border-radius: 7px; padding: .5rem 1rem; font-size: .8rem; font-weight: 600;
        text-decoration: none; border: 1px solid var(--border); background: #fff; color: var(--text);
        transition: all .15s;
    }
    .btn-pill:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
    .btn-pill.pdf:hover  { border-color: #dc3545; color: #dc3545; background: #fef2f2; }
    .btn-pill.word:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
    .btn-pill.xls:hover  { border-color: #16a34a; color: #16a34a; background: #f0fdf4; }
    .btn-pill.primary {
        background: var(--primary); border-color: var(--primary); color: #fff;
    }
    .btn-pill.primary:hover { opacity: .88; color: #fff; background: var(--primary); }

    .alert-success-custom {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-left: 4px solid #22c55e;
        border-radius: 8px;
        padding: .65rem 1rem;
        font-size: .845rem;
        color: #166534;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.25rem;
    }

    .main-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    .main-card-header {
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem; color: var(--text);
    }
    .main-card-body { padding: 1.25rem; }

    .info-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem 1.5rem;
    }
    .info-grid .label {
        font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted);
        font-weight: 600; display: block; margin-bottom: .25rem;
    }
    .info-grid .value { font-size: .9rem; color: var(--text); font-weight: 500; }
    .info-grid.full { margin-top: 1.1rem; padding-top: 1.1rem; border-top: 1px solid #f1f5f9; }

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
    .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .12s; }
    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: #f8fafc; }
    .data-table td { padding: .7rem 1rem; color: var(--text); vertical-align: middle; }
    .data-table td.num { text-align: right; font-variant-numeric: tabular-nums; }

    .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1.1rem 1.5rem; }
    .summary-item .label {
        font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted);
        font-weight: 600; display: block; margin-bottom: .25rem;
    }
    .summary-item .value { font-size: 1.05rem; font-variant-numeric: tabular-nums; color: var(--text); font-weight: 600; }
    .summary-item.total { grid-column: 1 / -1; padding-top: 1rem; border-top: 1px solid #f1f5f9; margin-top: .5rem; }
    .summary-item.total .value { font-size: 1.6rem; color: #0f766e; font-weight: 700; }
    .summary-item.total .label { color: #B8863B; }

    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="container-fluid py-4" style="max-width:1400px">

    @if (session('sucesso'))
    <div class="alert-success-custom">
        <span><i class="bi bi-check-circle me-2"></i>{{ session('sucesso') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#166534;font-size:1rem;line-height:1">×</button>
    </div>
    @endif

    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="bi bi-file-earmark-text" style="color:var(--primary)"></i>
                Fatura {{ $fatura->numero }}
                <span class="invoice-stamp">Original</span>
            </h1>
            <p class="page-sub">{{ $fatura->empresa->nome }} · {{ $fatura->mes_referencia_extenso }}</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('faturas.pdf', $fatura) }}" class="btn-pill pdf"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            <a href="{{ route('faturas.word', $fatura) }}" class="btn-pill word"><i class="bi bi-file-earmark-word"></i> Word</a>
            <a href="{{ route('faturas.excel', $fatura) }}" class="btn-pill xls"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            <a href="{{ route('faturas.edit', $fatura) }}" class="btn-pill primary"><i class="bi bi-pencil"></i> Editar</a>
        </div>
    </div>

    <div class="main-card">
        <div class="main-card-header"><i class="bi bi-info-circle" style="color:var(--primary)"></i> Dados Gerais</div>
        <div class="main-card-body">
            <div class="info-grid">
                <div><span class="label">Empresa</span><span class="value">{{ $fatura->empresa->nome }}</span></div>
                <div><span class="label">Mês Ref.</span><span class="value">{{ $fatura->mes_referencia_extenso }}</span></div>
                <div><span class="label">Emissão</span><span class="value">{{ $fatura->data_emissao->format('Y-m-d') }}</span></div>
                <div><span class="label">Vencimento</span><span class="value">{{ $fatura->data_vencimento->format('Y-m-d') }}</span></div>
            </div>
            <div class="info-grid full">
                <div style="grid-column: 1 / -1;"><span class="label">Observação</span><span class="value">{{ $fatura->observacao ?: '—' }}</span></div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <div class="main-card-header"><i class="bi bi-list-ul" style="color:var(--primary)"></i> Itens / Serviços</div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Cód.</th><th>Descrição</th><th class="text-end">Preço Uni</th><th>Unid.</th>
                        <th class="text-end">Qtd</th><th class="text-end">Desc.</th><th class="text-end">Taxa %</th><th class="text-end">Total S/Imp</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fatura->itens as $item)
                        <tr>
                            <td class="td-id">{{ $item->cod_produto }}</td>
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
        </div>
    </div>

    <div class="main-card">
        <div class="main-card-header"><i class="bi bi-wallet2" style="color:var(--primary)"></i> Resumo</div>
        <div class="main-card-body">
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