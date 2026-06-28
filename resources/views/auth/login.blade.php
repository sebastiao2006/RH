<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RH Docs — Entrar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-1   : #1A6BF5;
            --blue-2   : #0F4FD1;
            --blue-dark: #0A1628;
            --white    : #FFFFFF;
            --gray-50  : #F8FAFC;
            --gray-200 : #E2E8F0;
            --gray-400 : #94A3B8;
            --gray-700 : #334155;
            --gray-900 : #0F172A;
            --error    : #EF4444;
            --radius   : 28px;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: #e8edf5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* ── Card principal split ───────────────────── */
        .card {
            display: flex;
            width: min(900px, 95vw);
            min-height: 520px;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow:
                0 20px 60px rgba(10,22,40,0.18),
                0 4px 12px rgba(10,22,40,0.10);
        }

        /* ── Painel esquerdo ─────────────────────────── */
        .panel-left {
            flex: 1.1;
            background: linear-gradient(150deg, var(--blue-1) 0%, var(--blue-2) 60%, #0838A8 100%);
            padding: 3rem 2.8rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Círculo decorativo grande */
        .panel-left::before {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.10);
        }

        /* Círculo decorativo pequeno */
        .panel-left::after {
            content: '';
            position: absolute;
            bottom: 40px;
            right: 40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.20);
        }

        .panel-logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .panel-logo-badge {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.20);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 0.95rem;
            color: #fff;
            letter-spacing: -0.03em;
        }

        .panel-logo-name {
            font-size: 1rem;
            font-weight: 600;
            color: rgba(255,255,255,0.90);
            letter-spacing: 0.01em;
        }

        .panel-content { position: relative; z-index: 1; }

        .panel-content h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.25;
            letter-spacing: -0.03em;
            margin-bottom: 1rem;
        }

        .panel-content p {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.70);
            line-height: 1.7;
            max-width: 280px;
        }

        .panel-divider {
            width: 36px;
            height: 3px;
            background: rgba(255,255,255,0.50);
            border-radius: 2px;
            margin: 1rem 0;
        }

        .panel-features {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            margin-top: 1.5rem;
        }

        .panel-feature {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.80);
        }

        .panel-feature-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: rgba(255,255,255,0.60);
            flex-shrink: 0;
        }

        /* ── Painel direito (formulário) ─────────────── */
        .panel-right {
            flex: 1;
            background: var(--white);
            padding: 3rem 2.8rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 2.2rem;
        }

        .form-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.03em;
        }

        .form-header-line {
            width: 32px;
            height: 3px;
            background: var(--blue-1);
            border-radius: 2px;
            margin-top: 0.6rem;
        }

        /* Alertas */
        .alert {
            padding: 0.7rem 0.9rem;
            border-radius: 10px;
            font-size: 0.82rem;
            margin-bottom: 1.4rem;
            line-height: 1.5;
        }

        .alert-info  { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .alert-error { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

        /* Grupos de campo */
        .form-group { margin-bottom: 1.2rem; }

        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-700);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .input-wrap { position: relative; }

        .input-wrap svg {
            position: absolute;
            left: 0.9rem;
            top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px;
            stroke: var(--gray-400);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none;
            transition: stroke .2s;
        }

        .input-wrap:focus-within svg { stroke: var(--blue-1); }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.72rem 0.9rem 0.72rem 2.6rem;
            background: var(--gray-50);
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            color: var(--gray-900);
            font-size: 0.88rem;
            font-family: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        input::placeholder { color: var(--gray-400); }

        input:focus {
            border-color: var(--blue-1);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(26,107,245,0.12);
        }

        input.is-invalid { border-color: var(--error); }
        input.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }

        .field-error {
            font-size: 0.75rem;
            color: var(--error);
            margin-top: 0.35rem;
            padding-left: 0.1rem;
        }

        /* Linha lembrar */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.6rem;
        }

        .remember-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--blue-1);
            cursor: pointer;
            padding: 0; border: none; background: none; box-shadow: none;
        }

        .remember-row label {
            margin: 0;
            font-size: 0.82rem;
            font-weight: 400;
            text-transform: none;
            letter-spacing: 0;
            color: var(--gray-400);
            cursor: pointer;
        }

        /* Botão */
        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, var(--blue-1), var(--blue-2));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: inherit;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(26,107,245,0.35);
            transition: opacity .2s, transform .15s, box-shadow .2s;
        }

        .btn-login:hover {
            opacity: 0.93;
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(26,107,245,0.45);
        }

        .btn-login:active { transform: translateY(0); }

        .form-footer {
            margin-top: 1.6rem;
            font-size: 0.75rem;
            color: var(--gray-400);
            text-align: center;
        }

        /* ── Responsivo ──────────────────────────────── */
        @media (max-width: 640px) {
            .panel-left { display: none; }
            .panel-right { padding: 2.5rem 1.8rem; }
            .card { min-height: auto; border-radius: 20px; }
        }
    </style>
</head>
<body>

<div class="card">

    {{-- ── Painel esquerdo ── --}}
    <div class="panel-left">
        <div class="panel-logo">
            <div class="panel-logo-badge">RH</div>
            <span class="panel-logo-name">RH Docs</span>
        </div>

        <div class="panel-content">
            <h1>Gestão de Recursos Humanos</h1>
            <div class="panel-divider"></div>
            <p>Plataforma centralizada para gerir folhas de salário, recibos e documentos dos teus colaboradores.</p>

{{--             <div class="panel-features">
                <div class="panel-feature">
                    <div class="panel-feature-dot"></div>
                    Folhas de salário automáticas
                </div>
                <div class="panel-feature">
                    <div class="panel-feature-dot"></div>
                    Geração e envio de recibos
                </div>
                <div class="panel-feature">
                    <div class="panel-feature-dot"></div>
                    Gestão de documentos
                </div>
                <div class="panel-feature">
                    <div class="panel-feature-dot"></div>
                    Caixa de email integrada
                </div>
            </div> --}}
        </div>

        <div style="font-size:0.72rem; color:rgba(255,255,255,0.35); position:relative; z-index:1;">
            &copy; {{ date('Y') }} RH Docs
        </div>
    </div>

    {{-- ── Painel direito (formulário) ── --}}
    <div class="panel-right">

        <div class="form-header">
            <h2>Iniciar sessão</h2>
            <div class="form-header-line"></div>
        </div>

        {{-- Info (primeiro login) --}}
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        {{-- Erro de credenciais --}}
        @if($errors->has('email'))
            <div class="alert alert-error">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" novalidate>
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <label for="email">E-mail</label>
                <div class="input-wrap">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="o-teu@email.com"
                        autocomplete="email"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        autofocus
                        required
                    >
                </div>
            </div>

            {{-- Palavra-passe --}}
            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <div class="input-wrap">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        required
                    >
                </div>
            </div>

            {{-- Lembrar --}}
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Manter sessão iniciada</label>
            </div>

            <button type="submit" class="btn-login">Entrar</button>
        </form>

        <p class="form-footer">Sistema de Gestão de RH &copy; {{ date('Y') }}</p>
    </div>

</div>

</body>
</html>