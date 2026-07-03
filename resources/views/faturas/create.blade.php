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
.fatura-page .page-header h3 { font-size: 1.65rem; letter-spacing: .01em; }
.fatura-page .page-header .actions { display: flex; gap: .6rem; flex-wrap: wrap; }
.fatura-page .alert {
    padding: .85rem 1.1rem;
    border-radius: var(--radius);
    margin-bottom: 1.5rem;
    font-size: .92rem;
    border: 1px solid transparent;
}
.fatura-page .alert-success { background: var(--accent-bg); border-color: #BEDFCB; color: var(--accent-dark); }
.fatura-page .alert-danger { background: var(--danger-bg); border-color: #EFC6BF; color: var(--danger); }
.fatura-page .alert ul { margin: 0; padding-left: 1.1rem; }
.fatura-page .card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    box-shadow: 0 1px 2px rgba(31,42,36,.04);
    margin-bottom: 1.75rem;
}
.fatura-page .card-body { padding: 1.5rem; }
.fatura-page .card h5, .fatura-page .card h6 {
    font-size: .78rem; text-transform: uppercase; letter-spacing: .08em;
    color: var(--ink-soft); font-family: 'Inter', sans-serif; font-weight: 600; margin-bottom: 1rem;
}
.fatura-page .form-section { margin-bottom: 2rem; }
.fatura-page .form-section > h5 {
    font-family: 'Lora', serif; font-size: 1.05rem; color: var(--ink); text-transform: none;
    letter-spacing: 0; font-weight: 600; border-bottom: 1px solid var(--line);
    padding-bottom: .6rem; margin-bottom: 1.2rem;
}
.fatura-page .form-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 1rem 1.25rem; margin-bottom: 1.25rem;
}
.fatura-page .field { display: flex; flex-direction: column; gap: .35rem; }
.fatura-page .field.wide { grid-column: 1 / -1; }
.fatura-page label {
    font-size: .74rem; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ink-soft); font-weight: 600;
}
.fatura-page .hint { font-size: .74rem; color: var(--ink-soft); font-style: italic; }
.fatura-page .input,
.fatura-page input[type="text"],
.fatura-page input[type="date"],
.fatura-page input[type="month"],
.fatura-page input[type="number"],
.fatura-page select {
    font-family: 'Inter', sans-serif; font-size: .92rem; padding: .55rem .7rem;
    border: 1px solid var(--line); border-radius: 4px; background: var(--surface);
    color: var(--ink); width: 100%; transition: border-color .15s ease, box-shadow .15s ease;
}
.fatura-page input:focus, .fatura-page select:focus {
    outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-bg);
}
.fatura-page input:disabled { background: #F0F1EE; color: var(--ink-soft); }
.fatura-page .btn {
    display: inline-flex; align-items: center; gap: .4rem; font-family: 'Inter', sans-serif;
    font-size: .87rem; font-weight: 600; padding: .6rem 1.1rem; border-radius: 4px;
    border: 1px solid transparent; cursor: pointer; text-decoration: none;
    transition: all .15s ease; line-height: 1.1;
}
.fatura-page .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
.fatura-page .btn-primary:hover { background: var(--accent-dark); border-color: var(--accent-dark); }
.fatura-page .btn-outline { background: transparent; color: var(--ink); border-color: var(--line); }
.fatura-page .btn-outline:hover { border-color: var(--ink); }
.fatura-page .btn-sm { padding: .35rem .65rem; font-size: .78rem; }
.fatura-page .btn-icon {
    width: 28px; height: 28px; padding: 0; justify-content: center; border-radius: 4px;
    background: var(--danger-bg); color: var(--danger); border: none; font-size: 1rem;
}
.fatura-page .btn-icon:hover { background: var(--danger); color: #fff; }
.fatura-page table { width: 100%; border-collapse: collapse; font-size: .89rem; }
.fatura-page thead th {
    text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em;
    color: var(--ink-soft); font-weight: 600; padding: .7rem .75rem; border-bottom: 2px solid var(--ink);
}
.fatura-page tbody td { padding: .5rem .6rem; border-bottom: 1px solid var(--line); vertical-align: middle; }
.fatura-page tbody tr:hover { background: #FAFBF9; }
.fatura-page .items-table .input { padding: .4rem .5rem; font-size: .85rem; }
.fatura-page .num { font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums; text-align: right; display: block; }
.fatura-page .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem 1.5rem; }
.fatura-page .summary-item .label {
    font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--ink-soft);
    font-weight: 600; display: block; margin-bottom: .25rem;
}
.fatura-page .summary-item .value { font-family: 'IBM Plex Mono', monospace; font-size: 1.05rem; font-variant-numeric: tabular-nums; }
.fatura-page .summary-item.total .value { font-size: 1.5rem; color: var(--accent-dark); font-weight: 600; }
.fatura-page .summary-item.total .label { color: var(--gold); }
@media (max-width: 640px) {
    .fatura-page { padding: 1.5rem 1rem; }
    .fatura-page .page-header { flex-direction: column; align-items: flex-start; }
}
</style>

<div class="page-header">
    <h3>Emitir Fatura</h3>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('faturas.store') }}" id="form-fatura">
    @csrf

    <div class="form-section">
        <h5>Dados Gerais</h5>
        <div class="form-grid">
            <div class="field">
                <label>Empresa (Cliente)</label>
                <select name="empresa_id" class="input" required>
                    <option value="">-- selecione --</option>
                    @foreach ($empresas as $empresa)
                        <option value="{{ $empresa->id }}" {{ old('empresa_id') == $empresa->id ? 'selected' : '' }}>
                            {{ $empresa->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Nº Fatura (sugerido)</label>
                <input type="text" class="input" value="{{ $numeroSugerido }}" disabled>
                <span class="hint">Gerado automaticamente ao gravar</span>
            </div>

            <div class="field">
                <label>Mês de Referência</label>
                <input type="month" name="mes_referencia" class="input"
                       value="{{ old('mes_referencia', now()->format('Y-m')) }}" required>
            </div>

            <div class="field">
                <label>Data de Emissão</label>
                <input type="date" name="data_emissao" class="input"
                       value="{{ old('data_emissao', now()->format('Y-m-d')) }}" required>
            </div>

            <div class="field">
                <label>Data de Vencimento</label>
                <input type="date" name="data_vencimento" class="input"
                       value="{{ old('data_vencimento', now()->format('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Data Ref. Doc (opcional)</label>
                <input type="text" name="data_ref_doc" class="input" value="{{ old('data_ref_doc') }}">
            </div>
            <div class="field">
                <label>Regime</label>
                <input type="text" name="regime" class="input" value="{{ old('regime', 'Geral') }}">
            </div>
            <div class="field">
                <label>Taxa de Retenção (%)</label>
                <input type="number" step="0.01" min="0" max="99" name="taxa_retencao" id="taxa_retencao"
                       class="input" value="{{ old('taxa_retencao', $emissor->taxa_retencao_padrao) }}" required>
            </div>
            <div class="field">
                <label>Imposto Cativo (Kz)</label>
                <input type="number" step="0.01" min="0" name="valor_imposto_cativo" id="valor_imposto_cativo"
                       class="input" value="{{ old('valor_imposto_cativo', 0) }}">
            </div>
        </div>

        <div class="field wide">
            <label>Observação</label>
            <input type="text" name="observacao" class="input"
                   placeholder="Deixe em branco para gerar automaticamente com base no mês de referência"
                   value="{{ old('observacao') }}">
        </div>
    </div>

    <div class="form-section">
        <h5>Itens / Serviços</h5>
        <table class="items-table" id="tabela-itens">
            <thead>
                <tr>
                    <th>Cód.</th>
                    <th>Descrição</th>
                    <th style="width:120px">Preço Uni</th>
                    <th style="width:90px">Unid.</th>
                    <th style="width:90px">Qtd</th>
                    <th style="width:100px">Desc.</th>
                    <th style="width:90px">Taxa IVA %</th>
                    <th style="width:130px">Total S/Imp</th>
                    <th style="width:40px"></th>
                </tr>
            </thead>
            <tbody id="corpo-itens">
                <tr>
                    <td><input type="text" name="itens[0][cod_produto]" class="input" value="001642"></td>
                    <td><input type="text" name="itens[0][descricao]" class="input" value="SERVIÇOS DE CONTABILIDADE" required></td>
                    <td><input type="number" step="0.01" name="itens[0][preco_unitario]" class="input preco" value="100000"></td>
                    <td><input type="text" name="itens[0][unidade]" class="input" value="UNI"></td>
                    <td><input type="number" step="0.01" name="itens[0][quantidade]" class="input qtd" value="1"></td>
                    <td><input type="number" step="0.01" name="itens[0][desconto]" class="input desconto" value="0"></td>
                    <td><input type="number" step="0.01" name="itens[0][taxa_iva]" class="input taxa-iva-item" value="0"></td>
                    <td><span class="total-item num">0,00</span></td>
                    <td><button type="button" class="btn-icon btn-remover-item">&times;</button></td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="btn-add-item" class="btn btn-outline btn-sm" style="margin-top:.9rem;">+ Adicionar Item</button>
    </div>

    <div class="card">
        <div class="card-body">
            <h6>Resumo (calculado automaticamente — igual à lógica da fatura modelo)</h6>
            <div class="summary-grid">
                <div class="summary-item"><span class="label">Subtotal</span><span class="value" id="r-subtotal">0,00</span></div>
                <div class="summary-item"><span class="label">Valor IVA</span><span class="value" id="r-iva">0,00</span></div>
                <div class="summary-item"><span class="label">Total Sem Retenção</span><span class="value" id="r-sem-retencao">0,00</span></div>
                <div class="summary-item"><span class="label">Retenção na Fonte</span><span class="value" id="r-retencao">0,00</span></div>
                <div class="summary-item"><span class="label">Total Ilíquido</span><span class="value" id="r-iliquido">0,00</span></div>
                <div class="summary-item total"><span class="label">Total (Kz)</span><span class="value" id="r-total">0,00</span></div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Emitir Fatura</button>
</form>
</div>

<script>
let indiceItem = 1;

function formatarKz(valor) {
    return Number(valor || 0).toLocaleString('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function linhaItemHtml(indice) {
    return `
    <tr>
        <td><input type="text" name="itens[${indice}][cod_produto]" class="input"></td>
        <td><input type="text" name="itens[${indice}][descricao]" class="input" required></td>
        <td><input type="number" step="0.01" name="itens[${indice}][preco_unitario]" class="input preco" value="0"></td>
        <td><input type="text" name="itens[${indice}][unidade]" class="input" value="UNI"></td>
        <td><input type="number" step="0.01" name="itens[${indice}][quantidade]" class="input qtd" value="1"></td>
        <td><input type="number" step="0.01" name="itens[${indice}][desconto]" class="input desconto" value="0"></td>
        <td><input type="number" step="0.01" name="itens[${indice}][taxa_iva]" class="input taxa-iva-item" value="0"></td>
        <td><span class="total-item num">0,00</span></td>
        <td><button type="button" class="btn-icon btn-remover-item">&times;</button></td>
    </tr>`;
}

document.getElementById('btn-add-item').addEventListener('click', function () {
    document.getElementById('corpo-itens').insertAdjacentHTML('beforeend', linhaItemHtml(indiceItem));
    indiceItem++;
    recalcular();
});

document.getElementById('corpo-itens').addEventListener('click', function (e) {
    if (e.target.classList.contains('btn-remover-item')) {
        e.target.closest('tr').remove();
        recalcular();
    }
});

document.getElementById('form-fatura').addEventListener('input', recalcular);

async function recalcular() {
    const linhas = document.querySelectorAll('#corpo-itens tr');
    const itens = [];

    linhas.forEach(linha => {
        itens.push({
            preco_unitario: parseFloat(linha.querySelector('.preco')?.value || 0),
            quantidade: parseFloat(linha.querySelector('.qtd')?.value || 0) || 1,
            desconto: parseFloat(linha.querySelector('.desconto')?.value || 0),
            taxa_iva: parseFloat(linha.querySelector('.taxa-iva-item')?.value || 0),
        });
    });

    if (itens.length === 0) return;

    const taxaRetencao = parseFloat(document.getElementById('taxa_retencao').value || 0);
    const impostoCativo = parseFloat(document.getElementById('valor_imposto_cativo').value || 0);

    try {
        const resposta = await fetch('{{ route('faturas.pre-calcular') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            },
            body: JSON.stringify({ itens, taxa_retencao: taxaRetencao, valor_imposto_cativo: impostoCativo })
        });

        if (!resposta.ok) return;
        const dados = await resposta.json();

        document.querySelectorAll('#corpo-itens tr').forEach((linha, i) => {
            linha.querySelector('.total-item').textContent = formatarKz(dados.itens[i]?.total_sem_imposto);
        });

        document.getElementById('r-subtotal').textContent = formatarKz(dados.subtotal);
        document.getElementById('r-iva').textContent = formatarKz(dados.valor_iva);
        document.getElementById('r-sem-retencao').textContent = formatarKz(dados.total_sem_retencao);
        document.getElementById('r-retencao').textContent = formatarKz(dados.valor_retencao_fonte);
        document.getElementById('r-iliquido').textContent = formatarKz(dados.total_iliquido);
        document.getElementById('r-total').textContent = formatarKz(dados.total_kz);
    } catch (erro) {
        console.error('Erro ao recalcular:', erro);
    }
}

document.addEventListener('DOMContentLoaded', recalcular);
</script>
@endsection