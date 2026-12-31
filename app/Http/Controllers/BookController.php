<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Lista os livros de forma paginada, com suporte opcional a filtro por género.
     */
    public function index(Request $request): View
    {
        $books = Book::with('genre') // Eager loading: carrega o género numa consulta extra (evita N+1)
            ->when(
                $request->filled('genre'), // Só aplica o filtro se ?genre=... existir e não estiver vazio
                fn($query) => $query->where('genre_id', $request->integer('genre')) // Filtra garantindo inteiro
            )
            ->orderBy('id') // Mantém a ordem previsível por ID
            ->paginate(5) // Limita a 5 registos por página
            ->withQueryString(); // Preserva parâmetros como ?genre=1 ao mudar de página

        // Envia a coleção paginada para resources/views/books/index.blade.php
        return view('books.index', compact('books'));
    }

    /**
     * Exibe os detalhes de um livro específico (Route Model Binding por ID/slug).
     */
    public function show(Book $book): View
    {
        // Garante que o relacionamento `genre` vem carregado para a vista de detalhes
        $book->load('genre');

        // Envia o modelo $book para resources/views/books/show.blade.php
        return view('books.show', [
            'book' => $book,
        ]);
    }

    public function create(): View
    {
        $genres = Genre::orderBy('name')->get();

        return view('books.create', compact('genres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'title' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('books', 'title')->where(
                        fn($query) => $query->where('author', $request->input('author'))
                    ),
                ],
                'author'         => ['required', 'string', 'max:255'],
                'genre_id'       => ['nullable', 'integer', 'exists:genres,id'],
                'publisher'      => ['nullable', 'string', 'max:255'],
                'pages'          => ['nullable', 'integer', 'min:1', 'max:10000'],
                'published_year' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
                'description'    => ['nullable', 'string', 'max:5000'],
            ],
            [
                'title.unique'     => 'Já existe um livro com este título para o mesmo autor.',
                'required'         => 'O campo :attribute é obrigatório.',
                'string'           => 'O campo :attribute deve ser um texto.',
                'integer'          => 'O campo :attribute deve ser um número inteiro.',
                'max'              => 'O campo :attribute não pode ser maior que :max.',
                'min'              => 'O campo :attribute deve ser pelo menos :min.',
                'exists'           => 'O :attribute selecionado é inválido.',
            ],
            [
                'title'          => 'título',
                'author'         => 'autor',
                'genre_id'       => 'género',
                'publisher'      => 'editora',
                'pages'          => 'páginas',
                'published_year' => 'ano de publicação',
                'description'    => 'descrição',
            ]
        );

        $book = Book::create($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('status', 'Livro cadastrado com sucesso.');
    }

    public function edit(\App\Models\Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Book $book)
    {
        // Implementar validação e atualização
    }

    public function destroy(\App\Models\Book $book)
    {
        // Implementar exclusão
    }
}
