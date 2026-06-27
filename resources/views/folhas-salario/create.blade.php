@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<style>
    /* ─── Tokens ─── */
    :root {
        --brand:       #0153b4;
        --brand-mid:   #0153b4;
        --brand-pale:  #e8f0f8;
        --success:     #16a34a;
        --success-pale:#dcfce7;
        --danger:      #dc2626;
        --danger-pale: #fee2e2;
        --warn-pale:   #fef9c3;
        --warn-text:   #854d0e;
        --surface:     #f1f5f9;
        --border:      #e2e8f0;
        --muted:       #64748b;
        --text:        #0f172a;
        --white:       #ffffff;
        --radius-sm:   6px;
        --radius:      10px;
        --radius-lg:   14px;
        --shadow-sm:   0 1px 4px rgba(0,0,0,.07);
        --shadow:      0 2px 12px rgba(0,0,0,.09);
        --shadow-lg:   0 8px 28px rgba(0,0,0,.13);
    }

    /* ─── Reset / base ─── */
    *, *::before, *::after { box-sizing: border-box; }

    .fs-page {
        padding: 1.75rem 2rem;
        background: var(--surface);
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        color: var(--text);
    }

    /* ─── Page header ─── */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }
    .page-header-title h4 {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--brand);
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .page-header-title small {
        color: var(--muted);
        font-size: .8rem;
        margin-top: .15rem;
        display: block;
    }

    /* ─── Step bar ─── */
    .fs-steps {
        display: flex;
        margin-bottom: 1.75rem;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }
    .fs-step {
        flex: 1;
        padding: .9rem 1.25rem;
        background: var(--white);
        border-right: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: .65rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--muted);
        transition: background .2s;
        cursor: default;
        user-select: none;
    }
    .fs-step:last-child { border-right: none; }
    .fs-step.active {
        background: var(--brand);
        color: var(--white);
    }
    .fs-step.done {
        background: var(--brand-pale);
        color: var(--brand);
    }
    .step-bubble {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: .7rem;
        font-weight: 700;
        flex-shrink: 0;
        background: rgba(0,0,0,.08);
        color: inherit;
    }
    .fs-step.active .step-bubble  { background: rgba(255,255,255,.25); color: #fff; }
    .fs-step.done   .step-bubble  { background: var(--brand); color: #fff; }

    /* ─── Cards ─── */
    .fs-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    .fs-card-header {
        padding: .9rem 1.4rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        background: var(--white);
    }
    .fs-card-header h5 {
        margin: 0;
        font-size: .88rem;
        font-weight: 700;
        color: var(--brand);
        display: flex;
        align-items: center;
        gap: .45rem;
    }
    .fs-card-header h5 i { font-size: .95rem; }
    .fs-card-body { padding: 1.4rem; }
    .fs-card-body.p-0 { padding: 0; }

    /* ─── Empresa grid ─── */
    .empresa-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: .85rem;
    }
    .empresa-card {
        border: 2px solid var(--border);
        border-radius: var(--radius);
        padding: .9rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: .85rem;
        transition: border-color .18s, box-shadow .18s, background .18s;
        background: var(--white);
    }
    .empresa-card:hover {
        border-color: var(--brand-mid);
        box-shadow: 0 0 0 3px rgba(37,99,168,.1);
    }
    .empresa-card.selected {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(26,60,94,.13);
        background: var(--brand-pale);
    }
    .empresa-logo {
        width: 44px; height: 44px;
        border-radius: var(--radius-sm);
        object-fit: contain;
        border: 1px solid var(--border);
        background: var(--surface);
        flex-shrink: 0;
    }
    .empresa-logo-ph {
        width: 44px; height: 44px;
        border-radius: var(--radius-sm);
        background: var(--brand);
        display: grid;
        place-items: center;
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .empresa-info strong {
        display: block;
        font-size: .85rem;
        color: var(--text);
        font-weight: 600;
        line-height: 1.3;
    }
    .empresa-info span {
        font-size: .73rem;
        color: var(--muted);
        display: block;
        margin-top: .1rem;
    }

    /* ─── Form controls ─── */
    .field-label {
        display: block;
        font-size: .75rem;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: .4rem;
    }
    .fs-input {
        width: 100%;
        padding: .55rem .85rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: .88rem;
        color: var(--text);
        background: var(--white);
        transition: border-color .18s, box-shadow .18s;
        appearance: none;
    }
    .fs-input:focus {
        outline: none;
        border-color: var(--brand-mid);
        box-shadow: 0 0 0 3px rgba(37,99,168,.12);
    }
    .input-prefix-group {
        display: flex;
        align-items: stretch;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        overflow: hidden;
        transition: border-color .18s, box-shadow .18s;
    }
    .input-prefix-group:focus-within {
        border-color: var(--brand-mid);
        box-shadow: 0 0 0 3px rgba(37,99,168,.12);
    }
    .input-prefix {
        padding: .5rem .8rem;
        background: var(--surface);
        color: var(--muted);
        font-size: .78rem;
        font-weight: 600;
        border-right: 1.5px solid var(--border);
        white-space: nowrap;
        display: flex;
        align-items: center;
    }
    .input-prefix-group input {
        flex: 1;
        padding: .5rem .8rem;
        border: none;
        outline: none;
        font-size: .85rem;
        color: var(--text);
        background: var(--white);
        min-width: 0;
    }

    /* ─── Subsídios row ─── */
    .subsidios-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    @media (max-width: 640px) { .subsidios-grid { grid-template-columns: 1fr; } }

    /* ─── Table ─── */
    .fs-table-wrap { overflow-x: auto; }
    .fs-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .78rem;
        min-width: 900px;
    }
    .fs-table thead tr:first-child th {
        background: var(--brand);
        color: var(--white);
        padding: .7rem .9rem;
        text-align: center;
        font-weight: 600;
        font-size: .72rem;
        white-space: nowrap;
        border-right: 1px solid rgba(255,255,255,.1);
    }
    .fs-table thead tr:first-child th:last-child { border-right: none; }
    .fs-table thead tr.subhead th {
        background: #22497a;
        color: rgba(255,255,255,.85);
        font-size: .69rem;
        font-weight: 500;
        padding: .5rem .9rem;
        text-align: center;
        border-right: 1px solid rgba(255,255,255,.1);
    }
    .fs-table thead tr.subhead th:last-child { border-right: none; }

    .fs-table tbody tr td {
        padding: .6rem .9rem;
        border-bottom: 1px solid var(--border);
        text-align: right;
        vertical-align: middle;
        color: var(--text);
    }
    .fs-table tbody tr:last-child td { border-bottom: none; }
    .fs-table tbody tr:nth-child(even) td { background: #f8fafc; }
    .fs-table tbody tr:hover td { background: var(--brand-pale) !important; }

    .fs-table tbody td.td-num   { text-align: center; font-weight: 600; color: var(--muted); font-size: .72rem; }
    .fs-table tbody td.td-left  { text-align: left; }
    .fs-table tbody td.td-name  { text-align: left; font-weight: 600; white-space: nowrap; }
    .fs-table tbody td.td-cat   { text-align: left; color: var(--muted); font-size: .73rem; }
    .fs-table tbody td.td-bruto { color: var(--brand); font-weight: 700; }
    .fs-table tbody td.td-liq   { color: var(--success); font-weight: 700; font-size: .82rem; }
    .fs-table tbody td.td-desc  { color: var(--danger); }

    /* input dentro da tabela */
    .td-input {
        width: 100%;
        min-width: 85px;
        padding: .3rem .5rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: .78rem;
        text-align: right;
        background: var(--white);
        transition: border-color .18s;
        color: var(--text);
    }
    .td-input:focus {
        outline: none;
        border-color: var(--brand-mid);
        background: var(--brand-pale);
    }

    /* tfoot */
    .fs-table tfoot td {
        background: var(--brand);
        color: var(--white);
        font-weight: 700;
        padding: .65rem .9rem;
        text-align: right;
        font-size: .78rem;
        border-right: 1px solid rgba(255,255,255,.1);
    }
    .fs-table tfoot td.td-left { text-align: left; }
    .fs-table tfoot td:last-child { border-right: none; }

    /* ─── Resumo cards ─── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
        gap: .85rem;
    }
    .summary-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: .9rem 1.05rem;
    }
    .summary-item .s-label {
        font-size: .69rem;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: .35rem;
        line-height: 1.3;
    }
    .summary-item .s-value {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--brand);
        line-height: 1;
    }
    .summary-item.s-success .s-value { color: var(--success); }
    .summary-item.s-danger  .s-value { color: var(--danger); }

    /* ─── Diário table ─── */
    .diario-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .8rem;
    }
    .diario-table th {
        background: #1e40af;
        color: var(--white);
        padding: .6rem 1rem;
        text-align: left;
        font-size: .74rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .diario-table td {
        padding: .55rem 1rem;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .diario-table tbody tr:last-child td { border-bottom: none; }
    .diario-table tbody tr:nth-child(even) td { background: #f8fafc; }
    .diario-table .td-debit  { text-align: right; color: var(--brand); font-weight: 700; }
    .diario-table .td-credit { text-align: right; color: var(--success); font-weight: 700; }
    .diario-table .td-zero   { text-align: right; color: var(--muted); }

    /* ─── Folha header ─── */
    .folha-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .folha-header-left {
        display: flex;
        align-items: center;
        gap: .85rem;
    }
    .folha-empresa-nome {
        font-size: 1rem;
        font-weight: 700;
        color: var(--brand);
        margin: 0;
    }
    .folha-sub {
        font-size: .78rem;
        color: var(--muted);
        margin-top: .15rem;
    }

    /* ─── Mês input ─── */
    .mes-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .mes-hint {
        font-size: .76rem;
        color: var(--muted);
        font-style: italic;
    }

    /* ─── Buttons ─── */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .55rem 1.1rem;
        font-size: .82rem;
        font-weight: 600;
        border-radius: var(--radius-sm);
        border: none;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: filter .18s, background .18s;
        line-height: 1;
    }
    .btn:hover { filter: brightness(.9); }
    .btn-sm { padding: .38rem .8rem; font-size: .76rem; }

    .btn-primary  { background: var(--brand);   color: #fff; }
    .btn-success  { background: var(--success);  color: #fff; }
    .btn-danger   { background: var(--danger);   color: #fff; }
    .btn-outline  {
        background: transparent;
        color: var(--brand);
        border: 1.5px solid var(--brand);
    }
    .btn-outline:hover { background: var(--brand-pale); filter: none; }

    .btn-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .5rem;
    }

    /* ─── Download dropdown ─── */
    .dl-group { position: relative; display: inline-block; }
    .dl-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        min-width: 190px;
        z-index: 300;
        overflow: hidden;
    }
    .dl-menu.open { display: block; }
    .dl-menu a {
        display: flex;
        align-items: center;
        gap: .65rem;
        padding: .7rem 1rem;
        font-size: .82rem;
        color: var(--text);
        text-decoration: none;
        transition: background .15s;
    }
    .dl-menu a:hover { background: var(--surface); }
    .dl-menu a i { font-size: 1rem; width: 18px; text-align: center; }
    .dl-icon-pdf   { color: #dc2626; }
    .dl-icon-word  { color: #2563a8; }
    .dl-icon-excel { color: #16a34a; }
    .dl-divider { height: 1px; background: var(--border); margin: .25rem 0; }

    /* ─── Badges ─── */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .25rem .7rem;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .badge-saved   { background: var(--success-pale); color: #166534; }
    .badge-unsaved { background: var(--warn-pale);    color: var(--warn-text); }

    /* ─── Toast ─── */
    .fs-toast {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        background: var(--brand);
        color: #fff;
        padding: .8rem 1.3rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        font-size: .84rem;
        font-weight: 600;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: .5rem;
        transform: translateY(90px);
        opacity: 0;
        transition: all .32s cubic-bezier(.34,1.56,.64,1);
        max-width: 320px;
    }
    .fs-toast.show    { transform: translateY(0); opacity: 1; }
    .fs-toast.success { background: var(--success); }
    .fs-toast.error   { background: var(--danger); }
    .fs-toast.info    { background: #0369a1; }

    /* ─── Section divider ─── */
    .section-note {
        font-size: .78rem;
        color: var(--muted);
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    /* ─── Responsive ─── */
    @media (max-width: 768px) {
        .fs-page { padding: 1rem; }
        .fs-step .step-label { display: none; }
        .folha-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="fs-page">

    {{-- ── Cabeçalho ── --}}
    <div class="page-header">
        <div class="page-header-title">
            <h4><i class="bi bi-file-earmark-text"></i> Gerar Folha de Salário</h4>
            <small>Selecione a empresa, configure os subsídios e exporte</small>
        </div>
        <a href="{{ route('folhas-salario.index') }}" class="btn btn-outline btn-sm">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    {{-- ── Barra de passos ── --}}
    <div class="fs-steps">
        <div class="fs-step active" id="step-tab-1">
            <span class="step-bubble">1</span>
            <span class="step-label">Selecionar Empresa</span>
        </div>
        <div class="fs-step" id="step-tab-2">
            <span class="step-bubble">2</span>
            <span class="step-label">Configurar Subsídios</span>
        </div>
        <div class="fs-step" id="step-tab-3">
            <span class="step-bubble">3</span>
            <span class="step-label">Folha de Salário</span>
        </div>
    </div>

    {{-- ══ PASSO 1 ══ --}}
    <div id="step-1">
        <div class="fs-card">
            <div class="fs-card-header">
                <h5><i class="bi bi-building"></i> Escolha a Empresa</h5>
                <span class="badge badge-unsaved">{{ $empresas->count() }} empresa(s)</span>
            </div>
            <div class="fs-card-body">
                <div class="empresa-grid">
                    @foreach($empresas as $emp)
                    <div class="empresa-card"
                         data-id="{{ $emp->id }}"
                         onclick="selecionarEmpresa(this, {{ $emp->id }}, '{{ addslashes($emp->nome) }}', '{{ $emp->logotipo ? asset('storage/'.$emp->logotipo) : '' }}')">
                        @if($emp->logo)
                            <img src="{{ asset('storage/'.$emp->logo) }}" alt="{{ $emp->nome }}" class="empresa-logo">
                        @else
                            <div class="empresa-logo-ph">{{ strtoupper(substr($emp->nome,0,2)) }}</div>
                        @endif
                        <div class="empresa-info">
                            <strong>{{ $emp->nome }}</strong>
                            <span>NIF: {{ $emp->nif ?? '—' }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="margin-top:1.25rem; display:flex; justify-content:flex-end;">
                    <button class="btn btn-primary" onclick="irParaPasso2()" id="btn-passo2" disabled>
                        Próximo <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ PASSO 2 ══ --}}
    <div id="step-2" style="display:none">

        <div class="fs-card">
            <div class="fs-card-header">
                <h5><i class="bi bi-calendar3"></i> Período de Referência</h5>
            </div>
            <div class="fs-card-body">
                <div class="mes-row">
                    <div>
                        <label class="field-label">Mês de referência</label>
                        <input type="month" id="mes-input" class="fs-input" style="width:auto" value="{{ date('Y-m') }}">
                    </div>
                    <span class="mes-hint"><i class="bi bi-info-circle"></i> Apenas altera o cabeçalho — os valores dos funcionários permanecem</span>
                </div>
            </div>
        </div>

        <div class="fs-card">
            <div class="fs-card-header">
                <h5><i class="bi bi-sliders"></i> Subsídios Predefinidos</h5>
                <span id="badge-config" class="badge badge-unsaved"><i class="bi bi-dot"></i> Não guardado</span>
            </div>
            <div class="fs-card-body">
                <p class="section-note">
                    Defina valores padrão aplicados a todos os funcionários. Pode ajustar individualmente na tabela no passo seguinte.
                </p>
                <div class="subsidios-grid" style="grid-template-columns: repeat(3, 1fr);">
                    <div>
                        <label class="field-label">Subsídio de Transporte</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">AOA</span>
                            <input type="number" id="global-transporte" value="5000" min="0" step="500" onchange="aplicarGlobal()">
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Subsídio de Alimentação</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">AOA</span>
                            <input type="number" id="global-alimentacao" value="5000" min="0" step="500" onchange="aplicarGlobal()">
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Abono por Falta</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">AOA</span>
                            <input type="number" id="global-abono" value="0" min="0" step="100" onchange="aplicarGlobal()">
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Desconto p/ Faltas (dias)</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">dias</span>
                            <input type="number" id="global-faltas" value="0" min="0" step="1" onchange="aplicarGlobal()">
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Outros Descontos</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">AOA</span>
                            <input type="number" id="global-outros-descontos" value="0" min="0" step="100" onchange="aplicarGlobal()">
                        </div>
                    </div>
                    <div>
                        <label class="field-label">Horas Extras (%)</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">%</span>
                            <input type="number" id="global-horas-extras-perc" value="0" min="0" max="100" step="5" onchange="aplicarGlobal()">
                        </div>
                    </div>
                </div>
                <div class="btn-row" style="margin-top:1.25rem">
                    <button class="btn btn-outline btn-sm" onclick="irParaPasso1()">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </button>
                    <button class="btn btn-success btn-sm" onclick="guardarConfig()">
                        <i class="bi bi-floppy"></i> Guardar Predefinição
                    </button>
                    <button class="btn btn-primary" onclick="gerarFolha()">
                        <i class="bi bi-table"></i> Gerar Folha
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ PASSO 3 ══ --}}
    <div id="step-3" style="display:none">

        {{-- Cabeçalho da folha --}}
        <div class="fs-card">
            <div class="fs-card-body">
                <div class="folha-header">
                    <div class="folha-header-left">
                        <img id="folha-logo" src="" alt=""
                             style="height:52px;object-fit:contain;display:none;border-radius:var(--radius-sm);border:1px solid var(--border);padding:4px;background:var(--white);">
                        <div id="folha-logo-ph"
                             style="width:52px;height:52px;border-radius:var(--radius-sm);background:var(--brand);display:none;place-items:center;color:#fff;font-weight:700;font-size:1.1rem;"></div>
                        <div>
                            <p class="folha-empresa-nome" id="folha-empresa-nome">—</p>
                            <div class="folha-sub">Folha de Salário — <strong id="folha-mes-label">—</strong></div>
                        </div>
                    </div>
                    <div class="btn-row">
                        <button class="btn btn-outline btn-sm" onclick="modoEdicao()" id="btn-editar">
                            <i class="bi bi-pencil"></i> Editar
                        </button>
                        <button class="btn btn-success btn-sm" onclick="guardarFolha()" id="btn-guardar-folha" style="display:none">
                            <i class="bi bi-floppy"></i> Guardar
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="cancelarEdicao()" id="btn-cancelar-edicao" style="display:none">
                            <i class="bi bi-x-lg"></i> Cancelar
                        </button>
                        <div class="dl-group">
                            <button class="btn btn-primary btn-sm" onclick="toggleDownload(event)">
                                <i class="bi bi-download"></i> Baixar <i class="bi bi-chevron-down" style="font-size:.65rem"></i>
                            </button>
                            <div class="dl-menu" id="download-menu">
                                <a href="#" onclick="baixarFolha('pdf'); return false;">
                                    <i class="bi bi-file-pdf-fill dl-icon-pdf"></i> Baixar em PDF
                                </a>
                                <div class="dl-divider"></div>
                                <a href="#" onclick="baixarFolha('excel'); return false;">
                                    <i class="bi bi-file-excel-fill dl-icon-excel"></i> Baixar em Excel
                                </a>
                                <a href="#" onclick="baixarFolha('word'); return false;">
                                    <i class="bi bi-file-word-fill dl-icon-word"></i> Baixar em Word
                                </a>
                            </div>
                        </div>
                        <button class="btn btn-outline btn-sm" onclick="irParaPasso2()">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabela de salários --}}
        <div class="fs-card">
            <div class="fs-card-header">
                <h5><i class="bi bi-table"></i> Mapa de Salários</h5>
                <div id="badge-folha" class="badge badge-unsaved"><i class="bi bi-dot"></i> Não guardado</div>
            </div>
            <div class="fs-card-body p-0">
                <div class="fs-table-wrap">
                    <table class="fs-table" id="tabela-salarios">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width:3.5%;text-align:center">Nº</th>
                                <th rowspan="2" style="text-align:left;min-width:160px">Nome do Funcionário</th>
                                <th rowspan="2" style="text-align:left;min-width:120px">Categoria</th>
                                <th rowspan="2">Salário Base</th>
                                <th colspan="4">Subsídios / Adicionais</th>
                                <th rowspan="2">Salário Bruto</th>
                                <th colspan="5">Descontos</th>
                                <th rowspan="2">Salário Líquido</th>
                            </tr>
                            <tr class="subhead">
                                <th>Transporte</th>
                                <th>Alimentação</th>
                                <th>Abono f.</th>
                                <th>H. Extras</th>
                                <th>INSS 3%</th>
                                <th>INSS 8%</th>
                                <th>IRT</th>
                                <th>Faltas</th>
                                <th>Outros Desc.</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-salarios"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="td-left">TOTAL GERAL</td>
                                <td id="total-base">0,00</td>
                                <td id="total-transp">0,00</td>
                                <td id="total-alim">0,00</td>
                                <td id="total-abono">0,00</td>
                                <td id="total-hextras">0,00</td>
                                <td id="total-bruto">0,00</td>
                                <td id="total-inss3">0,00</td>
                                <td id="total-inss8">0,00</td>
                                <td id="total-irt">0,00</td>
                                <td id="total-faltas">0,00</td>
                                <td id="total-outros">0,00</td>
                                <td id="total-liquido">0,00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Resumo --}}
        <div class="fs-card">
            <div class="fs-card-header"><h5><i class="bi bi-calculator"></i> Resumo</h5></div>
            <div class="fs-card-body">
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="s-label">S.IL (SB − faltas + Rem. Adic.)</div>
                    <div class="s-value" id="resumo-sil">0,00</div>
                </div>
                <div class="summary-item s-danger">
                    <div class="s-label">Total INSS 3% (trabalhador)</div>
                    <div class="s-value" id="resumo-inss3">0,00</div>
                </div>
                <div class="summary-item s-danger">
                    <div class="s-label">Total INSS 8% (entidade)</div>
                    <div class="s-value" id="resumo-inss8">0,00</div>
                </div>
                <div class="summary-item s-danger">
                    <div class="s-label">Total a Depositar INSS (11%)</div>
                    <div class="s-value" id="resumo-dep11">0,00</div>
                </div>
                <div class="summary-item s-danger">
                    <div class="s-label">Total Desc. Faltas</div>
                    <div class="s-value" id="resumo-faltas">0,00</div>
                </div>
                <div class="summary-item s-danger">
                    <div class="s-label">Total Outros Descontos</div>
                    <div class="s-value" id="resumo-outros">0,00</div>
                </div>
                <div class="summary-item">
                    <div class="s-label">Total Horas Extras</div>
                    <div class="s-value" id="resumo-hextras">0,00</div>
                </div>
                <div class="summary-item s-success">
                    <div class="s-label">Total Salário Líquido</div>
                    <div class="s-value" id="resumo-liquido">0,00</div>
                </div>
            </div>
            </div>
        </div>

        {{-- Extrato Diário --}}
        <div class="fs-card">
            <div class="fs-card-header"><h5><i class="bi bi-journal-text"></i> Extrato de Diário 61-Salários</h5></div>
            <div class="fs-card-body p-0">
                <table class="diario-table" id="tabela-diario">
                    <thead>
                        <tr>
                            <th style="width:120px">Data</th>
                            <th style="width:110px">Nº Diário</th>
                            <th>Descrição</th>
                            <th style="width:130px;text-align:right">Débito</th>
                            <th style="width:130px;text-align:right">Crédito</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-diario"></tbody>
                </table>
            </div>
        </div>

    </div>{{-- /step-3 --}}
</div>

<div class="fs-toast" id="toast"></div>

{{-- Dados do controller --}}
<script>
    const EMPRESAS         = @json($empresasJson);
    const FUNCIONARIOS_MAP = @json($funcionariosMap);
    const CONFIG_SALVA     = @json($fsConfig);
    const CSRF             = '{{ csrf_token() }}';
    const STORE_URL        = '{{ route("folhas-salario.store") }}';
    const CONFIG_URL       = '{{ route("folhas-salario.guardar-config") }}';
    const EXPORT_URL       = '{{ route("folhas-salario.exportar") }}';
</script>
@endsection

@push('scripts')

<script>
/* ── Estado global ── */
let empresaSelecionada = null;
let funcionariosAtivos = [];
let emModoEdicao       = false;
let folhaGuardada      = false;
let snapshotLinhas     = [];

/* ══════════════════════════════════════
   PASSOS
══════════════════════════════════════ */
function atualizarStepTabs(passo) {
    document.querySelectorAll('.fs-step').forEach((el, i) => {
        el.classList.remove('active','done');
        if (i + 1 === passo) el.classList.add('active');
        if (i + 1  <  passo) el.classList.add('done');
    });
}
function mostrar(id) {
    ['step-1','step-2','step-3'].forEach(s =>
        document.getElementById(s).style.display = 'none'
    );
    document.getElementById(id).style.display = '';
}
function irParaPasso1() { mostrar('step-1'); atualizarStepTabs(1); }
function irParaPasso2() {
    if (!empresaSelecionada) { toast('Selecione uma empresa primeiro.','error'); return; }
    const c = CONFIG_SALVA[empresaSelecionada.id];
    if (c) {
        document.getElementById('global-transporte').value       = c.transporte         ?? 5000;
        document.getElementById('global-alimentacao').value      = c.alimentacao        ?? 5000;
        document.getElementById('global-abono').value            = c.abono              ?? 0;
        document.getElementById('global-faltas').value           = c.faltas             ?? 0;
        document.getElementById('global-outros-descontos').value = c.outros_descontos   ?? 0;
        document.getElementById('global-horas-extras-perc').value= c.horas_extras_perc ?? 0;
        setBadge('badge-config','saved','Predefinição guardada');
    }
    mostrar('step-2'); atualizarStepTabs(2);
}
function irParaPasso3() { mostrar('step-3'); atualizarStepTabs(3); }

/* ══════════════════════════════════════
   EMPRESA
══════════════════════════════════════ */
function selecionarEmpresa(el, id, nome, logo) {
    document.querySelectorAll('.empresa-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    empresaSelecionada = { id, nome, logo };
    document.getElementById('btn-passo2').disabled = false;
}

/* ══════════════════════════════════════
   CONFIG SUBSÍDIOS
══════════════════════════════════════ */
function aplicarGlobal() { setBadge('badge-config','unsaved','Não guardado'); }

function guardarConfig() {
    const payload = {
        empresa_id:        empresaSelecionada.id,
        transporte:        +document.getElementById('global-transporte').value,
        alimentacao:       +document.getElementById('global-alimentacao').value,
        abono:             +document.getElementById('global-abono').value,
        faltas:            +document.getElementById('global-faltas').value,
        outros_descontos:  +document.getElementById('global-outros-descontos').value,
        horas_extras_perc: +document.getElementById('global-horas-extras-perc').value,
    };
    fetch(CONFIG_URL, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify(payload)
    }).then(r => r.json()).then(() => {
        setBadge('badge-config','saved','Predefinição guardada');
        toast('Configuração guardada com sucesso!','success');
    }).catch(() => toast('Erro ao guardar configuração.','error'));
}

/* ══════════════════════════════════════
   GERAR FOLHA
══════════════════════════════════════ */
function gerarFolha() {
    if (!empresaSelecionada) return;

    document.getElementById('folha-empresa-nome').textContent = empresaSelecionada.nome;
    const mesVal = document.getElementById('mes-input').value;
    document.getElementById('folha-mes-label').textContent = formatarMes(mesVal);

    const logoImg = document.getElementById('folha-logo');
    const logoPh  = document.getElementById('folha-logo-ph');
    if (empresaSelecionada.logo) {
        logoImg.src = empresaSelecionada.logo;
        logoImg.style.display = '';
        logoPh.style.display  = 'none';
    } else {
        logoPh.textContent    = empresaSelecionada.nome.substring(0,2).toUpperCase();
        logoPh.style.display  = 'grid';
        logoImg.style.display = 'none';
    }

    const trans       = +document.getElementById('global-transporte').value;
    const alim        = +document.getElementById('global-alimentacao').value;
    const abono       = +document.getElementById('global-abono').value;
    const faltas      = +document.getElementById('global-faltas').value;
    const outrosDesc  = +document.getElementById('global-outros-descontos').value;
    const hextraPerc  = +document.getElementById('global-horas-extras-perc').value;

    funcionariosAtivos = (FUNCIONARIOS_MAP[empresaSelecionada.id] || []).map(f => ({
        ...f,
        transporte:        f.transporte        ?? trans,
        alimentacao:       f.alimentacao       ?? alim,
        abono:             f.abono             ?? abono,
        faltas:            f.faltas            ?? faltas,          // dias de falta
        outros_descontos:  f.outros_descontos  ?? outrosDesc,
        horas_extras_perc: f.horas_extras_perc ?? hextraPerc,
    }));

    folhaGuardada = false;
    renderizarTabela(false);
    atualizarTotais();
    renderizarDiario();
    setBadge('badge-folha','unsaved','Não guardado');
    irParaPasso3();
}

/* ══════════════════════════════════════
   TABELA
══════════════════════════════════════ */
function renderizarTabela(editavel) {
    const tbody = document.getElementById('tbody-salarios');
    tbody.innerHTML = '';
    funcionariosAtivos.forEach((f, i) => {
        const c   = calcular(f);
        const row = document.createElement('tr');

        // helper: input ou valor formatado
        const inp = (campo, step, val) => editavel
            ? `<input class="td-input" type="number" min="0" step="${step}" value="${val}"
                      onchange="atualizarLinha(${i},'${campo}',this.value)">`
            : fmt(val);

        row.innerHTML = `
            <td class="td-num">${i+1}</td>
            <td class="td-name">${esc(f.nome)}</td>
            <td class="td-cat">${esc(f.categoria)}</td>
            <td>${fmt(f.salario_base)}</td>
            <td>${inp('transporte',500,f.transporte)}</td>
            <td>${inp('alimentacao',500,f.alimentacao)}</td>
            <td>${inp('abono',100,f.abono)}</td>
            <td>${inp('horas_extras_perc',5,f.horas_extras_perc)}</td>
            <td class="td-bruto" id="bruto-${i}">${fmt(c.bruto)}</td>
            <td class="td-desc"  id="inss3-${i}">${fmt(c.inss3)}</td>
            <td class="td-desc"  id="inss8-${i}">${fmt(c.inss8)}</td>
            <td class="td-desc"  id="irt-${i}">${fmt(c.irt)}</td>
            <td class="td-desc"  id="faltas-${i}">${inp('faltas',1,f.faltas)}</td>
            <td class="td-desc"  id="outros-${i}">${inp('outros_descontos',100,f.outros_descontos)}</td>
            <td class="td-liq"   id="liq-${i}">${fmt(c.liquido)}</td>
        `;
        tbody.appendChild(row);
    });
}

function atualizarLinha(idx, campo, valor) {
    funcionariosAtivos[idx][campo] = +valor;
    const c = calcular(funcionariosAtivos[idx]);
    document.getElementById(`bruto-${idx}`).textContent  = fmt(c.bruto);
    document.getElementById(`inss3-${idx}`).textContent  = fmt(c.inss3);
    document.getElementById(`inss8-${idx}`).textContent  = fmt(c.inss8);
    document.getElementById(`irt-${idx}`).textContent    = fmt(c.irt);
    // faltas e outros podem ser inputs; atualiza só o valor calculado
    document.getElementById(`liq-${idx}`).textContent    = fmt(c.liquido);
    atualizarTotais();
    renderizarDiario();
}

/* ══════════════════════════════════════
   CÁLCULOS
   ─ Fórmulas Angola (INSS + IRT)
   ─ Desconto por falta = SB / 30 × dias
   ─ Horas extras = SB × (perc/100) / 30 × 2  (exemplo: 50% adicional)
══════════════════════════════════════ */
function calcular(f) {
    const sb          = f.salario_base  || 0;
    const trans       = f.transporte    || 0;
    const alim        = f.alimentacao   || 0;
    const abono       = f.abono         || 0;
    const hextraPerc  = f.horas_extras_perc || 0;
    const diasFalta   = f.faltas        || 0;
    const outrosDesc  = f.outros_descontos  || 0;

    // Horas extras: percentagem do SB (ex: 50% = SB * 0.50)
    const hextras = sb * (hextraPerc / 100);

    // Salário bruto = SB + subsídios + horas extras
    const bruto = sb + trans + alim + abono + hextras;

    // Desconto por falta = (SB / 30) × dias
    const descFaltas = (sb / 30) * diasFalta;

    // INSS: 3% trabalhador sobre SB; 8% entidade sobre SB
    const inss3 = sb * 0.03;
    const inss8 = sb * 0.08;

    // IRT (vem do funcionário ou 0 se não definido)
    const irt = f.irt || 0;

    // Salário líquido = bruto − INSS 3% − IRT − desc. faltas − outros descontos
    const liquido = bruto - inss3 - irt - descFaltas - outrosDesc;

    return { bruto, inss3, inss8, irt, hextras, descFaltas, outrosDesc, liquido };
}

function atualizarTotais() {
    let tB=0, tTr=0, tAl=0, tAb=0, tHex=0, tBr=0,
        tI3=0, tI8=0, tIr=0, tFa=0, tOt=0, tLq=0;

    funcionariosAtivos.forEach(f => {
        const c  = calcular(f);
        tB  += f.salario_base;    tTr += f.transporte;
        tAl += f.alimentacao;     tAb += f.abono;
        tHex+= c.hextras;         tBr += c.bruto;
        tI3 += c.inss3;           tI8 += c.inss8;
        tIr += c.irt;             tFa += c.descFaltas;
        tOt += c.outrosDesc;      tLq += c.liquido;
    });

    set('total-base',    fmt(tB));    set('total-transp',  fmt(tTr));
    set('total-alim',    fmt(tAl));   set('total-abono',   fmt(tAb));
    set('total-hextras', fmt(tHex));  set('total-bruto',   fmt(tBr));
    set('total-inss3',   fmt(tI3));   set('total-inss8',   fmt(tI8));
    set('total-irt',     fmt(tIr));   set('total-faltas',  fmt(tFa));
    set('total-outros',  fmt(tOt));   set('total-liquido', fmt(tLq));

    // resumo
    set('resumo-sil',    fmt(tB));
    set('resumo-inss3',  fmt(tI3));   set('resumo-inss8',  fmt(tI8));
    set('resumo-dep11',  fmt(tI3+tI8));
    set('resumo-faltas', fmt(tFa));   set('resumo-outros', fmt(tOt));
    set('resumo-hextras',fmt(tHex));  set('resumo-liquido',fmt(tLq));
}

/* ══════════════════════════════════════
   DIÁRIO CONTABILÍSTICO
══════════════════════════════════════ */
function renderizarDiario() {
    const mesVal = document.getElementById('mes-input').value;
    const data   = mesVal ? mesVal+'-20' : new Date().toISOString().slice(0,10);

    let tB=0, tAl=0, tTr=0, tAb=0, tHex=0, tI3=0, tI8=0, tFa=0, tOt=0;
    funcionariosAtivos.forEach(f => {
        const c  = calcular(f);
        tB  += f.salario_base;  tAl  += f.alimentacao;
        tTr += f.transporte;    tAb  += f.abono;
        tHex+= c.hextras;       tI3  += c.inss3;
        tI8 += c.inss8;         tFa  += c.descFaltas;
        tOt += c.outrosDesc;
    });

    const linhas = [
        { desc:'72.21 — Salário Base',           deb: tB,       cred: 0 },
        { desc:'72.22 — Sub. Alimentação',        deb: tAl,      cred: 0 },
        { desc:'72.23 — Sub. Transporte',         deb: tTr,      cred: 0 },
        { desc:'72.24 — Abono p/ Falta',          deb: tAb,      cred: 0 },
        { desc:'72.25 — Horas Extras',            deb: tHex,     cred: 0 },
        { desc:'72.522 — Encargos Sociais (8%)',  deb: tI8,      cred: 0 },
        { desc:'34.91 — INSS (3%+8%)',            deb: 0,        cred: tI3+tI8 },
        { desc:'34.92 — Desc. Faltas',            deb: 0,        cred: tFa },
        { desc:'34.93 — Outros Descontos',        deb: 0,        cred: tOt },
    ];

    const tbody = document.getElementById('tbody-diario');
    tbody.innerHTML = '';
    linhas.forEach(l => {
        tbody.innerHTML += `<tr>
            <td>${data}</td>
            <td>61-Salário</td>
            <td>${l.desc}</td>
            <td class="${l.deb  ? 'td-debit'  : 'td-zero'}">${fmt(l.deb)}</td>
            <td class="${l.cred ? 'td-credit' : 'td-zero'}">${fmt(l.cred)}</td>
        </tr>`;
    });
}

/* ══════════════════════════════════════
   MODO EDIÇÃO
══════════════════════════════════════ */
function modoEdicao() {
    emModoEdicao   = true;
    snapshotLinhas = JSON.parse(JSON.stringify(funcionariosAtivos));
    renderizarTabela(true);
    toggle('btn-editar',false);
    toggle('btn-guardar-folha',true);
    toggle('btn-cancelar-edicao',true);
}
function cancelarEdicao() {
    emModoEdicao       = false;
    funcionariosAtivos = JSON.parse(JSON.stringify(snapshotLinhas));
    renderizarTabela(false);
    atualizarTotais();
    renderizarDiario();
    toggle('btn-editar',true);
    toggle('btn-guardar-folha',false);
    toggle('btn-cancelar-edicao',false);
}
function guardarFolha() {
    emModoEdicao = false;
    renderizarTabela(false);
    atualizarTotais();
    renderizarDiario();
    toggle('btn-editar',true);
    toggle('btn-guardar-folha',false);
    toggle('btn-cancelar-edicao',false);
    _persistirFolha()
        .then(() => { setBadge('badge-folha','saved','Guardado'); toast('Folha guardada!','success'); })
        .catch(() => toast('Erro ao guardar folha.','error'));
}

function _persistirFolha() {
    const mesVal = document.getElementById('mes-input').value;
    return fetch(STORE_URL, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({
            empresa_id:   empresaSelecionada.id,
            mes:          mesVal,
            funcionarios: funcionariosAtivos,
        })
    }).then(r => { if (!r.ok) throw new Error(); return r.json(); })
      .then(() => { folhaGuardada = true; });
}

/* ══════════════════════════════════════
   DOWNLOAD
══════════════════════════════════════ */
function toggleDownload(e) {
    e.stopPropagation();
    document.getElementById('download-menu').classList.toggle('open');
}
document.addEventListener('click', () =>
    document.getElementById('download-menu')?.classList.remove('open')
);
function baixarFolha(formato) {
    document.getElementById('download-menu').classList.remove('open');
    const mesVal = document.getElementById('mes-input').value;
    const exportar = () => {
        const url = EXPORT_URL+'?empresa_id='+empresaSelecionada.id+'&mes='+mesVal+'&formato='+formato;
        window.open(url,'_blank');
    };
    if (!folhaGuardada) {
        toast('A guardar folha antes de exportar…','info');
        _persistirFolha()
            .then(() => { setBadge('badge-folha','saved','Guardado'); exportar(); })
            .catch(() => toast('Erro ao guardar antes de exportar.','error'));
    } else {
        exportar();
    }
}

/* ══════════════════════════════════════
   UTILITÁRIOS
══════════════════════════════════════ */
function fmt(n) {
    return Number(n||0).toLocaleString('pt-AO',{minimumFractionDigits:2,maximumFractionDigits:2});
}
function set(id,v)     { const el=document.getElementById(id); if(el) el.textContent=v; }
function toggle(id,sh) { document.getElementById(id).style.display = sh ? '' : 'none'; }
function esc(s)        { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

function setBadge(id, tipo, texto) {
    const el = document.getElementById(id);
    if (!el) return;
    el.className = 'badge badge-'+(tipo==='saved'?'saved':'unsaved');
    el.innerHTML = tipo==='saved'
        ? `<i class="bi bi-check-circle-fill"></i> ${texto}`
        : `<i class="bi bi-dot"></i> ${texto}`;
}
function formatarMes(val) {
    if (!val) return '—';
    const [y,m] = val.split('-');
    const nomes = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho',
                   'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
    return (nomes[+m-1]||m)+' '+y;
}
function toast(msg, tipo='') {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.className   = 'fs-toast'+(tipo?' '+tipo:'');
    el.classList.add('show');
    setTimeout(() => el.classList.remove('show'), 3200);
}

document.getElementById('mes-input')?.addEventListener('change', function() {
    document.getElementById('folha-mes-label').textContent = formatarMes(this.value);
    renderizarDiario();
});
</script>

@endpush