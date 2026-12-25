@extends('components.app')

@section('title', 'Painel de Livros — Início')

@section('content')
    <!-- Conteúdo Principal -->
    <div class="container py-4" style="max-width: 980px;">
        {{-- Breadcrumb de navegação --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}" class="text-decoration-none">Início</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('books.index') }}" class="text-decoration-none">Livros</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ \Illuminate\Support\Str::limit($book->title, 45) }}
                </li>
            </ol>
        </nav>

        {{-- Barra superior de ações --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <a href="{{ route('books.index') }}"
                class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                </svg>
                Voltar para a listagem
            </a>

            <div class="d-flex align-items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('books.edit'))
                    <a href="{{ route('books.edit', $book) }}"
                        class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                            viewBox="0 0 16 16" aria-hidden="true">
                            <path
                                d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                        </svg>
                        Editar livro
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('books.destroy'))
                    <button type="button" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#deleteBookModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor"
                            viewBox="0 0 16 16" aria-hidden="true">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                        </svg>
                        Excluir
                    </button>
                @endif
            </div>
        </div>

        {{-- Card principal de detalhes --}}
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="row g-0">
                {{-- Painel lateral (capa visual do livro) --}}
                <div class="col-md-4 col-lg-3 d-flex flex-column align-items-center justify-content-center text-center text-white p-4"
                    style="background: linear-gradient(155deg, #0d6efd 0%, #0a58ca 60%, #084298 100%); min-height: 240px;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3"
                        style="width: 76px; height: 76px; background-color: rgba(255, 255, 255, 0.16);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor"
                            viewBox="0 0 16 16" aria-hidden="true">
                            <path
                                d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783" />
                        </svg>
                    </div>

                    @if ($book->published_year)
                        <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: rgba(255, 255, 255, 0.2);">
                            Edição {{ $book->published_year }}
                        </span>
                    @endif

                    <small style="color: rgba(255, 255, 255, 0.78); letter-spacing: 0.04em;">
                        REGISTRO #{{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}
                    </small>
                </div>

                {{-- Conteúdo principal --}}
                <div class="col-md-8 col-lg-9 d-flex flex-column">
                    <div class="card-body p-4 p-lg-5 flex-grow-1">
                        {{-- Badge de gênero --}}
                        <div class="mb-2">
                            <span class="badge rounded-pill bg-light text-primary border px-3 py-2">
                                {{ $book->genre?->name ?? 'Sem gênero' }}
                            </span>
                        </div>

                        {{-- Título e autor --}}
                        <h1 class="h2 fw-bold text-dark mb-1">{{ $book->title }}</h1>
                        <p class="text-muted mb-4">
                            por <span class="text-dark fw-bold">{{ $book->author }}</span>
                        </p>

                        {{-- Ficha técnica em grade --}}
                        <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
                            <div class="col">
                                <div class="h-100 bg-light border rounded-3 p-3">
                                    <div class="text-uppercase text-muted fw-bold mb-1"
                                        style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                        Gênero
                                    </div>
                                    <div class="small text-dark fw-bold">
                                        {{ $book->genre?->name ?? 'Sem gênero' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="h-100 bg-light border rounded-3 p-3">
                                    <div class="text-uppercase text-muted fw-bold mb-1"
                                        style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                        Publicação
                                    </div>
                                    <div class="small text-dark fw-bold">
                                        {{ $book->published_year ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="h-100 bg-light border rounded-3 p-3">
                                    <div class="text-uppercase text-muted fw-bold mb-1"
                                        style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                        Editora
                                    </div>
                                    <div class="small text-dark fw-bold">
                                        {{ $book->publisher ?: 'Não informada' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="h-100 bg-light border rounded-3 p-3">
                                    <div class="text-uppercase text-muted fw-bold mb-1"
                                        style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                        Páginas
                                    </div>
                                    <div class="small text-dark fw-bold">
                                        {{ $book->pages ? number_format((int) $book->pages, 0, ',', '.') . ' pág.' : 'Não informado' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Descrição / Sinopse --}}
                        <div class="border-top pt-4">
                            <h2 class="text-uppercase text-muted fw-bold mb-2"
                                style="font-size: 0.75rem; letter-spacing: 0.06em;">
                                Descrição
                            </h2>

                            @if (filled($book->description))
                                <p class="mb-0 text-dark" style="line-height: 1.7; white-space: pre-line;">
                                    {{ $book->description }}</p>
                            @else
                                <p class="mb-0 text-muted fst-italic">
                                    Descrição não informada para este livro.
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Rodapé com metadados de auditoria --}}
                    <div
                        class="card-footer bg-light border-top px-4 px-lg-5 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                        <span>Cadastrado em {{ $book->created_at?->format('d/m/Y \à\s H:i') ?? '—' }}</span>
                        <span>Atualizado em {{ $book->updated_at?->format('d/m/Y \à\s H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmação de exclusão (só renderiza se a rota existir) --}}
    @if (\Illuminate\Support\Facades\Route::has('books.destroy'))
        <div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h2 class="modal-title h5 fw-bold" id="deleteBookModalLabel">Confirmar exclusão</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body text-muted">
                        Tem certeza de que deseja remover <strong class="text-dark">{{ $book->title }}</strong> da
                        biblioteca? Esta ação não pode ser desfeita.
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancelar</button>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Sim, excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
