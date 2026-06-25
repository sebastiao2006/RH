<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Elegant Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}">
{{--         <style>
        .sidebar { background-color: #f6a810 !important; }
    </style>  --}}
</head>
<body>

    <div class="layer"></div>
    <a class="skip-link sr-only" href="#skip-target">Skip to content</a>

    <div class="page-flex">

        @include('partials.sidebar')   {{-- ← vai buscar o ficheiro sidebar.blade.php --}}

        <div class="main-wrapper">

            @include('partials.navbar')   {{-- ← vai buscar navbar.blade.php --}}

            <main class="main @yield('main-class')" id="skip-target">
                <div class="container">
                    @yield('content')   {{-- ← aqui entra o conteúdo de cada página --}}
                </div>
            </main>

            @include('partials.footer')   {{-- ← vai buscar footer.blade.php --}}

        </div>
    </div>

    <script src="{{ asset('plugins/chart.min.js') }}"></script>
    <script src="{{ asset('plugins/feather.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')  {{-- ← adiciona esta linha --}}

</body>
</html>