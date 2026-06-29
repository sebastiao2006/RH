@extends('layouts.app')

@section('title', 'Agendamentos de Envio')

@push('styles')

@endpush

@section('content')
<style>
    /* ── Tokens ─────────────────────────────────────── */
    :root {
        --ag-bg:          #F0F4F9;
        --ag-surface:     #FFFFFF;
        --ag-border:      #E2E8F0;
        --ag-navy:        #1a3c5e;
        --ag-navy-light:  #2a5080;
        --ag-accent:      #3B82F6;
        --ag-green:       #10B981;
        --ag-red:         #EF4444;
        --ag-amber:       #F59E0B;
        --ag-text:        #1E293B;
        --ag-muted:       #64748B;
        --ag-subtle:      #94A3B8;
        --ag-row-alt:     #F8FAFC;
        --ag-radius:      10px;
        --ag-radius-sm:   6px;
        --ag-shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        --ag-font:        'Inter', system-ui, sans-serif;
    }

    /* ── Página ─────────────────────────────────────── */
    .ag-page {
        font-family: var(--ag-font);
        padding: 2rem 2rem 3rem;
        background: var(--ag-bg);
        min-height: 100vh;
    }

    /* ── Cabeçalho ──────────────────────────────────── */
    .ag-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 1.75rem;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .ag-header__left {}
    .ag-eyebrow {
        display: flex;
        align-items: center;
        gap: .45rem;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ag-accent);
        margin-bottom: .35rem;
    }
    .ag-eyebrow svg { width: 14px; height: 14px; }
    .ag-title {
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--ag-text);
        letter-spacing: -.02em;
        margin: 0 0 .2rem;
    }
    .ag-subtitle {
        font-size: .83rem;
        color: var(--ag-muted);
        margin: 0;
    }

    /* ── Botão principal ────────────────────────────── */
    .ag-btn-new {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .6rem 1.2rem;
        background: var(--ag-navy);
        color: #fff;
        border-radius: var(--ag-radius-sm);
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        transition: background .15s, transform .1s, box-shadow .15s;
        box-shadow: 0 2px 6px rgba(26,60,94,.25);
        white-space: nowrap;
        border: none;
        cursor: pointer;
    }
    .ag-btn-new:hover {
        background: var(--ag-navy-light);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(26,60,94,.3);
        color: #fff;
        text-decoration: none;
    }
    .ag-btn-new svg { width: 16px; height: 16px; }

    /* ── Alerta ─────────────────────────────────────── */
    .ag-alert {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .85rem 1.1rem;
        border-radius: var(--ag-radius-sm);
        font-size: .85rem;
        margin-bottom: 1.25rem;
        animation: ag-fadein .3s ease;
    }
    .ag-alert--success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }
    .ag-alert__close {
        margin-left: auto;
        background: none;
        border: none;
        cursor: pointer;
        color: inherit;
        opacity: .6;
        font-size: 1rem;
        line-height: 1;
        padding: 0;
    }
    .ag-alert__close:hover { opacity: 1; }

    /* ── Card da tabela ─────────────────────────────── */
    .ag-card {
        background: var(--ag-surface);
        border-radius: var(--ag-radius);
        box-shadow: var(--ag-shadow);
        border: 1px solid var(--ag-border);
        overflow: hidden;
    }

    /* ── Tabela ─────────────────────────────────────── */
    .ag-table-wrap { overflow-x: auto; }
    .ag-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .83rem;
        color: var(--ag-text);
    }

    /* Cabeçalho da tabela */
    .ag-table thead tr {
        background: var(--ag-navy);
    }
    .ag-table thead th {
        padding: .85rem 1rem;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: rgba(255,255,255,.75);
        text-align: left;
        white-space: nowrap;
        border: none;
    }
    .ag-table thead th.center { text-align: center; }

    /* Linhas */
    .ag-table tbody tr {
        border-bottom: 1px solid var(--ag-border);
        transition: background .12s;
    }
    .ag-table tbody tr:last-child { border-bottom: none; }
    .ag-table tbody tr:nth-child(even) { background: var(--ag-row-alt); }
    .ag-table tbody tr:hover { background: #EFF6FF; }

    .ag-table td {
        padding: .8rem 1rem;
        vertical-align: middle;
        border: none;
    }
    .ag-table td.center { text-align: center; }

    /* Empresa */
    .ag-cell-empresa {
        font-weight: 600;
        color: var(--ag-text);
    }

    /* Badges tipo */
    .ag-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .25rem .65rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .03em;
    }
    .ag-badge--folha  { background: #DBEAFE; color: #1D4ED8; }
    .ag-badge--recibo { background: #D1FAE5; color: #065F46; }
    .ag-badge svg { width: 11px; height: 11px; }

    /* Dia */
    .ag-dia {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--ag-navy);
        color: #fff;
        font-weight: 700;
        font-size: .85rem;
    }

    /* Emails */
    .ag-email {
        max-width: 200px;
        color: var(--ag-muted);
        word-break: break-all;
        font-size: .78rem;
        font-family: 'SF Mono', 'Fira Code', monospace;
    }

    /* Formato */
    .ag-formato {
        display: inline-block;
        padding: .2rem .55rem;
        border-radius: var(--ag-radius-sm);
        background: #F1F5F9;
        color: var(--ag-navy);
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        border: 1px solid var(--ag-border);
    }

    /* Toggle switch */
    .ag-switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
        flex-shrink: 0;
    }
    .ag-switch input { opacity: 0; width: 0; height: 0; }
    .ag-switch__track {
        position: absolute;
        inset: 0;
        background: #CBD5E1;
        border-radius: 999px;
        cursor: pointer;
        transition: background .2s;
    }
    .ag-switch__track::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff;
        top: 3px;
        left: 3px;
        transition: transform .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }
    .ag-switch input:checked + .ag-switch__track { background: var(--ag-green); }
    .ag-switch input:checked + .ag-switch__track::after { transform: translateX(18px); }

    /* Data do último envio */
    .ag-date {
        font-size: .78rem;
        color: var(--ag-muted);
        white-space: nowrap;
    }
    .ag-date strong {
        display: block;
        color: var(--ag-text);
        font-weight: 600;
        font-size: .82rem;
    }

    /* Erro */
    .ag-error {
        display: flex;
        align-items: flex-start;
        gap: .35rem;
        color: var(--ag-red);
        font-size: .77rem;
        max-width: 190px;
    }
    .ag-error svg { flex-shrink: 0; width: 13px; height: 13px; margin-top: 2px; }
    .ag-no-error { color: var(--ag-subtle); font-size: .82rem; }

    /* Ações */
    .ag-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
    }
    .ag-btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: var(--ag-radius-sm);
        border: 1px solid var(--ag-border);
        background: transparent;
        cursor: pointer;
        transition: background .12s, border-color .12s, color .12s;
        text-decoration: none;
        color: var(--ag-muted);
    }
    .ag-btn-icon svg { width: 14px; height: 14px; }
    .ag-btn-icon:hover { text-decoration: none; }
    .ag-btn-icon--edit:hover  { background: #EFF6FF; border-color: var(--ag-accent); color: var(--ag-accent); }
    .ag-btn-icon--del:hover   { background: #FEF2F2; border-color: var(--ag-red);    color: var(--ag-red);    }

    /* Estado vazio */
    .ag-empty {
        padding: 4rem 2rem;
        text-align: center;
        color: var(--ag-muted);
    }
    .ag-empty__icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 1rem;
        background: #F1F5F9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ag-empty__icon svg { width: 24px; height: 24px; color: var(--ag-subtle); }
    .ag-empty h3 {
        font-size: .95rem;
        font-weight: 600;
        color: var(--ag-text);
        margin: 0 0 .35rem;
    }
    .ag-empty p { font-size: .83rem; margin: 0 0 1.25rem; }

    /* Paginação */
    .ag-pagination {
        padding: .9rem 1.25rem;
        border-top: 1px solid var(--ag-border);
        display: flex;
        justify-content: flex-end;
        background: #FAFBFD;
    }

    /* Animação */
    @keyframes ag-fadein {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .ag-page { padding: 1rem; }
        .ag-title { font-size: 1.2rem; }
        .ag-table thead th:nth-child(4),
        .ag-table td:nth-child(4),
        .ag-table thead th:nth-child(8),
        .ag-table td:nth-child(8) { display: none; }
    }
</style>
<div class="ag-page">

    {{-- Cabeçalho --}}
    <div class="ag-header">
        <div class="ag-header__left">
            <div class="ag-eyebrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                Automações
            </div>
            <h1 class="ag-title">Agendamentos de Envio</h1>
            <p class="ag-subtitle">Envio automático mensal de folhas de salário e recibos</p>
        </div>
        <a href="{{ route('agendamentos.create') }}" class="ag-btn-new">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Novo Agendamento
        </a>
    </div>

    {{-- Alerta de sucesso --}}
    @if(session('success'))
    <div class="ag-alert ag-alert--success" id="ag-alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        {{ session('success') }}
        <button class="ag-alert__close" onclick="this.closest('.ag-alert').remove()">✕</button>
    </div>
    @endif

    {{-- Tabela --}}
    <div class="ag-card">
        <div class="ag-table-wrap">
            <table class="ag-table">
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th class="center">Tipo</th>
                        <th class="center">Dia</th>
                        <th>Email(s)</th>
                        <th class="center">Formato</th>
                        <th class="center">Ativo</th>
                        <th>Último Envio</th>
                        <th>Último Erro</th>
                        <th class="center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendamentos as $ag)
                    <tr>

                        {{-- Empresa --}}
                        <td>
                            <span class="ag-cell-empresa">{{ $ag->empresa->nome }}</span>
                        </td>

                        {{-- Tipo --}}
                        <td class="center">
                            @if($ag->tipo === 'folha')
                                <span class="ag-badge ag-badge--folha">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                    </svg>
                                    Folha
                                </span>
                            @else
                                <span class="ag-badge ag-badge--recibo">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polyline points="9 11 12 14 22 4"/>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                    </svg>
                                    Recibo
                                </span>
                            @endif
                        </td>

                        {{-- Dia --}}
                        <td class="center">
                            <span class="ag-dia">{{ $ag->dia_envio }}</span>
                        </td>

                        {{-- Emails --}}
                        <td>
                            <span class="ag-email">{{ $ag->email_destino }}</span>
                        </td>

                        {{-- Formato --}}
                        <td class="center">
                            @if($ag->tipo === 'folha')
                                <span class="ag-formato">{{ $ag->formato }}</span>
                            @else
                                <span class="ag-no-error">—</span>
                            @endif
                        </td>

                        {{-- Toggle ativo --}}
                        <td class="center">
                            <label class="ag-switch">
                                <input type="checkbox"
                                       class="toggle-ativo"
                                       data-id="{{ $ag->id }}"
                                       {{ $ag->ativo ? 'checked' : '' }}>
                                <span class="ag-switch__track"></span>
                            </label>
                        </td>

                        {{-- Último envio --}}
                        <td>
                            @if($ag->ultimo_envio)
                                <span class="ag-date">
                                    <strong>{{ $ag->ultimo_envio->format('d/m/Y') }}</strong>
                                    {{ $ag->ultimo_envio->format('H:i') }}
                                </span>
                            @else
                                <span class="ag-no-error">Nunca enviado</span>
                            @endif
                        </td>

                        {{-- Último erro --}}
                        <td>
                            @if($ag->ultimo_erro)
                                <span class="ag-error" title="{{ $ag->ultimo_erro }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="12"/>
                                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    {{ Str::limit($ag->ultimo_erro, 45) }}
                                </span>
                            @else
                                <span class="ag-no-error">—</span>
                            @endif
                        </td>

                        {{-- Ações --}}
                        <td>
                            <div class="ag-actions">
                                <a href="{{ route('agendamentos.edit', $ag->id) }}"
                                   class="ag-btn-icon ag-btn-icon--edit"
                                   title="Editar">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('agendamentos.destroy', $ag->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Eliminar este agendamento?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="ag-btn-icon ag-btn-icon--del"
                                            title="Eliminar">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6M14 11v6"/>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="ag-empty">
                                <div class="ag-empty__icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </div>
                                <h3>Nenhum agendamento criado</h3>
                                <p>Configure o envio automático de folhas e recibos mensais.</p>
                                <a href="{{ route('agendamentos.create') }}" class="ag-btn-new" style="margin:0 auto">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                    Criar primeiro agendamento
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($agendamentos->hasPages())
        <div class="ag-pagination">
            {{ $agendamentos->links() }}
        </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
document.querySelectorAll('.toggle-ativo').forEach(cb => {
    cb.addEventListener('change', function () {
        fetch(`/agendamentos/${this.dataset.id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(r => r.json())
        .then(d => { this.checked = d.ativo; });
    });
});
</script>
@endpush
@endsection