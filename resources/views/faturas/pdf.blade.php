<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <title>Fatura - {{ $emissor->sigla ?? 'GFC' }}</title>
    <style>
        /* Controla a margem real da página do PDF (o DomPDF já aplica uma
           margem própria por defeito; se juntarmos padding no .page por cima,
           o conteúdo passa da largura útil e é cortado à direita). */
        @page {
            margin: 25px 30px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .page {
            width: 100%;
            padding: 0;
            box-sizing: border-box;
        }

        strong {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 4px 2px;
            vertical-align: top;
        }

        /* ===== CABEÇALHO (substitui display:flex por tabela, o DomPDF não suporta flexbox) ===== */
        .header-table td {
            vertical-align: top;
            padding: 0;
        }

        .company-info {
            width: 55%;
            line-height: 1.4;
        }

        .client-info {
            width: 45%;
            text-align: right;
            line-height: 1.4;
        }

        .logo-table td {
            padding: 0;
            vertical-align: middle;
        }

        .doc-title {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .border-tb {
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
        }

        .border-t {
            border-top: 1.5px solid #000;
        }

        .border-b {
            border-bottom: 1.5px solid #000;
        }

        .items-table th {
            text-align: left;
            border-bottom: 1px solid #000;
        }

        /* ===== BLOCO IMPOSTO/BANCO + TOTAIS (substitui display:flex por tabela) ===== */
        .tax-bank-table td {
            vertical-align: top;
            padding: 0;
        }

        .left-panels {
            width: 58%;
        }

        .right-totals {
            width: 42%;
            vertical-align: top;
        }

        .qr-placeholder {
            width: 65px;
            height: 65px;
            background: repeating-linear-gradient(45deg, #000 0, #000 2px, #fff 2px, #fff 4px), repeating-linear-gradient(-45deg, #000 0, #000 2px, #fff 2px, #fff 4px);
        }

        .footer {
            margin-top: 250px;
            text-align: center;
            font-size: 10px;
            line-height: 1.4;
        }

        .footer-final td {
            padding: 0;
            vertical-align: top;
        }
    </style>
</head>

<body>

    <div class="page">

        <table class="header-table">
            <tr>
                <td class="company-info" valign="top">
                    <table class="logo-table" style="width: auto; margin-bottom: 10px;">
                        <tr>
                            <td style="width: 90px; padding: 0;">
                                @php
                                    $logoPath = public_path('img/logo/logo.png');
                                    $logoSrc = file_exists($logoPath)
                                        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
                                        : null;
                                @endphp
                                <img src="{{ $logoSrc }}" width="110" height="80" style="display:block;"
                                    alt="logo">
                            </td>
                        </tr>
                    </table>

                    <strong>{{ $emissor->nome }}</strong><br>
                    Contribuinte Nº: <strong>{{ $emissor->nif }}</strong><br>
                    Telefone: <strong>{{ $emissor->telefone ?? '' }}</strong><br>
                    Site: {{ $emissor->site ?? '' }}<br>
                    Email: {{ $emissor->email ?? '' }}<br>
                    {{ $emissor->endereco ?? '' }}<br>
                    {{ $emissor->pais ?? '' }}
                </td>
                <td class="client-info" valign="top">
                    <div style="margin-bottom: 20px;">
                        <span style="font-size: 14px;"><strong>Factura</strong></span><br>
                        {{ $fatura->tipo_documento ?? 'Original' }}
                    </div>
                    Exmo.(s) Sr.(s)<br>
                    <strong>{{ $fatura->empresa->nome }}</strong><br>
                    {{ $fatura->empresa->endereco ?? '' }}
                    <br>
                    @if (!empty($fatura->qrcode))
                        <img src="{{ $fatura->qrcode }}" alt="qrcode"
                            style="width:65px; height:65px; margin-top:5px;">
                    @else
                        <div class="qr-placeholder" style="margin-left: auto;"></div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="doc-title"><strong>{{ $fatura->numero }}</strong></div>
        <table class="border-tb">
            <thead>
                <tr>
                    <th style="text-align: left;">Data Emissão</th>
                    <th style="text-align: left;">Data Vencimento</th>
                    <th style="text-align: left;">Contribuinte</th>
                    <th style="text-align: left;">Data Ref. Doc</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $fatura->data_emissao->format('Y-m-d') }}</td>
                    <td>{{ $fatura->data_vencimento->format('Y-m-d') }}</td>
                    <td>{{ $fatura->empresa->nif ?? '' }}</td>
                    <td>{{ $fatura->data_ref_doc ?? '' }}</td>
                </tr>
            </tbody>
        </table>
        <div style="font-size: 10px; margin-top: 5px; margin-bottom: 20px;">
            Os bens/Serviços foram colocados à disposição do adquirente na data do documento.
            {{ $fatura->local_entrega ?? '' }}
        </div>

        <table class="items-table border-tb">
            <thead>
                <tr>
                    <th style="width: 10%;">Cod.Produto</th>
                    <th style="width: 30%;">Descrição</th>
                    <th style="text-align: right; width: 12%;">Preço Uni</th>
                    <th style="text-align: center; width: 8%;">Unid.</th>
                    <th style="text-align: right; width: 5%;">Qtd</th>
                    <th style="text-align: right; width: 8%;">Desc</th>
                    <th style="text-align: right; width: 7%;">Taxa %</th>
                    <th style="text-align: right; width: 20%;">Total S/Imp</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($fatura->itens as $item)
                    <tr>
                        <td>{{ $item->cod_produto }}</td>
                        <td>{{ $item->descricao }}</td>
                        <td style="text-align: right;">{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                        <td style="text-align: center;">{{ $item->unidade }}</td>
                        <td style="text-align: right;">{{ number_format($item->quantidade, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($item->desconto, 2, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($item->taxa_iva, 2, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($item->total_sem_imposto, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="8" style="padding: 10px 0;"></td>
                </tr>
            </tbody>
        </table>

        <table class="tax-bank-table">
            <tr>
                <td class="left-panels" valign="top">
                    <strong>Quadro Resumo de Imposto</strong>
                    <table class="border-tb" style="margin-bottom: 20px;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">DESCRIÇÃO</th>
                                <th style="text-align: center;">INCIDÊNCIA</th>
                                <th style="text-align: right;">IMPOSTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>IVA {{ number_format($fatura->taxa_iva, 0) }}%</td>
                                <td style="text-align: center;">{{ number_format($fatura->subtotal, 2, ',', '.') }}
                                </td>
                                <td style="text-align: right;">{{ number_format($fatura->valor_iva, 2, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <strong>Coordenadas Bancárias</strong>
                    <table class="border-tb" style="margin-bottom: 20px;">
                        <thead>
                            <tr>
                                <th style="text-align: left; width: 35%;">Banco</th>
                                <th style="text-align: left; width: 15%;">Conta</th>
                                <th style="text-align: left; width: 50%;">Iban</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{!! nl2br(e($emissor->banco ?? '')) !!}</td>
                                <td>{{ $emissor->numero_conta ?? '' }}</td>
                                <td>{{ $emissor->iban ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
                <td class="right-totals" valign="top">
                    <div style="height: 160px;"></div>
                    <table class="border-t" style="margin-bottom: 30px;">
                        <tr>
                            <td style="text-align: left;"><strong>Total Iliquido:</strong></td>
                            <td style="text-align: right;">{{ number_format($fatura->total_iliquido, 2, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: left;"><strong>Total Desconto:</strong></td>
                            <td style="text-align: right;">{{ number_format($fatura->valor_desconto, 2, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: left;"><strong>Total Imposto:</strong></td>
                            <td style="text-align: right;">{{ number_format($fatura->valor_iva, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;"><strong>Total Imposto Cativo:</strong></td>
                            <td style="text-align: right;">
                                {{ number_format($fatura->valor_imposto_cativo, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;"><strong>Total Retenção na Fonte:</strong></td>
                            <td style="text-align: right;">
                                {{ number_format($fatura->valor_retencao_fonte, 2, ',', '.') }}</td>
                        </tr>
                    </table>

                    <table style="margin-bottom: 15px;">
                        <tr class="border-b">
                            <td style="text-align: left; padding-bottom: 5px;"><strong>Total Sem Retenção</strong></td>
                            <td style="text-align: right; padding-bottom: 5px;">
                                {{ number_format($fatura->total_sem_retencao, 2, ',', '.') }}</td>
                        </tr>
                    </table>

                    <table>
                        <tr class="border-b">
                            <td style="text-align: left; padding-bottom: 5px;"><strong>Total (Kz)</strong></td>
                            <td style="text-align: right; padding-bottom: 5px;">
                                {{ number_format($fatura->total_kz, 2, ',', '.') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer">
            qEPC - Processado por Programa Validado nº {{ $fatura->numero_validacao ?? '385/AGT/2022' }}<br>
            <strong>Numeração Interna: {{ $fatura->numeracao_interna ?? '' }} Impresso aos
                {{ $fatura->impresso_em ?? now()->format('H:i:s\TY-m-d') }} Utilizador:
                {{ $fatura->utilizador ?? '' }}</strong><br>
            <strong>Software {{ $fatura->software_nome ?? 'Negomil' }}_V_{{ $fatura->software_versao ?? '' }}
                {{ $fatura->modulo_codigo ?? '' }} Módulo: {{ $fatura->modulo_nome ?? 'COMERCIAL' }}</strong>

            <hr style="border: 0; border-top: 1.5px solid #000; margin: 5px 0;">

            <div style="margin-bottom: 15px;">página {{ $fatura->pagina_atual ?? 1 }} de
                {{ $fatura->pagina_total ?? 1 }}</div>

            <table class="footer-final">
                <tr>
                    <td style="width: 70%; text-align: left;">
                        Regime: {{ $fatura->regime ?? '' }}<br>
                        Observação: {{ $fatura->observacao ?? '' }}
                    </td>
                    <td style="width: 30%; text-align: right;">
                        Utilizador: {{ $fatura->utilizador ?? '' }}
                    </td>
                </tr>
            </table>
        </div>

    </div>

</body>

</html>
