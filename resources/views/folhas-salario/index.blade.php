@extends('layouts.app')

@section('title', 'Folhas de Salário')

@section('content')
<style>
    :root {
        --brand:       #0153b4;
        --brand-dark:  #013d87;
        --brand-light: #eff6ff;
        --success:     #16a34a;
        --danger:      #dc2626;
        --surface:     #f0f3f7;
        --border:      #e2e8f0;
        --muted:       #64748b;
        --text:        #0f172a;
        --white:       #ffffff;
        --radius:      10px;
        --shadow:      0 1px 3px rgba(0,0,0,.07), 0 4px 12px rgba(0,0,0,.04);
        --shadow-md:   0 4px 16px rgba(0,0,0,.10);
    }

    body { background: var(--surface); }

    /* ── Wrapper ── */
    .fs-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding: 1.75rem 1.5rem 3rem;
    }

    /* ── Hero header ── */
    .fs-hero {
        background: linear-gradient(135deg, var(--brand) 0%, #0369a1 100%);
        border-radius: 14px;
        padding: 1.5rem 1.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px rgba(1,83,180,.25);
        position: relative;
        overflow: hidden;
    }
    .fs-hero::after {
        content: '';
        position: absolute;
        right: -40px; top: -40px;
        width: 180px; height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        pointer-events: none;
    }
    .fs-hero::before {
        content: '';
        position: absolute;
        right: 60px; bottom: -50px;
        width: 130px; height: 130px;
        border-radius: 50%;
        background: rgba(255,255,255,.04);
        pointer-events: none;
    }
    .fs-hero-left { position: relative; z-index: 1; }
    .fs-hero-title {
        font-size: 1.2rem; font-weight: 800;
        color: #fff; margin: 0;
        letter-spacing: -.02em;
        display: flex; align-items: center; gap: .55rem;
    }
    .fs-hero-title i { font-size: 1.1rem; opacity: .9; }
    .fs-hero-sub {
        font-size: .78rem; color: rgba(255,255,255,.7);
        margin: .25rem 0 0;
    }
    .btn-hero {
        position: relative; z-index: 1;
        background: #fff;
        color: var(--brand);
        border: none;
        border-radius: var(--radius);
        padding: .6rem 1.25rem;
        font-size: .845rem; font-weight: 700;
        cursor: pointer;
        display: inline-flex; align-items: center; gap: .45rem;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0,0,0,.15);
        transition: all .18s;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .btn-hero:hover {
        background: var(--brand-light);
        color: var(--brand-dark);
        box-shadow: 0 4px 12px rgba(0,0,0,.18);
        transform: translateY(-1px);
    }

    /* ── Stats row ── */
    .fs-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
        box-shadow: var(--shadow);
        display: flex; align-items: center; gap: .875rem;
        transition: box-shadow .18s, transform .18s;
    }
    .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .stat-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .stat-label { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); }
    .stat-value { font-size: 1.35rem; font-weight: 800; color: var(--text); line-height: 1.1; }

    /* ── Main card ── */
    .fs-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    .fs-card-header {
        padding: .9rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
        background: #fafbfc;
        gap: 1rem;
    }
    .fs-card-header-left {
        display: flex; align-items: center; gap: .5rem;
        font-size: .875rem; font-weight: 700; color: var(--text);
    }
    .fs-card-header-left i { color: var(--brand); }
    .count-badge {
        background: var(--brand-light); color: var(--brand);
        font-size: .7rem; font-weight: 700;
        padding: .15rem .55rem; border-radius: 20px;
    }

    /* ── Table ── */
    .fs-table { width: 100%; border-collapse: collapse; font-size: .845rem; }
    .fs-table thead th {
        background: var(--brand);
        color: rgba(255,255,255,.88);
        font-size: .68rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .07em;
        padding: .8rem 1rem; border: none; white-space: nowrap;
    }
    .fs-table thead th:first-child { padding-left: 1.5rem; }
    .fs-table thead th:last-child  { padding-right: 1.5rem; text-align: right; }
    .fs-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .12s; }
    .fs-table tbody tr:last-child { border-bottom: none; }
    .fs-table tbody tr:hover td { background: #f8fafc; }
    .fs-table td { padding: .85rem 1rem; vertical-align: middle; color: var(--text); }
    .fs-table td:first-child { padding-left: 1.5rem; }
    .fs-table td:last-child  { padding-right: 1.5rem; }

    /* empresa cell */
    .emp-wrap { display: flex; align-items: center; gap: .6rem; }
    .emp-initial {
        width: 32px; height: 32px; border-radius: 8px;
        background: var(--brand-light); color: var(--brand);
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: .82rem; flex-shrink: 0;
    }
    .emp-name { font-weight: 600; color: var(--text); }

    /* badge mês */
    .badge-mes {
        display: inline-block;
        background: var(--brand-light); color: var(--brand);
        border-radius: 20px; padding: .22rem .75rem;
        font-size: .72rem; font-weight: 700;
        white-space: nowrap;
    }

    /* data */
    .date-main { font-weight: 500; color: var(--text); font-size: .8rem; }
    .date-time  { font-size: .7rem; color: var(--muted); margin-top: .1rem; }

    /* func count */
    .func-count {
        display: inline-flex; align-items: center; gap: .3rem;
        background: #f1f5f9; color: var(--muted);
        border-radius: 6px; padding: .2rem .55rem;
        font-size: .75rem; font-weight: 600;
    }

    /* action buttons */
    .acts { display: flex; align-items: center; justify-content: flex-end; gap: .35rem; flex-wrap: wrap; }
    .btn-act {
        display: inline-flex; align-items: center; gap: .3rem;
        padding: .3rem .65rem; border-radius: 7px;
        font-size: .75rem; font-weight: 600;
        text-decoration: none; cursor: pointer;
        border: 1.5px solid; background: var(--white);
        transition: all .15s; white-space: nowrap;
        color: var(--muted); border-color: var(--border);
    }
    .btn-act:hover          { background: #f8fafc; border-color: #94a3b8; color: var(--text); }
    .btn-act.view:hover     { background: var(--brand-light); border-color: var(--brand); color: var(--brand); }
    .btn-act.pdf:hover      { background: #fef2f2; border-color: #dc2626; color: #dc2626; }
    .btn-act.excel:hover    { background: #f0fdf4; border-color: #16a34a; color: #16a34a; }
    .btn-act.mail:hover     { background: #eff6ff; border-color: #3b82f6; color: #1d4ed8; }
    .btn-act.disabled       { opacity: .4; cursor: not-allowed; pointer-events: none; }
    .divider-v { width: 1px; height: 18px; background: var(--border); flex-shrink: 0; }

    /* empty */
    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state i { font-size: 2.5rem; display: block; margin-bottom: .75rem; opacity: .35; }
    .empty-state p { margin: 0 0 1rem; font-size: .875rem; }

    /* pagination */
    .pag-wrap { padding: .875rem 1.5rem; border-top: 1px solid var(--border); }

    @media (max-width: 900px) {
        .fs-stats { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 580px) {
        .fs-stats { grid-template-columns: 1fr; }
        .fs-hero  { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="fs-wrap">

    {{-- ══ HERO HEADER ══════════════════════════════════════════════ --}}
    <div class="fs-hero">
        <div class="fs-hero-left">
            <h1 class="fs-hero-title">
                <i class="bi bi-file-earmark-text"></i> Folhas de Salário
            </h1>
            <p class="fs-hero-sub">Histórico de todas as folhas geradas</p>
        </div>
        <a href="{{ route('folhas-salario.create') }}" class="btn-hero">
            <i class="bi bi-plus-lg"></i> Nova Folha
        </a>
    </div>

    {{-- ══ STATS ══════════════════════════════════════════════════════ --}}
    <div class="fs-stats">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff">
                <i class="bi bi-file-earmark-text" style="color:var(--brand)"></i>
            </div>
            <div>
                <div class="stat-label">Total de Folhas</div>
                <div class="stat-value">{{ $folhas->total() }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4">
                <i class="bi bi-buildings" style="color:#16a34a"></i>
            </div>
            <div>
                <div class="stat-label">Empresas com Folha</div>
                <div class="stat-value" style="color:#16a34a">
                    {{ $folhas->pluck('empresa_id')->unique()->count() }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fefce8">
                <i class="bi bi-people" style="color:#ca8a04"></i>
            </div>
            <div>
                <div class="stat-label">Total Funcionários</div>
                <div class="stat-value" style="color:#ca8a04">
                    {{ $folhas->sum(fn($f) => $f->itens->count()) }}
                </div>
            </div>
        </div>
    </div>

    {{-- ══ TABELA ══════════════════════════════════════════════════════ --}}
    <div class="fs-card">
        <div class="fs-card-header">
            <div class="fs-card-header-left">
                <i class="bi bi-table"></i> Folhas Geradas
                <span class="count-badge">{{ $folhas->total() }} registo(s)</span>
            </div>
        </div>

        @if($folhas->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p class="fw-semibold" style="color:var(--text)">Nenhuma folha gerada ainda</p>
                <p>Clique em "Nova Folha" para começar</p>
                <a href="{{ route('folhas-salario.create') }}" class="btn-hero"
                   style="display:inline-flex; background:var(--brand); color:#fff; box-shadow:none;">
                    <i class="bi bi-plus-lg"></i> Gerar Primeira Folha
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="fs-table">
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Mês de Referência</th>
                            <th>Gerado em</th>
                            <th class="text-center">Funcionários</th>
                            <th style="text-align:right">Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($folhas as $folha)
                        <tr>
                            {{-- Empresa --}}
                            <td>
                                <div class="emp-wrap">
                                    <div class="emp-initial">
                                        {{ strtoupper(substr($folha->empresa->nome ?? 'E', 0, 1)) }}
                                    </div>
                                    <span class="emp-name">{{ $folha->empresa->nome ?? '—' }}</span>
                                </div>
                            </td>

                            {{-- Mês --}}
                            <td>
                                <span class="badge-mes">
                                    {{ \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y') }}
                                </span>
                            </td>

                            {{-- Data --}}
                            <td>
                                @if($folha->gerado_em)
                                    <div class="date-main">{{ $folha->gerado_em->format('d/m/Y') }}</div>
                                    <div class="date-time">{{ $folha->gerado_em->format('H:i') }}</div>
                                @else
                                    <span style="color:var(--muted)">—</span>
                                @endif
                            </td>

                            {{-- Funcionários --}}
                            <td class="text-center">
                                <span class="func-count">
                                    <i class="bi bi-people" style="font-size:.75rem"></i>
                                    {{ $folha->itens->count() }}
                                </span>
                            </td>

                            {{-- Acções --}}
                            <td>
                                <div class="acts">
                                    <a href="{{ route('folhas-salario.show', $folha->id) }}"
                                       class="btn-act view">
                                        <i class="bi bi-eye"></i> Ver
                                    </a>

                                    <a href="{{ route('folhas-salario.exportar', ['empresa_id'=>$folha->empresa_id,'mes'=>substr($folha->mes,0,7),'formato'=>'pdf']) }}"
                                       class="btn-act pdf" target="_blank">
                                        <i class="bi bi-file-pdf-fill"></i> PDF
                                    </a>

                                    <a href="{{ route('folhas-salario.exportar', ['empresa_id'=>$folha->empresa_id,'mes'=>substr($folha->mes,0,7),'formato'=>'excel']) }}"
                                       class="btn-act excel" target="_blank">
                                        <i class="bi bi-file-excel-fill"></i> Excel
                                    </a>

                                    <div class="divider-v"></div>

                                    @php
                                        $mesFormatado = \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y');
                                        $emailEmpresa = $folha->empresa->email ?? null;
                                    @endphp

                                    <form action="{{ route('empresa.enviar-folha', $folha->empresa_id) }}"
                                          method="POST" style="display:contents"
                                          onsubmit="return confirm('Enviar folha de {{ $mesFormatado }} para {{ $emailEmpresa ?? '(sem e-mail)' }}?')">
                                        @csrf
                                        <input type="hidden" name="folha_id" value="{{ $folha->id }}">
                                        <button type="submit"
                                                class="btn-act mail {{ $emailEmpresa ? '' : 'disabled' }}"
                                                {{ $emailEmpresa ? '' : 'disabled' }}
                                                title="{{ $emailEmpresa ? 'Enviar por e-mail' : 'Empresa sem e-mail' }}">
                                            <i class="bi bi-envelope-arrow-up-fill"></i> Enviar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($folhas->hasPages())
                <div class="pag-wrap">
                    {{ $folhas->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection