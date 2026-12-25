@props(['book'])

<article class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden d-flex flex-column">
    <div class="p-4 text-white d-flex flex-column justify-content-between" style="height: 150px; background: #343a40;">
        <div class="d-flex justify-content-between align-items-center gap-2">
            <span class="badge bg-light text-dark text-truncate">
                {{ $book->genre?->name ?? 'Sem género' }}
            </span>
            @if ($book->published_year)
                <small class="text-white-50">{{ $book->published_year }}</small>
            @endif
        </div>

        <div class="fw-bold text-truncate" title="{{ $book->title }}">
            {{ $book->title }}
        </div>
    </div>

    <div class="card-body d-flex flex-column p-4">
        <h3 class="h6 fw-bold mb-1">{{ $book->title }}</h3>
        <p class="text-muted small mb-2">{{ $book->author }}</p>
        <p class="text-secondary small mb-4">
            {{ \Illuminate\Support\Str::limit($book->description ?: 'Sem descrição.', 110) }}
        </p>

        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
            <span>{{ $book->pages ? $book->pages . ' pág.' : '—' }}</span>
            <a href="{{ route('books.show', $book) }}" class="text-decoration-none fw-semibold">
                Ver detalhes &rarr;
            </a>
        </div>
    </div>
</article>
