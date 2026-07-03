@extends('layouts.app')

@section('title', 'Editar Fatura ' . $fatura->numero)

@section('content')
<style>
    :root {
        --primary: #0153b4;
        --primary-light: #e8eef5;
        --border: #dde3ea;
        --bg: #f0f3f7;
        --text: #1e293b;
        --muted: #6b7a8d;
    }

    body { background: var(--bg); }

    .page-header {
        display: flex; align-items: center; justify-content: space-between;
        gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;
    }
    .page-title { font-size: 1.2rem; font-weight: 700; color: var(--text); margin: 0; }
    .page-sub { font-size: .8rem; color: var(--muted); margin: .15rem 0 0; }

    .alert-error-custom {
        background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid #dc3545;
        border-radius: 8px; padding: .75rem 1rem; font-size: .845rem; color: #991b1b;
        margin-bottom: 1.25rem;
    }
    .alert-error-custom ul { margin: .35rem 0 0; padding-left: 1.1rem; }

    .main-card {
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
        margin-bottom: 1.25rem; overflow: hidden;
    }
    .main-card-header {
        padding: .875rem 1.25rem; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: .5rem;
        font-weight: 600; font-size: .875rem; color: var(--text);
    }
    .main-card-body { padding: 1.25rem; }

    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem 1.25rem; margin-bottom: 1.1rem; }
    .field { display: flex; flex-direction: column; gap: .35rem; }
    .field.wide { grid-column: 1 / -1; }
    .field label {
        font-size: .72rem; text-transform: uppercase; letter-spacing: .05em;
        color: var(--muted); font-weight: 600;
    }
    .form-control-custom {
        font-size: .85rem; padding: .5rem .7rem; border: 1px solid var(--border);
        border-radius: 7px; background: #f8fafc; color: var(--text); width: 100%;
        transition: border-color .15s, box-shadow .15s;
    }
    .form-control-custom:focus {
        outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(1,83,180,.08); background: #fff;
    }
    .muted-note { color: var(--muted); font-size: .8rem; margin: .5rem 0 0; }

    .data-table { width: 100%; border-collapse: collapse; font-size: .845rem; }
    .data-table thead th {
        background: var(--primary); color: #fff; font-size: .7rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .05em; padding: .65rem .75rem; white-space: nowrap; border: none;
    }
    .data-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .data-table tbody tr:hover { background: #f8fafc; }
    .data-table td { padding: .45rem .5rem; vertical-align: middle; }
    .data-table .form-control-custom { padding: .4rem .5rem; font-size: .8rem; }

    .btn-icon-del {
        width: 28px; height: 28px; border-radius: 6px; border: 1px solid var(--border);
        background: #fef2f2; color: #dc3545; display: inline-flex; align-items: center;
        justify-content: center; cursor: pointer; transition: all .15s;
    }
    .btn-icon-del:hover { background: #dc3545; color: #fff; border-color: #dc3545; }

    .btn-add-item {
        display: inline-flex; align-items: center; gap: .4rem;
        border: 1px dashed var(--primary); color: var(--primary); background: var(--primary-light);
        border-radius: 7px; padding: .45rem .9rem; font-size: .8rem; font-weight: 600;
        cursor: pointer; margin-top: .9rem; transition: opacity .15s;
    }
    .btn-add-item:hover { opacity: .85; }

    .form-actions { display: flex; gap: .6rem; }
    .btn-save {
        display: inline-flex; align-items: center; gap: .4rem;
        background: var(--primary); color: #fff; border: none; border-radius: 7px;
        padding: .6rem 1.2rem; font-size: .85rem; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: opacity .15s;
    }
    .btn-save:hover { opacity: .88; color: #fff; }
    .btn-cancel {
        display: inline-flex; align-items: center; gap: .4rem;
        background: #fff; color: var(--text); border: 1px solid var(--border); border-radius: 7px;
        padding: .6rem 1.2rem; font-size: .85rem; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: all .15s;
    }
    .btn-cancel:hover { border-color: var(--muted); }

    @media (max-width: 640px) {
        .page-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="container-fluid py-4" style="max-width:1400px">

    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-pencil-square me-2" style="color:var(--primary)"></i>Editar Fatura {{ $fatura->numero }}</h1>
            <p class="page-sub">Atualize os dados e itens da fatura</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-error-custom">
            <strong><i class="bi bi-exclamation-triangle me-1"></i>Verifique os campos abaixo:</strong>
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

        <div class="main-card">
            <div class="main-card-header"><i class="bi bi-info-circle" style="color:var(--primary)"></i> Dados Gerais</div>
            <div class="main-card-body">
                <div class="form-grid">
                    <div class="field">
                        <label>Empresa (Cliente)</label>
                        <select name="empresa_id" class="form-control-custom" required>
                            @foreach ($empresas as $empresa)
                                <option value="{{ $empresa->id }}" {{ $fatura->empresa_id == $empresa->id ? 'selected' : '' }}>
                                    {{ $empresa->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Mês de Referência</label>
                        <input type="month" name="mes_referencia" class="form-control-custom" value="{{ $fatura->mes_referencia }}" required>
                    </div>
                    <div class="field">
                        <label>Data de Emissão</label>
                        <input type="date" name="data_emissao" class="form-control-custom" value="{{ $fatura->data_emissao->format('Y-m-d') }}" required>
                    </div>
                    <div class="field">
                        <label>Data de Vencimento</label>
                        <input type="date" name="data_vencimento" class="form-control-custom" value="{{ $fatura->data_vencimento->format('Y-m-d') }}" required>
                    </div>
                    <div class="field">
                        <label>Data Ref. Doc</label>
                        <input type="text" name="data_ref_doc" class="form-control-custom" value="{{ $fatura->data_ref_doc }}">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Regime</label>
                        <input type="text" name="regime" class="form-control-custom" value="{{ $fatura->regime }}">
                    </div>
                    <div class="field">
                        <label>Taxa de Retenção (%)</label>
                        <input type="number" step="0.01" min="0" max="99" name="taxa_retencao" id="taxa_retencao"
                               class="form-control-custom" value="{{ $fatura->taxa_retencao }}" required>
                    </div>
                    <div class="field">
                        <label>Imposto Cativo (Kz)</label>
                        <input type="number" step="0.01" min="0" name="valor_imposto_cativo" id="valor_imposto_cativo"
                               class="form-control-custom" value="{{ $fatura->valor_imposto_cativo }}">
                    </div>
                </div>

                <div class="field wide">
                    <label>Observação</label>
                    <input type="text" name="observacao" class="form-control-custom" value="{{ $fatura->observacao }}">
                </div>
            </div>
        </div>

        <div class="main-card">
            <div class="main-card-header"><i class="bi bi-list-ul" style="color:var(--primary)"></i> Itens / Serviços</div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Cód.</th><th>Descrição</th><th style="width:120px">Preço Uni</th>
                            <th style="width:90px">Unid.</th><th style="width:90px">Qtd</th>
                            <th style="width:100px">Desc.</th><th style="width:100px">Taxa IVA %</th><th style="width:44px"></th>
                        </tr>
                    </thead>
                    <tbody id="corpo-itens">
                        @foreach ($fatura->itens as $i => $item)
                        <tr>
                            <td><input type="text" name="itens[{{ $i }}][cod_produto]" class="form-control-custom" value="{{ $item->cod_produto }}"></td>
                            <td><input type="text" name="itens[{{ $i }}][descricao]" class="form-control-custom" value="{{ $item->descricao }}" required></td>
                            <td><input type="number" step="0.01" name="itens[{{ $i }}][preco_unitario]" class="form-control-custom" value="{{ $item->preco_unitario }}"></td>
                            <td><input type="text" name="itens[{{ $i }}][unidade]" class="form-control-custom" value="{{ $item->unidade ?: 'Un' }}" required></td>
                            <td><input type="number" step="0.01" name="itens[{{ $i }}][quantidade]" class="form-control-custom" value="{{ $item->quantidade }}"></td>
                            <td><input type="number" step="0.01" name="itens[{{ $i }}][desconto]" class="form-control-custom" value="{{ $item->desconto }}"></td>
                            <td><input type="number" step="0.01" name="itens[{{ $i }}][taxa_iva]" class="form-control-custom" value="{{ $item->taxa_iva }}"></td>
                            <td><button type="button" class="btn-icon-del" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="main-card-body" style="padding-top:0">
                <button type="button" class="btn-add-item" id="btn-add-item">
                    <i class="bi bi-plus-lg"></i> Adicionar Item
                </button>
                <p class="muted-note">Os totais serão recalculados automaticamente ao gravar, com base nos itens e taxas acima.</p>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Guardar Alterações</button>
            <a href="{{ route('faturas.show', $fatura) }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Cancelar</a>
        </div>
    </form>
</div>

<script>
(function () {
    var corpo = document.getElementById('corpo-itens');
    var btnAdd = document.getElementById('btn-add-item');
    var contador = {{ $fatura->itens->count() }};

    function linhaItem(indice) {
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td><input type="text" name="itens[' + indice + '][cod_produto]" class="form-control-custom"></td>' +
            '<td><input type="text" name="itens[' + indice + '][descricao]" class="form-control-custom" required></td>' +
            '<td><input type="number" step="0.01" name="itens[' + indice + '][preco_unitario]" class="form-control-custom"></td>' +
            '<td><input type="text" name="itens[' + indice + '][unidade]" class="form-control-custom" value="Un" required></td>' +
            '<td><input type="number" step="0.01" name="itens[' + indice + '][quantidade]" class="form-control-custom"></td>' +
            '<td><input type="number" step="0.01" name="itens[' + indice + '][desconto]" class="form-control-custom"></td>' +
            '<td><input type="number" step="0.01" name="itens[' + indice + '][taxa_iva]" class="form-control-custom"></td>' +
            '<td><button type="button" class="btn-icon-del" onclick="this.closest(\'tr\').remove()"><i class="bi bi-trash"></i></button></td>';
        return tr;
    }

    btnAdd.addEventListener('click', function () {
        corpo.appendChild(linhaItem(contador));
        contador++;
    });
})();
</script>
@endsection