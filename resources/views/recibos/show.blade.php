@extends('layouts.app')

@section('title', 'Recibo de Vencimento')

@push('styles')

@endpush

@section('content')
<style>
.recibo-wrapper {
    max-width: 720px;
    margin: 0 auto;
    background: #fff;
    border: 1px solid #dde3ea;
    border-radius: 10px;
    padding: 2.5rem 2.5rem 2rem;
    box-shadow: 0 4px 24px rgba(0,0,0,.07);
}
.recibo-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1a3c5e;
    border-bottom: 2px solid #1a3c5e;
    padding-bottom: .3rem;
    margin-bottom: .2rem;
}
.empresa-nome { font-size: 1rem; font-weight: 700; color: #1a3c5e; text-transform: uppercase; }
.empresa-info { font-size: .78rem; color: #555; line-height: 1.6; }
table.recibo-tabela { border-collapse: collapse; width: 100%; font-size: .82rem; }
table.recibo-tabela th, table.recibo-tabela td { border: 1px solid #ccc; padding: 5px 8px; }
table.recibo-tabela thead tr:first-child th { background: #1a3c5e; color: #fff; text-align: center; }
table.recibo-tabela thead tr:last-child th { background: #e8edf3; color: #1a3c5e; }
table.recibo-tabela tfoot td { background: #e8edf3; font-weight: 700; }
.apagar-box { background: #1a3c5e; color: #fff; border-radius: 6px; padding: .5rem 1.2rem; }
.badge-original { background: #1a3c5e; color: #fff; border-radius: 4px; font-size: .7rem; padding: 2px 8px; }
.assinatura-linha { border-top: 1px solid #333; width: 220px; margin: 0 auto; }

.action-bar { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; gap:1rem; }

.btn-back {
    display:inline-flex; align-items:center; gap:6px;
    padding:6px 14px; border-radius:7px;
    border:1px solid #dde3ea; background:#fff;
    color:#4b5563; font-size:13px; font-weight:500;
    text-decoration:none; cursor:pointer; transition:all .15s;
}
.btn-back:hover { background:#f1f5f9; border-color:#b0bac5; color:#1a3c5e; }

.bar-right { display:flex; align-items:center; gap:8px; }

.btn-action {
    display:inline-flex; align-items:center; gap:6px;
    padding:6px 14px; border-radius:7px;
    border:1px solid transparent;
    font-size:13px; font-weight:500;
    cursor:pointer; text-decoration:none;
    transition:all .15s; white-space:nowrap;
}
.btn-pdf    { background:#dc2626; color:#fff; border-color:#dc2626; }
.btn-pdf:hover { background:#b91c1c; border-color:#b91c1c; }

.btn-email  { background:#fff; color:#16a34a; border-color:#bbf7d0; }
.btn-email:hover { background:#f0fdf4; border-color:#16a34a; }

.btn-delete { background:#fff; color:#6b7280; border-color:#dde3ea; }
.btn-delete:hover { background:#fef2f2; border-color:#fca5a5; color:#dc2626; }

.sep { width:1px; height:24px; background:#dde3ea; flex-shrink:0; }

</style>
<div class="container-fluid py-4">

    {{-- Barra de ações --}}
    <div class="action-bar">

        <a href="{{ route('recibos.index') }}" class="btn-back">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="15" height="15"><polyline points="15 18 9 12 15 6"/></svg>
            Voltar
        </a>

        <div class="bar-right">

            <a href="{{ route('recibos.pdf', $recibo->id) }}" class="btn-action btn-pdf" target="_blank">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" width="15" height="15"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
                Exportar PDF
            </a>

            <form action="{{ route('funcionario.enviar-recibo', $recibo->funcionario_id) }}" method="POST" style="display:contents"
                onsubmit="return confirm('Enviar recibo para {{ $recibo->funcionario->email ?? '' }}?')">
                @csrf
                <input type="hidden" name="recibo_id" value="{{ $recibo->id }}">
                <button type="submit" class="btn-action btn-email">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" width="15" height="15"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Enviar por e-mail
                </button>
            </form>

            <div class="sep"></div>

            <form action="{{ route('recibos.destroy', $recibo->id) }}" method="POST" style="display:contents"
                onsubmit="return confirm('Eliminar este recibo definitivamente?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action btn-delete">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" width="15" height="15"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    Eliminar
                </button>
            </form>

        </div>
    </div>

    {{-- Recibo --}}
    <div class="recibo-wrapper" id="recibo-imprimivel">

        {{-- Cabeçalho --}}
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                @if($recibo->empresa->logo)
                    <img src="{{ asset('storage/' . $recibo->empresa->logo) }}"
                         alt="Logo" style="max-height:60px;max-width:160px;object-fit:contain" class="mb-2 d-block">
                @endif
                <div class="empresa-nome">{{ $recibo->empresa->nome }}</div>
                <div class="empresa-info">
                    @if($recibo->empresa->endereco ?? $recibo->empresa->morada ?? false)
                        {{ $recibo->empresa->endereco ?? $recibo->empresa->morada }}<br>
                    @endif
                    @if($recibo->empresa->contribuinte ?? $recibo->empresa->nif ?? false)
                        Contribuinte: {{ $recibo->empresa->contribuinte ?? $recibo->empresa->nif }}<br>
                    @endif
                    @if($recibo->empresa->email)
                        E-mail: {{ $recibo->empresa->email }}<br>
                    @endif
                    @if($recibo->empresa->telefone)
                        Tel: {{ $recibo->empresa->telefone }}
                    @endif
                    @if($recibo->empresa->telemovel)
                        &nbsp;| Tlm: {{ $recibo->empresa->telemovel }}
                    @endif
                </div>
            </div>
            <div class="text-end">
                <div class="recibo-title">Recibo de Vencimento</div>
                <span class="badge-original">Original</span>
            </div>
        </div>

        <hr style="border-color:#1a3c5e;border-width:2px">

        {{-- Dados do funcionário --}}
        <div class="row mb-3" style="font-size:.85rem">
            <div class="col-6">
                <div><b>ID Funcionário:</b> {{ $recibo->funcionario->id }}</div>
                <div><b>Nome:</b> {{ $recibo->funcionario->nome }}</div>
                <div><b>Função:</b> {{ $recibo->funcionario->cargo ?? '—' }}</div>
                <div><b>INSS:</b> {{ $recibo->funcionario->inss ?? '—' }}</div>
            </div>
            <div class="col-6 text-end">
                <div><b>Mês de:</b>
                    {{ \Carbon\Carbon::parse($recibo->mes)->translatedFormat('F Y') }}
                </div>
                <div><b>Fecho Ponto:</b>
                    {{ $recibo->fecho_ponto ? \Carbon\Carbon::parse($recibo->fecho_ponto)->format('d/m/Y') : '—' }}
                </div>
            </div>
        </div>

        {{-- Tabelas Remunerações | Descontos --}}
        <div class="row g-3 mb-3">
            <div class="col-6">
                <table class="recibo-tabela">
                    <thead>
                        <tr><th colspan="2">Remunerações</th></tr>
                        <tr><th>Designação</th><th class="text-end">Valor</th></tr>
                    </thead>
                    <tbody>
                        @php
                        $rems = [
                            'Salário Base'          => $recibo->salario_base,
                            'Horas Extra'           => $recibo->horas_extras,
                            'Subsídio de Transporte'=> $recibo->sub_transporte,
                            'Subsídio de Alimentação'=>$recibo->sub_alimentacao,
                            'Prémio de Assiduidade' => $recibo->premio_assiduidade,
                            'Prémio de Produtividade'=>$recibo->premio_produtividade,
                            'Abono de Família'      => $recibo->abono_familia,
                        ];
                        @endphp
                        @foreach($rems as $label => $valor)
                        <tr>
                            <td>{{ $label }}</td>
                            <td class="text-end">{{ number_format($valor, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-end"><b>TOTAL</b></td>
                            <td class="text-end">
                                <b>{{ number_format($recibo->total_remuneracoes, 2, ',', '.') }}</b>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="col-6">
                <table class="recibo-tabela">
                    <thead>
                        <tr><th colspan="2">Descontos</th></tr>
                        <tr><th>Designação</th><th class="text-end">Valor</th></tr>
                    </thead>
                    <tbody>
                        @php
                        $descs = [
                            'Vales'              => $recibo->vales,
                            'Faltas'             => $recibo->faltas,
                            'Não Trabalhados'    => $recibo->dias_nao_trabalhados,
                            'IRT'                => $recibo->irt,
                            'INSS (3%)'          => $recibo->inss_3,
                            'Outros Descontos'   => $recibo->outros_descontos,
                        ];
                        @endphp
                        @foreach($descs as $label => $valor)
                        <tr>
                            <td>{{ $label }}</td>
                            <td class="text-end">{{ number_format($valor, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-end"><b>TOTAL</b></td>
                            <td class="text-end">
                                <b>{{ number_format($recibo->total_descontos, 2, ',', '.') }}</b>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Líquido --}}
        <div class="d-flex justify-content-end align-items-center gap-3 mb-2" style="font-size:.88rem">
            <span class="text-muted">REMUNERAÇÕES &amp; DESCONTOS:</span>
            <span class="fw-semibold">{{ number_format($recibo->liquido, 2, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-end mb-4">
            <div class="apagar-box">
                <span class="fw-semibold me-3">A PAGAR:</span>
                <span class="fw-bold fs-5">{{ number_format($recibo->liquido, 2, ',', '.') }}</span>
            </div>
        </div>

        {{-- Modo de pagamento --}}
        @if($recibo->modo_pagamento)
        <div style="font-size:.82rem" class="mb-4">
            Modo de Pagamento: {{ $recibo->modo_pagamento }}
            @if($recibo->conta_bancaria) – {{ $recibo->conta_bancaria }} @endif
        </div>
        @endif

        <hr>

        {{-- Declaração --}}
        <div class="text-center" style="font-size:.82rem">
            <p>Declaro que recebi as quantias constantes neste recibo:</p>
            <div class="mt-4">
                <div class="assinatura-linha mb-1"></div>
                <div>O Funcionário</div>
            </div>
        </div>

        <hr class="mt-4">

        {{-- Rodapé --}}
        <div class="text-center text-muted" style="font-size:.72rem">
            Documento processado por computador: {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
        </div>

    </div>

</div>
@endsection