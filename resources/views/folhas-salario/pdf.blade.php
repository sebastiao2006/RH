
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: Arial, sans-serif;
        font-size: 7.5pt;
        color: #0f172a;
        padding: 12px 14px;
    }

    /* ── CABEÇALHO ── */
    .header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 2px solid #1a3c5e;
    }
    .header-logo {
        width: 60px; height: 45px;
        margin-right: 14px;
        object-fit: contain;
    }
    .logo-placeholder {
        width: 60px; height: 45px;
        margin-right: 14px;
        background: #1a3c5e;
        color: white;
        font-size: 14pt;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
    }
    .header-info .empresa-nome {
        font-size: 13pt;
        font-weight: bold;
        color: #123a5a;
        text-transform: uppercase;
    }
    .header-info .header-sub {
        font-size: 8.5pt;
        color: #334155;
        margin-top: 2px;
    }

    /* ── TÍTULO DE SECÇÃO ── */
    .section-title {
        margin-top: 10px;
        margin-bottom: 4px;
        font-size: 9pt;
        font-weight: bold;
        color: #123a5a;
    }

    /* ══════════════════════════════
       TABELA PRINCIPAL
       ══════════════════════════════ */
    table.main {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 6.8pt;
    }

    /* cabeçalho principal */
    table.main thead tr:first-child th {
        background: #1a3c5e;
        color: white;
        padding: 4px 2px;
        border: 1px solid #2d5a82;
        text-align: center;
        font-size: 6.8pt;
    }
    /* sub-cabeçalho */
    table.main thead tr.sub th {
        background: #22497a;
        color: rgba(255,255,255,.9);
        padding: 3px 2px;
        border: 1px solid #2d5a82;
        text-align: center;
        font-size: 6.3pt;
    }

    /* células de dados */
    table.main tbody td {
        border: 1px solid #cbd5e1;
        padding: 3px 2px;
        height: 17px;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
    }
    table.main tbody td.left,
    table.main tfoot td.left { text-align: left; padding-left: 4px; }

    /* larguras fixas — 16 colunas no total */
    table.main col.c-no    { width: 2.5%;  }
    table.main col.c-nome  { width: 15%;   }
    table.main col.c-cat   { width: 10%;   }
    table.main col.c-base  { width: 7%;    }
    table.main col.c-trans { width: 5.5%;  }
    table.main col.c-alim  { width: 5.5%;  }
    table.main col.c-abono { width: 5%;    }
    table.main col.c-hex   { width: 5%;    }
    table.main col.c-bruto { width: 7%;    }
    table.main col.c-i3    { width: 6%;    }
    table.main col.c-i8    { width: 6%;    }
    table.main col.c-irt   { width: 6%;    }
    table.main col.c-falt  { width: 5%;    }
    table.main col.c-dfalt { width: 6%;    }
    table.main col.c-outros{ width: 6%;    }
    table.main col.c-liq   { width: 7.5%;  }

    /* Salário Líquido – fundo amarelo */
    table.main thead th.th-liq,
    table.main tbody td.col-liq,
    table.main tfoot td.col-liq {
        background: #fff176 !important;
        color: #0f172a !important;
        font-weight: bold;
    }

    /* rodapé da tabela – azul escuro */
    table.main tfoot td {
        background: #1a3c5e !important;
        color: white;
        font-weight: bold;
        padding: 4px 2px;
        border: 1px solid #2d5a82;
        text-align: center;
    }
    table.main tfoot td.col-liq {
        background: #fff176 !important;
        color: #0f172a !important;
    }

    /* linhas alternadas */
    table.main tbody tr:nth-child(even) td { background: #f8fafc; }
    table.main tbody tr:nth-child(odd)  td { background: #ffffff; }
    table.main tbody td.col-liq            { background: #fff176 !important; }

    /* descontos — texto vermelho suave */
    table.main tbody td.col-desc { color: #b91c1c; }
    table.main tfoot td.col-desc { color: #fca5a5; }

    /* horas extras — texto verde suave */
    table.main tbody td.col-hex  { color: #15803d; }

    /* ══════════════════════════════
       TABELA RESUMO
       ══════════════════════════════ */
    table.resumo {
        margin-top: 8px;
        border-collapse: collapse;
        font-size: 8pt;
        width: 300px;
    }
    table.resumo td {
        border: 1px solid #94a3b8;
        padding: 3px 6px;
    }
    table.resumo td.lbl {
        background: #e2eaf3;
        font-weight: bold;
        color: #1a3c5e;
        width: 200px;
    }
    table.resumo td.val {
        text-align: right;
        background: #ffffff;
        font-weight: bold;
        width: 100px;
    }
    table.resumo td.val.red  { color: #b91c1c; }
    table.resumo td.val.green{ color: #15803d; }

    /* ══════════════════════════════
       TABELA DIÁRIO
       ══════════════════════════════ */
    table.diario {
        margin-top: 6px;
        width: 70%;
        border-collapse: collapse;
        font-size: 8pt;
    }
    table.diario th {
        background: #1a3c5e;
        color: white;
        padding: 4px 5px;
        border: 1px solid #2d5a82;
        text-align: center;
    }
    table.diario td {
        border: 1px solid #cbd5e1;
        padding: 3px 5px;
        text-align: center;
    }
    table.diario td.left   { text-align: left; }
    table.diario td.debit  { text-align: right; font-weight: bold; color: #1a3c5e; }
    table.diario td.credit { text-align: right; color: #15803d; font-weight: bold; }

    /* ── RODAPÉ ── */
    .footer {
        margin-top: 14px;
        font-size: 7.5pt;
        color: #64748b;
        border-top: 1px solid #cbd5e1;
        padding-top: 4px;
        text-align: center;
    }
</style>
</head>
<body>

{{-- ══ CABEÇALHO ══ --}}
<div class="header">
    @if(!empty($empresa->logo))
        <img class="header-logo" src="{{ public_path('storage/'.$empresa->logo) }}" alt="">
    @elseif(!empty($empresa->logotipo))
        <img class="header-logo" src="{{ public_path('storage/'.$empresa->logotipo) }}" alt="">
    @else
        <div class="logo-placeholder">{{ strtoupper(substr($empresa->nome,0,2)) }}</div>
    @endif
    <div class="header-info">
        <div class="empresa-nome">{{ strtoupper($empresa->nome) }}</div>
        <div class="header-sub">Folha de Salário &mdash; {{ $mesLabel }}</div>
        @if(!empty($empresa->nif))
            <div class="header-sub">NIF: {{ $empresa->nif }}</div>
        @endif
    </div>
</div>

{{-- ══ CÁLCULO DOS TOTAIS ══ --}}
@php
    $t = [
        'base'   => 0, 'trans'  => 0, 'alim'   => 0, 'abono'  => 0,
        'hex'    => 0, 'bruto'  => 0,
        'inss3'  => 0, 'inss8'  => 0, 'irt'    => 0,
        'faltas' => 0, 'dfalt'  => 0, 'outros' => 0,
        'liq'    => 0,
    ];
    foreach ($funcionarios as $f) {
        $t['base']   += $f['salario_base'];
        $t['trans']  += $f['transporte'];
        $t['alim']   += $f['alimentacao'];
        $t['abono']  += $f['abono'];
        $t['hex']    += $f['horas_extras_val']  ?? 0;
        $t['bruto']  += $f['bruto'];
        $t['inss3']  += $f['inss3'];
        $t['inss8']  += $f['inss8'];
        $t['irt']    += $f['irt'];
        $t['faltas'] += $f['faltas']            ?? 0;
        $t['dfalt']  += $f['desc_faltas']       ?? 0;
        $t['outros'] += $f['outros_descontos']  ?? 0;
        $t['liq']    += $f['liquido'];
    }
    if (!function_exists('fmt')) {
        function fmt($n) { return number_format((float)$n, 2, ',', '.'); }
    }
@endphp

{{-- ══ TABELA PRINCIPAL ══ --}}
<div class="section-title">Mapa de Salários</div>

<table class="main">
    <colgroup>
        <col class="c-no">
        <col class="c-nome">
        <col class="c-cat">
        <col class="c-base">
        <col class="c-trans">
        <col class="c-alim">
        <col class="c-abono">
        <col class="c-hex">
        <col class="c-bruto">
        <col class="c-i3">
        <col class="c-i8">
        <col class="c-irt">
        <col class="c-falt">
        <col class="c-dfalt">
        <col class="c-outros">
        <col class="c-liq">
    </colgroup>
    <thead>
        <tr>
            <th rowspan="2">Nº</th>
            <th rowspan="2">Nome do Funcionário</th>
            <th rowspan="2">Categoria</th>
            <th rowspan="2">Salário Base</th>
            <th colspan="4">Subsídios / Adicionais</th>
            <th rowspan="2">Salário Bruto</th>
            <th colspan="5">Descontos</th>
            <th rowspan="2" class="th-liq">Salário<br>Líquido</th>
        </tr>
        <tr class="sub">
            <th>Transporte</th>
            <th>Alimentação</th>
            <th>Abono f.</th>
            <th>H. Extras</th>
            <th>INSS 3%</th>
            <th>INSS 8%</th>
            <th>IRT</th>
            <th>Faltas<br>(dias)</th>
            <th>Desc.<br>Faltas</th>
            <th>Outros<br>Desc.</th>
        </tr>
    </thead>
    <tbody>
        @foreach($funcionarios as $i => $f)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td class="left">{{ $f['nome'] }}</td>
            <td class="left">{{ $f['categoria'] }}</td>
            <td>{{ fmt($f['salario_base']) }}</td>
            <td>{{ fmt($f['transporte']) }}</td>
            <td>{{ fmt($f['alimentacao']) }}</td>
            <td>{{ fmt($f['abono']) }}</td>
            <td class="col-hex">{{ fmt($f['horas_extras_val'] ?? 0) }}</td>
            <td>{{ fmt($f['bruto']) }}</td>
            <td class="col-desc">{{ fmt($f['inss3']) }}</td>
            <td class="col-desc">{{ fmt($f['inss8']) }}</td>
            <td class="col-desc">{{ fmt($f['irt']) }}</td>
            <td class="col-desc">{{ (int)($f['faltas'] ?? 0) }}</td>
            <td class="col-desc">{{ fmt($f['desc_faltas'] ?? 0) }}</td>
            <td class="col-desc">{{ fmt($f['outros_descontos'] ?? 0) }}</td>
            <td class="col-liq">{{ fmt($f['liquido']) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="left">TOTAL GERAL</td>
            <td>{{ fmt($t['base']) }}</td>
            <td>{{ fmt($t['trans']) }}</td>
            <td>{{ fmt($t['alim']) }}</td>
            <td>{{ fmt($t['abono']) }}</td>
            <td>{{ fmt($t['hex']) }}</td>
            <td>{{ fmt($t['bruto']) }}</td>
            <td class="col-desc">{{ fmt($t['inss3']) }}</td>
            <td class="col-desc">{{ fmt($t['inss8']) }}</td>
            <td class="col-desc">{{ fmt($t['irt']) }}</td>
            <td class="col-desc">{{ $t['faltas'] }}</td>
            <td class="col-desc">{{ fmt($t['dfalt']) }}</td>
            <td class="col-desc">{{ fmt($t['outros']) }}</td>
            <td class="col-liq">{{ fmt($t['liq']) }}</td>
        </tr>
    </tfoot>
</table>

{{-- ══ RESUMO ══ --}}
<table class="resumo">
    <tr>
        <td class="lbl">S.IL (SB − faltas + Rem. Adic.)</td>
        <td class="val">{{ fmt($t['base']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total INSS 3% (trabalhador)</td>
        <td class="val red">{{ fmt($t['inss3']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total INSS 8% (entidade)</td>
        <td class="val red">{{ fmt($t['inss8']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total a depositar INSS (11%)</td>
        <td class="val red">{{ fmt($t['inss3'] + $t['inss8']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total Desconto Faltas</td>
        <td class="val red">{{ fmt($t['dfalt']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total Outros Descontos</td>
        <td class="val red">{{ fmt($t['outros']) }}</td>
    </tr>
    <tr>
        <td class="lbl">Total Horas Extras</td>
        <td class="val green">{{ fmt($t['hex']) }}</td>
    </tr>
    <tr>
        <td class="lbl" style="border-top:2px solid #1a3c5e">Total Salário Líquido</td>
        <td class="val green" style="border-top:2px solid #1a3c5e">{{ fmt($t['liq']) }}</td>
    </tr>
</table>

{{-- ══ EXTRATO DIÁRIO ══ --}}
@php
    $dataRef = \Carbon\Carbon::now()->format('Y/m/20');
    $diario = [
        ['72.21 — Salário Base',           $t['base'],  0],
        ['72.22 — Sub. Alimentação',        $t['alim'],  0],
        ['72.23 — Sub. Transporte',         $t['trans'], 0],
        ['72.24 — Abono p/ Falta',          $t['abono'], 0],
        ['72.25 — Horas Extras',            $t['hex'],   0],
        ['72.522 — Encargos Sociais (8%)',  $t['inss8'], 0],
        ['34.91 — INSS (3% + 8%)',          0,           $t['inss3'] + $t['inss8']],
        ['34.92 — Desconto Faltas',         0,           $t['dfalt']],
        ['34.93 — Outros Descontos',        0,           $t['outros']],
    ];
@endphp

<div class="section-title" style="margin-top:14px">Extrato de Diário 61-Salários</div>
<table class="diario">
    <thead>
        <tr>
            <th style="width:12%">Data</th>
            <th style="width:14%">Nº Diário</th>
            <th style="width:42%">Descrição</th>
            <th style="width:16%">Débito</th>
            <th style="width:16%">Crédito</th>
        </tr>
    </thead>
    <tbody>
        @foreach($diario as $l)
        <tr>
            <td>{{ $dataRef }}</td>
            <td>61-Salário</td>
            <td class="left">{{ $l[0] }}</td>
            <td class="debit">{{ $l[1] ? fmt($l[1]) : '0,00' }}</td>
            <td class="{{ $l[2] ? 'credit' : '' }}">{{ $l[2] ? fmt($l[2]) : '0,00' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ══ RODAPÉ ══ --}}
<div class="footer">
    Gerado em {{ now()->format('d/m/Y H:i') }} &nbsp;|&nbsp; {{ $empresa->nome }} &nbsp;|&nbsp; Sistema RH
</div>

</body>
</html>