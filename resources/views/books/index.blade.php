@extends('components.app')

@section('title', 'Painel de Livros — Início')

@section('content')
    <!-- Conteúdo Principal -->
    <div class="container py-5">
        <!-- Cabeçalho -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="mb-1">Coleção de Livros</h1>
                <p class="text-muted mb-0">Gerencie sua biblioteca de livros</p>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('books.create'))
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg">
                    + Adicionar Novo Livro
                </a>
            @endif
        </div>

        <!-- Tabela de Livros -->
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            {{-- Cabeçalho discreto da tabela --}}
            <div
                class="card-header bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Total de registos: <span class="fw-semibold text-dark">{{ $books->total() }}</span>
                </div>
                @if ($books->hasPages())
                    <div class="small text-muted">
                        Página <span class="fw-semibold text-dark">{{ $books->currentPage() }}</span> de
                        <span class="fw-semibold text-dark">{{ $books->lastPage() }}</span>
                    </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-3">Livro</th>
                            <th>Autor</th>
                            <th>Género</th>
                            <th>Editora</th>
                            <th class="text-nowrap">Ano</th>
                            <th class="text-nowrap">Páginas</th>
                            <th class="pe-3 text-end text-nowrap">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark" style="max-width: 210px;">
                                    <a href="{{ route('books.show', $book) }}"
                                        class="d-block text-truncate text-decoration-none text-dark"
                                        title="{{ $book->title }}">
                                        {{ $book->title }}
                                    </a>
                                </td>
                                <td class="text-secondary" style="max-width: 160px;">
                                    <span class="d-block text-truncate" title="{{ $book->author }}">
                                        {{ $book->author }}
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                                        {{ $book->genre?->name ?? 'Sem género' }}
                                    </span>
                                </td>
                                <td class="text-secondary" style="max-width: 140px;">
                                    <span class="d-block text-truncate" title="{{ $book->publisher }}">
                                        {{ $book->publisher ?: '—' }}
                                    </span>
                                </td>
                                <td class="text-secondary text-nowrap">{{ $book->published_year ?? '—' }}</td>
                                <td class="text-secondary text-nowrap">
                                    {{ $book->pages ? number_format((int) $book->pages, 0, ',', '.') . ' pág.' : '—' }}
                                </td>
                                <td class="pe-3 text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('books.show', $book) }}"
                                            class="btn btn-sm btn-outline-primary px-2">Ver</a>
                                        @if (\Illuminate\Support\Facades\Route::has('books.edit'))
                                            <a href="{{ route('books.edit', $book) }}"
                                                class="btn btn-sm btn-outline-success px-2">Editar</a>
                                        @endif
                                        @if (\Illuminate\Support\Facades\Route::has('books.destroy'))
                                            <form action="{{ route('books.destroy', $book) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Excluir este livro?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger px-2">Excluir</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">Nenhum livro registado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($books->hasPages())
                <div class="card-footer bg-white border-top px-4 py-3">
                    {{ $books->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
