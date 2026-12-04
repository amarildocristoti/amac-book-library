<?php

use Illuminate\Support\Facades\Route; 

Route::get('/', function () {
    $books = [
        [
            'id' => 1,
            'title' => 'O Grande Getsby',
            'author' => 'F. Scott Fitzgerald',
            'genre' => 'Ficção',
            'published_year' => '1925',
            'description' => 'O Grande Gatsby é um romance de 1925 do escritor F. Scott Fitzgerald'
        ],
        [
            'id' => 2,
            'title' => 'Harry Potter e a Pedra Filosofal',
            'author' => 'J.K. Rowling',
            'genre' => 'Fantasia',
            'published_year' => '1997',
            'description' => 'Harry Potter e a Pedra Filosofal é um romance do escritor J. K. Rowling'
        ]
    ];
    return view('index', [
        'books' => $books
    ]);
})->name('index');

Route::get('/livros', function () {

    $books = [
        [
            'id' => 1,
            'title' => 'O Grande Getsby',
            'author' => 'F. Scott Fitzgerald',
            'genre' => 'Ficção',
            'published_year' => '1925',
            'description' => 'O Grande Gatsby é um romance de 1925 do escritor F. Scott Fitzgerald'
        ],
        [
            'id' => 2,
            'title' => 'Harry Potter e a Pedra Filosofal',
            'author' => 'J.K. Rowling',
            'genre' => 'Fantasia',
            'published_year' => '1997',
            'description' => 'Harry Potter e a Pedra Filosofal é um romance do escritor J. K. Rowling'
        ]
    ];

    return view('books.index', [
        'books' => $books
    ]);
})->name('books.index');

Route::get('/livros/{id}', function ($id) {

    $books = [
        [
            'id' => 1,
            'title' => 'O Grande Getsby',
            'author' => 'F. Scott Fitzgerald',
            'genre' => 'Ficção',
            'published_year' => '1925',
            'description' => 'O Grande Gatsby é um romance de 1925 do escritor F. Scott Fitzgerald'
        ],
        [
            'id' => 2,
            'title' => 'Harry Potter e a Pedra Filosofal',
            'author' => 'J.K. Rowling',
            'genre' => 'Fantasia',
            'published_year' => '1997',
            'description' => 'Harry Potter e a Pedra Filosofal é um romance do escritor J. K. Rowling'
        ]
    ];

    $book = array_find($books, function ($book) use ($id) {
        return $book['id'] == $id;
    });

    if (!$book) {
        abort(404);
    }

    return view('books.show', [
        'book' => $book
    ]);
})->name('books.show');
