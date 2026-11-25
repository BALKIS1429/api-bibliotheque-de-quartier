<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Livre;
use App\Models\MotCle;
use App\Models\User;
use Illuminate\Database\Seeder;

class LivreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $genres = Genre::all();
        $motsCles = MotCle::all();

        Livre::factory(20)
            ->state(fn () => [
                'user_id' => $users->random()->id,
                'genre_id' => $genres->random()->id,
            ])
            ->create()
            ->each(function (Livre $livre) use ($motsCles): void {
                $livre->motCles()->attach($motsCles->random(rand(1, 3))->modelKeys());
            });
    }
}
