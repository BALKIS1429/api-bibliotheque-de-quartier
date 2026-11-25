<?php

use App\Models\Genre;
use App\Models\Livre;

it('lists the genres with their book count', function () {
    $genre = Genre::factory()->create(['nom' => 'Roman', 'slug' => 'roman']);
    Livre::factory()->count(2)->create(['genre_id' => $genre->id]);

    $this->getJson('/api/genres')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'nom', 'slug', 'livres_count']],
        ])
        ->assertJsonPath('data.0.slug', 'roman')
        ->assertJsonPath('data.0.livres_count', 2);
});

it('shows a single genre with its book count', function () {
    $genre = Genre::factory()->create();
    Livre::factory()->create(['genre_id' => $genre->id]);

    $this->getJson('/api/genres/'.$genre->id)
        ->assertOk()
        ->assertJsonPath('data.slug', $genre->slug)
        ->assertJsonPath('data.livres_count', 1);
});

it('returns a JSON 404 for an unknown genre', function () {
    $this->getJson('/api/genres/999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
