@extends('components.app')

@section('title', 'Painel de Livros — Início')

@section('content')

    {{-- Seção Hero --}}
    <section class="py-5 text-white text-center"
        style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 65%, #084298 100%);">
        <div class="container py-3">
            <span class="badge rounded-pill mb-3 px-3 py-2" style="background-color: rgba(255, 255, 255, 0.16);">
                Catálogo Técnico &amp; Gestão
            </span>
            <h1 class="display-5 fw-bold mb-3">
                Bem-vindo à Sua Biblioteca de Livros
            </h1>
            <p class="lead mx-auto mb-4" style="max-width: 620px; color: rgba(255, 255, 255, 0.88);">
                Organize e gerencie sua coleção de livros, gêneros, editoras e páginas com facilidade.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('books.index') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
                    Navegar pela Coleção
                </a>
                @if (\Illuminate\Support\Facades\Route::has('books.create'))
                    <a href="{{ route('books.create') }}" class="btn btn-outline-light btn-lg px-4">
                        + Adicionar Livro
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Vitrine de Livros Recentes --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Livros Adicionados Recentemente</h2>
                    <p class="text-muted mb-0">Últimos títulos catalogados no sistema.</p>
                </div>
                <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-sm">
                    Ver todos os livros
                </a>
            </div>

            <div class="row g-4">
                @forelse ($books as $book)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-book-card :book="$book" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-3 text-center py-5 px-3">
                            <p class="text-muted mb-3">Nenhum livro cadastrado no momento.</p>
                            @if (\Illuminate\Support\Facades\Route::has('books.create'))
                                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                                    Cadastrar primeiro livro
                                </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
