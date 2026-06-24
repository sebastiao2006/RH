<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10pt;
        color: #111;
        padding: 28px 32px;
    }

    /* ── Cabeçalho ── */
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
    .logo img { max-height: 60px; max-width: 150px; }
    .empresa-nome { font-size: 11pt; font-weight: bold; color: #1a3c5e; text-transform: uppercase; }
    .empresa-info { font-size: 8pt; color: #444; line-height: 1.55; margin-top: 3px; }
    .titulo-recibo { text-align: right; }
    .titulo-recibo h1 { font-size: 15pt; font-weight: bold; color: #1a3c5e; border-bottom: 2px solid #1a3c5e; padding-bottom: 3px; }
    .titulo-recibo .badge { display: inline-block; background: #1a3c5e; color: #fff;
        font-size: 8pt; padding: 2px 9px; border-radius: 3px; margin-top: 4px; }

    hr.divisor { border: none; border-top: 2px solid #1a3c5e; margin: 10px 0; }
    hr.thin     { border: none; border-top: 1px solid #ccc; margin: 10px 0; }

    /* ── Dados funcionário ── */
    .dados { display: flex; justify-content: space-between; font-size: 9pt; margin-bottom: 14px; }
    .dados .label { font-weight: bold; }

    /* ── Tabelas ── */
    .tabelas { display: flex; gap: 12px; margin-bottom: 14px; }
    .tabelas table { width: 50%; border-collapse: collapse; font-size: 8.5pt; }
    .tabelas table th, .tabelas table td { border: 1px solid #bbb; padding: 4px 7px; }
    .tabelas table thead tr:first-child th { background: #1a3c5e; color: #fff; text-align: center; font-size: 9pt; }
    .tabelas table thead tr:last-child th  { background: #dde3ea; color: #1a3c5e; }
    .tabelas table tfoot td { background: #dde3ea; font-weight: bold; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }

    /* ── Líquido ── */
    .linha-liq { display: flex; justify-content: flex-end; align-items: center;
        gap: 20px; font-size: 9.5pt; margin-bottom: 6px; }
    .apagar-box { display: flex; justify-content: flex-end; margin-bottom: 12px; }
    .apagar-inner { background: #1a3c5e; color: #fff; padding: 6px 22px;
        font-size: 13pt; font-weight: bold; }
    .apagar-inner .label { font-size: 9pt; font-weight: normal; margin-right: 10px; }

    /* ── Rodapé ── */
    .modo-pag { font-size: 8.5pt; margin-bottom: 14px; }
    .declaracao { text-align: center; font-size: 8.5pt; margin-top: 8px; }
    .assinatura { border-top: 1px solid #333; width: 220px; margin: 28px auto 4px; }
    .rodape { text-align: center; font-size: 7.5pt; color: #666; margin-top: 14px; }
</style>
</head>
<body>

{{-- ── Cabeçalho ── --}}
<div class="header">
    <div class="logo">
        @if($recibo->empresa->logo)
            <img src="{{ public_path('storage/' . $recibo->empresa->logo) }}" alt="Logo">
        @endif
        <div class="empresa-nome">{{ $recibo->empresa->nome }}</div>
        <div class="empresa-info">
            {{ $recibo->empresa->endereco ?? $recibo->empresa->morada ?? '' }}<br>
            @if($recibo->empresa->contribuinte ?? $recibo->empresa->nif ?? false)
                Contribuinte: {{ $recibo->empresa->contribuinte ?? $recibo->empresa->nif }}<br>
            @endif
            @if($recibo->empresa->email) E-mail: {{ $recibo->empresa->email }}<br> @endif
            @if($recibo->empresa->telefone) Tel: {{ $recibo->empresa->telefone }} @endif
            @if($recibo->empresa->telemovel) | Tlm: {{ $recibo->empresa->telemovel }} @endif
        </div>
    </div>
    <div class="titulo-recibo">
        <h1>Recibo de Vencimento</h1>
        <span class="badge">Original</span>
    </div>
</div>

<hr class="divisor">

{{-- ── Dados do Funcionário ── --}}
<div class="dados">
    <div>
        <div><span class="label">ID Funcionário:</span> {{ $recibo->funcionario->id }}</div>
        <div><span class="label">Nome:</span> {{ $recibo->funcionario->nome }}</div>
        <div><span class="label">Função:</span> {{ $recibo->funcionario->cargo ?? '—' }}</div>
        <div><span class="label">INSS:</span> {{ $recibo->funcionario->inss ?? '—' }}</div>
    </div>
    <div class="text-right">
        <div><span class="label">Mês de:</span>
            {{ \Carbon\Carbon::parse($recibo->mes)->translatedFormat('F Y') }}
        </div>
        <div><span class="label">Fecho Ponto:</span>
            {{ $recibo->fecho_ponto ? \Carbon\Carbon::parse($recibo->fecho_ponto)->format('d/m/Y') : '—' }}
        </div>
    </div>
</div>

{{-- ── Tabelas ── --}}
@php
$rems = [
    'Salário Base'            => $recibo->salario_base,
    'Horas Extra'             => $recibo->horas_extras,
    'Subsídio de Transporte'  => $recibo->sub_transporte,
    'Subsídio de Alimentação' => $recibo->sub_alimentacao,
    'Prémio de Assiduidade'   => $recibo->premio_assiduidade,
    'Prémio de Produtividade' => $recibo->premio_produtividade,
    'Abono de Família'        => $recibo->abono_familia,
];
$descs = [
    'Vales'            => $recibo->vales,
    'Faltas'           => $recibo->faltas,
    'Não Trabalhados'  => $recibo->dias_nao_trabalhados,
    'IRT'              => $recibo->irt,
    'INSS (3%)'        => $recibo->inss_3,
    'Outros Descontos' => $recibo->outros_descontos,
];
$fmt = fn($v) => number_format((float)$v, 2, ',', '.');
@endphp

<div class="tabelas">
    {{-- Remunerações --}}
    <table>
        <thead>
            <tr><th colspan="2">Remunerações</th></tr>
            <tr><th>Designação</th><th class="text-right">Valor</th></tr>
        </thead>
        <tbody>
            @foreach($rems as $label => $valor)
            <tr>
                <td>{{ $label }}</td>
                <td class="text-right">{{ $fmt($valor) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="text-right"><b>TOTAL</b></td>
                <td class="text-right">{{ $fmt($recibo->total_remuneracoes) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- Descontos --}}
    <table>
        <thead>
            <tr><th colspan="2">Descontos</th></tr>
            <tr><th>Designação</th><th class="text-right">Valor</th></tr>
        </thead>
        <tbody>
            @foreach($descs as $label => $valor)
            <tr>
                <td>{{ $label }}</td>
                <td class="text-right">{{ $fmt($valor) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="text-right"><b>TOTAL</b></td>
                <td class="text-right">{{ $fmt($recibo->total_descontos) }}</td>
            </tr>
        </tfoot>
    </table>
</div>

{{-- ── Líquido ── --}}
<div class="linha-liq">
    <span style="color:#555">REMUNERAÇÕES &amp; DESCONTOS:</span>
    <span style="font-weight:600">{{ $fmt($recibo->liquido) }}</span>
</div>
<div class="apagar-box">
    <div class="apagar-inner">
        <span class="label">A PAGAR:</span>
        {{ $fmt($recibo->liquido) }}
    </div>
</div>

{{-- ── Modo de Pagamento ── --}}
@if($recibo->modo_pagamento)
<div class="modo-pag">
    Modo de Pagamento: &nbsp;{{ $recibo->modo_pagamento }}
    @if($recibo->conta_bancaria) – {{ $recibo->conta_bancaria }} @endif
</div>
@endif

<hr class="thin">

{{-- ── Declaração / Assinatura ── --}}
<div class="declaracao">
    <p>Declaro que recebi as quantias constantes neste recibo:</p>
    <div class="assinatura"></div>
    <div>O Funcionário</div>
</div>

<hr class="thin" style="margin-top:18px">

<div class="rodape">
    Documento processado por computador: {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
</div>

</body>
</html>