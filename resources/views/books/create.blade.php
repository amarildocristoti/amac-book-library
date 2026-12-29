@extends('components.app')

@section('title', 'Novo livro — Painel de Livros')

@section('content')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-semibold mb-1">Novo livro</h1>
                        <p class="text-muted mb-0">Preencha os dados para adicionar um título ao catálogo.</p>
                    </div>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                        Voltar
                    </a>
                </div>

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('books.store') }}" method="POST" novalidate>
                            @csrf

                            @include('components._form', ['genres' => $genres, 'book' => null])

                            <hr class="my-4">

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('books.index') }}" class="btn btn-light border px-4">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Salvar livro
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
