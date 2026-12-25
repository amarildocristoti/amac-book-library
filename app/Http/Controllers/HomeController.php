<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $books = Book::with('genre') // Carrega o relacionamento genre numa consulta (evita N+1)
            ->latest()               // Ordena pelos mais recentes (created_at DESC)
            ->take(3)                // Limita a 6 livros para a vitrine da home
            ->get();                 // Executa a consulta e retorna a Collection

        return view('index', [
            'books' => $books,
        ]);
    }
}