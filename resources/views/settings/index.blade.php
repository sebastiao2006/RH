@extends('layouts.app')

@section('title', 'Definições')

@section('content')
<style>
    :root {
        --p       : #0153b4;
        --p-light : #e8f0fb;
        --p-mid   : #0146a0;
        --radius  : 14px;
        --shadow  : 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.05);
    }

    body { background: #f0f3f7; }

    .wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 1.75rem 1.5rem 3rem;
    }

    /* ── Header ── */
    .hdr {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }
    .hdr-left h1 {
        font-size: 1.35rem;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: .5rem;
        margin: 0;
        letter-spacing: -.02em;
    }
    .hdr-left h1 span { color: var(--p); }
    .hdr-left p { font-size: .8rem; color: #64748b; margin-top: .2rem; margin-bottom: 0; }

    .btn-back {
        display: inline-flex; align-items: center; gap: .4rem;
        font-size: .78rem; font-weight: 600;
        color: #64748b;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: .45rem 1.1rem;
        text-decoration: none;
        box-shadow: var(--shadow);
        transition: all .15s;
    }
    .btn-back:hover { color: var(--p); border-color: var(--p); background: var(--p-light); }

    /* ── Banner primeiro login ── */
    .banner-first {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid var(--p);
        border-radius: var(--radius);
        padding: 1rem 1.4rem;
        margin-bottom: 1.5rem;
        font-size: .84rem;
        color: #1e3a5f;
        line-height: 1.65;
    }
    .banner-first i { color: var(--p); font-size: 1.1rem; margin-top: .1rem; flex-shrink: 0; }
    .banner-first strong { font-weight: 700; }

    /* ══════════════════════════════════════════════════
       Grid principal  — lateral fixa + conteúdo
       [sidebar 280px] [main: 2 colunas auto]
    ══════════════════════════════════════════════════ */
    .settings-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .settings-layout { grid-template-columns: 1fr; }
    }

    /* coluna de conteúdo: dois cards lado a lado */
    .settings-main {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    @media (max-width: 640px) {
        .settings-main { grid-template-columns: 1fr; }
    }

    /* ── Section card ── */
    .s-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .s-head {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem 1.3rem;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
    }
    .s-head-ico {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: .95rem;
        flex-shrink: 0;
    }
    .s-head h3 { font-size: .85rem; font-weight: 700; color: #1e293b; margin: 0; letter-spacing: -.01em; }
    .s-head p  { font-size: .73rem; color: #64748b; margin: .1rem 0 0; }

    .s-body { padding: 1.3rem; }

    /* ════════════════════════════════
       SIDEBAR — Avatar + Idioma
    ════════════════════════════════ */
    .sidebar-card { }

    /* Avatar horizontal dentro do card */
    .avatar-row {
        display: flex;
        align-items: center;
        gap: 1.1rem;
        padding: 1.25rem 1.3rem 1.1rem;
    }
    .avatar-ring {
        position: relative;
        flex-shrink: 0;
        width: 72px; height: 72px;
    }
    .avatar-ring img,
    .avatar-ring .avatar-initials {
        width: 72px; height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #e2e8f0, var(--shadow);
    }
    .avatar-ring .avatar-initials {
        background: var(--p-light);
        color: var(--p);
        font-size: 1.35rem;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        letter-spacing: -.03em;
    }
    .avatar-btn {
        position: absolute;
        bottom: 1px; right: 1px;
        width: 24px; height: 24px;
        border-radius: 50%;
        background: var(--p);
        border: 2px solid #fff;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: background .15s;
        box-shadow: 0 1px 4px rgba(0,0,0,.2);
    }
    .avatar-btn:hover { background: var(--p-mid); }
    .avatar-btn i { color: #fff; font-size: .6rem; }
    #avatar-input { display: none; }

    .avatar-meta { flex: 1; min-width: 0; }
    .avatar-name {
        font-size: .95rem; font-weight: 700; color: #1e293b;
        margin: 0; letter-spacing: -.01em;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .avatar-role { font-size: .75rem; color: #64748b; margin: .1rem 0 .4rem; }
    .avatar-hint { font-size: .67rem; color: #94a3b8; line-height: 1.5; margin: 0; }

    /* Idioma */
    .lang-section {
        padding: .9rem 1.3rem 1.2rem;
        border-top: 1px solid #f1f5f9;
    }
    .lang-label {
        display: flex; align-items: center; gap: .4rem;
        font-size: .68rem; font-weight: 700; color: #64748b;
        text-transform: uppercase; letter-spacing: .07em;
        margin-bottom: .6rem;
    }
    .lang-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .4rem; }
    .lang-opt {
        display: flex; align-items: center; gap: .4rem;
        padding: .5rem .65rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 9px;
        cursor: pointer;
        font-size: .76rem; font-weight: 600; color: #475569;
        background: #f8fafc;
        transition: all .15s;
        user-select: none;
    }
    .lang-opt:hover { border-color: var(--p); color: var(--p); background: var(--p-light); }
    .lang-opt.active { border-color: var(--p); background: var(--p-light); color: var(--p); }
    .lang-opt .flag { font-size: .95rem; line-height: 1; }

    /* ── Campos ── */
    .fg { margin-bottom: .85rem; }
    .fg:last-child { margin-bottom: 0; }
    .fg label {
        display: block;
        font-size: .68rem; font-weight: 700; color: #64748b;
        text-transform: uppercase; letter-spacing: .07em;
        margin-bottom: .35rem;
    }
    .input-wrap { position: relative; }
    .input-wrap i.ico {
        position: absolute;
        left: .8rem; top: 50%; transform: translateY(-50%);
        color: #94a3b8; font-size: .88rem;
        pointer-events: none; transition: color .15s;
    }
    .input-wrap:focus-within i.ico { color: var(--p); }
    .input-wrap input {
        width: 100%;
        padding: .65rem .9rem .65rem 2.3rem;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        color: #1e293b; font-size: .83rem; font-family: inherit;
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
        box-sizing: border-box;
    }
    .input-wrap input::placeholder { color: #cbd5e1; }
    .input-wrap input:focus {
        border-color: var(--p);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(1,83,180,.10);
    }
    .input-wrap input.is-invalid { border-color: #ef4444; }
    .input-wrap input.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.10); }

    /* Mostrar/ocultar palavra-passe */
    .input-wrap .toggle-pw {
        position: absolute;
        right: .8rem; top: 50%; transform: translateY(-50%);
        color: #94a3b8; font-size: .85rem;
        cursor: pointer; border: none; background: none; padding: 0;
        transition: color .15s;
    }
    .input-wrap .toggle-pw:hover { color: var(--p); }

    .field-hint  { font-size: .68rem; color: #94a3b8; margin-top: .28rem; }
    .field-error { font-size: .68rem; color: #ef4444;  margin-top: .28rem; }

    /* ── Divider ── */
    .fg-divider {
        display: flex; align-items: center; gap: .5rem;
        font-size: .67rem; font-weight: 700; color: #94a3b8;
        text-transform: uppercase; letter-spacing: .07em;
        margin: .9rem 0 .8rem;
    }
    .fg-divider::before, .fg-divider::after { content: ''; flex: 1; height: 1px; background: #f1f5f9; }

    /* Força da palavra-passe */
    .pw-strength { margin-top: .45rem; }
    .pw-strength-bar {
        display: flex; gap: 3px; margin-bottom: .3rem;
    }
    .pw-bar-seg {
        flex: 1; height: 4px; border-radius: 2px;
        background: #e2e8f0;
        transition: background .25s;
    }
    .pw-bar-seg.fill-weak   { background: #ef4444; }
    .pw-bar-seg.fill-medium { background: #f59e0b; }
    .pw-bar-seg.fill-good   { background: #3b82f6; }
    .pw-bar-seg.fill-strong { background: #16a34a; }
    .pw-strength-label { font-size: .67rem; color: #94a3b8; }

    /* ── Alertas ── */
    .alert {
        display: flex; align-items: flex-start; gap: .55rem;
        padding: .7rem 1rem;
        border-radius: 10px; font-size: .79rem;
        margin-bottom: .95rem; line-height: 1.55;
    }
    .alert i { font-size: .88rem; flex-shrink: 0; margin-top: .05rem; }
    .alert-success { background: #f0fdf4; border: 1px solid #86efac; color: #15803d; }
    .alert-success i { color: #16a34a; }
    .alert-warn    { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; }
    .alert-warn i  { color: #d97706; }

    /* ── Footer card ── */
    .s-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: .85rem 1.3rem;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        gap: .75rem;
    }
    .s-footer-hint { font-size: .7rem; color: #94a3b8; }

    /* ── Botões ── */
    .btn {
        display: inline-flex; align-items: center; gap: .4rem;
        font-size: .79rem; font-weight: 700;
        padding: .55rem 1.25rem;
        border-radius: 9px; border: 1.5px solid transparent;
        cursor: pointer; font-family: inherit;
        transition: all .15s; text-decoration: none; white-space: nowrap;
    }
    .btn i { font-size: .82rem; }
    .btn-primary {
        background: var(--p); color: #fff; border-color: var(--p);
        box-shadow: 0 2px 8px rgba(1,83,180,.22);
    }
    .btn-primary:hover { background: var(--p-mid); border-color: var(--p-mid); color: #fff; }
    .btn-success {
        background: #16a34a; color: #fff; border-color: #16a34a;
        box-shadow: 0 2px 8px rgba(22,163,74,.25);
        font-size: .85rem; padding: .65rem 1.8rem;
    }
    .btn-success:hover { background: #15803d; border-color: #15803d; color: #fff; }

    /* Setup footer */
    .setup-footer {
        display: flex; justify-content: flex-end;
        margin-top: 1.25rem;
    }

    /* Card span 2 cols (dados pessoais no setup) */
    .span-full { grid-column: 1 / -1; }
</style>

<div class="wrap">

    {{-- Header --}}
    <div class="hdr">
        <div class="hdr-left">
            <h1>
                <i class="bi bi-gear-fill" style="font-size:1.05rem"></i>
                Defini<span>ções</span>
            </h1>
            <p>Gere os teus dados de acesso e preferências do sistema</p>
        </div>
        @if(Auth::check() && !Auth::user()->is_first_login)
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Voltar ao painel
            </a>
        @endif
    </div>

    {{-- Banner primeiro login --}}
    @if(Auth::check() && Auth::user()->is_first_login)
    <div class="banner-first">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Primeiro acesso detetado.</strong>
            Define o teu nome, e-mail e uma nova palavra-passe pessoal antes de continuar.
            Preenche os campos abaixo e clica em <strong>Concluir Configuração</strong>.
        </div>
    </div>
    @endif


    {{-- ════════════════════════════════════════
         MODO PRIMEIRO LOGIN
    ════════════════════════════════════════ --}}
    @if(Auth::check() && Auth::user()->is_first_login)

    <form method="POST" action="{{ route('settings.setup') }}" novalidate enctype="multipart/form-data">
        @csrf
        <div class="settings-layout">

            {{-- Sidebar: Avatar + Idioma --}}
            <div class="sidebar-card">
                <div class="s-card">
                    <div class="s-head">
                        <div class="s-head-ico" style="background:#f1f5f9">
                            <i class="bi bi-person-circle" style="color:#64748b"></i>
                        </div>
                        <div><h3>Foto de perfil</h3><p>Visível no sistema</p></div>
                    </div>
                    <div class="avatar-row">
                        <div class="avatar-ring">
                            @if(Auth::user()?->avatar)
                                <img id="avatar-preview" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto">
                                <div id="avatar-initials" class="avatar-initials" style="display:none">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                            @else
                                <img id="avatar-preview" src="" alt="" style="display:none">
                                <div id="avatar-initials" class="avatar-initials">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                            @endif
                            <label for="avatar-input" class="avatar-btn" title="Alterar foto">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                        </div>
                        <input type="file" id="avatar-input" name="avatar" accept="image/*">
                        <div class="avatar-meta">
                            <p class="avatar-name" id="avatar-display-name">{{ Auth::user()->name ?? 'O teu nome' }}</p>
                            <p class="avatar-role">{{ Auth::user()->role ?? 'Utilizador' }}</p>
                            <p class="avatar-hint">JPG, PNG ou GIF · Máx. 2 MB</p>
                        </div>
                    </div>
                    <div class="lang-section">
                        <div class="lang-label"><i class="bi bi-translate"></i> Idioma do sistema</div>
                        <div class="lang-grid">
                            <label class="lang-opt {{ in_array(app()->getLocale(), ['pt','pt_PT']) ? 'active' : '' }}">
                                <input type="radio" name="locale" value="pt" {{ in_array(app()->getLocale(), ['pt','pt_PT']) ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇵🇹</span> Português
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="en" {{ app()->getLocale() === 'en' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇬🇧</span> English
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'es' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="es" {{ app()->getLocale() === 'es' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇪🇸</span> Español
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'fr' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="fr" {{ app()->getLocale() === 'fr' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇫🇷</span> Français
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main: Dados + Password --}}
            <div class="settings-main">

                {{-- Dados pessoais --}}
                <div class="s-card">
                    <div class="s-head">
                        <div class="s-head-ico" style="background:#e8f0fb">
                            <i class="bi bi-person-fill" style="color:var(--p)"></i>
                        </div>
                        <div><h3>Os teus dados</h3><p>Nome e e-mail de acesso</p></div>
                    </div>
                    <div class="s-body">
                        @if(session('info'))
                        <div class="alert alert-warn">
                            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('info') }}
                        </div>
                        @endif
                        <div class="fg">
                            <label for="name">Nome completo</label>
                            <div class="input-wrap">
                                <i class="bi bi-person ico"></i>
                                <input type="text" id="name" name="name"
                                       value="{{ old('name', Auth::user()?->name) }}"
                                       placeholder="O teu nome"
                                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                            </div>
                            @error('name')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg">
                            <label for="email">E-mail</label>
                            <div class="input-wrap">
                                <i class="bi bi-envelope ico"></i>
                                <input type="email" id="email" name="email"
                                       value="{{ old('email', Auth::user()?->email) }}"
                                       placeholder="o-teu@email.com"
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
                            </div>
                            @error('email')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Nova palavra-passe --}}
                <div class="s-card">
                    <div class="s-head">
                        <div class="s-head-ico" style="background:#f0fdf4">
                            <i class="bi bi-lock-fill" style="color:#16a34a"></i>
                        </div>
                        <div><h3>Nova palavra-passe</h3><p>Substitui a palavra-passe temporária</p></div>
                    </div>
                    <div class="s-body">
                        <div class="fg">
                            <label for="current_password">Palavra-passe atual (temporária)</label>
                            <div class="input-wrap">
                                <i class="bi bi-lock ico"></i>
                                <input type="password" id="current_password" name="current_password"
                                       placeholder="A que usaste para entrar"
                                       class="{{ $errors->has('current_password') ? 'is-invalid' : '' }}" required>
                                <button type="button" class="toggle-pw" data-target="current_password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('current_password')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg-divider">Nova</div>
                        <div class="fg">
                            <label for="password">Nova palavra-passe</label>
                            <div class="input-wrap">
                                <i class="bi bi-shield-lock ico"></i>
                                <input type="password" id="password" name="password"
                                       placeholder="Mínimo 8 caracteres"
                                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                                       oninput="pwStrength(this.value)" required>
                                <button type="button" class="toggle-pw" data-target="password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="pw-strength">
                                <div class="pw-strength-bar">
                                    <div class="pw-bar-seg" id="seg1"></div>
                                    <div class="pw-bar-seg" id="seg2"></div>
                                    <div class="pw-bar-seg" id="seg3"></div>
                                    <div class="pw-bar-seg" id="seg4"></div>
                                </div>
                                <div class="pw-strength-label" id="pw-label">Mínimo 8 caracteres, maiúscula, minúscula e número.</div>
                            </div>
                            @error('password')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg">
                            <label for="password_confirmation">Confirmar</label>
                            <div class="input-wrap">
                                <i class="bi bi-shield-check ico"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       placeholder="Repete a nova palavra-passe" required>
                                <button type="button" class="toggle-pw" data-target="password_confirmation" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>{{-- /settings-main --}}
        </div>{{-- /settings-layout --}}

        <div class="setup-footer">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Concluir Configuração
            </button>
        </div>
    </form>


    {{-- ════════════════════════════════════════
         MODO NORMAL
    ════════════════════════════════════════ --}}
    @else

    <div class="settings-layout">

        {{-- Sidebar: Avatar + Idioma --}}
        <div class="sidebar-card">
            <div class="s-card">
                <div class="s-head">
                    <div class="s-head-ico" style="background:#f1f5f9">
                        <i class="bi bi-person-circle" style="color:#64748b"></i>
                    </div>
                    <div><h3>Foto de perfil</h3><p>Visível no sistema</p></div>
                </div>
                <form method="POST" action="{{ route('settings.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <div class="avatar-row">
                        <div class="avatar-ring">
                            @if(Auth::user()?->avatar)
                                <img id="avatar-preview" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto">
                                <div id="avatar-initials" class="avatar-initials" style="display:none">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                            @else
                                <img id="avatar-preview" src="" alt="" style="display:none">
                                <div id="avatar-initials" class="avatar-initials">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                            @endif
                            <label for="avatar-input" class="avatar-btn" title="Alterar foto">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                        </div>
                        <input type="file" id="avatar-input" name="avatar" accept="image/*">
                        <div class="avatar-meta">
                            <p class="avatar-name">{{ Auth::user()->name ?? '' }}</p>
                            <p class="avatar-role">{{ Auth::user()->role ?? 'Utilizador' }}</p>
                            <p class="avatar-hint">Clica na câmara para alterar · Máx. 2 MB</p>
                        </div>
                    </div>
                </form>
                <div class="lang-section">
                    <form method="POST" action="{{ route('settings.locale') }}" id="locale-form">
                        @csrf
                        <div class="lang-label"><i class="bi bi-translate"></i> Idioma do sistema</div>
                        <div class="lang-grid">
                            <label class="lang-opt {{ in_array(app()->getLocale(), ['pt','pt_PT']) ? 'active' : '' }}">
                                <input type="radio" name="locale" value="pt" {{ in_array(app()->getLocale(), ['pt','pt_PT']) ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇵🇹</span> Português
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="en" {{ app()->getLocale() === 'en' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇬🇧</span> English
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'es' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="es" {{ app()->getLocale() === 'es' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇪🇸</span> Español
                            </label>
                            <label class="lang-opt {{ app()->getLocale() === 'fr' ? 'active' : '' }}">
                                <input type="radio" name="locale" value="fr" {{ app()->getLocale() === 'fr' ? 'checked' : '' }} style="display:none">
                                <span class="flag">🇫🇷</span> Français
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Main: 2 cards lado a lado --}}
        <div class="settings-main">

            {{-- Perfil --}}
            <div class="s-card">
                <div class="s-head">
                    <div class="s-head-ico" style="background:#e8f0fb">
                        <i class="bi bi-person-fill" style="color:var(--p)"></i>
                    </div>
                    <div><h3>Informações do perfil</h3><p>Altera o nome e endereço de e-mail</p></div>
                </div>
                <form method="POST" action="{{ route('settings.profile') }}" novalidate>
                    @csrf
                    <div class="s-body">
                        @if(session('success_profile'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> {{ session('success_profile') }}
                        </div>
                        @endif
                        <div class="fg">
                            <label for="name">Nome completo</label>
                            <div class="input-wrap">
                                <i class="bi bi-person ico"></i>
                                <input type="text" id="name" name="name"
                                       value="{{ old('name', Auth::user()?->name) }}"
                                       placeholder="O teu nome"
                                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                            </div>
                            @error('name')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg">
                            <label for="email_profile">E-mail</label>
                            <div class="input-wrap">
                                <i class="bi bi-envelope ico"></i>
                                <input type="email" id="email_profile" name="email"
                                       value="{{ old('email', Auth::user()?->email) }}"
                                       placeholder="o-teu@email.com"
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
                            </div>
                            @error('email')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="s-footer">
                        <span class="s-footer-hint"><i class="bi bi-info-circle"></i> As alterações são imediatas</span>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Guardar perfil
                        </button>
                    </div>
                </form>
            </div>

            {{-- Palavra-passe --}}
            <div class="s-card">
                <div class="s-head">
                    <div class="s-head-ico" style="background:#fef9c3">
                        <i class="bi bi-lock-fill" style="color:#ca8a04"></i>
                    </div>
                    <div><h3>Palavra-passe</h3><p>Usa uma palavra-passe forte e única</p></div>
                </div>
                <form method="POST" action="{{ route('settings.password') }}" novalidate>
                    @csrf
                    <div class="s-body">
                        @if(session('success_password'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> {{ session('success_password') }}
                        </div>
                        @endif
                        <div class="fg">
                            <label for="current_password_tab">Palavra-passe atual</label>
                            <div class="input-wrap">
                                <i class="bi bi-lock ico"></i>
                                <input type="password" id="current_password_tab" name="current_password"
                                       placeholder="A tua palavra-passe atual"
                                       class="{{ $errors->has('current_password') ? 'is-invalid' : '' }}" required>
                                <button type="button" class="toggle-pw" data-target="current_password_tab" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('current_password')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg-divider">Nova</div>
                        <div class="fg">
                            <label for="new_password">Nova palavra-passe</label>
                            <div class="input-wrap">
                                <i class="bi bi-shield-lock ico"></i>
                                <input type="password" id="new_password" name="password"
                                       placeholder="Mínimo 8 caracteres"
                                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                                       oninput="pwStrength(this.value)" required>
                                <button type="button" class="toggle-pw" data-target="new_password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="pw-strength">
                                <div class="pw-strength-bar">
                                    <div class="pw-bar-seg" id="seg1"></div>
                                    <div class="pw-bar-seg" id="seg2"></div>
                                    <div class="pw-bar-seg" id="seg3"></div>
                                    <div class="pw-bar-seg" id="seg4"></div>
                                </div>
                                <div class="pw-strength-label" id="pw-label">Mínimo 8 caracteres, maiúscula, minúscula e número.</div>
                            </div>
                            @error('password')<div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="fg">
                            <label for="password_confirm_tab">Confirmar palavra-passe</label>
                            <div class="input-wrap">
                                <i class="bi bi-shield-check ico"></i>
                                <input type="password" id="password_confirm_tab" name="password_confirmation"
                                       placeholder="Repete a nova palavra-passe" required>
                                <button type="button" class="toggle-pw" data-target="password_confirm_tab" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="s-footer">
                        <span class="s-footer-hint"><i class="bi bi-shield-check"></i> Sessão mantida após alteração</span>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Alterar palavra-passe
                        </button>
                    </div>
                </form>
            </div>

        </div>{{-- /settings-main --}}
    </div>{{-- /settings-layout --}}
    @endif

</div>

<script>
/* ── Preview avatar ── */
const avatarInput    = document.getElementById('avatar-input');
const avatarPreview  = document.getElementById('avatar-preview');
const avatarInitials = document.getElementById('avatar-initials');

if (avatarInput) {
    avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            alert('A imagem não pode ter mais de 2 MB.');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            if (avatarPreview)  { avatarPreview.src = e.target.result; avatarPreview.style.display = ''; }
            if (avatarInitials) { avatarInitials.style.display = 'none'; }
        };
        reader.readAsDataURL(file);
        const avatarForm = document.getElementById('avatar-form');
        if (avatarForm) avatarForm.submit();
    });
}

/* ── Idioma — submit automático ── */
document.querySelectorAll('.lang-opt').forEach(function (opt) {
    opt.addEventListener('click', function () {
        document.querySelectorAll('.lang-opt').forEach(function (o) { o.classList.remove('active'); });
        opt.classList.add('active');
        const localeForm = document.getElementById('locale-form');
        if (localeForm) setTimeout(function () { localeForm.submit(); }, 120);
    });
});

/* ── Nome em tempo real no avatar (setup) ── */
const nameInput = document.getElementById('name');
const avatarDisplayName = document.getElementById('avatar-display-name');
if (nameInput && avatarDisplayName) {
    nameInput.addEventListener('input', function () {
        avatarDisplayName.textContent = this.value || 'O teu nome';
        if (avatarInitials) avatarInitials.textContent = (this.value || 'U').charAt(0).toUpperCase();
    });
}

/* ── Mostrar/ocultar palavra-passe ── */
document.querySelectorAll('.toggle-pw').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        const icon = this.querySelector('i');
        if (icon) {
            icon.className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    });
});

/* ── Indicador de força da palavra-passe ── */
function pwStrength(val) {
    const segs  = [document.getElementById('seg1'), document.getElementById('seg2'),
                   document.getElementById('seg3'), document.getElementById('seg4')];
    const label = document.getElementById('pw-label');
    if (!segs[0] || !label) return;

    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[a-z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))   score = Math.min(4, score + 1);

    const cls   = ['', 'fill-weak', 'fill-medium', 'fill-good', 'fill-strong'];
    const texts = ['', 'Fraca — adiciona maiúsculas e números', 'Razoável — adiciona símbolos', 'Boa — quase perfeita!', 'Forte ✓'];
    const colors = ['', '#ef4444', '#f59e0b', '#3b82f6', '#16a34a'];

    segs.forEach(function (s, i) {
        s.className = 'pw-bar-seg' + (i < score ? ' ' + cls[score] : '');
    });
    label.textContent  = val.length === 0 ? 'Mínimo 8 caracteres, maiúscula, minúscula e número.' : texts[score];
    label.style.color  = val.length === 0 ? '#94a3b8' : colors[score];
}
</script>
@endsection