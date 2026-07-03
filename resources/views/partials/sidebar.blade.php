@auth
    {{-- conteúdo da view --}}
@else
    {{ abort(403) }}
@endauth

{{-- ! Sidebar --}}
<aside class="sidebar">
    <div class="sidebar-start">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="logo-wrapper" title="Home">
                <span class="sr-only">Home</span>
                {{-- <span class="icon logo" aria-hidden="true"></span> --}}
                <div class="logo-text">
                    <span class="logo-title">RH</span>
                    <span class="logo-subtitle">Docs</span>
                </div>
            </a>
            <button class="sidebar-toggle transparent-btn" title="Menu" type="button">
                <span class="sr-only">Toggle menu</span>
                <span class="icon menu-toggle" aria-hidden="true"></span>
            </button>
        </div>

        <div class="sidebar-body">
            <ul class="sidebar-body-menu">

                {{-- Dashboard --}}
                <li>
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <span class="icon home" aria-hidden="true"></span>
                        Dashboard
                    </a>
                </li>

                {{-- Empresas --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('empresas.*') ? 'active' : '' }}" href="#">
                        <span class="icon document" aria-hidden="true"></span>
                        Empresas
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('empresas.index') }}"
                                class="{{ request()->routeIs('empresas.index') ? 'active' : '' }}">
                                Todas as Empresas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('empresas.create') }}"
                                class="{{ request()->routeIs('empresas.create') ? 'active' : '' }}">
                                Nova Empresa
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Funcionários --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('funcionarios.*') ? 'active' : '' }}" href="#">
                        <span class="icon user-3" aria-hidden="true"></span>
                        Funcionários
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('funcionarios.index') }}"
                                class="{{ request()->routeIs('funcionarios.index') ? 'active' : '' }}">
                                Lista de Funcionários
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('funcionarios.create') }}"
                                class="{{ request()->routeIs('funcionarios.create') ? 'active' : '' }}">
                                Novo Funcionário
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Folha de Salário --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('folhas-salario.*') ? 'active' : '' }}"
                        href="#">
                        <span class="icon document" aria-hidden="true"></span>
                        Folha de Salário
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('folhas-salario.index') }}"
                                class="{{ request()->routeIs('folhas-salario.index') ? 'active' : '' }}">
                                Todas as Folhas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('folhas-salario.create') }}"
                                class="{{ request()->routeIs('folhas-salario.create') ? 'active' : '' }}">
                                Gerar Nova Folha
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Recibos --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('recibos.*') ? 'active' : '' }}" href="#">
                        <span class="icon paper" aria-hidden="true"></span>
                        Recibos
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('recibos.index') }}"
                                class="{{ request()->routeIs('recibos.index') ? 'active' : '' }}">
                                Todos os Recibos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('recibos.create') }}"
                                class="{{ request()->routeIs('recibos.create') ? 'active' : '' }}">
                                Gerar Novo Recibo
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Faturas --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('faturas.*') ? 'active' : '' }}" href="#">
                        <span class="icon paper" aria-hidden="true"></span>
                        Faturas
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('faturas.index') }}"
                                class="{{ request()->routeIs('faturas.index') ? 'active' : '' }}">
                                Todas as Faturas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('faturas.create') }}"
                                class="{{ request()->routeIs('faturas.create') ? 'active' : '' }}">
                                Emitir Fatura
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Agendamentos --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('agendamentos.*') ? 'active' : '' }}" href="#">
                        <span class="icon calendar" aria-hidden="true"></span>
                        Agendamentos
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('agendamentos.index') }}"
                                class="{{ request()->routeIs('agendamentos.index') ? 'active' : '' }}">
                                Todos os Agendamentos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('agendamentos.create') }}"
                                class="{{ request()->routeIs('agendamentos.create') ? 'active' : '' }}">
                                Novo Agendamento
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Email --}}
                <li>
                    <a href="{{ route('caixa-email.index') }}"
                        class="{{ request()->routeIs('caixa-email.*') ? 'active' : '' }}">
                        <span class="icon message" aria-hidden="true"></span>
                        Email
                    </a>
                    {{-- DEPOIS --}}
                    <span class="msg-counter">{{ $totalEmailsSidebar }}</span>
                </li>

            </ul>

            <span class="system-menu__title">sistema</span>

            <ul class="sidebar-body-menu">

                {{-- Outros Documentos --}}
                <li>
                    <a class="show-cat-btn {{ request()->routeIs('outros-documentos.*') ? 'active' : '' }}"
                        href="#">
                        <span class="icon edit" aria-hidden="true"></span>
                        Outros Documentos
                        <span class="category__btn transparent-btn" title="Abrir lista">
                            <span class="sr-only">Abrir lista</span>
                            <span class="icon arrow-down" aria-hidden="true"></span>
                        </span>
                    </a>
                    <ul class="cat-sub-menu">
                        <li>
                            <a href="{{ route('outros-documentos.index') }}"
                                class="{{ request()->routeIs('outros-documentos.index') ? 'active' : '' }}">
                                Todos os Documentos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('outros-documentos.create') }}"
                                class="{{ request()->routeIs('outros-documentos.create') ? 'active' : '' }}">
                                Novo Documento
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Settings --}}
                <li>
                    <a href="{{ route('settings.index') }}"
                        class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <span class="icon setting" aria-hidden="true"></span>
                        Definições
                    </a>
                </li>

            </ul>
        </div>
    </div>

    {{-- Footer do Sidebar --}}
    <div class="sidebar-footer">
        <a href="#" class="sidebar-user">
            <span class="sidebar-user-img">
                <picture>
                    <source srcset="./img/avatar/avatar-illustrated-01.webp" type="image/webp">
                    <img src="./img/avatar/avatar-illustrated-01.png" alt="Nome do utilizador">
                </picture>
            </span>
            <div class="sidebar-user-info">
                <span class="sidebar-user__title">{{ auth()->user()->name ?? 'Utilizador' }}</span>
                <span class="sidebar-user__subtitle">{{ auth()->user()->role ?? 'Gestor' }}</span>
            </div>
        </a>
    </div>
</aside>