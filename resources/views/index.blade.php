@extends('components.app')

@section('title', 'Painel de Livros — Início')

@section('content')

    <!-- Seção Hero -->
    <div class="bg-primary text-white py-5 text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Bem-vindo à Sua Biblioteca de Livros</h1>
            <p class="lead mb-4">Organize e gerencie sua coleção de livros com facilidade</p>
            <a href="books.html" class="btn btn-light btn-lg px-5 fw-semibold">Navegar pela Coleção</a>
        </div>
    </div>

    <!-- Livros Recentes -->
    <div class="container py-5">
        <h2 class="mb-4">Livros Adicionados Recentemente</h2>
        <div class="row g-4">
            <!-- Card de Livro 1 -->
            @foreach ( $books as $book )
                <div class="col-md-6 col-lg-4">
                <x-book-card :book="$book" />
            </div>
            @endforeach
        
        </div>
    </div>
@endsection