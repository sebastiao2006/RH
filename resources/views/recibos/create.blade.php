@extends('layouts.app')

@section('title', 'Gerar Recibo de Vencimento')

@section('content')
<style>
    :root {
        --primary: #1a3c5e;
        --primary-light: #e8eef5;
        --danger: #dc3545;
        --success: #198754;
        --border: #dde3ea;
        --bg: #f0f3f7;
        --card-bg: #ffffff;
        --label-color: #6b7a8d;
        --text: #1e293b;
    }

    body { background: var(--bg); }

    /* ── Stepper ── */
    .stepper {
        display: flex;
        align-items: center;
        gap: 0;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .step {
        flex: 1;
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem 1.5rem;
        position: relative;
        color: #9aa4b0;
        font-size: .875rem;
        font-weight: 500;
        transition: background .2s;
    }
    .step + .step::before {
        content: '';
        position: absolute;
        left: 0; top: 20%; bottom: 20%;
        width: 1px;
        background: var(--border);
    }
    .step.active { background: var(--primary); color: #fff; }
    .step.done   { background: var(--primary-light); color: var(--primary); }
    .step-num {
        width: 28px; height: 28px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .8rem;
        background: rgba(255,255,255,.25);
        flex-shrink: 0;
    }
    .step.active .step-num { background: rgba(255,255,255,.3); color: #fff; }
    .step.done   .step-num { background: var(--primary); color: #fff; }
    .step:not(.active):not(.done) .step-num { background: #e2e8f0; color: #9aa4b0; }

    /* ── Page header ── */
    .page-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    .page-header-left { display: flex; align-items: center; gap: .75rem; }
    .page-title { font-size: 1.25rem; font-weight: 700; color: var(--text); margin: 0; }
    .page-sub   { font-size: .8rem; color: var(--label-color); margin: 0; }

    /* ── Cards ── */
    .section-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .section-card-header {
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem; color: var(--text);
    }
    .section-card-header .icon-dot {
        width: 8px; height: 8px; border-radius: 50%;
    }
    .section-card-body { padding: 1.25rem; }

    /* ── Field label ── */
    .f-label {
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--label-color);
        margin-bottom: .3rem;
        display: block;
    }

    /* ── Horizontal field rows ── */
    .field-row {
        display: grid;
        gap: .875rem;
        align-items: end;
    }
    .field-row.cols-2 { grid-template-columns: repeat(2, 1fr); }
    .field-row.cols-3 { grid-template-columns: repeat(3, 1fr); }
    .field-row.cols-4 { grid-template-columns: repeat(4, 1fr); }
    .field-row.cols-5 { grid-template-columns: repeat(5, 1fr); }
    .field-row.cols-6 { grid-template-columns: repeat(6, 1fr); }

    .form-control, .form-select {
        border: 1px solid #d1d9e0;
        border-radius: 6px;
        font-size: .875rem;
        padding: .45rem .75rem;
        color: var(--text);
        transition: border-color .15s, box-shadow .15s;
        width: 100%;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(26,60,94,.1);
        outline: none;
    }
    .input-group { display: flex; }
    .input-group .form-control { border-radius: 6px 0 0 6px; flex: 1; }
    .input-group-text {
        padding: .45rem .65rem;
        background: #f1f5f9;
        border: 1px solid #d1d9e0;
        border-left: none;
        border-radius: 0 6px 6px 0;
        font-size: .8rem;
        color: var(--label-color);
        white-space: nowrap;
    }

    /* ── Sub-totals ── */
    .totals-row {
        display: flex; gap: 1rem; margin-top: 1rem;
    }
    .total-pill {
        flex: 1;
        display: flex; justify-content: space-between; align-items: center;
        padding: .6rem 1rem;
        border-radius: 7px;
        font-size: .875rem; font-weight: 600;
    }
    .total-pill.rem  { background: var(--primary); color: #fff; }
    .total-pill.desc { background: var(--danger);  color: #fff; }
    .total-pill.net  { background: #0f766e;        color: #fff; }

    /* ── Alert info ── */
    .fonte-alert {
        margin-top: .875rem;
        padding: .5rem .875rem;
        border-radius: 7px;
        font-size: .8rem;
        display: none;
    }
    .fonte-alert.info    { background: #e0f2fe; color: #0369a1; border-left: 3px solid #38bdf8; }
    .fonte-alert.warning { background: #fef9c3; color: #92400e; border-left: 3px solid #fbbf24; }

    /* ── Preview panel ── */
    .preview-panel {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
        position: sticky;
        top: 80px;
    }
    .preview-header {
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem;
    }
    .preview-body { padding: 1rem; }

    .mini-receipt-header {
        text-align: center; margin-bottom: .75rem;
    }
    .mini-receipt-header .co-name {
        font-size: .9rem; font-weight: 700;
        text-transform: uppercase; color: var(--primary);
    }
    .mini-receipt-header .co-info { font-size: .72rem; color: #94a3b8; }
    .mini-receipt-header .rv-title { font-weight: 700; font-size: .95rem; margin: .2rem 0; }

    .badge-original {
        display: inline-block;
        padding: .15rem .55rem;
        background: var(--primary); color: #fff;
        border-radius: 4px; font-size: .68rem; font-weight: 600;
    }

    .meta-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: .2rem .5rem; font-size: .72rem; margin: .6rem 0;
    }
    .meta-grid .lbl { color: #94a3b8; }
    .meta-grid .val { font-weight: 600; color: var(--text); }
    .meta-grid .right { text-align: right; }

    .mini-tables { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; margin-top: .5rem; }
    .mini-table { width: 100%; border-collapse: collapse; font-size: .68rem; }
    .mini-table th, .mini-table td {
        border: 1px solid #e2e8f0;
        padding: .2rem .3rem;
    }
    .mini-table thead tr:first-child th {
        background: var(--primary); color: #fff; text-align: center;
        border-color: var(--primary);
    }
    .mini-table thead tr:last-child th {
        background: #f8fafc; color: #64748b; font-size: .64rem;
    }
    .mini-table tfoot th {
        background: #f1f5f9; font-weight: 700;
    }
    .mini-table td:last-child, .mini-table tfoot th:last-child { text-align: right; }

    .apagar-bar {
        background: var(--primary); color: #fff;
        border-radius: 7px; padding: .55rem .875rem;
        display: flex; justify-content: space-between; align-items: center;
        font-weight: 700; font-size: .9rem; margin-top: .6rem;
    }
    .liq-sub {
        display: flex; justify-content: space-between;
        font-size: .75rem; color: #64748b; margin-top: .4rem;
        padding: 0 .1rem;
    }

    .btn-primary-solid {
        background: var(--primary); color: #fff;
        border: none; border-radius: 7px;
        padding: .65rem 1.25rem;
        font-weight: 600; font-size: .875rem;
        width: 100%; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: .5rem;
        transition: opacity .15s;
    }
    .btn-primary-solid:disabled { opacity: .6; cursor: not-allowed; }
    .btn-primary-solid:not(:disabled):hover { opacity: .9; }

    .btn-back {
        background: #fff; border: 1px solid var(--border);
        border-radius: 7px; padding: .45rem .875rem;
        font-size: .8rem; color: var(--text); cursor: pointer;
        display: inline-flex; align-items: center; gap: .4rem;
        text-decoration: none;
    }
    .btn-back:hover { background: #f8fafc; }

    /* ── Section divider ── */
    .section-divider {
        height: 1px; background: var(--border); margin: 1rem 0;
    }

    @media (max-width: 992px) {
        .field-row.cols-4,
        .field-row.cols-5,
        .field-row.cols-6 { grid-template-columns: repeat(3, 1fr); }
        .field-row.cols-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .field-row { grid-template-columns: 1fr 1fr !important; }
    }
</style>

<div class="container-fluid py-4" style="max-width:1400px">

    {{-- Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <a href="{{ route('recibos.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <div>
                <p class="page-title"><i class="bi bi-receipt me-2 text-primary"></i>Gerar Recibo de Vencimento</p>
                <p class="page-sub">Os dados são importados automaticamente da folha de salário</p>
            </div>
        </div>
    </div>

    {{-- Stepper --}}
    <div class="stepper">
        <div class="step done">
            <div class="step-num"><i class="bi bi-check"></i></div>
            <span>Identificação</span>
        </div>
        <div class="step active">
            <div class="step-num">2</div>
            <span>Remunerações &amp; Descontos</span>
        </div>
        <div class="step">
            <div class="step-num">3</div>
            <span>Gerar Recibo</span>
        </div>
    </div>

    <div class="row g-3">

        {{-- ── COLUNA ESQUERDA ── --}}
        <div class="col-xl-8 col-lg-7">

            {{-- Identificação --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span class="icon-dot bg-primary" style="background:var(--primary)"></span>
                    Identificação
                </div>
                <div class="section-card-body">

                    {{-- Row 1: Empresa + Funcionário + Mês --}}
                    <div class="field-row cols-4">
                        <div style="grid-column: span 2">
                            <label class="f-label">Empresa</label>
                            <select id="sel_empresa" class="form-select">
                                <option value="">— Selecione a empresa —</option>
                                @foreach($empresas as $e)
                                    <option value="{{ $e->id }}">{{ $e->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="grid-column: span 1">
                            <label class="f-label">Mês / Ano</label>
                            <input type="month" id="sel_mes" class="form-control"
                                   value="{{ date('Y-m') }}" max="{{ date('Y-m') }}">
                        </div>
                        <div style="grid-column: span 1">
                            <label class="f-label">Fecho de Ponto</label>
                            <input type="date" id="fecho_ponto" class="form-control">
                        </div>
                    </div>

                    {{-- Row 2: Funcionário + Modo pag + Conta --}}
                    <div class="field-row cols-3" style="margin-top:.875rem">
                        <div>
                            <label class="f-label">Funcionário</label>
                            <select id="sel_funcionario" class="form-select" disabled>
                                <option value="">— Primeiro selecione a empresa —</option>
                            </select>
                        </div>
                        <div>
                            <label class="f-label">Modo de Pagamento</label>
                            <input type="text" id="modo_pagamento" class="form-control"
                                   value="Transferência Bancária">
                        </div>
                        <div>
                            <label class="f-label">Conta Bancária (IBAN / NIB)</label>
                            <input type="text" id="conta_bancaria" class="form-control"
                                   placeholder="AO06 0040 0000 …">
                        </div>
                    </div>

                    <div id="alerta_fonte" class="fonte-alert">
                        <i class="bi bi-info-circle me-1"></i>
                        <span id="txt_fonte"></span>
                    </div>
                </div>
            </div>

            {{-- Remunerações --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span class="icon-dot" style="background:#198754;width:8px;height:8px;border-radius:50%"></span>
                    Remunerações
                </div>
                <div class="section-card-body">
                    <div class="field-row cols-4">
                        @foreach([
                            ['salario_base',         'Salário Base'],
                            ['horas_extras',         'Horas Extra'],
                            ['sub_transporte',       'Sub. Transporte'],
                            ['sub_alimentacao',      'Sub. Alimentação'],
                            ['premio_assiduidade',   'Prémio Assiduidade'],
                            ['premio_produtividade', 'Prémio Produtividade'],
                            ['abono_familia',        'Abono de Família'],
                        ] as [$campo, $label])
                        <div>
                            <label class="f-label">{{ $label }}</label>
                            <div class="input-group">
                                <input type="number" id="{{ $campo }}" class="form-control campo-rem"
                                       step="0.01" min="0" value="0" oninput="calcularTotais()">
                                <span class="input-group-text">AOA</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="totals-row">
                        <div class="total-pill rem">
                            <span>Total Remunerações</span>
                            <span id="total_rem">0,00 Kz</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Descontos --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span class="icon-dot" style="background:#dc3545;width:8px;height:8px;border-radius:50%"></span>
                    Descontos
                </div>
                <div class="section-card-body">
                    <div class="field-row cols-3">
                        @foreach([
                            ['vales',                'Vales'],
                            ['faltas',               'Faltas (valor)'],
                            ['dias_nao_trabalhados', 'Dias Não Trabalhados'],
                            ['irt',                  'IRT'],
                            ['inss_3',               'INSS (3%)'],
                            ['outros_descontos',     'Outros Descontos'],
                        ] as [$campo, $label])
                        <div>
                            <label class="f-label">{{ $label }}</label>
                            <div class="input-group">
                                <input type="number" id="{{ $campo }}" class="form-control campo-desc"
                                       step="0.01" min="0" value="0" oninput="calcularTotais()">
                                <span class="input-group-text">AOA</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="totals-row">
                        <div class="total-pill desc">
                            <span>Total Descontos</span>
                            <span id="total_desc">0,00 Kz</span>
                        </div>
                        <div class="total-pill net">
                            <span>Líquido a Pagar</span>
                            <span id="total_liq">0,00 Kz</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── COLUNA DIREITA: Preview ── --}}
        <div class="col-xl-4 col-lg-5">
            <div class="preview-panel">
                <div class="preview-header">
                    <i class="bi bi-eye text-primary"></i> Pré-visualização
                </div>
                <div class="preview-body">

                    <div class="mini-receipt-header">
                        <img id="prev_logo" src="" alt="" class="d-none mb-1" style="max-height:44px">
                        <div id="prev_empresa" class="co-name">—</div>
                        <div id="prev_empresa_info" class="co-info"></div>
                        <div class="rv-title">Recibo de Vencimento</div>
                        <span class="badge-original">Original</span>
                    </div>

                    <div class="section-divider"></div>

                    <div class="meta-grid">
                        <div class="lbl">ID Funcionário</div>
                        <div class="val right" id="prev_id_func">—</div>
                        <div class="lbl">Mês</div>
                        <div class="val right" id="prev_mes">—</div>
                        <div class="lbl">Nome</div>
                        <div class="val right" id="prev_nome">—</div>
                        <div class="lbl">Fecho Ponto</div>
                        <div class="val right" id="prev_fecho">—</div>
                        <div class="lbl">Função</div>
                        <div class="val right" id="prev_funcao">—</div>
                        <div class="lbl">INSS Nº</div>
                        <div class="val right" id="prev_inss">—</div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="mini-tables">
                        <table class="mini-table">
                            <thead>
                                <tr><th colspan="2">Remunerações</th></tr>
                                <tr><th>Descrição</th><th>Valor</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>Salário Base</td><td id="pr_sb">0,00</td></tr>
                                <tr><td>Horas Extra</td><td id="pr_he">0,00</td></tr>
                                <tr><td>Sub. Transporte</td><td id="pr_tr">0,00</td></tr>
                                <tr><td>Sub. Alimentação</td><td id="pr_al">0,00</td></tr>
                                <tr><td>Prémio Assid.</td><td id="pr_pa">0,00</td></tr>
                                <tr><td>Prémio Prod.</td><td id="pr_pp">0,00</td></tr>
                                <tr><td>Abono Família</td><td id="pr_af">0,00</td></tr>
                            </tbody>
                            <tfoot><tr><th>TOTAL</th><th id="pr_total_rem">0,00</th></tr></tfoot>
                        </table>
                        <table class="mini-table">
                            <thead>
                                <tr><th colspan="2">Descontos</th></tr>
                                <tr><th>Descrição</th><th>Valor</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>Vales</td><td id="pr_vl">0,00</td></tr>
                                <tr><td>Faltas</td><td id="pr_fa">0,00</td></tr>
                                <tr><td>Não Trabalhados</td><td id="pr_nt">0,00</td></tr>
                                <tr><td>IRT</td><td id="pr_irt">0,00</td></tr>
                                <tr><td>INSS (3%)</td><td id="pr_inss">0,00</td></tr>
                                <tr><td>Outros Desc.</td><td id="pr_od">0,00</td></tr>
                            </tbody>
                            <tfoot><tr><th>TOTAL</th><th id="pr_total_desc">0,00</th></tr></tfoot>
                        </table>
                    </div>

                    <div class="liq-sub">
                        <span>Rem. − Descontos</span>
                        <span id="pr_liq_sub">0,00</span>
                    </div>
                    <div class="apagar-bar">
                        <span>A PAGAR</span>
                        <span id="pr_apagar">0,00 Kz</span>
                    </div>
                    <div id="prev_modo_pag" style="font-size:.72rem;color:#94a3b8;margin-top:.4rem;text-align:center"></div>
                </div>

                <div style="padding:.75rem 1rem 1rem">
                    <button id="btn_gerar" class="btn-primary-solid" onclick="guardarRecibo()" disabled>
                        <i class="bi bi-save"></i> Gerar e Guardar Recibo
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
const EMPRESAS = @json($empresasJson);
</script>
@endsection

@push('scripts')
<script>
let empresaAtual = null;
let funcionarioAtual = null;

const fmt = v => parseFloat(v || 0).toLocaleString('pt-AO', {minimumFractionDigits:2, maximumFractionDigits:2});

document.getElementById('sel_empresa').addEventListener('change', function () {
    const id = parseInt(this.value);
    empresaAtual = EMPRESAS.find(e => e.id === id) || null;
    funcionarioAtual = null;

    const selF = document.getElementById('sel_funcionario');
    selF.innerHTML = '<option value="">— Selecione o funcionário —</option>';
    selF.disabled = !empresaAtual;

    if (empresaAtual) {
        empresaAtual.funcionarios.forEach(f => {
            const o = document.createElement('option');
            o.value = f.id;
            o.textContent = f.nome;
            selF.appendChild(o);
        });
        document.getElementById('prev_empresa').textContent = empresaAtual.nome;
        document.getElementById('prev_empresa_info').textContent =
            [empresaAtual.endereco, empresaAtual.email, 'Tel: ' + empresaAtual.telefone]
            .filter(Boolean).join(' | ');
        const logo = document.getElementById('prev_logo');
        if (empresaAtual.logotipo) {
            logo.src = empresaAtual.logotipo;
            logo.classList.remove('d-none');
        } else { logo.classList.add('d-none'); }
        document.getElementById('conta_bancaria').value = empresaAtual.conta_bancaria || '';
    }
    atualizarBotao();
});

document.getElementById('sel_funcionario').addEventListener('change', function () {
    const id = parseInt(this.value);
    funcionarioAtual = empresaAtual?.funcionarios.find(f => f.id === id) || null;
    if (!funcionarioAtual) { atualizarBotao(); return; }
    document.getElementById('prev_id_func').textContent = funcionarioAtual.id;
    document.getElementById('prev_nome').textContent    = funcionarioAtual.nome;
    document.getElementById('prev_funcao').textContent  = funcionarioAtual.funcao;
    document.getElementById('prev_inss').textContent    = funcionarioAtual.inss || '—';
    buscarDadosFolha();
    atualizarBotao();
});

document.getElementById('sel_mes').addEventListener('change', () => {
    if (funcionarioAtual) buscarDadosFolha();
    atualizarMesPreview();
});
document.getElementById('fecho_ponto').addEventListener('change', () => {
    const v = document.getElementById('fecho_ponto').value;
    document.getElementById('prev_fecho').textContent = v
        ? new Date(v + 'T00:00:00').toLocaleDateString('pt-PT') : '—';
});
document.getElementById('modo_pagamento').addEventListener('input', atualizarModoPag);
document.getElementById('conta_bancaria').addEventListener('input', atualizarModoPag);

function atualizarModoPag() {
    const conta = document.getElementById('conta_bancaria').value;
    const modo  = document.getElementById('modo_pagamento').value;
    document.getElementById('prev_modo_pag').textContent =
        modo ? modo + (conta ? ' · ' + conta : '') : '';
}

function atualizarMesPreview() {
    const mes = document.getElementById('sel_mes').value;
    if (!mes) return;
    const [y, m] = mes.split('-');
    const nomes = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho',
                   'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
    document.getElementById('prev_mes').textContent = (nomes[parseInt(m)-1] || m) + ' ' + y;
}
atualizarMesPreview();

function buscarDadosFolha() {
    if (!empresaAtual || !funcionarioAtual) return;
    fetch('{{ route("recibos.dados-folha") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({
            empresa_id: empresaAtual.id,
            funcionario_id: funcionarioAtual.id,
            mes: document.getElementById('sel_mes').value,
        })
    })
    .then(r => r.json())
    .then(d => {
        if (d.error) return;
        const mapa = {
            salario_base: d.salario_base||0, horas_extras: d.horas_extras||0,
            sub_transporte: d.sub_transporte||0, sub_alimentacao: d.sub_alimentacao||0,
            abono_familia: d.abono_familia||0, vales: d.vales||0,
            faltas: d.faltas||0, irt: d.irt||0, inss_3: d.inss_3||0,
            outros_descontos: d.outros_descontos||0,
        };
        Object.entries(mapa).forEach(([k,v]) => {
            const el = document.getElementById(k);
            if (el) el.value = v;
        });
        window._folhaItemId = d.item_id || null;

        const fonte = document.getElementById('alerta_fonte');
        const txt   = document.getElementById('txt_fonte');
        fonte.style.display = 'block';
        fonte.className = 'fonte-alert ' + (d.fonte === 'folha' ? 'info' : 'warning');
        txt.textContent = d.fonte === 'folha'
            ? 'Dados importados da folha de salário do mês seleccionado.'
            : 'Não foi encontrada folha para este mês. A usar dados cadastrais do funcionário.';
        calcularTotais();
    })
    .catch(() => {});
}

function calcularTotais() {
    const rem  = ['salario_base','horas_extras','sub_transporte','sub_alimentacao',
                  'premio_assiduidade','premio_produtividade','abono_familia'];
    const desc = ['vales','faltas','dias_nao_trabalhados','irt','inss_3','outros_descontos'];
    const pRem  = {salario_base:'pr_sb',horas_extras:'pr_he',sub_transporte:'pr_tr',
                   sub_alimentacao:'pr_al',premio_assiduidade:'pr_pa',
                   premio_produtividade:'pr_pp',abono_familia:'pr_af'};
    const pDesc = {vales:'pr_vl',faltas:'pr_fa',dias_nao_trabalhados:'pr_nt',
                   irt:'pr_irt',inss_3:'pr_inss',outros_descontos:'pr_od'};

    let totalRem = 0, totalDesc = 0;
    rem.forEach(c => {
        const v = parseFloat(document.getElementById(c)?.value || 0);
        totalRem += v;
        if (pRem[c]) document.getElementById(pRem[c]).textContent = fmt(v);
    });
    desc.forEach(c => {
        const v = parseFloat(document.getElementById(c)?.value || 0);
        totalDesc += v;
        if (pDesc[c]) document.getElementById(pDesc[c]).textContent = fmt(v);
    });

    const liquido = totalRem - totalDesc;
    document.getElementById('total_rem').textContent     = fmt(totalRem) + ' Kz';
    document.getElementById('total_desc').textContent    = fmt(totalDesc) + ' Kz';
    document.getElementById('total_liq').textContent     = fmt(liquido) + ' Kz';
    document.getElementById('pr_total_rem').textContent  = fmt(totalRem);
    document.getElementById('pr_total_desc').textContent = fmt(totalDesc);
    document.getElementById('pr_liq_sub').textContent    = fmt(liquido);
    document.getElementById('pr_apagar').textContent     = fmt(liquido) + ' Kz';
}

function atualizarBotao() {
    const ok = empresaAtual && funcionarioAtual && document.getElementById('sel_mes').value;
    document.getElementById('btn_gerar').disabled = !ok;
}

function guardarRecibo() {
    if (!empresaAtual || !funcionarioAtual) return;
    const campos = ['salario_base','horas_extras','sub_transporte','sub_alimentacao',
                    'premio_assiduidade','premio_produtividade','abono_familia',
                    'vales','faltas','dias_nao_trabalhados','irt','inss_3','outros_descontos'];
    const payload = {
        empresa_id: empresaAtual.id, funcionario_id: funcionarioAtual.id,
        mes: document.getElementById('sel_mes').value,
        fecho_ponto: document.getElementById('fecho_ponto').value || null,
        modo_pagamento: document.getElementById('modo_pagamento').value,
        conta_bancaria: document.getElementById('conta_bancaria').value,
        folha_salario_item_id: window._folhaItemId || null,
    };
    campos.forEach(c => { payload[c] = parseFloat(document.getElementById(c)?.value || 0); });

    const btn = document.getElementById('btn_gerar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>A guardar...';

    fetch('{{ route("recibos.store") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.href = '{{ url("recibos") }}/' + d.recibo_id;
        } else {
            alert('Ocorreu um erro ao guardar o recibo.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-save"></i> Gerar e Guardar Recibo';
        }
    })
    .catch(() => {
        alert('Erro de comunicação com o servidor.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save"></i> Gerar e Guardar Recibo';
    });
}
</script>
@endpush