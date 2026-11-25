<?php

namespace Database\Factories;

use App\Models\MotCle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MotCle>
 */
class MotCleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nom = fake()->unique()->word();

        return [
            'nom' => Str::title($nom),
            'slug' => Str::slug($nom),
        ];
    }
}
