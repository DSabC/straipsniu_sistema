<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Author;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ]
        );

        $emily = Author::updateOrCreate(
            ['first_name' => 'Emily', 'last_name' => 'Carter']
        );

        $jonas = Author::updateOrCreate(
            ['first_name' => 'Jonas', 'last_name' => 'Jonaitis']
        );

        $rasa = Author::updateOrCreate(
            ['first_name' => 'Rasa', 'last_name' => 'Petrauskaitė']
        );

        $articles = [
            [
                'title' => 'Šiuolaikinės žiniatinklio technologijos',
                'description' => 'Straipsnis apie šiuolaikinius žiniatinklio kūrimo įrankius ir technologijas.',
                'publication_date' => '2026-05-20',
                'author_id' => $emily->id,
            ],
            [
                'title' => 'Duomenų bazių projektavimo pagrindai',
                'description' => 'Pagrindiniai reliacinių duomenų bazių projektavimo principai.',
                'publication_date' => '2026-04-15',
                'author_id' => $emily->id,
            ],
            [
                'title' => 'Laravel MVC architektūra',
                'description' => 'Trumpas Laravel modelių, vaizdų ir kontrolerių architektūros pristatymas.',
                'publication_date' => '2026-06-01',
                'author_id' => $jonas->id,
            ],
            [
                'title' => 'Saugus vartotojų autentifikavimas',
                'description' => 'Praktiniai vartotojų autentifikavimo ir prieigos valdymo patarimai.',
                'publication_date' => '2026-03-10',
                'author_id' => $rasa->id,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['title' => $article['title']],
                $article
            );
        }
    }
}
