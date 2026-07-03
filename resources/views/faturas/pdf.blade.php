<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fatura {{ $fatura->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .cabecalho { width: 100%; overflow: hidden; margin-bottom: 10px; }
        .cabecalho .emissor { float: left; width: 55%; }
        .cabecalho .cliente { float: right; width: 40%; text-align: right; }
        .titulo-doc { text-align: right; font-weight: bold; }
        h2 { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #999; padding: 4px 6px; font-size: 10px; }
        th { background: #f0f0f0; text-align: left; }
        .sem-borda td, .sem-borda th { border: none; padding: 2px 0; }
        .totais { width: 45%; float: right; margin-top: 15px; }
        .totais td { border: none; padding: 2px 6px; }
        .totais .linha-final { border-top: 1px solid #333; font-weight: bold; }
        .rodape { clear: both; margin-top: 40px; font-size: 9px; color: #666; border-top: 1px solid #ccc; padding-top: 6px; }
        .banco-box { width: 55%; margin-top: 15px; }
    </style>
</head>
<body>

    <div class="titulo-doc">
        <div>Factura</div>
        <div>Original</div>
    </div>

    <div class="cabecalho">
        <div class="emissor">
            <h2>{{ $emissor->nome }}</h2>
            @if($emissor->nif)<div>Contribuinte Nº: <strong>{{ $emissor->nif }}</strong></div>@endif
            @if($emissor->telefone)<div>Telefone: {{ $emissor->telefone }}</div>@endif
            @if($emissor->site)<div>Site: {{ $emissor->site }}</div>@endif
            @if($emissor->email)<div>Email: {{ $emissor->email }}</div>@endif
            @if($emissor->endereco)<div>{{ $emissor->endereco }}</div>@endif
        </div>
        <div class="cliente">
            <div>Exmo.(s) Sr.(s)</div>
            <strong>{{ $fatura->empresa->nome }}</strong><br>
            {{ $fatura->empresa->endereco ?? '' }}
        </div>
    </div>

    <h3>{{ $fatura->numero }}</h3>

    <table class="sem-borda">
        <tr>
            <th>Data Emissão</th><th>Data Vencimento</th><th>Contribuinte</th><th>Data Ref. Doc</th>
        </tr>
        <tr>
            <td>{{ $fatura->data_emissao->format('Y-m-d') }}</td>
            <td>{{ $fatura->data_vencimento->format('Y-m-d') }}</td>
            <td>{{ $fatura->empresa->nif ?? '-' }}</td>
            <td>{{ $fatura->data_ref_doc ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Cod.Produto</th><th>Descrição</th><th>Preço Uni</th><th>Unid.</th>
                <th>Qtd</th><th>Desc</th><th>Taxa %</th><th>Total S/Imp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fatura->itens as $item)
            <tr>
                <td>{{ $item->cod_produto }}</td>
                <td>{{ $item->descricao }}</td>
                <td>{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                <td>{{ $item->unidade }}</td>
                <td>{{ number_format($item->quantidade, 2, ',', '.') }}</td>
                <td>{{ number_format($item->desconto, 2, ',', '.') }}</td>
                <td>{{ number_format($item->taxa_iva, 2, ',', '.') }}</td>
                <td>{{ number_format($item->total_sem_imposto, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table style="margin-top:8px;">
        <thead><tr><th colspan="3">Quadro Resumo de Imposto</th></tr></thead>
        <tbody>
            <tr>
                <td>IVA {{ number_format($fatura->taxa_iva, 0) }}%</td>
                <td>Incidência: {{ number_format($fatura->subtotal, 2, ',', '.') }}</td>
                <td>Imposto: {{ number_format($fatura->valor_iva, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="banco-box">
        <strong>Coordenadas Bancárias</strong>
        <table>
            <tr><th>Banco</th><th>Conta</th><th>Iban</th></tr>
            <tr>
                <td>{{ $emissor->banco ?? '-' }}</td>
                <td>{{ $emissor->numero_conta ?? '-' }}</td>
                <td>{{ $emissor->iban ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table class="totais">
        <tr><td>Total Ilíquido:</td><td>{{ number_format($fatura->total_iliquido, 2, ',', '.') }}</td></tr>
        <tr><td>Total Desconto:</td><td>{{ number_format($fatura->valor_desconto, 2, ',', '.') }}</td></tr>
        <tr><td>Total Imposto:</td><td>{{ number_format($fatura->valor_iva, 2, ',', '.') }}</td></tr>
        <tr><td>Total Imposto Cativo:</td><td>{{ number_format($fatura->valor_imposto_cativo, 2, ',', '.') }}</td></tr>
        <tr><td>Total Retenção na Fonte:</td><td>{{ number_format($fatura->valor_retencao_fonte, 2, ',', '.') }}</td></tr>
        <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
        <tr><td>Total Sem Retenção</td><td>{{ number_format($fatura->total_sem_retencao, 2, ',', '.') }}</td></tr>
        <tr class="linha-final"><td>Total (Kz)</td><td>{{ number_format($fatura->total_kz, 2, ',', '.') }}</td></tr>
    </table>

    <div class="rodape">
        <div>Regime: {{ $fatura->regime }}</div>
        <div>Observação: {{ $fatura->observacao }}</div>
    </div>

</body>
</html>
