<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $genres = collect([
            'Engenharia de Software',
            'Arquitetura de Sistemas',
            'Sistemas Operacionais',
            'Banco de Dados',
            'Redes e Segurança',
        ])->mapWithKeys(function (string $name) {
            $genre = Genre::firstOrCreate(['name' => $name]);

            return [$name => $genre->id];
        });

        $books = [
            [
                'title' => 'Clean Architecture',
                'author' => 'Robert C. Martin',
                'published_year' => 2017,
                'publisher' => 'Prentice Hall',
                'pages' => 432,
                'genre_id' => $genres['Engenharia de Software'],
                'description' => 'Princípios de arquitetura de software independentes de frameworks e bancos.',
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'published_year' => 2017,
                'publisher' => "O'Reilly Media",
                'pages' => 616,
                'genre_id' => $genres['Arquitetura de Sistemas'],
                'description' => 'Fundamentos de armazenamento, replicação, particionamento e processamento de dados.',
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'published_year' => 2019,
                'publisher' => 'Addison-Wesley',
                'pages' => 352,
                'genre_id' => $genres['Engenharia de Software'],
                'description' => 'Práticas pragmáticas para escrita, manutenção e evolução de sistemas.',
            ],
            [
                'title' => 'Refactoring',
                'author' => 'Martin Fowler',
                'published_year' => 2018,
                'publisher' => 'Addison-Wesley',
                'pages' => 448,
                'genre_id' => $genres['Engenharia de Software'],
                'description' => 'Catálogo de refatorações para melhorar o design de código existente.',
            ],
            [
                'title' => 'The Linux Command Line',
                'author' => 'William Shotts',
                'published_year' => 2019,
                'publisher' => 'No Starch Press',
                'pages' => 480,
                'genre_id' => $genres['Sistemas Operacionais'],
                'description' => 'Guia prático de shell, permissões, automação e administração em Linux.',
            ],
            // Novos livros para teste de paginação
            [
                'title' => 'Database Internals',
                'author' => 'Alex Petrov',
                'published_year' => 2019,
                'publisher' => "O'Reilly Media",
                'pages' => 376,
                'genre_id' => $genres['Banco de Dados'],
                'description' => 'Estruturas de armazenamento, B-Trees, LSM-Trees e protocolos distribuídos.',
            ],
            [
                'title' => 'Domain-Driven Design',
                'author' => 'Eric Evans',
                'published_year' => 2003,
                'publisher' => 'Addison-Wesley',
                'pages' => 560,
                'genre_id' => $genres['Arquitetura de Sistemas'],
                'description' => 'Modelagem estratégica e tática orientada ao domínio de negócio.',
            ],
            [
                'title' => 'Computer Networking: A Top-Down Approach',
                'author' => 'James F. Kurose & Keith W. Ross',
                'published_year' => 2021,
                'publisher' => 'Pearson',
                'pages' => 864,
                'genre_id' => $genres['Redes e Segurança'],
                'description' => 'Protocolos de rede da camada de aplicação até a camada física.',
            ],
            [
                'title' => 'Operating Systems: Three Easy Pieces',
                'author' => 'Remzi H. Arpaci-Dusseau & Andrea C. Arpaci-Dusseau',
                'published_year' => 2018,
                'publisher' => 'Arpaci-Dusseau Books',
                'pages' => 656,
                'genre_id' => $genres['Sistemas Operacionais'],
                'description' => 'Virtualização, concorrência e persistência em sistemas operacionais.',
            ],
            [
                'title' => 'Web Security for Developers',
                'author' => 'Malcolm Marais',
                'published_year' => 2021,
                'publisher' => 'No Starch Press',
                'pages' => 320,
                'genre_id' => $genres['Redes e Segurança'],
                'description' => 'Defesa contra XSS, CSRF, injeção, autenticação e falhas de sessão.',
            ],
            [
                'title' => 'SQL Performance Explained',
                'author' => 'Markus Winand',
                'published_year' => 2012,
                'publisher' => 'Winand',
                'pages' => 214,
                'genre_id' => $genres['Banco de Dados'],
                'description' => 'Indexação, planos de execução e otimização de consultas SQL.',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}
