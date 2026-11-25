<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            ['nom' => 'Roman', 'slug' => 'roman'],
            ['nom' => 'Policier', 'slug' => 'policier'],
            ['nom' => 'Jeunesse', 'slug' => 'jeunesse'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}
