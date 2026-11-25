<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Livre>
 */
class LivreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = rtrim(fake()->unique()->sentence(4), '.');

        return [
            'user_id' => User::factory(),
            'genre_id' => Genre::factory(),
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'auteur' => fake()->name(),
            'resume' => fake()->paragraphs(2, true),
            'annee_publication' => fake()->numberBetween(1950, 2025),
            'nombre_exemplaires' => fake()->numberBetween(1, 6),
            'disponible' => true,
            'date_acquisition' => fake()->dateTimeBetween('-10 years')->format('Y-m-d'),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => true,
        ]);
    }

    public function indisponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => false,
            'nombre_exemplaires' => 0,
        ]);
    }
}
