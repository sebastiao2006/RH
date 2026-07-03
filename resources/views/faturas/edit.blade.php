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
.fatura-page .alert {
    padding: .85rem 1.1rem;
    border-radius: var(--radius);
    margin-bottom: 1.5rem;
    font-size: .92rem;
    border: 1px solid transparent;
}
.fatura-page .alert-danger { background: var(--danger-bg); border-color: #EFC6BF; color: var(--danger); }
.fatura-page .alert ul { margin: 0; padding-left: 1.1rem; }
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
.fatura-page .muted { color: var(--ink-soft); font-size: .85rem; margin: .75rem 0 1.25rem; }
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
@media (max-width: 640px) {
    .fatura-page { padding: 1.5rem 1rem; }
    .fatura-page .page-header { flex-direction: column; align-items: flex-start; }
}
</style>

<div class="page-header">
    <h3>Editar Fatura {{ $fatura->numero }}</h3>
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

<form method="POST" action="{{ route('faturas.update', $fatura) }}" id="form-fatura">
    @csrf
    @method('PUT')

    <div class="form-section">
        <h5>Dados Gerais</h5>
        <div class="form-grid">
            <div class="field">
                <label>Empresa (Cliente)</label>
                <select name="empresa_id" class="input" required>
                    @foreach ($empresas as $empresa)
                        <option value="{{ $empresa->id }}" {{ $fatura->empresa_id == $empresa->id ? 'selected' : '' }}>
                            {{ $empresa->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Mês de Referência</label>
                <input type="month" name="mes_referencia" class="input" value="{{ $fatura->mes_referencia }}" required>
            </div>

            <div class="field">
                <label>Data de Emissão</label>
                <input type="date" name="data_emissao" class="input" value="{{ $fatura->data_emissao->format('Y-m-d') }}" required>
            </div>

            <div class="field">
                <label>Data de Vencimento</label>
                <input type="date" name="data_vencimento" class="input" value="{{ $fatura->data_vencimento->format('Y-m-d') }}" required>
            </div>

            <div class="field">
                <label>Data Ref. Doc</label>
                <input type="text" name="data_ref_doc" class="input" value="{{ $fatura->data_ref_doc }}">
            </div>
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Regime</label>
                <input type="text" name="regime" class="input" value="{{ $fatura->regime }}">
            </div>
            <div class="field">
                <label>Taxa de Retenção (%)</label>
                <input type="number" step="0.01" min="0" max="99" name="taxa_retencao" id="taxa_retencao"
                       class="input" value="{{ $fatura->taxa_retencao }}" required>
            </div>
            <div class="field">
                <label>Imposto Cativo (Kz)</label>
                <input type="number" step="0.01" min="0" name="valor_imposto_cativo" id="valor_imposto_cativo"
                       class="input" value="{{ $fatura->valor_imposto_cativo }}">
            </div>
        </div>

        <div class="field wide">
            <label>Observação</label>
            <input type="text" name="observacao" class="input" value="{{ $fatura->observacao }}">
        </div>
    </div>

    <div class="form-section">
        <h5>Itens / Serviços</h5>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Cód.</th><th>Descrição</th><th style="width:120px">Preço Uni</th>
                    <th style="width:90px">Unid.</th><th style="width:90px">Qtd</th>
                    <th style="width:100px">Desc.</th><th style="width:90px">Taxa IVA %</th><th></th>
                </tr>
            </thead>
            <tbody id="corpo-itens">
                @foreach ($fatura->itens as $i => $item)
                <tr>
                    <td><input type="text" name="itens[{{ $i }}][cod_produto]" class="input" value="{{ $item->cod_produto }}"></td>
                    <td><input type="text" name="itens[{{ $i }}][descricao]" class="input" value="{{ $item->descricao }}" required></td>
                    <td><input type="number" step="0.01" name="itens[{{ $i }}][preco_unitario]" class="input" value="{{ $item->preco_unitario }}"></td>
                    <td><input type="text" name="itens[{{ $i }}][unidade]" class="input" value="{{ $item->unidade }}"></td>
                    <td><input type="number" step="0.01" name="itens[{{ $i }}][quantidade]" class="input" value="{{ $item->quantidade }}"></td>
                    <td><input type="number" step="0.01" name="itens[{{ $i }}][desconto]" class="input" value="{{ $item->desconto }}"></td>
                    <td><input type="number" step="0.01" name="itens[{{ $i }}][taxa_iva]" class="input" value="{{ $item->taxa_iva }}"></td>
                    <td><button type="button" class="btn-icon" onclick="this.closest('tr').remove()">&times;</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p class="muted">Os totais serão recalculados automaticamente ao gravar, com base nos itens e taxas acima.</p>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Alterações</button>
    <a href="{{ route('faturas.show', $fatura) }}" class="btn btn-outline">Cancelar</a>
</form>
</div>
@endsection