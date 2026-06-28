{{-- resources/views/caixa_email/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detalhe do Email')

@section('content')
<style>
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
        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 14px;
    }

    .cs-page {
        background: var(--surface);
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', system-ui, sans-serif;
    }

    /* ── Breadcrumb ── */
    .cs-breadcrumb {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-size: .8rem;
        color: var(--ink-faint);
        margin-bottom: 1.75rem;
    }
    .cs-breadcrumb a {
        color: var(--ink-soft);
        text-decoration: none;
        font-weight: 500;
        transition: color .15s;
    }
    .cs-breadcrumb a:hover { color: var(--blue); }
    .cs-breadcrumb__sep { color: var(--border); }
    .cs-breadcrumb__current { color: var(--ink); font-weight: 600; }

    /* ── Layout ── */
    .cs-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.25rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .cs-layout { grid-template-columns: 1fr; }
    }

    /* ── Card base ── */
    .cs-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    /* ── Email header ── */
    .cs-email-header {
        padding: 1.75rem 1.75rem 1.25rem;
        border-bottom: 1px solid var(--border);
        background: var(--white);
    }
    .cs-avatar {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        color: #fff;
        display: inline-flex;
        align-items: center; justify-content: center;
        font-size: 1.3rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .cs-email-subject {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -.02em;
        line-height: 1.3;
        margin: 0 0 .6rem;
    }
    .cs-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .28rem .75rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .02em;
    }
    .cs-badge--tipo    { background: var(--blue-dim);  color: #1d4ed8; }
    .cs-badge--enviado { background: var(--green-dim); color: #15803d; }
    .cs-badge--falhou  { background: var(--red-dim);   color: #b91c1c; }
    .cs-badge--pendente{ background: var(--amber-dim); color: #92400e; }

    /* ── Meta rows ── */
    .cs-meta { padding: 0 1.75rem; }
    .cs-meta-row {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: .7rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .cs-meta-row:last-child { border-bottom: none; }
    .cs-meta-label {
        width: 110px;
        flex-shrink: 0;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--ink-faint);
        padding-top: 3px;
    }
    .cs-meta-value {
        font-size: .875rem;
        color: var(--ink);
        flex: 1;
        line-height: 1.4;
    }
    .cs-meta-value--soft { color: var(--ink-soft); }

    /* ── Attachment badge ── */
    .cs-attachment {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: .3rem .7rem;
        font-size: .78rem;
        color: var(--ink-soft);
        font-weight: 500;
    }
    .cs-attachment i { color: var(--red); }

    /* ── Body section ── */
    .cs-body-section {
        padding: 1.5rem 1.75rem;
        border-top: 1px solid var(--border);
    }
    .cs-section-label {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--ink-faint);
        margin-bottom: .875rem;
    }
    .cs-email-body {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 1.5rem;
        font-size: .9rem;
        line-height: 1.8;
        color: var(--ink);
    }

    /* ── Error box ── */
    .cs-error-box {
        background: var(--red-dim);
        border: 1px solid #fecaca;
        border-radius: var(--radius-md);
        padding: 1rem 1.25rem;
        display: flex;
        gap: .75rem;
        align-items: flex-start;
    }
    .cs-error-box__icon {
        color: var(--red);
        font-size: 1.1rem;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .cs-error-box__label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #b91c1c;
        margin-bottom: .4rem;
    }
    .cs-error-box code {
        font-size: .82rem;
        color: #991b1b;
        word-break: break-all;
        display: block;
    }

    /* ── Sidebar cards ── */
    .cs-side-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .cs-side-card:last-child { margin-bottom: 0; }
    .cs-side-header {
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--ink-faint);
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .cs-side-body { padding: 1.1rem 1.25rem; }

    /* ── Reference pill ── */
    .cs-ref-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .4rem 0;
        font-size: .82rem;
    }
    .cs-ref-row__key { color: var(--ink-faint); font-weight: 600; }
    .cs-ref-row__val { color: var(--ink); font-weight: 700; }

    /* ── Status indicator ── */
    .cs-status-indicator {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .875rem 1.25rem;
    }
    .cs-status-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .cs-status-dot--enviado  { background: var(--green); box-shadow: 0 0 0 3px var(--green-dim); }
    .cs-status-dot--falhou   { background: var(--red);   box-shadow: 0 0 0 3px var(--red-dim); }
    .cs-status-dot--pendente { background: var(--amber); box-shadow: 0 0 0 3px var(--amber-dim); }
    .cs-status-label { font-size: .875rem; font-weight: 700; color: var(--ink); }
    .cs-status-sub   { font-size: .75rem; color: var(--ink-faint); margin-top: .1rem; }

    /* ── Action buttons ── */
    .cs-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        width: 100%;
        padding: .6rem 1rem;
        border-radius: var(--radius-sm);
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--ink-soft);
        transition: all .15s;
        cursor: pointer;
        margin-bottom: .5rem;
    }
    .cs-btn:last-child { margin-bottom: 0; }
    .cs-btn:hover { background: var(--surface); color: var(--ink); border-color: var(--ink-soft); }
    .cs-btn--danger { color: var(--red); border-color: #fecaca; }
    .cs-btn--danger:hover { background: var(--red-dim); border-color: var(--red); color: var(--red); }
</style>

<div class="cs-page">

    {{-- Breadcrumb --}}
    <div class="cs-breadcrumb">
        <i class="bi bi-envelope"></i>
        <a href="{{ route('caixa-email.index') }}">Caixa de Email</a>
        <span class="cs-breadcrumb__sep">/</span>
        <span class="cs-breadcrumb__current">Email #{{ $caixaEmail->id }}</span>
    </div>

    <div class="cs-layout">

        {{-- Main column --}}
        <div>
            <div class="cs-card">

                {{-- Email header --}}
                <div class="cs-email-header">
                    <div style="display:flex;align-items:flex-start;gap:1rem">
                        <div class="cs-avatar">
                            {{ strtoupper(substr($caixaEmail->destinatario_nome ?: $caixaEmail->destinatario_email, 0, 1)) }}
                        </div>
                        <div style="flex:1">
                            <h1 class="cs-email-subject">{{ $caixaEmail->assunto }}</h1>
                            <div style="display:flex;flex-wrap:wrap;gap:.4rem">
                                <span class="cs-badge cs-badge--tipo">{{ $caixaEmail->tipo_label }}</span>
                                @php $statusClass = match($caixaEmail->status) {
                                    'enviado'  => 'enviado',
                                    'falhou'   => 'falhou',
                                    default    => 'pendente',
                                }; @endphp
                                <span class="cs-badge cs-badge--{{ $statusClass }}">
                                    @if($caixaEmail->status === 'enviado')
                                        <i class="bi bi-check2"></i>
                                    @elseif($caixaEmail->status === 'falhou')
                                        <i class="bi bi-x-lg"></i>
                                    @else
                                        <i class="bi bi-clock"></i>
                                    @endif
                                    {{ $caixaEmail->status_label }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Meta rows --}}
                <div class="cs-meta">
                    <div class="cs-meta-row">
                        <span class="cs-meta-label">Para</span>
                        <span class="cs-meta-value">
                            @if($caixaEmail->destinatario_nome)
                                <strong>{{ $caixaEmail->destinatario_nome }}</strong>
                                <span class="cs-meta-value--soft"> &lt;{{ $caixaEmail->destinatario_email }}&gt;</span>
                            @else
                                {{ $caixaEmail->destinatario_email }}
                            @endif
                        </span>
                    </div>
                    <div class="cs-meta-row">
                        <span class="cs-meta-label">Data</span>
                        <span class="cs-meta-value">
                            @if($caixaEmail->enviado_em)
                                {{ $caixaEmail->enviado_em->format('d \d\e F \d\e Y \à\s H:i') }}
                                <span class="cs-meta-value--soft" style="font-size:.8rem;margin-left:.5rem">
                                    {{ $caixaEmail->enviado_em->diffForHumans() }}
                                </span>
                            @else
                                <span class="cs-meta-value--soft">—</span>
                            @endif
                        </span>
                    </div>
                    @if($caixaEmail->enviadoPor)
                    <div class="cs-meta-row">
                        <span class="cs-meta-label">Enviado por</span>
                        <span class="cs-meta-value">{{ $caixaEmail->enviadoPor->name }}</span>
                    </div>
                    @endif
                    @if($caixaEmail->nome_anexo)
                    <div class="cs-meta-row">
                        <span class="cs-meta-label">Anexo</span>
                        <span class="cs-meta-value">
                            <span class="cs-attachment">
                                <i class="bi bi-file-earmark-pdf"></i>
                                {{ $caixaEmail->nome_anexo }}
                            </span>
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Body --}}
                @if($caixaEmail->corpo)
                <div class="cs-body-section">
                    <div class="cs-section-label">Conteúdo do Email</div>
                    <div class="cs-email-body">
                        {!! $caixaEmail->corpo !!}
                    </div>
                </div>
                @endif

                {{-- Error --}}
                @if($caixaEmail->status === 'falhou' && $caixaEmail->erro)
                <div class="cs-body-section" style="padding-top:0">
                    <div class="cs-error-box">
                        <div class="cs-error-box__icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <div>
                            <div class="cs-error-box__label">Motivo da Falha</div>
                            <code>{{ $caixaEmail->erro }}</code>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>

        {{-- Sidebar --}}
        <div>

            {{-- Status card --}}
            <div class="cs-side-card">
                <div class="cs-side-header">
                    <i class="bi bi-activity"></i> Estado do Envio
                </div>
                <div class="cs-status-indicator">
                    <div class="cs-status-dot cs-status-dot--{{ $statusClass }}"></div>
                    <div>
                        <div class="cs-status-label">{{ $caixaEmail->status_label }}</div>
                        <div class="cs-status-sub">
                            @if($caixaEmail->enviado_em)
                                {{ $caixaEmail->enviado_em->format('d/m/Y H:i') }}
                            @else
                                Sem data de envio
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Reference --}}
            @if($caixaEmail->referencia)
            <div class="cs-side-card">
                <div class="cs-side-header">
                    <i class="bi bi-link-45deg"></i> Documento Relacionado
                </div>
                <div class="cs-side-body">
                    <div class="cs-ref-row">
                        <span class="cs-ref-row__key">Tipo</span>
                        <span class="cs-ref-row__val">{{ class_basename($caixaEmail->referencia_type) }}</span>
                    </div>
                    <div class="cs-ref-row">
                        <span class="cs-ref-row__key">ID</span>
                        <span class="cs-ref-row__val">#{{ $caixaEmail->referencia_id }}</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Actions --}}
            <div class="cs-side-card">
                <div class="cs-side-header">
                    <i class="bi bi-sliders"></i> Ações
                </div>
                <div class="cs-side-body">
                    <a href="{{ route('caixa-email.index') }}" class="cs-btn">
                        <i class="bi bi-arrow-left"></i> Voltar à Caixa
                    </a>
                    <form
                        action="{{ route('caixa-email.destroy', $caixaEmail) }}"
                        method="POST"
                        onsubmit="return confirm('Tem a certeza que pretende remover este registo?')"
                    >
                        @csrf @method('DELETE')
                        <button type="submit" class="cs-btn cs-btn--danger">
                            <i class="bi bi-trash"></i> Remover Registo
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection