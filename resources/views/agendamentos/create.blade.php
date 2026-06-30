@extends('layouts.app')

@section('title', 'Novo Agendamento')

@section('content')
<style>
:root {
    --navy:      #1a3c5e;
    --navy-lt:   #1e4d7a;
    --accent:    #3B82F6;
    --green:     #10B981;
    --red:       #EF4444;
    --bg:        #f0f4f8;
    --surface:   #ffffff;
    --border:    #e2e8f0;
    --text:      #1e293b;
    --muted:     #64748b;
    --subtle:    #94a3b8;
    --r:         8px;
    --shadow:    0 1px 3px rgba(0,0,0,.06), 0 4px 12px rgba(0,0,0,.05);
}
* { box-sizing: border-box; }

.ag-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 1.75rem 2rem 3rem;
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--text);
}

/* ── Cabeçalho ── */
.ag-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1.75rem;
    gap: 1rem;
}
.ag-title-group {}
.ag-title {
    display: flex; align-items: center; gap: .6rem;
    font-size: 1.25rem; font-weight: 700; color: var(--text);
    margin: 0 0 .2rem;
}
.ag-title svg { color: var(--accent); width: 20px; height: 20px; }
.ag-subtitle { font-size: .82rem; color: var(--muted); margin: 0; }
.ag-back-btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .45rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    background: var(--surface);
    color: var(--muted);
    font-size: .82rem; font-weight: 600;
    text-decoration: none;
    transition: all .15s;
    white-space: nowrap;
    box-shadow: var(--shadow);
}
.ag-back-btn:hover { border-color: var(--accent); color: var(--accent); text-decoration: none; }
.ag-back-btn svg { width: 14px; height: 14px; }

/* ── Stepper ── */
.ag-stepper {
    display: flex;
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    overflow: hidden;
    margin-bottom: 1.75rem;
    background: var(--surface);
    box-shadow: var(--shadow);
}
.ag-step {
    flex: 1;
    display: flex; align-items: center; gap: .75rem;
    padding: 1rem 1.5rem;
    font-size: .82rem; font-weight: 600;
    color: var(--subtle);
    border-right: 1.5px solid var(--border);
    position: relative;
    background: var(--surface);
}
.ag-step:last-child { border-right: none; }
.ag-step--active {
    background: var(--navy);
    color: #fff;
}
.ag-step--done {
    color: var(--muted);
    background: #f8fafc;
}
.ag-step__num {
    width: 28px; height: 28px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 800;
    flex-shrink: 0;
    background: rgba(255,255,255,.18);
    color: #fff;
    border: 2px solid rgba(255,255,255,.35);
}
.ag-step--done .ag-step__num {
    background: #e2e8f0;
    color: var(--muted);
    border-color: var(--border);
}
.ag-step--pending .ag-step__num {
    background: #f1f5f9;
    color: var(--subtle);
    border-color: var(--border);
}
.ag-step--active .ag-step__num {
    background: rgba(255,255,255,.2);
    color: #fff;
    border-color: rgba(255,255,255,.4);
}

/* ── Alerta ── */
.ag-alert {
    display: flex; align-items: flex-start; gap: .7rem;
    padding: .9rem 1.1rem;
    border-radius: var(--r);
    font-size: .82rem;
    margin-bottom: 1.25rem;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}
.ag-alert svg { width: 15px; height: 15px; flex-shrink: 0; margin-top: 2px; }
.ag-alert ul { margin: 0; padding-left: 1rem; }
.ag-alert ul li { margin-bottom: .1rem; }

/* ── Cards ── */
.ag-card {
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    box-shadow: var(--shadow);
    margin-bottom: 1.25rem;
    overflow: hidden;
}
.ag-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.5rem;
    border-bottom: 1.5px solid var(--border);
}
.ag-card-title {
    display: flex; align-items: center; gap: .5rem;
    font-size: .88rem; font-weight: 700; color: var(--accent);
}
.ag-card-title svg { width: 16px; height: 16px; }
.ag-card-body { padding: 1.5rem; }

/* ── Grid de campos ── */
.ag-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
.ag-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
.ag-grid-1 { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
.ag-col-2  { grid-column: span 2; }
.ag-col-3  { grid-column: span 3; }

/* ── Labels e inputs ── */
.ag-label {
    display: block;
    font-size: .68rem; font-weight: 700;
    letter-spacing: .07em; text-transform: uppercase;
    color: var(--muted);
    margin-bottom: .45rem;
}
.ag-label .req { color: var(--red); margin-left: 2px; }

.ag-input, .ag-select {
    width: 100%;
    padding: .6rem .9rem;
    font-size: .875rem;
    color: var(--text);
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    appearance: none; -webkit-appearance: none;
    font-family: inherit;
}
.ag-input::placeholder { color: var(--subtle); }
.ag-input:focus, .ag-select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,.12);
}
.ag-input.is-invalid, .ag-select.is-invalid { border-color: var(--red); }

