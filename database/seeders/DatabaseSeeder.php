<?php

namespace Database\Seeders;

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
        User::factory()->create([
            'name' => 'Bureau de la bibliothèque',
            'email' => 'biblio@example.com',
        ]);

        User::factory()->create([
            'name' => 'Lecteur Test',
            'email' => 'lecteur@example.com',
        ]);

        User::factory()->create();

        $this->call([
            GenreSeeder::class,
            MotCleSeeder::class,
            LivreSeeder::class,
        ]);
    }
}
