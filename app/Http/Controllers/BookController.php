<?php

namespace App\Http\Controllers;

use App\Models\Book; // Modelo Eloquent que representa a tabela `books`
use Illuminate\Http\Request; // Representa os dados enviados na URL (ex.: ?genre=1)
use Illuminate\View\View; // Tipo de retorno para vistas Blade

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

    public function create()
    {
        return view('books.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        // Implementar validação e criação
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