.ag-select-wrap { position: relative; }
.ag-select-wrap::after {
    content: '';
    position: absolute; right: .9rem; top: 50%;
    transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 6px solid var(--muted);
    pointer-events: none;
}
.ag-select-wrap .ag-select { padding-right: 2.5rem; cursor: pointer; }

/* Input com prefixo */
.ag-input-group { display: flex; }
.ag-input-prefix {
    display: flex; align-items: center; justify-content: center;
    padding: 0 .75rem;
    background: #f1f5f9;
    border: 1.5px solid var(--border);
    border-right: none;
    border-radius: var(--r) 0 0 var(--r);
    font-size: .78rem; font-weight: 700;
    color: var(--muted);
    white-space: nowrap;
}
.ag-input-group .ag-input {
    border-radius: 0 var(--r) var(--r) 0;
    flex: 1;
}

.ag-hint { font-size: .74rem; color: var(--muted); margin-top: .35rem; font-style: italic; }
.ag-invalid { font-size: .75rem; color: var(--red); margin-top: .3rem; }

/* ── Radio cards horizontais ── */
.ag-radio-row { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
.ag-radio-card { position: relative; }
.ag-radio-card input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.ag-radio-card__label {
    display: flex; align-items: center; gap: .9rem;
    padding: .9rem 1.1rem;
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    cursor: pointer;
    background: var(--surface);
    transition: all .15s;
}
.ag-radio-card__label:hover { border-color: var(--accent); background: #eff6ff; }
.ag-radio-card input:checked + .ag-radio-card__label {
    border-color: var(--navy);
    background: #eff6ff;
    box-shadow: 0 0 0 3px rgba(26,60,94,.08);
}
.ag-radio-card__icon {
    width: 40px; height: 40px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.ag-radio-card__icon--folha  { background: #dbeafe; color: #1d4ed8; }
.ag-radio-card__icon--recibo { background: #d1fae5; color: #065f46; }
.ag-radio-card__icon svg { width: 20px; height: 20px; display: block; }
.ag-radio-card__title { font-size: .84rem; font-weight: 700; color: var(--text); display: block; }
.ag-radio-card__desc  { font-size: .73rem; color: var(--muted); display: block; margin-top: .1rem; }

/* ── Format pills ── */
.ag-pills { display: flex; gap: .5rem; flex-wrap: wrap; }
.ag-pill { position: relative; }
.ag-pill input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.ag-pill__label {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .4rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 999px;
    font-size: .78rem; font-weight: 600;
    color: var(--muted); cursor: pointer; background: #f8fafc;
    transition: all .15s;
}
.ag-pill__label:hover { border-color: var(--accent); color: var(--accent); }
.ag-pill input:checked + .ag-pill__label { background: var(--navy); border-color: var(--navy); color: #fff; }
.ag-pill__label svg { width: 13px; height: 13px; }

/* ── Toggle ── */
.ag-toggle-row {
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
}
.ag-toggle-title { font-size: .875rem; font-weight: 600; color: var(--text); display: block; }
.ag-toggle-desc  { font-size: .75rem; color: var(--muted); margin-top: .15rem; display: block; }
.ag-switch { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
.ag-switch input { opacity: 0; width: 0; height: 0; }
.ag-switch__track { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; cursor: pointer; transition: background .2s; }
.ag-switch__track::after {
    content: ''; position: absolute;
    width: 20px; height: 20px; border-radius: 50%;
    background: #fff; top: 3px; left: 3px;
    transition: transform .2s;
    box-shadow: 0 1px 4px rgba(0,0,0,.2);
}
.ag-switch input:checked + .ag-switch__track { background: var(--green); }
.ag-switch input:checked + .ag-switch__track::after { transform: translateX(22px); }

/* ── Rodapé ── */
.ag-footer {
    display: flex; align-items: center; gap: .65rem;
    padding-top: .5rem;
}
.ag-btn {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .6rem 1.25rem;
    border-radius: var(--r);
    font-size: .84rem; font-weight: 700;
    cursor: pointer; border: none;
    text-decoration: none;
    transition: all .15s;
    font-family: inherit;
    white-space: nowrap;
}
.ag-btn svg { width: 15px; height: 15px; }
.ag-btn--primary { background: var(--navy); color: #fff; box-shadow: 0 2px 6px rgba(26,60,94,.25); }
.ag-btn--primary:hover { background: var(--navy-lt); color: #fff; text-decoration: none; transform: translateY(-1px); }
.ag-btn--green { background: var(--green); color: #fff; box-shadow: 0 2px 6px rgba(16,185,129,.25); }
.ag-btn--green:hover { background: #059669; color: #fff; text-decoration: none; }
.ag-btn--ghost { background: var(--surface); color: var(--muted); border: 1.5px solid var(--border); }
.ag-btn--ghost:hover { background: #f1f5f9; color: var(--text); text-decoration: none; }

/* ── Dia badge ── */
.ag-dia-wrap { display: flex; align-items: center; gap: .75rem; }
.ag-dia-badge {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 44px; height: 38px; padding: 0 .6rem;
    border-radius: var(--r);
    background: var(--navy); color: #fff;
    font-weight: 800; font-size: 1.05rem;
}
.ag-dia-input { max-width: 110px; }

@media (max-width: 700px) {
    .ag-wrap { padding: 1rem 1rem 2.5rem; }
    .ag-grid-3, .ag-grid-2 { grid-template-columns: 1fr; }
    .ag-col-2, .ag-col-3 { grid-column: span 1; }
    .ag-radio-row { grid-template-columns: 1fr; }
    .ag-stepper { flex-direction: column; }
    .ag-step { border-right: none; border-bottom: 1.5px solid var(--border); }
    .ag-step:last-child { border-bottom: none; }
    .ag-footer { flex-direction: column-reverse; }
    .ag-btn { width: 100%; justify-content: center; }
}
</style>

<div class="ag-wrap">

    {{-- Topo --}}
    <div class="ag-top">
        <div class="ag-title-group">
            <h1 class="ag-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Novo Agendamento
            </h1>
            <p class="ag-subtitle">Configure o envio automático mensal de documentos</p>
        </div>
        <a href="{{ route('agendamentos.index') }}" class="ag-back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            Voltar
        </a>
    </div>

    {{-- Stepper --}}
    <div class="ag-stepper">
{{--         <div class="ag-step ag-step--done">
            <div class="ag-step__num">1</div>
            Seleccionar Empresa
        </div> --}}
        <div class="ag-step ag-step--active">
            <div class="ag-step__num">2</div>
            Configurar Agendamento
        </div>
        <div class="ag-step ag-step--pending">
            <div class="ag-step__num">3</div>
            Confirmar
        </div>
    </div>

    @if($errors->any())
    <div class="ag-alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('agendamentos.store') }}" method="POST" novalidate>
        @csrf

        {{-- Card 1: Empresa --}}
        <div class="ag-card">
            <div class="ag-card-header">
                <div class="ag-card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Empresa Destinatária
                </div>
            </div>
            <div class="ag-card-body">
                <div class="ag-grid-2">
                    <div>
                        <label class="ag-label" for="empresa_id">Empresa <span class="req">*</span></label>
                        <div class="ag-select-wrap">
                            <select id="empresa_id" name="empresa_id" class="ag-select @error('empresa_id') is-invalid @enderror" required>
                                <option value="">Seleccione uma empresa…</option>
                                @foreach($empresas as $emp)
                                    <option value="{{ $emp->id }}" {{ old('empresa_id') == $emp->id ? 'selected' : '' }}>{{ $emp->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('empresa_id')<div class="ag-invalid">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="ag-label" for="email_destino">Email(s) de destino <span class="req">*</span></label>
                        <input type="text" id="email_destino" name="email_destino"
                               class="ag-input @error('email_destino') is-invalid @enderror"
                               value="{{ old('email_destino') }}"
                               placeholder="gestao@empresa.com, rh@empresa.com">
                        <div class="ag-hint">Separe vários emails com vírgula.</div>
                        @error('email_destino')<div class="ag-invalid">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Período --}}
        <div class="ag-card">
            <div class="ag-card-header">
                <div class="ag-card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Período de Envio
                </div>
            </div>
            <div class="ag-card-body">
                <div class="ag-grid-3">
                    <div>
                        <label class="ag-label" for="dia_envio">Dia do mês <span class="req">*</span></label>
                        <div class="ag-dia-wrap">
                            <input type="number" id="dia_envio" name="dia_envio" min="1" max="31"
                                   class="ag-input ag-dia-input @error('dia_envio') is-invalid @enderror"
                                   value="{{ old('dia_envio', 1) }}" required>
                            <span class="ag-dia-badge" id="dia-num">{{ old('dia_envio', 1) }}</span>
                        </div>
                        <div class="ag-hint">Use 31 para o último dia do mês.</div>
                        @error('dia_envio')<div class="ag-invalid">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="ag-label" for="hora_envio">Hora de envio <span class="req">*</span></label>
                        <input type="time" id="hora_envio" name="hora_envio"
                               class="ag-input @error('hora_envio') is-invalid @enderror"
                               value="{{ old('hora_envio', '08:00') }}" required>
                        <div class="ag-hint">Hora exacta do disparo automático.</div>
                        @error('hora_envio')<div class="ag-invalid">{{ $message }}</div>@enderror
                    </div>
                    <div style="display:flex;align-items:flex-end;">
                        <div style="width:100%;">
                            <label class="ag-label">Estado</label>
                            <div class="ag-toggle-row" style="padding:.6rem .9rem;border:1.5px solid var(--border);border-radius:var(--r);background:#f8fafc;">
                                <div>
                                    <span class="ag-toggle-title">Agendamento activo</span>
                                    <span class="ag-toggle-desc">Suspende o envio se desligado</span>
                                </div>
                                <label class="ag-switch">
                                    <input type="checkbox" name="ativo" id="ativo" value="1" {{ old('ativo', '1') ? 'checked' : '' }}>
                                    <span class="ag-switch__track"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Documento --}}
        <div class="ag-card">
            <div class="ag-card-header">
                <div class="ag-card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Documento a Enviar
                </div>
            </div>
            <div class="ag-card-body">
                <div style="margin-bottom:1.25rem;">
                    <label class="ag-label">Tipo de documento <span class="req">*</span></label>
                    <div class="ag-radio-row">
                        <div class="ag-radio-card">
                            <input type="radio" id="tipoFolha" name="tipo" value="folha" {{ old('tipo', 'folha') === 'folha' ? 'checked' : '' }}>
                            <label class="ag-radio-card__label" for="tipoFolha">
                                <span class="ag-radio-card__icon ag-radio-card__icon--folha">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                </span>
                                <span>
                                    <span class="ag-radio-card__title">Folha de Salário</span>
                                    <span class="ag-radio-card__desc">Resumo mensal de todos os funcionários</span>
                                </span>
                            </label>
                        </div>
                        <div class="ag-radio-card">
                            <input type="radio" id="tipoRecibo" name="tipo" value="recibo" {{ old('tipo') === 'recibo' ? 'checked' : '' }}>
                            <label class="ag-radio-card__label" for="tipoRecibo">
                                <span class="ag-radio-card__icon ag-radio-card__icon--recibo">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                </span>
                                <span>
                                    <span class="ag-radio-card__title">Recibos</span>
                                    <span class="ag-radio-card__desc">Um recibo individual por funcionário</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div id="bloco-formato">
                    <label class="ag-label">Formato do ficheiro</label>
                    <div class="ag-pills">
                        <div class="ag-pill">
                            <input type="radio" id="fmtPdf" name="formato" value="pdf" {{ old('formato', 'pdf') === 'pdf' ? 'checked' : '' }}>
                            <label class="ag-pill__label" for="fmtPdf">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                PDF
                            </label>
                        </div>
                        <div class="ag-pill">
                            <input type="radio" id="fmtExcel" name="formato" value="excel" {{ old('formato') === 'excel' ? 'checked' : '' }}>
                            <label class="ag-pill__label" for="fmtExcel">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
                                Excel
                            </label>
                        </div>
                        <div class="ag-pill">
                            <input type="radio" id="fmtWord" name="formato" value="word" {{ old('formato') === 'word' ? 'checked' : '' }}>
                            <label class="ag-pill__label" for="fmtWord">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
                                Word
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rodapé --}}
        <div class="ag-footer">
            <a href="{{ route('agendamentos.index') }}" class="ag-btn ag-btn--ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                Voltar
            </a>
            <button type="submit" class="ag-btn ag-btn--primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Guardar Agendamento
            </button>
        </div>

    </form>
</div>

<script>
(function () {
    const radios   = document.querySelectorAll('input[name="tipo"]');
    const bloco    = document.getElementById('bloco-formato');
    const diaInput = document.getElementById('dia_envio');
    const diaNum   = document.getElementById('dia-num');

    function toggleFormato() {
        const tipo = document.querySelector('input[name="tipo"]:checked')?.value;
        bloco.style.display = tipo === 'folha' ? '' : 'none';
    }
    radios.forEach(r => r.addEventListener('change', toggleFormato));
    toggleFormato();

    if (diaInput && diaNum) {
        diaInput.addEventListener('input', function () {
            const v = parseInt(this.value);
            if (v === 31) {
                diaNum.textContent = '↑';
            } else if (!isNaN(v) && v >= 1 && v <= 30) {
                diaNum.textContent = v;
            } else {
                diaNum.textContent = '?';
            }
        });
    }
})();
</script>
@endsection