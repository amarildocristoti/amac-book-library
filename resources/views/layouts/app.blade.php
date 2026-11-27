<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel de Livros')</title>

    <!-- Bootstrap 5 CSS (ou importe via Vite no app.js / app.scss) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero-section {
            background-color: #0d6efd;
            color: #ffffff;
            padding: 4.5rem 1rem;
        }
        .book-cover-placeholder {
            height: 200px;
            background-color: #6c757d;
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 600;
        }
        .book-card {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            overflow: hidden;
            background-color: #ffffff;
        }
    </style>
</head>
<body class="bg-white text-dark">
    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span>📖</span>
                <span>Painel de Livros</span>
            </a>

            <div class="navbar-nav ms-auto gap-3">
                <a class="nav-link active" href="{{ url('/') }}">Início</a>
                <a class="nav-link text-white-50" href="{{ url('/livros') }}">Livros</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>