@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    :root {
        --p: #0153b4;
        --p-light: #e8f0fb;
        --p-mid: #0146a0;
        --radius: 14px;
        --shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 12px rgba(0,0,0,.04);
        --shadow-hover: 0 4px 16px rgba(0,0,0,.10);
    }

    body { background: #f0f3f7; }

    .wrap {
        max-width: 1420px;
        margin: 0 auto;
        padding: 1.5rem 1.25rem 3rem;
    }

    /* ── Header ── */
    .hdr {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }
    .hdr-left h1 {
        font-size: 1.35rem;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: .5rem;
        margin: 0;
        letter-spacing: -.02em;
    }
    .hdr-left h1 span { color: var(--p); }
    .hdr-left p { font-size: .8rem; color: #64748b; margin-top: .2rem; margin-bottom: 0; }
    .hdr-right { display: flex; align-items: center; gap: .75rem; }
    .live-pill {
        display: inline-flex; align-items: center; gap: .4rem;
        font-size: .72rem; font-weight: 600;
        background: #fff; color: #0153b4;
        border: 1px solid #e2e8f0; border-radius: 99px;
        padding: .32rem .85rem;
        box-shadow: var(--shadow);
        white-space: nowrap;
    }
    .live-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #22c55e;
        animation: blink 1.6s ease-in-out infinite;
    }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.25} }
    .btn-reset {
        font-size: .75rem; font-weight: 600;
        color: var(--p); background: var(--p-light);
        border: none; border-radius: 8px;
        padding: .35rem .85rem; cursor: pointer;
        display: flex; align-items: center; gap: .35rem;
        text-decoration: none;
    }
    .btn-reset:hover { background: #d1e3f8; color: var(--p); }

    /* ── Hero cards ── */
    .hero-row {
        display: grid;
        grid-template-columns: 1.55fr 1fr 1fr;
        gap: .875rem;
        margin-bottom: .875rem;
    }
    .hero-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        padding: 1.35rem 1.5rem 1.25rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: box-shadow .2s, transform .2s;
    }
    .hero-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
    .hero-card.primary {
        background: var(--p);
        border-color: transparent;
    }
    .hero-label {
        font-size: .75rem; font-weight: 700;
        color: #64748b;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: .4rem;
        text-transform: uppercase; letter-spacing: .05em;
    }
    .hero-card.primary .hero-label { color: rgba(255,255,255,.7); }
    .dot-menu { display: flex; gap: 3px; }
    .dot-menu span { width: 4px; height: 4px; border-radius: 50%; background: currentColor; opacity: .5; }
    .hero-sublabel { font-size: .72rem; color: #64748b; margin-bottom: .65rem; }
    .hero-card.primary .hero-sublabel { color: rgba(255,255,255,.65); }
    .hero-value {
        font-size: 2.2rem; font-weight: 800;
        color: #1e293b; letter-spacing: -.04em;
        line-height: 1; margin-bottom: .6rem;
    }
    .hero-card.primary .hero-value { color: #fff; }
    .hero-delta {
        display: inline-flex; align-items: center; gap: .3rem;
        font-size: .75rem; font-weight: 700;
        border-radius: 6px; padding: .2rem .55rem;
        margin-bottom: .75rem;
    }
    .hero-action {
        font-size: .74rem; font-weight: 600;
        display: flex; align-items: center; gap: .3rem;
        cursor: pointer; border: none; background: none; padding: 0;
        text-decoration: none;
    }
    .hero-icon {
        position: absolute; top: 1rem; right: 1.25rem;
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.05rem;
    }

    /* ── KPI mini ── */
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .875rem;
        margin-bottom: .875rem;
    }
    .kpi-mini {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        padding: 1rem 1.2rem;
        position: relative; overflow: hidden;
        box-shadow: var(--shadow);
        transition: box-shadow .2s, transform .2s;
    }
    .kpi-mini:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
    .kpi-mini::after {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        border-radius: var(--radius) var(--radius) 0 0;
    }
    .km-blue::after   { background: #0153b4; }
    .km-amber::after  { background: #d97706; }
    .km-indigo::after { background: #4f46e5; }
    .km-teal::after   { background: #0d9488; }
    .kpi-mini-top {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: .6rem;
    }
    .kpi-mini-label {
        font-size: .67rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .07em; color: #64748b;
    }
    .kpi-mini-ico {
        width: 30px; height: 30px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem;
    }
    .kpi-mini-val {
        font-size: 1.9rem; font-weight: 800;
        letter-spacing: -.04em; line-height: 1; margin-bottom: .35rem;
    }
    .kpi-mini-sub { font-size: .71rem; color: #64748b; }
    .kpi-mini-sub strong { font-weight: 700; }

    /* ── Mid row ── */
    .mid-row {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: .875rem;
        margin-bottom: .875rem;
    }
    .card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        padding: 1.25rem 1.5rem;
        box-shadow: var(--shadow);
    }
    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    .card-title {
        font-size: .875rem; font-weight: 700; color: #1e293b;
        display: flex; align-items: center; gap: .4rem; margin: 0;
    }
    .card-title i { color: var(--p); font-size: 1rem; }
    .toggle-group {
        display: flex; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;
    }
    .toggle-btn {
        font-size: .72rem; font-weight: 600;
        padding: .28rem .7rem; background: none; border: none;
        cursor: pointer; color: #64748b; transition: all .15s;
    }
    .toggle-btn.active { background: var(--p); color: #fff; }

    /* chart bars */
    .chart-area { display: flex; align-items: flex-end; gap: .5rem; height: 150px; }
    .chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: .3rem; height: 100%; }
    .bars-wrap { display: flex; align-items: flex-end; gap: 3px; width: 100%; justify-content: center; flex: 1; }
    .bar { flex: 1; border-radius: 5px 5px 0 0; min-height: 4px; cursor: default; transition: opacity .15s; }
    .bar:hover { opacity: .75; }
    .bar-f { background: #0153b4; }
    .bar-r { background: #0d9488; }
    .bar-lbl { font-size: .64rem; color: #64748b; white-space: nowrap; }
    .chart-legend {
        display: flex; gap: 1.25rem; margin-top: .9rem;
        padding-top: .75rem; border-top: 1px solid #f1f5f9;
    }
    .leg { display: flex; align-items: center; gap: .4rem; font-size: .74rem; color: #64748b; }
    .leg-sq { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

    /* summary */
    .sum-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: .7rem 0; border-bottom: 1px solid #f1f5f9;
    }
    .sum-item:last-child { border-bottom: none; padding-bottom: 0; }
    .sum-item:first-child { padding-top: 0; }
    .sum-left { display: flex; align-items: center; gap: .6rem; }
    .sum-ico {
        width: 30px; height: 30px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .sum-lbl { font-size: .8rem; font-weight: 600; color: #1e293b; }
    .sum-sub { font-size: .68rem; color: #64748b; margin-top: .05rem; }
    .sum-val { font-size: 1.05rem; font-weight: 800; }

    /* ── Table ── */
    .table-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
    }
    .table-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: .95rem 1.5rem; border-bottom: 1px solid #e2e8f0;
        background: #fafbfc; gap: 1rem;
    }
    .tbl-legend { display: flex; gap: 1rem; align-items: center; }
    .tbl-leg-item { display: flex; align-items: center; gap: .35rem; font-size: .71rem; color: #64748b; font-weight: 500; }
    .tbl-dot { width: 7px; height: 7px; border-radius: 50%; }

    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead tr { background: var(--p); }
    .data-table thead th {
        color: rgba(255,255,255,.85); font-size: .67rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .07em;
        padding: .75rem 1rem; border: none; white-space: nowrap;
    }
    .data-table thead th:first-child { padding-left: 1.5rem; }
    .data-table thead th:last-child  { padding-right: 1.5rem; }
    .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .13s; }
    .data-table tbody tr:last-child { border-bottom: none; }
    .data-table tbody tr:hover { background: #f8fafc; }
    .data-table td { padding: .8rem 1rem; vertical-align: middle; color: #1e293b; font-size: .83rem; }
    .data-table td:first-child { padding-left: 1.5rem; }
    .data-table td:last-child  { padding-right: 1.5rem; }

    .emp-wrap { display: flex; align-items: center; gap: .7rem; }
    .emp-logo { width: 34px; height: 34px; border-radius: 9px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0; }
    .emp-init {
        width: 34px; height: 34px; border-radius: 9px;
        background: var(--p-light); color: var(--p);
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: .9rem; flex-shrink: 0;
    }
    .emp-link { font-weight: 600; color: #1e293b; text-decoration: none; font-size: .83rem; }
    .emp-link:hover { color: var(--p); }

    .pill { display: inline-block; padding: .18rem .55rem; border-radius: 6px; font-size: .69rem; font-weight: 700; letter-spacing: .02em; }
    .pill-geral { background: #ede9fe; color: #5b21b6; }
    .pill-simplificado { background: #e0f2fe; color: #0369a1; }

    .badge {
        display: inline-flex; align-items: center; gap: .3rem;
        padding: .22rem .65rem; border-radius: 99px;
        font-size: .71rem; font-weight: 700; border: 1.5px solid;
        white-space: nowrap;
    }
    .b-ok  { background: #f0fdf4; color: #15803d; border-color: #86efac; }
    .b-pnd { background: #fffbeb; color: #b45309; border-color: #fcd34d; }
    .st-date { font-size: .64rem; color: #64748b; margin-top: .2rem; }

    .num { font-weight: 700; }
    .nb  { color: var(--p); }
    .ng  { color: #0d9488; }
    .nm  { color: #64748b; }

    .acts { display: flex; align-items: center; justify-content: center; gap: .35rem; }
    .btn-t {
        display: inline-flex; align-items: center; gap: .3rem;
        font-size: .73rem; font-weight: 600;
        padding: .28rem .65rem; border-radius: 7px;
        border: 1.5px solid; cursor: pointer;
        white-space: nowrap; background: none;
        text-decoration: none; transition: all .13s;
    }
    .btn-solid   { background: var(--p); color: #fff; border-color: var(--p); }
    .btn-solid:hover { background: var(--p-mid); border-color: var(--p-mid); color: #fff; }
    .btn-outline { background: #fff; color: #64748b; border-color: #e2e8f0; }
    .btn-outline:hover { background: var(--p-light); border-color: var(--p); color: var(--p); }

    .empty-row td { padding: 3.5rem 1rem !important; text-align: center; }
    .empty-row i  { font-size: 2.2rem; color: #cbd5e1; display: block; margin-bottom: .6rem; }
    .empty-row p  { color: #64748b; font-size: .845rem; margin: 0; }

    @media (max-width: 1100px) {
        .hero-row { grid-template-columns: 1fr; }
        .kpi-row  { grid-template-columns: repeat(2, 1fr); }
        .mid-row  { grid-template-columns: 1fr; }
    }
    @media (max-width: 680px) {
        .kpi-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>

@php
    $nomeMes = \Carbon\Carbon::now()->translatedFormat('F Y');
    $maxVal  = $folhasPorMes->max(fn($x) => max($x['total'], $x['recibos']));
    $maxVal  = max($maxVal, 1);
    $taxaConclusao = $totalEmpresas > 0
        ? round(($empresasComFolha / $totalEmpresas) * 100)
        : 0;
@endphp

<div class="wrap">

    {{-- ══ HEADER ══ --}}
    <div class="hdr">
        <div class="hdr-left">
            <h1>
                <i class="bi bi-grid-1x2-fill" style="font-size:1.1rem"></i>
                Dash<span>board</span>
            </h1>
            <p>Visão geral do sistema &middot; {{ $nomeMes }}</p>
        </div>
        <div class="hdr-right">
            <a href="{{ route('dashboard') }}" class="btn-reset">
                <i class="bi bi-arrow-clockwise"></i> Actualizar dados
            </a>
            <div class="live-pill">
                <span class="live-dot"></span> Actualizado agora
            </div>
        </div>
    </div>

    {{-- ══ HERO CARDS ══ --}}
    <div class="hero-row">

        {{-- Principal: Empresas --}}
        <div class="hero-card primary">
            <div class="hero-label">
                <span><i class="bi bi-buildings me-1"></i> Empresas registadas</span>
                <div class="dot-menu"><span></span><span></span><span></span></div>
            </div>
            <div class="hero-sublabel">Total no sistema</div>
            <div class="hero-value">{{ $totalEmpresas }}</div>
            <div class="hero-delta" style="color:#86efac;background:rgba(255,255,255,.15)">
                <i class="bi bi-buildings" style="font-size:.72rem"></i>
                {{ $empresasComFolha }} com folha este mês
            </div>
            <a href="{{ route('empresas.index') }}" class="hero-action" style="color:rgba(255,255,255,.8)">
                Ver todas as empresas <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        {{-- Folhas --}}
        <div class="hero-card">
            <div class="hero-icon" style="background:#eef2ff">
                <i class="bi bi-file-earmark-text" style="color:#4f46e5"></i>
            </div>
            <div class="hero-label" style="color:#64748b">
                <span>Folhas geradas</span>
                <div class="dot-menu"><span></span><span></span><span></span></div>
            </div>
            <div class="hero-sublabel">Total acumulado</div>
            <div class="hero-value" style="color:#4f46e5">{{ $totalFolhas }}</div>
            <div class="hero-delta" style="color:#4f46e5;background:rgba(79,70,229,.1)">
                <i class="bi bi-plus-lg" style="font-size:.72rem"></i>
                {{ $folhasMesAtual }} este mês
            </div>
            <a href="{{ route('folhas-salario.index') }}" class="hero-action" style="color:#4f46e5">
                Ver folhas <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        {{-- Recibos --}}
        <div class="hero-card">
            <div class="hero-icon" style="background:#f0fdfa">
                <i class="bi bi-receipt" style="color:#0d9488"></i>
            </div>
            <div class="hero-label" style="color:#64748b">
                <span>Recibos emitidos</span>
                <div class="dot-menu"><span></span><span></span><span></span></div>
            </div>
            <div class="hero-sublabel">Total acumulado</div>
            <div class="hero-value" style="color:#0d9488">{{ $totalRecibos }}</div>
            <div class="hero-delta" style="color:#0d9488;background:rgba(13,148,136,.1)">
                <i class="bi bi-plus-lg" style="font-size:.72rem"></i>
                {{ $recibosMesAtual }} este mês
            </div>
            <a href="{{ route('recibos.index') }}" class="hero-action" style="color:#0d9488">
                Ver recibos <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>

    {{-- ══ KPI MINI ══ --}}
    <div class="kpi-row">

        <div class="kpi-mini km-blue">
            <div class="kpi-mini-top">
                <div class="kpi-mini-label">Com folha</div>
                <div class="kpi-mini-ico" style="background:#e8f0fb">
                    <i class="bi bi-check-circle-fill" style="color:var(--p)"></i>
                </div>
            </div>
            <div class="kpi-mini-val" style="color:var(--p)">{{ $empresasComFolha }}</div>
            <div class="kpi-mini-sub">folha gerada este mês</div>
        </div>

        <div class="kpi-mini km-amber">
            <div class="kpi-mini-top">
                <div class="kpi-mini-label">Sem folha</div>
                <div class="kpi-mini-ico" style="background:#fffbeb">
                    <i class="bi bi-clock-history" style="color:#d97706"></i>
                </div>
            </div>
            <div class="kpi-mini-val" style="color:#d97706">{{ $empresasSemFolha }}</div>
            <div class="kpi-mini-sub">pendentes este mês</div>
        </div>

        <div class="kpi-mini km-indigo">
            <div class="kpi-mini-top">
                <div class="kpi-mini-label">Funcionários</div>
                <div class="kpi-mini-ico" style="background:#eef2ff">
                    <i class="bi bi-people-fill" style="color:#4f46e5"></i>
                </div>
            </div>
            <div class="kpi-mini-val" style="color:#4f46e5">
                {{ $empresas->sum('funcionarios_ativos') }}
            </div>
            <div class="kpi-mini-sub">activos no total</div>
        </div>

        <div class="kpi-mini km-teal">
            <div class="kpi-mini-top">
                <div class="kpi-mini-label">Taxa conclusão</div>
                <div class="kpi-mini-ico" style="background:#f0fdfa">
                    <i class="bi bi-pie-chart-fill" style="color:#0d9488"></i>
                </div>
            </div>
            <div class="kpi-mini-val" style="color:#0d9488">{{ $taxaConclusao }}%</div>
            <div class="kpi-mini-sub">
                <strong style="color:#0d9488">{{ $empresasComFolha }}</strong> de {{ $totalEmpresas }} empresas
            </div>
        </div>

    </div>

    {{-- ══ GRÁFICO + RESUMO ══ --}}
    <div class="mid-row">

        <div class="card">
            <div class="card-head">
                <div class="card-title">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    Actividade — Últimos 6 meses
                </div>
                <div class="toggle-group">
                    <button class="toggle-btn active" type="button">Mensal</button>
                    <button class="toggle-btn" type="button">Anual</button>
                </div>
            </div>
            <div class="chart-area">
                @foreach($folhasPorMes as $item)
                @php
                    $hF = round(($item['total']   / $maxVal) * 100);
                    $hR = round(($item['recibos'] / $maxVal) * 100);
                @endphp
                <div class="chart-col">
                    <div class="bars-wrap">
                        <div class="bar bar-f" style="height:{{ max($hF,4) }}%"
                             title="Folhas: {{ $item['total'] }}"></div>
                        <div class="bar bar-r" style="height:{{ max($hR,4) }}%"
                             title="Recibos: {{ $item['recibos'] }}"></div>
                    </div>
                    <span class="bar-lbl">{{ $item['mes'] }}</span>
                </div>
                @endforeach
            </div>
            <div class="chart-legend">
                <div class="leg"><span class="leg-sq" style="background:#0153b4"></span> Folhas de salário</div>
                <div class="leg"><span class="leg-sq" style="background:#0d9488"></span> Recibos</div>
            </div>
        </div>

        <div class="card" style="padding:1.25rem 1.35rem">
            <div class="card-head" style="margin-bottom:.9rem">
                <div class="card-title">
                    <i class="bi bi-calendar3"></i> Resumo do mês
                </div>
            </div>
            <div class="sum-item">
                <div class="sum-left">
                    <div class="sum-ico" style="background:#eef2ff">
                        <i class="bi bi-file-earmark-check" style="color:#4f46e5"></i>
                    </div>
                    <div>
                        <div class="sum-lbl">Folhas geradas</div>
                        <div class="sum-sub">{{ $nomeMes }}</div>
                    </div>
                </div>
                <div class="sum-val" style="color:#4f46e5">{{ $folhasMesAtual }}</div>
            </div>
            <div class="sum-item">
                <div class="sum-left">
                    <div class="sum-ico" style="background:#f0fdfa">
                        <i class="bi bi-receipt" style="color:#0d9488"></i>
                    </div>
                    <div>
                        <div class="sum-lbl">Recibos emitidos</div>
                        <div class="sum-sub">{{ $nomeMes }}</div>
                    </div>
                </div>
                <div class="sum-val" style="color:#0d9488">{{ $recibosMesAtual }}</div>
            </div>
            <div class="sum-item">
                <div class="sum-left">
                    <div class="sum-ico" style="background:#f0fdf4">
                        <i class="bi bi-buildings-fill" style="color:#16a34a"></i>
                    </div>
                    <div>
                        <div class="sum-lbl">Empresas concluídas</div>
                        <div class="sum-sub">folha processada</div>
                    </div>
                </div>
                <div class="sum-val" style="color:#16a34a">{{ $empresasComFolha }}</div>
            </div>
            <div class="sum-item">
                <div class="sum-left">
                    <div class="sum-ico" style="background:#fffbeb">
                        <i class="bi bi-exclamation-circle" style="color:#d97706"></i>
                    </div>
                    <div>
                        <div class="sum-lbl">Empresas pendentes</div>
                        <div class="sum-sub">sem folha este mês</div>
                    </div>
                </div>
                <div class="sum-val" style="color:#d97706">{{ $empresasSemFolha }}</div>
            </div>
        </div>

    </div>

    {{-- ══ TABELA ══ --}}
    <div class="table-card">
        <div class="table-head">
            <div class="card-title" style="margin:0">
                <i class="bi bi-buildings" style="color:var(--p)"></i>
                Estado das empresas &mdash; {{ $nomeMes }}
            </div>
            <div class="tbl-legend">
                <div class="tbl-leg-item">
                    <span class="tbl-dot" style="background:#22c55e"></span> Folha gerada
                </div>
                <div class="tbl-leg-item">
                    <span class="tbl-dot" style="background:#f59e0b"></span> Pendente
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th class="text-center">Regime</th>
                        <th class="text-center">Funcionários</th>
                        <th class="text-center">Folha este mês</th>
                        <th class="text-center">Última folha</th>
                        <th class="text-center">Total folhas</th>
                        <th class="text-center">Total recibos</th>
                        <th class="text-center">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empresas as $emp)
                    <tr>
                        <td>
                            <div class="emp-wrap">
                                @if($emp['logo'])
                                    <img src="{{ asset('storage/' . $emp['logo']) }}"
                                         alt="{{ $emp['nome'] }}" class="emp-logo">
                                @else
                                    <div class="emp-init">
                                        {{ strtoupper(substr($emp['nome'], 0, 1)) }}
                                    </div>
                                @endif
                                <a href="{{ route('empresas.show', $emp['id']) }}" class="emp-link">
                                    {{ $emp['nome'] }}
                                </a>
                            </div>
                        </td>

                        <td class="text-center">
                            <span class="pill {{ $emp['regime'] === 'geral' ? 'pill-geral' : 'pill-simplificado' }}">
                                {{ ucfirst($emp['regime'] ?? '—') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="num nb">{{ $emp['funcionarios_ativos'] }}</span>
                        </td>

                        <td class="text-center">
                            @if($emp['folha_mes_atual'])
                                <span class="badge b-ok">
                                    <i class="bi bi-check-lg" style="font-size:.72rem"></i> Gerada
                                </span>
                                @if($emp['folha_mes_atual_data'])
                                    <div class="st-date">
                                        {{ \Carbon\Carbon::parse($emp['folha_mes_atual_data'])->format('d/m · H:i') }}
                                    </div>
                                @endif
                            @else
                                <span class="badge b-pnd">
                                    <i class="bi bi-clock" style="font-size:.68rem"></i> Pendente
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="num nm">{{ $emp['ultima_folha_mes'] ?? '—' }}</span>
                        </td>

                        <td class="text-center">
                            <span class="num nb">{{ $emp['total_folhas'] }}</span>
                        </td>

                        <td class="text-center">
                            <span class="num ng">{{ $emp['total_recibos'] }}</span>
                        </td>

                        <td class="text-center">
                            <div class="acts">
                                @if(!$emp['folha_mes_atual'])
                                    <a href="{{ route('folhas-salario.create') }}?empresa_id={{ $emp['id'] }}"
                                       class="btn-t btn-solid">
                                        <i class="bi bi-plus-lg" style="font-size:.72rem"></i> Gerar folha
                                    </a>
                                @else
                                    <a href="{{ route('folhas-salario.index') }}"
                                       class="btn-t btn-outline">
                                        <i class="bi bi-list-ul" style="font-size:.72rem"></i> Ver folhas
                                    </a>
                                @endif
                                <a href="{{ route('recibos.create') }}?empresa_id={{ $emp['id'] }}"
                                   class="btn-t btn-outline">
                                    <i class="bi bi-receipt" style="font-size:.72rem"></i> Recibo
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row">
                        <td colspan="8">
                            <i class="bi bi-buildings"></i>
                            <p>Nenhuma empresa registada ainda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

@endsection