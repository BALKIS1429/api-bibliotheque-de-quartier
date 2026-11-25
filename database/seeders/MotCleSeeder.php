<?php

namespace Database\Seeders;

use App\Models\MotCle;
use Illuminate\Database\Seeder;

class MotCleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $motsCles = [
            ['nom' => 'Classique', 'slug' => 'classique'],
            ['nom' => 'Aventure', 'slug' => 'aventure'],
            ['nom' => 'Amitié', 'slug' => 'amitie'],
            ['nom' => 'Voyage', 'slug' => 'voyage'],
            ['nom' => 'Mystère', 'slug' => 'mystere'],
        ];

        foreach ($motsCles as $motCle) {
            MotCle::create($motCle);
        }
    }
}
