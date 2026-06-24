@extends('layouts.app')

@section('title', 'Detalhes — ' . $funcionario->nome)

@section('main-class', 'users chart-page')

@section('content')

<style>
    /* ── Variáveis ── */
    :root {
        --blue:   #4361ee;
        --blue-lt:#eef0ff;
        --green:  #2e7d32;
        --green-lt:#e8f5e9;
        --amber:  #b45309;
        --amber-lt:#fff8e1;
        --rose:   #c0392b;
        --rose-lt:#fff0f0;
        --purple: #6d28d9;
        --purple-lt:#ede7f6;
        --navy:   #1a1a2e;
        --muted:  #8a8a9a;
        --border: #f0f0f5;
        --bg:     #f8f9ff;
    }

    /* ── Breadcrumb ── */
    .sh-breadcrumb {
        display:flex; align-items:center; gap:6px;
        font-size:.8rem; color:var(--muted); margin-bottom:20px; flex-wrap:wrap;
    }
    .sh-breadcrumb a { color:var(--blue); text-decoration:none; font-weight:600; }
    .sh-breadcrumb a:hover { text-decoration:underline; }
    .sh-breadcrumb span { color:#c0c0d8; }

    /* ── Page header ── */
    .sh-page-header {
        display:flex; align-items:center; justify-content:space-between;
        gap:16px; flex-wrap:wrap; margin-bottom:28px;
    }
    .sh-page-header-left { display:flex; align-items:center; gap:14px; }
    .sh-page-title { font-size:1.5rem; font-weight:800; color:var(--navy); margin:0 0 3px; }
    .sh-page-sub   { font-size:.85rem; color:var(--muted); margin:0; }

    /* ── Botões ── */
    .sh-btn {
        display:inline-flex; align-items:center; gap:8px;
        padding:10px 20px; border-radius:10px; font-size:.875rem;
        font-weight:700; border:none; cursor:pointer; text-decoration:none;
        transition:all .2s; font-family:inherit;
    }
    .sh-btn-primary   { background:var(--blue); color:#fff; box-shadow:0 4px 12px rgba(67,97,238,.28); }
    .sh-btn-primary:hover { background:#3451d1; transform:translateY(-1px); }
    .sh-btn-secondary { background:#f4f5f9; color:#6a6a8a; }
    .sh-btn-secondary:hover { background:#e8e9f0; color:var(--navy); }
    .sh-btn-danger    { background:var(--rose-lt); color:var(--rose); }
    .sh-btn-danger:hover { background:#ffe0e0; }
    .sh-actions { display:flex; gap:8px; flex-wrap:wrap; }

    /* ── Layout principal ── */
    .sh-layout {
        display:grid;
        grid-template-columns: 320px 1fr;
        gap:24px;
        align-items:start;
    }
    @media(max-width:900px){ .sh-layout { grid-template-columns:1fr; } }

    /* ── Card base ── */
    .sh-card {
        background:#fff; border-radius:16px;
        box-shadow:0 2px 16px rgba(80,80,120,.08); overflow:hidden;
        margin-bottom:20px;
    }
    .sh-card:last-child { margin-bottom:0; }
    .sh-card-header {
        padding:16px 22px; border-bottom:1px solid var(--border);
        display:flex; align-items:center; gap:10px;
    }
    .sh-card-header h4 { font-size:.95rem; font-weight:700; color:var(--navy); margin:0; }
    .sh-card-icon {
        width:34px; height:34px; border-radius:9px;
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .sh-card-icon.blue   { background:var(--blue-lt);   color:var(--blue); }
    .sh-card-icon.green  { background:var(--green-lt);  color:var(--green); }
    .sh-card-icon.amber  { background:var(--amber-lt);  color:var(--amber); }
    .sh-card-icon.purple { background:var(--purple-lt); color:var(--purple); }
    .sh-card-icon.rose   { background:var(--rose-lt);   color:var(--rose); }

    /* ── Perfil lateral ── */
    .sh-profile-body { padding:28px 22px; text-align:center; }
    .sh-avatar-wrap { position:relative; display:inline-block; margin-bottom:16px; }
    .sh-avatar {
        width:100px; height:100px; border-radius:50%;
        background:var(--blue-lt); border:3px solid #d4d8ff;
        display:flex; align-items:center; justify-content:center;
        overflow:hidden; font-size:2rem; font-weight:800;
        color:var(--blue); text-transform:uppercase; margin:0 auto;
    }
    .sh-avatar img { width:100%; height:100%; object-fit:cover; }
    .sh-status-dot {
        position:absolute; bottom:4px; right:4px;
        width:14px; height:14px; border-radius:50%;
        background:#22c55e; border:2px solid #fff;
    }
    .sh-profile-name { font-size:1.2rem; font-weight:800; color:var(--navy); margin:0 0 4px; }
    .sh-profile-cargo { font-size:.85rem; color:var(--muted); margin:0 0 12px; }
    .sh-empresa-pill {
        display:inline-flex; align-items:center; gap:6px;
        background:#f0f2ff; border:1px solid #d4d8ff;
        border-radius:20px; padding:5px 12px;
        font-size:.78rem; font-weight:700; color:var(--blue);
        text-decoration:none; margin-bottom:20px;
    }
    .sh-empresa-pill-av {
        width:18px; height:18px; border-radius:4px;
        background:#dde0ff; display:flex; align-items:center;
        justify-content:center; font-size:.55rem; font-weight:800;
        color:var(--blue); overflow:hidden; flex-shrink:0;
    }
    .sh-empresa-pill-av img { width:100%; height:100%; object-fit:cover; }

    .sh-badge {
        display:inline-flex; align-items:center;
        padding:4px 12px; border-radius:20px;
        font-size:.75rem; font-weight:700; white-space:nowrap;
    }
    .sh-badge-efetivo    { background:var(--green-lt);  color:var(--green); }
    .sh-badge-a_prazo    { background:var(--amber-lt);  color:var(--amber); }
    .sh-badge-prestacao  { background:var(--purple-lt); color:var(--purple); }
    .sh-badge-estagiario { background:#e3f2fd;           color:#1565c0; }

    .sh-profile-stats {
        display:grid; grid-template-columns:1fr 1fr; gap:1px;
        background:var(--border); border-radius:12px; overflow:hidden;
        margin-top:20px; border:1px solid var(--border);
    }
    .sh-profile-stat {
        background:#fff; padding:14px 10px; text-align:center;
    }
    .sh-profile-stat strong {
        display:block; font-size:1.1rem; font-weight:800; color:var(--navy);
    }
    .sh-profile-stat span {
        font-size:.7rem; color:var(--muted); font-weight:600;
        text-transform:uppercase; letter-spacing:.05em;
    }

    /* ── Contacto rápido ── */
    .sh-contact-list { padding:16px 22px; display:flex; flex-direction:column; gap:12px; }
    .sh-contact-item { display:flex; align-items:center; gap:12px; }
    .sh-contact-icon {
        width:32px; height:32px; border-radius:8px; flex-shrink:0;
        display:flex; align-items:center; justify-content:center;
        background:var(--bg); color:var(--muted);
    }
    .sh-contact-label { font-size:.72rem; color:var(--muted); font-weight:600; line-height:1; }
    .sh-contact-value { font-size:.85rem; color:var(--navy); font-weight:600; word-break:break-all; }

    /* ── Secções de detalhe ── */
    .sh-detail-grid {
        display:grid; grid-template-columns:1fr 1fr; gap:0;
    }
    @media(max-width:600px){ .sh-detail-grid { grid-template-columns:1fr; } }

    .sh-detail-item { padding:16px 22px; border-bottom:1px solid var(--border); }
    .sh-detail-item:nth-child(odd)  { border-right:1px solid var(--border); }
    .sh-detail-item:nth-last-child(-n+2) { border-bottom:none; }
    @media(max-width:600px){
        .sh-detail-item:nth-child(odd)  { border-right:none; }
        .sh-detail-item:nth-last-child(-n+2) { border-bottom:1px solid var(--border); }
        .sh-detail-item:last-child { border-bottom:none; }
    }
    .sh-detail-label {
        font-size:.7rem; color:var(--muted); font-weight:700;
        text-transform:uppercase; letter-spacing:.06em; margin-bottom:4px;
    }
    .sh-detail-value { font-size:.9rem; color:var(--navy); font-weight:600; }
    .sh-detail-value.muted { color:var(--muted); font-weight:400; font-style:italic; }

    /* ── Salário destaque ── */
    .sh-salary-block {
        padding:22px; display:flex; align-items:center; gap:18px;
    }
    .sh-salary-icon {
        width:52px; height:52px; border-radius:14px;
        background:var(--green-lt); color:var(--green);
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .sh-salary-amount {
        font-size:1.8rem; font-weight:800; color:var(--navy); line-height:1;
    }
    .sh-salary-unit { font-size:.8rem; color:var(--muted); font-weight:600; margin-top:4px; }

    /* ── Alerta flash ── */
    .sh-alert {
        border-radius:10px; padding:14px 18px; margin-bottom:20px;
        font-size:.875rem; display:flex; align-items:center; gap:10px;
    }
    .sh-alert-success { background:#f0fff4; border:1px solid #b7ebc8; color:#1e7e34; }
    .sh-alert-danger  { background:var(--rose-lt); border:1px solid #ffd5d5; color:var(--rose); }

    /* ── Género badge ── */
    .sh-genero { display:inline-flex; align-items:center; gap:5px; font-weight:600; }
    .sh-genero-dot {
        width:8px; height:8px; border-radius:50%;
    }
    .sh-genero-m { background:#3b82f6; }
    .sh-genero-f { background:#ec4899; }
</style>

{{-- Breadcrumb --}}
<div class="sh-breadcrumb">
    <a href="{{ route('empresas.index') }}">Empresas</a>
    <span>›</span>
    <a href="{{ route('funcionarios.index') }}">Funcionários</a>
    <span>›</span>
    {{ $funcionario->nome }}
</div>

{{-- Flash --}}
@if (session('success'))
    <div class="sh-alert sh-alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- Page header --}}
<div class="sh-page-header">
    <div class="sh-page-header-left">
        <div>
            <h3 class="sh-page-title">{{ $funcionario->nome }}</h3>
            <p class="sh-page-sub">{{ $funcionario->cargo }}
                @if($funcionario->departamento) · {{ $funcionario->departamento }}@endif
            </p>
        </div>
    </div>
    <div class="sh-actions">
        <a href="{{ route('funcionarios.index') }}" class="sh-btn sh-btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Voltar
        </a>
        <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="sh-btn sh-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Editar
        </a>
        <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST" style="display:inline"
              onsubmit="return confirm('Eliminar {{ addslashes($funcionario->nome) }}? Esta ação não pode ser desfeita.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="sh-btn sh-btn-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                </svg>
                Eliminar
            </button>
        </form>
    </div>
</div>

{{-- Layout --}}
<div class="sh-layout">

    {{-- ── Coluna esquerda — Perfil ── --}}
    <div>
        {{-- Card Perfil --}}
        <div class="sh-card">
            <div class="sh-profile-body">
                <div class="sh-avatar-wrap">
                    <div class="sh-avatar">
                        @if ($funcionario->foto)
                            <img src="{{ asset('storage/' . $funcionario->foto) }}" alt="{{ $funcionario->nome }}">
                        @else
                            {{ mb_substr($funcionario->nome, 0, 2) }}
                        @endif
                    </div>
                    <div class="sh-status-dot" title="Activo"></div>
                </div>
                <div class="sh-profile-name">{{ $funcionario->nome }}</div>
                <div class="sh-profile-cargo">{{ $funcionario->cargo }}
                    @if($funcionario->departamento)
                        · {{ $funcionario->departamento }}
                    @endif
                </div>

                @php
                    $badgeMap = [
                        'efetivo'   => ['Efetivo',   'sh-badge-efetivo'],
                        'a_prazo'   => ['A Prazo',   'sh-badge-a_prazo'],
                        'prestacao' => ['Prestação', 'sh-badge-prestacao'],
                        'estagiario'=> ['Estagiário','sh-badge-estagiario'],
                    ];
                    [$badgeLabel, $badgeClass] = $badgeMap[$funcionario->tipo_contrato] ?? [$funcionario->tipo_contrato, ''];
                @endphp
                <div style="margin-bottom:12px;">
                    <span class="sh-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                </div>

                @if ($funcionario->empresa)
                    <a href="{{ route('empresas.show', $funcionario->empresa->id) }}" class="sh-empresa-pill">
                        <span class="sh-empresa-pill-av">
                            @if ($funcionario->empresa->logo)
                                <img src="{{ asset('storage/' . $funcionario->empresa->logo) }}" alt="">
                            @else
                                {{ mb_substr($funcionario->empresa->nome, 0, 2) }}
                            @endif
                        </span>
                        {{ $funcionario->empresa->nome }}
                    </a>
                @endif

                <div class="sh-profile-stats">
                    <div class="sh-profile-stat">
                        <strong>{{ \Carbon\Carbon::parse($funcionario->data_admissao)->diffInYears(now()) }}
                            <span style="font-size:.85rem;font-weight:600;">ano{{ \Carbon\Carbon::parse($funcionario->data_admissao)->diffInYears(now()) != 1 ? 's' : '' }}</span>
                        </strong>
                        <span>Na empresa</span>
                    </div>
                    <div class="sh-profile-stat">
                        <strong>{{ \Carbon\Carbon::parse($funcionario->data_nascimento)->age }}</strong>
                        <span>Anos</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Contacto --}}
        <div class="sh-card">
            <div class="sh-card-header">
                <div class="sh-card-icon blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.89 12 19.79 19.79 0 0 1 1.75 3.18 2 2 0 0 1 3.73 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.69a16 16 0 0 0 6.29 6.29l1.06-1.06a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                </div>
                <h4>Contactos</h4>
            </div>
            <div class="sh-contact-list">
                <div class="sh-contact-item">
                    <div class="sh-contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.89 12 19.79 19.79 0 0 1 1.75 3.18 2 2 0 0 1 3.73 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.69a16 16 0 0 0 6.29 6.29l1.06-1.06a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="sh-contact-label">Telefone</div>
                        <div class="sh-contact-value">{{ $funcionario->telefone }}</div>
                    </div>
                </div>
                @if ($funcionario->email)
                <div class="sh-contact-item">
                    <div class="sh-contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div>
                        <div class="sh-contact-label">Email</div>
                        <div class="sh-contact-value">{{ $funcionario->email }}</div>
                    </div>
                </div>
                @endif
                @if ($funcionario->endereco)
                <div class="sh-contact-item">
                    <div class="sh-contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div>
                        <div class="sh-contact-label">Endereço</div>
                        <div class="sh-contact-value">{{ $funcionario->endereco }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Coluna direita ── --}}
    <div>
        {{-- Salário --}}
        <div class="sh-card">
            <div class="sh-card-header">
                <div class="sh-card-icon green">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <h4>Remuneração</h4>
            </div>
            <div class="sh-salary-block">
                <div class="sh-salary-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </div>
                <div>
                    <div class="sh-salary-amount">{{ number_format($funcionario->salario, 2, ',', '.') }}</div>
                    <div class="sh-salary-unit">Kwanzas / mês (salário base)</div>
                </div>
            </div>
        </div>

        {{-- Dados Pessoais --}}
        <div class="sh-card">
            <div class="sh-card-header">
                <div class="sh-card-icon blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <h4>Dados Pessoais</h4>
            </div>
            <div class="sh-detail-grid">
                <div class="sh-detail-item">
                    <div class="sh-detail-label">BI / Passaporte</div>
                    <div class="sh-detail-value">{{ $funcionario->bi }}</div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">NIF</div>
                    <div class="sh-detail-value {{ $funcionario->nif ? '' : 'muted' }}">
                        {{ $funcionario->nif ?? 'Não definido' }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Data de Nascimento</div>
                    <div class="sh-detail-value">
                        {{ \Carbon\Carbon::parse($funcionario->data_nascimento)->format('d/m/Y') }}
                        <span style="font-size:.78rem;color:var(--muted);font-weight:400;">
                            ({{ \Carbon\Carbon::parse($funcionario->data_nascimento)->age }} anos)
                        </span>
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Género</div>
                    <div class="sh-detail-value">
                        <span class="sh-genero">
                            <span class="sh-genero-dot {{ $funcionario->genero === 'masculino' ? 'sh-genero-m' : 'sh-genero-f' }}"></span>
                            {{ ucfirst($funcionario->genero) }}
                        </span>
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Nacionalidade</div>
                    <div class="sh-detail-value {{ $funcionario->nacionalidade ? '' : 'muted' }}">
                        {{ $funcionario->nacionalidade ?? 'Não definida' }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">INSS</div>
                    <div class="sh-detail-value {{ $funcionario->inss ? '' : 'muted' }}">
                        {{ $funcionario->inss ?? 'Não definido' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Dados Profissionais --}}
        <div class="sh-card">
            <div class="sh-card-header">
                <div class="sh-card-icon amber">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </div>
                <h4>Dados Profissionais</h4>
            </div>
            <div class="sh-detail-grid">
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Cargo</div>
                    <div class="sh-detail-value">{{ $funcionario->cargo }}</div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Departamento</div>
                    <div class="sh-detail-value {{ $funcionario->departamento ? '' : 'muted' }}">
                        {{ $funcionario->departamento ?? 'Não definido' }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Tipo de Contrato</div>
                    <div class="sh-detail-value">
                        <span class="sh-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Data de Admissão</div>
                    <div class="sh-detail-value">
                        {{ \Carbon\Carbon::parse($funcionario->data_admissao)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Empresa</div>
                    <div class="sh-detail-value">
                        {{ $funcionario->empresa->nome ?? '—' }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Tempo na Empresa</div>
                    <div class="sh-detail-value">
                        @php
                            $admissao = \Carbon\Carbon::parse($funcionario->data_admissao);
                            $anos  = $admissao->diffInYears(now());
                            $meses = $admissao->copy()->addYears($anos)->diffInMonths(now());
                        @endphp
                        {{ $anos > 0 ? $anos . ' ano' . ($anos != 1 ? 's' : '') . ($meses > 0 ? ' e ' : '') : '' }}
                        {{ $meses > 0 ? $meses . ' mês' . ($meses != 1 ? 'es' : '') : ($anos == 0 ? 'Menos de 1 mês' : '') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Acesso ao Sistema (se tiver password) --}}
        @if ($funcionario->password)
        <div class="sh-card">
            <div class="sh-card-header">
                <div class="sh-card-icon purple">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h4>Acesso ao Sistema</h4>
            </div>
            <div class="sh-detail-grid">
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Email de Acesso</div>
                    <div class="sh-detail-value {{ $funcionario->email ? '' : 'muted' }}">
                        {{ $funcionario->email ?? 'Sem email' }}
                    </div>
                </div>
                <div class="sh-detail-item">
                    <div class="sh-detail-label">Password</div>
                    <div class="sh-detail-value">
                        <span style="letter-spacing:.15em;color:var(--muted);">••••••••</span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection