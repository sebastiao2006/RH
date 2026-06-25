@extends('layouts.app')

@push('styles')

@endpush

@section('content')
<style>
    :root {
        --brand: #1a3c5e;
        --brand-light: #2563a8;
        --success: #16a34a;
        --danger: #dc2626;
        --surface: #f8fafc;
        --border: #cbd5e1;
        --muted: #64748b;
        --text: #0f172a;
        --white: #ffffff;
        --radius: 8px;
        --shadow: 0 2px 12px rgba(0,0,0,.08);
    }
    .fs-page { padding: 1.5rem 2rem; background: var(--surface); min-height: 100vh; }
    .fs-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 1.5rem; }
    .fs-card-header { padding: 1rem 1.4rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .fs-card-header h5 { margin: 0; font-size: .95rem; font-weight: 700; color: var(--brand); display: flex; align-items: center; gap: .5rem; }
    .fs-card-body { padding: 1.4rem; }
    .fs-table { width: 100%; border-collapse: collapse; font-size: .83rem; }
    .fs-table thead th { background: var(--brand); color: var(--white); padding: .65rem 1rem; text-align: left; font-size: .78rem; font-weight: 600; white-space: nowrap; }
    .fs-table tbody td { padding: .6rem 1rem; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
    .fs-table tbody tr:hover td { background: #f8fafc; }
    .badge-mes { background: #e0f2fe; color: var(--brand); border-radius: 20px; padding: .2rem .7rem; font-size: .75rem; font-weight: 700; }
    .btn-brand { background: var(--brand); color: var(--white); border: none; border-radius: var(--radius); padding: .6rem 1.2rem; font-size: .85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: .45rem; text-decoration: none; transition: background .2s; }
    .btn-brand:hover { background: #142d47; color: var(--white); }
    .btn-outline { background: transparent; color: var(--brand); border: 1.5px solid var(--brand); border-radius: var(--radius); padding: .5rem 1rem; font-size: .82rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: .4rem; text-decoration: none; transition: all .2s; }
    .btn-outline:hover { background: #f0f6ff; color: var(--brand); }
    .btn-sm { padding: .32rem .75rem; font-size: .76rem; }
    .btn-danger { background: var(--danger); color: #fff; border: none; border-radius: var(--radius); padding: .32rem .75rem; font-size: .76rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: .4rem; text-decoration: none; }
    .btn-danger:hover { background: #b91c1c; color: #fff; }
    .empty-state { text-align: center; padding: 3rem 1rem; color: var(--muted); }
    .empty-state i { font-size: 3rem; margin-bottom: 1rem; display: block; }
</style>
<div class="fs-page">

        {{-- Alertas de e-mail --}}
    @if(session('success'))
        <div style="background:#dcfce7; border-left:4px solid #16a34a; border-radius:var(--radius); padding:.9rem 1.2rem; margin-bottom:1rem; color:#166534; display:flex; align-items:center; gap:.6rem;">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2; border-left:4px solid #dc2626; border-radius:var(--radius); padding:.9rem 1.2rem; margin-bottom:1rem; color:#991b1b; display:flex; align-items:center; gap:.6rem;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Cabeçalho --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-0 fw-bold" style="color:var(--brand)">
                <i class="bi bi-file-earmark-text me-2"></i>Folhas de Salário
            </h4>
            <small class="text-muted">Histórico de folhas geradas</small>
        </div>
        <a href="{{ route('folhas-salario.create') }}" class="btn-brand">
            <i class="bi bi-plus-lg"></i> Nova Folha
        </a>
    </div>

    {{-- Tabela --}}
    <div class="fs-card">
        <div class="fs-card-header">
            <h5><i class="bi bi-table"></i> Folhas Geradas</h5>
            <span class="text-muted" style="font-size:.8rem">{{ $folhas->total() }} registo(s)</span>
        </div>
        <div class="fs-card-body p-0">
            @if($folhas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p class="fw-semibold mb-1">Nenhuma folha gerada ainda</p>
                    <p class="mb-3" style="font-size:.85rem">Clique em "Nova Folha" para começar</p>
                    <a href="{{ route('folhas-salario.create') }}" class="btn-brand">
                        <i class="bi bi-plus-lg"></i> Gerar Primeira Folha
                    </a>
                </div>
            @else
                <table class="fs-table">
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Mês de Referência</th>
                            <th>Gerado em</th>
                            <th>Nº Funcionários</th>
                            <th style="text-align:right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($folhas as $folha)
                        <tr>
                            <td>
                                <strong>{{ $folha->empresa->nome ?? '—' }}</strong>
                            </td>
                            <td>
                                <span class="badge-mes">
                                    {{ \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y') }}
                                </span>
                            </td>
                            <td>{{ $folha->gerado_em ? $folha->gerado_em->format('d/m/Y H:i') : '—' }}</td>
                            <td>{{ $folha->itens->count() }} funcionário(s)</td>
                            <td style="text-align:right">
                            <div style="display:inline-flex;gap:.4rem">
                                <a href="{{ route('folhas-salario.show', $folha->id) }}" class="btn-outline btn-sm">
                                    <i class="bi bi-eye"></i> Ver
                                </a>
                                <a href="{{ route('folhas-salario.exportar', ['empresa_id'=>$folha->empresa_id,'mes'=>substr($folha->mes,0,7),'formato'=>'pdf']) }}" class="btn-outline btn-sm" target="_blank">
                                    <i class="bi bi-file-pdf-fill" style="color:#dc2626"></i> PDF
                                </a>
                                <a href="{{ route('folhas-salario.exportar', ['empresa_id'=>$folha->empresa_id,'mes'=>substr($folha->mes,0,7),'formato'=>'excel']) }}" class="btn-outline btn-sm" target="_blank">
                                    <i class="bi bi-file-excel-fill" style="color:#16a34a"></i> Excel
                                </a>

                                {{-- ✉️ BOTÃO ENVIAR FOLHA --}}
                            @php
                                $mesFormatado   = \Carbon\Carbon::parse($folha->mes)->translatedFormat('F Y');
                                $emailEmpresa   = $folha->empresa->email ?? '(sem e-mail)';
                            @endphp

                            <form action="{{ route('empresa.enviar-folha', $folha->empresa_id) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Enviar folha de {{ $mesFormatado }} por e-mail para {{ $emailEmpresa }}?')">
                                @csrf
                                <input type="hidden" name="folha_id" value="{{ $folha->id }}">
                                <button type="submit"
                                        class="btn-outline btn-sm"
                                        style="color:#1a56db; border-color:#1a56db;"
                                        @if(empty($folha->empresa->email))
                                            disabled
                                            title="A empresa não possui e-mail cadastrado"
                                        @endif>
                                    <i class="bi bi-envelope-arrow-up-fill"></i> Enviar
                                </button>
                            </form>
                            </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Paginação --}}
                @if($folhas->hasPages())
                <div style="padding:1rem 1.4rem">
                    {{ $folhas->links() }}
                </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection