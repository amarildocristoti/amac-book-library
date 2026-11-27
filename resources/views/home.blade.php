@extends('layouts.app')

@section('title', 'Painel de Livros — Início')

@section('content')
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Bem-vindo à Sua Biblioteca de Livros</h1>
            <p class="lead mb-4">Organize e gerencie sua coleção de livros com facilidade</p>
            <a href="{{ url('/livros') }}" class="btn btn-light fw-semibold px-4 py-2">
                Navegar pela Coleção
            </a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="h4 fw-bold mb-4">Livros Adicionados Recentemente</h2>

            @php
                $livros = $livros ?? [
                    [
                        'titulo' => 'O Grande Gatsby',
                        'autor' => 'F. Scott Fitzgerald',
                        'ano' => 1925,
                        'url' => '#',
                    ],
                    [
                        'titulo' => 'O Apanhador no Campo de Centeio',
                        'autor' => 'Harper Lee',
                        'ano' => 1960,
                        'url' => '#',
                    ],
                    [
                        'titulo' => '1984',
                        'autor' => 'George Orwell',
                        'ano' => 1949,
                        'url' => '#',
                    ],
                ];
            @endphp

            <div class="row g-4">
                @foreach ($livros as $livro)
                    <div class="col-12 col-md-4">
                        <div class="book-card h-100 d-flex flex-column">
                            <div class="book-cover-placeholder d-flex align-items-center justify-content-center">
                                Capa do Livro
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h3 class="h6 fw-bold mb-1">{{ $livro['titulo'] }}</h3>
                                <p class="text-muted small mb-2">{{ $livro['autor'] }}</p>
                                <p class="text-secondary small mb-3">Publicado: {{ $livro['ano'] }}</p>
                                <div class="mt-auto">
                                    <a href="{{ $livro['url'] }}" class="link-primary text-decoration-none small fw-medium">
                                        Ver Detalhes &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection