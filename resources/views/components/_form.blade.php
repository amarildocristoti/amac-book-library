    @php($book = $book ?? null)

    <div class="row g-3">
        <div class="col-12 col-md-8">
            <label for="title" class="form-label fw-medium">
                Título <span class="text-danger">*</span>
            </label>
            <input type="text" id="title" name="title" value="{{ old('title', $book?->title) }}"
                placeholder="Ex.: Dom Casmurro" class="form-control @error('title') is-invalid @enderror" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-4">
            <label for="genre_id" class="form-label fw-medium">Género</label>
            <select id="genre_id" name="genre_id" class="form-select @error('genre_id') is-invalid @enderror">
                <option value="">Sem género</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" @selected((string) old('genre_id', $book?->genre_id) === (string) $genre->id)>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
            @error('genre_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="author" class="form-label fw-medium">
                Autor <span class="text-danger">*</span>
            </label>
            <input type="text" id="author" name="author" value="{{ old('author', $book?->author) }}"
                placeholder="Ex.: Machado de Assis" class="form-control @error('author') is-invalid @enderror" required>
            @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="publisher" class="form-label fw-medium">Editora</label>
            <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $book?->publisher) }}"
                placeholder="Ex.: Companhia das Letras" class="form-control @error('publisher') is-invalid @enderror">
            @error('publisher')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="pages" class="form-label fw-medium">Páginas</label>
            <input type="number" id="pages" name="pages" min="1" value="{{ old('pages', $book?->pages) }}"
                placeholder="Ex.: 256" class="form-control @error('pages') is-invalid @enderror">
            @error('pages')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="published_year" class="form-label fw-medium">Ano de publicação</label>
            <input type="number" id="published_year" name="published_year" min="1000" max="{{ date('Y') }}"
                value="{{ old('published_year', $book?->published_year) }}" placeholder="Ex.: {{ date('Y') }}"
                class="form-control @error('published_year') is-invalid @enderror">
            @error('published_year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label fw-medium">Sinopse / Descrição</label>
            <textarea id="description" name="description" rows="4" placeholder="Escreva um breve resumo sobre o livro..."
                class="form-control @error('description') is-invalid @enderror">{{ old('description', $book?->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
