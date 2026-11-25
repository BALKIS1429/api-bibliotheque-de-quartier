<?php

use App\Models\Genre;
use App\Models\Livre;
use App\Models\MotCle;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

function livreData(array $overrides = []): array
{
    return array_merge([
        'titre' => 'Le Petit Prince',
        'slug' => 'le-petit-prince',
        'auteur' => 'Antoine de Saint-Exupery',
        'resume' => 'Un pilote rencontre un petit prince dans le desert.',
        'annee_publication' => 1943,
        'nombre_exemplaires' => 3,
        'disponible' => true,
        'date_acquisition' => '2024-01-15',
        'mot_cles' => [],
    ], $overrides);
}

it('lists the books with the resource shape', function () {
    Livre::factory()->count(2)->create();

    $this->getJson('/api/livres')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => ['*' => [
                'id', 'titre', 'slug', 'auteur', 'resume', 'annee_publication',
                'nombre_exemplaires', 'disponible', 'date_acquisition',
                'genre', 'mot_cles', 'proprietaire', 'cree_le',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

it('filters the books by genre slug', function () {
    $genre = Genre::factory()->create(['nom' => 'Roman', 'slug' => 'roman']);
    Livre::factory()->create(['genre_id' => $genre->id, 'titre' => 'Dans le genre']);
    Livre::factory()->create(['titre' => 'Hors du genre']);

    $this->getJson('/api/livres?genre=roman')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.titre', 'Dans le genre')
        ->assertJsonPath('data.0.genre.slug', 'roman');
});

it('filters the books by keyword slug', function () {
    $motCle = MotCle::factory()->create(['slug' => 'voyage']);
    Livre::factory()->create(['titre' => 'Avec le mot-cle'])->motCles()->attach($motCle);
    Livre::factory()->create(['titre' => 'Sans le mot-cle']);

    $this->getJson('/api/livres?mot_cle=voyage')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.titre', 'Avec le mot-cle')
        ->assertJsonPath('data.0.mot_cles.0.slug', 'voyage');
});

it('rejects an unknown genre slug in French', function () {
    $this->getJson('/api/livres?genre=inexistant')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['genre'])
        ->assertJsonPath('errors.genre.0', 'La valeur sélectionnée pour le champ genre est invalide.');
});

it('refuses to create a book without a token', function () {
    $genre = Genre::factory()->create();

    $this->postJson('/api/livres', livreData(['genre_id' => $genre->id]))
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');

    $this->assertDatabaseCount('livres', 0);
});

it('creates a book for the owner of the token with its keywords', function () {
    $user = User::factory()->create();
    $genre = Genre::factory()->create();
    $motCle = MotCle::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/livres', livreData([
        'genre_id' => $genre->id,
        'mot_cles' => [$motCle->id],
    ]))
        ->assertCreated()
        ->assertJsonPath('data.slug', 'le-petit-prince')
        ->assertJsonPath('data.proprietaire', $user->name)
        ->assertJsonPath('data.genre.slug', $genre->slug)
        ->assertJsonPath('data.mot_cles.0.id', $motCle->id);

    $livre = Livre::where('slug', 'le-petit-prince')->firstOrFail();

    $this->assertDatabaseHas('livres', [
        'id' => $livre->id,
        'user_id' => $user->id,
        'genre_id' => $genre->id,
    ]);
    $this->assertDatabaseHas('livre_mot_cle', [
        'livre_id' => $livre->id,
        'mot_cle_id' => $motCle->id,
    ]);
});

it('rejects an invalid book with French messages', function () {
    $genre = Genre::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/livres', livreData([
        'genre_id' => $genre->id,
        'titre' => '',
        'nombre_exemplaires' => 0,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['titre', 'nombre_exemplaires'])
        ->assertJsonPath('errors.titre.0', 'Le champ titre est obligatoire.')
        ->assertJsonPath('errors.nombre_exemplaires.0', 'Le champ nombre d\'exemplaires doit être au moins 1.');
});

it('forbids updating the book of another user before any validation', function () {
    $livre = Livre::factory()->create(['user_id' => User::factory()->create()->id]);
    Sanctum::actingAs(User::factory()->create());

    $this->putJson('/api/livres/'.$livre->id, ['titre' => ''])
        ->assertForbidden();
});

it('lets the owner delete their own book', function () {
    $owner = User::factory()->create();
    $livre = Livre::factory()->create(['user_id' => $owner->id]);
    Sanctum::actingAs($owner);

    $this->deleteJson('/api/livres/'.$livre->id)
        ->assertNoContent();

    $this->assertDatabaseMissing('livres', ['id' => $livre->id]);
});
