<!DOCTYPE html>
<!-- lang="{{ str_replace('_', '-', app()->getLocale()) }}" -->
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel de Livros')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">


</head>

<body class="bg-white text-dark">

    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span>📖</span>
                <span>Painel de Livros</span>
            </a>

            <div class="navbar-nav ms-auto gap-3">
                {{-- Manter activo o titulo quando está na pagina linkada. ex: Inicio(a cor fica activa e não fosco)
                --}}
                <a @class(['nav-link', 'active' => request()->routeIs('index')]) href="{{ url('/') }}">Início</a>
                <a @class(['nav-link', 'active' => request()->routeIs('books.*')]) href="{{ url('/livros') }}">Livros</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>