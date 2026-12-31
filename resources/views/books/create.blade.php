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

                {{-- mostra o feedback imediato quando houver erros de validação, e mantenha o botão de envio no rodapé do formulário --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <strong>Revise os campos abaixo antes de salvar:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif
                {{-- Fim do feedback --}}
                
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
