<!DOCTYPE html>
<!-- lang="{{ str_replace('_', '-', app()->getLocale()) }}" -->
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel de Livros')</title>

    {{-- No <head> --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">

</head>

<body class="bg-white text-dark">



    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span>📖</span>
                <span>Painel de Livros</span>
            </a>

            <div class="navbar-nav ms-auto gap-3">
                {{-- Manter activo o titulo quando está na pagina linkada. ex: Inicio(a cor fica activa e não fosco) --}}
                <a @class(['nav-link', 'active' => request()->routeIs('index')]) href="{{ url('/') }}">Início</a>
                <a @class(['nav-link', 'active' => request()->routeIs('books.*')]) href="{{ url('/livros') }}">Livros</a>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif
    
    <main>
        @yield('content')
    </main>

    {{-- Antes de fechar o </body> --}}
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
