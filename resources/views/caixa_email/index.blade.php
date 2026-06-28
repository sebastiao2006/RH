{{-- resources/views/caixa_email/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Caixa de Email')

@push('styles')

@endpush

@section('content')

<style>
    /* ── Tokens ── */
    :root {
        --ink:       #0f172a;
        --ink-soft:  #64748b;
        --ink-faint: #94a3b8;
        --surface:   #f8fafc;
        --border:    #e2e8f0;
        --white:     #ffffff;

        --blue:      #3b82f6;
        --blue-dim:  #eff6ff;
        --green:     #22c55e;
        --green-dim: #f0fdf4;
        --red:       #ef4444;
        --red-dim:   #fef2f2;
        --amber:     #f59e0b;
        --amber-dim: #fffbeb;
        --violet:    #7c3aed;

        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 14px;
    }

    /* ── Page ── */
    .ce-page {
        background: var(--surface);
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', system-ui, sans-serif;
    }

    /* ── Header ── */
    .ce-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
    }
    .ce-header__eyebrow {
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--blue);
        margin-bottom: .35rem;
    }
    .ce-header__title {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -.02em;
        line-height: 1.1;
        margin: 0;
    }

    /* ── Stat cards ── */
    .ce-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .875rem;
        margin-bottom: 1.75rem;
    }
    @media (max-width: 768px) {
        .ce-stats { grid-template-columns: repeat(2, 1fr); }
    }

    .ce-stat {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.25rem 1.35rem;
        display: flex;
        flex-direction: column;
        gap: .5rem;
        position: relative;
        overflow: hidden;
        transition: box-shadow .15s;
    }
    .ce-stat:hover { box-shadow: 0 4px 20px rgba(0,0,0,.07); }
    .ce-stat::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }
    .ce-stat--total::before  { background: var(--blue); }
    .ce-stat--ok::before     { background: var(--green); }
    .ce-stat--fail::before   { background: var(--red); }
    .ce-stat--today::before  { background: var(--violet); }

    .ce-stat__icon {
        width: 36px; height: 36px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }
    .ce-stat--total .ce-stat__icon  { background: var(--blue-dim);  color: var(--blue); }
    .ce-stat--ok    .ce-stat__icon  { background: var(--green-dim); color: var(--green); }
    .ce-stat--fail  .ce-stat__icon  { background: var(--red-dim);   color: var(--red); }
    .ce-stat--today .ce-stat__icon  { background: #f5f3ff;          color: var(--violet); }

    .ce-stat__value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -.03em;
        line-height: 1;
    }
    .ce-stat__label {
        font-size: .78rem;
        color: var(--ink-soft);
        font-weight: 500;
    }

    /* ── Filter bar ── */
    .ce-filters {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }
    .ce-filters__group {
        display: flex;
        flex-direction: column;
        gap: .3rem;
    }
    .ce-filters__group--search { flex: 1; min-width: 200px; }
    .ce-filters__label {
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ink-faint);
    }
    .ce-filters .input-group-text {
        background: var(--white);
        border-color: var(--border);
        color: var(--ink-faint);
        border-right: none;
    }
    .ce-filters .form-control,
    .ce-filters .form-select {
        border-color: var(--border);
        border-radius: var(--radius-sm) !important;
        font-size: .875rem;
        color: var(--ink);
        box-shadow: none;
    }
    .ce-filters .form-control { border-left: none; }
    .ce-filters .form-control:focus,
    .ce-filters .form-select:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }
    .btn-filter {
        background: var(--blue);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        padding: .5rem 1.1rem;
        font-size: .85rem;
        font-weight: 600;
        display: flex; align-items: center; gap: .4rem;
        transition: background .15s;
        white-space: nowrap;
    }
    .btn-filter:hover { background: #2563eb; color: #fff; }
    .btn-clear {
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--ink-soft);
        border-radius: var(--radius-sm);
        padding: .5rem .85rem;
        font-size: .85rem;
        transition: border-color .15s;
    }
    .btn-clear:hover { border-color: var(--ink-soft); }

    /* ── Table card ── */
    .ce-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    .ce-table { width: 100%; border-collapse: collapse; }
    .ce-table thead tr {
        border-bottom: 1px solid var(--border);
    }
    .ce-table thead th {
        padding: .75rem 1rem;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--ink-faint);
        background: var(--surface);
        white-space: nowrap;
    }
    .ce-table thead th:first-child { padding-left: 1.5rem; }
    .ce-table thead th:last-child  { padding-right: 1.5rem; text-align: center; }

    .ce-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background .1s;
    }
    .ce-table tbody tr:last-child { border-bottom: none; }
    .ce-table tbody tr:hover { background: #fafbff; }

    .ce-table td {
        padding: .9rem 1rem;
        font-size: .875rem;
        color: var(--ink);
        vertical-align: middle;
    }
    .ce-table td:first-child { padding-left: 1.5rem; }
    .ce-table td:last-child  { padding-right: 1.5rem; }

    /* ── Avatar ── */
    .ce-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        color: #fff;
        display: inline-flex;
        align-items: center; justify-content: center;
        font-weight: 700;
        font-size: .82rem;
        flex-shrink: 0;
    }

    .ce-recipient__name {
        font-weight: 600;
        font-size: .875rem;
        color: var(--ink);
        line-height: 1.2;
    }
    .ce-recipient__email {
        font-size: .78rem;
        color: var(--ink-faint);
        margin-top: .1rem;
    }

    /* ── Subject ── */
    .ce-subject__text {
        font-size: .875rem;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 280px;
    }
    .ce-subject__attachment {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        font-size: .72rem;
        color: var(--ink-soft);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 4px;
        padding: .15rem .5rem;
        margin-top: .3rem;
    }

    /* ── Badges ── */
    .ce-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .28rem .7rem;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 600;
        letter-spacing: .01em;
    }
    .ce-badge--tipo   { background: var(--blue-dim);  color: #1d4ed8; }
    .ce-badge--enviado{ background: var(--green-dim); color: #15803d; }
    .ce-badge--falhou { background: var(--red-dim);   color: #b91c1c; }
    .ce-badge--pendente{background: var(--amber-dim); color: #92400e; }

    /* ── Date ── */
    .ce-date__day  { font-size: .82rem; font-weight: 600; color: var(--ink); }
    .ce-date__time { font-size: .75rem; color: var(--ink-faint); }

    /* ── Row ID ── */
    .ce-id {
        font-size: .75rem;
        color: var(--ink-faint);
        font-variant-numeric: tabular-nums;
        font-weight: 600;
    }

    /* ── Actions ── */
    .ce-actions { display: flex; align-items: center; justify-content: center; gap: .4rem; }
    .ce-btn-icon {
        width: 32px; height: 32px;
        border-radius: var(--radius-sm);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .85rem;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--ink-soft);
        transition: all .15s;
        text-decoration: none;
    }
    .ce-btn-icon:hover        { background: var(--blue-dim);  border-color: var(--blue); color: var(--blue); }
    .ce-btn-icon--danger:hover{ background: var(--red-dim);   border-color: var(--red);  color: var(--red); }

    /* ── Empty state ── */
    .ce-empty {
        padding: 5rem 2rem;
        text-align: center;
    }
    .ce-empty__icon {
        width: 64px; height: 64px;
        border-radius: 50%;
        background: var(--surface);
        border: 1px solid var(--border);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        color: var(--ink-faint);
        margin-bottom: 1rem;
    }
    .ce-empty__title { font-size: 1rem; font-weight: 700; color: var(--ink); margin-bottom: .4rem; }
    .ce-empty__sub   { font-size: .85rem; color: var(--ink-faint); }

    /* ── Pagination ── */
    .ce-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .875rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--surface);
    }
    .ce-pagination__info { font-size: .8rem; color: var(--ink-faint); }
</style>
<div class="ce-page">

    {{-- Header --}}
    <div class="ce-header">
        <div>
            <div class="ce-header__eyebrow">Sistema de Comunicações</div>
            <h1 class="ce-header__title">Caixa de Email</h1>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="ce-stats">
        <div class="ce-stat ce-stat--total">
            <div class="ce-stat__icon"><i class="bi bi-envelope"></i></div>
            <div class="ce-stat__value">{{ number_format($totais['total']) }}</div>
            <div class="ce-stat__label">Total enviados</div>
        </div>
        <div class="ce-stat ce-stat--ok">
            <div class="ce-stat__icon"><i class="bi bi-check2-circle"></i></div>
            <div class="ce-stat__value">{{ number_format($totais['enviados']) }}</div>
            <div class="ce-stat__label">Com sucesso</div>
        </div>
        <div class="ce-stat ce-stat--fail">
            <div class="ce-stat__icon"><i class="bi bi-x-circle"></i></div>
            <div class="ce-stat__value">{{ number_format($totais['falhos']) }}</div>
            <div class="ce-stat__label">Falhas de envio</div>
        </div>
        <div class="ce-stat ce-stat--today">
            <div class="ce-stat__icon"><i class="bi bi-calendar-check"></i></div>
            <div class="ce-stat__value">{{ number_format($totais['hoje']) }}</div>
            <div class="ce-stat__label">Enviados hoje</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('caixa-email.index') }}" class="ce-filters">
        <div class="ce-filters__group ce-filters__group--search">
            <span class="ce-filters__label">Pesquisar</span>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input
                    type="text"
                    name="pesquisa"
                    class="form-control"
                    placeholder="Nome, email ou assunto…"
                    value="{{ request('pesquisa') }}"
                >
            </div>
        </div>
        <div class="ce-filters__group">
            <span class="ce-filters__label">Tipo</span>
            <select name="tipo" class="form-select" style="min-width:160px">
                <option value="">Todos os tipos</option>
                @foreach($tipos as $valor => $label)
                    <option value="{{ $valor }}" @selected(request('tipo') === $valor)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="ce-filters__group">
            <span class="ce-filters__label">Estado</span>
            <select name="status" class="form-select" style="min-width:130px">
                <option value="">Todos</option>
                @foreach($statuses as $valor => $label)
                    <option value="{{ $valor }}" @selected(request('status') === $valor)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:.5rem;align-items:flex-end">
            <button type="submit" class="btn-filter">
                <i class="bi bi-funnel"></i> Filtrar
            </button>
            @if(request()->hasAny(['pesquisa','tipo','status']))
                <a href="{{ route('caixa-email.index') }}" class="btn-clear">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>

    {{-- Table --}}
    <div class="ce-card">
        @if($emails->isEmpty())
            <div class="ce-empty">
                <div class="ce-empty__icon"><i class="bi bi-inbox"></i></div>
                <div class="ce-empty__title">Nenhum email encontrado</div>
                <div class="ce-empty__sub">
                    @if(request()->hasAny(['pesquisa','tipo','status']))
                        Ajusta os filtros para ver outros registos.
                    @else
                        Os emails enviados pelo sistema aparecem aqui.
                    @endif
                </div>
            </div>
        @else
            <div class="table-responsive">
                <table class="ce-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Destinatário</th>
                            <th>Assunto</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Data</th>
                            <th>Enviado por</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($emails as $email)
                        <tr>
                            <td><span class="ce-id">{{ $email->id }}</span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.75rem">
                                    <div class="ce-avatar">
                                        {{ strtoupper(substr($email->destinatario_nome ?: $email->destinatario_email, 0, 1)) }}
                                    </div>
                                    <div>
                                        @if($email->destinatario_nome)
                                            <div class="ce-recipient__name">{{ $email->destinatario_nome }}</div>
                                        @endif
                                        <div class="ce-recipient__email">{{ $email->destinatario_email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="ce-subject__text" title="{{ $email->assunto }}">
                                    {{ $email->assunto }}
                                </div>
                                @if($email->nome_anexo)
                                    <div class="ce-subject__attachment">
                                        <i class="bi bi-paperclip"></i>{{ $email->nome_anexo }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="ce-badge ce-badge--tipo">{{ $email->tipo_label }}</span>
                            </td>
                            <td>
                                @php $cor = match($email->status) {
                                    'enviado'  => 'enviado',
                                    'falhou'   => 'falhou',
                                    default    => 'pendente',
                                }; @endphp
                                <span class="ce-badge ce-badge--{{ $cor }}">
                                    @if($email->status === 'enviado')
                                        <i class="bi bi-check2"></i>
                                    @elseif($email->status === 'falhou')
                                        <i class="bi bi-x-lg"></i>
                                    @else
                                        <i class="bi bi-clock"></i>
                                    @endif
                                    {{ $email->status_label }}
                                </span>
                            </td>
                            <td>
                                @if($email->enviado_em)
                                    <div class="ce-date__day">{{ $email->enviado_em->format('d/m/Y') }}</div>
                                    <div class="ce-date__time">{{ $email->enviado_em->format('H:i') }}</div>
                                @else
                                    <span class="ce-date__time">—</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size:.82rem;color:var(--ink-soft)">
                                    {{ optional($email->enviadoPor)->name ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <div class="ce-actions">
                                    <a href="{{ route('caixa-email.show', $email) }}" class="ce-btn-icon" title="Ver detalhe">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('caixa-email.destroy', $email) }}" method="POST" onsubmit="return confirm('Remover este registo?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="ce-btn-icon ce-btn-icon--danger" title="Remover">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($emails->hasPages())
                <div class="ce-pagination">
                    <span class="ce-pagination__info">
                        A mostrar {{ $emails->firstItem() }}–{{ $emails->lastItem() }} de {{ $emails->total() }} emails
                    </span>
                    {{ $emails->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection