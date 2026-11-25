<?php

use App\Models\MotCle;
use App\Models\User;

it('issues a token that opens the protected routes', function () {
    $user = User::factory()->create();

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'token_type'])
        ->json('token');

    $this->assertDatabaseCount('personal_access_tokens', 1);

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', $user->email);
});

it('refuses a wrong password with a neutral message', function () {
    $user = User::factory()->create();

    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'mauvais'])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Ces identifiants ne correspondent à aucun compte.');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

it('lists the keywords in read-only mode', function () {
    $motCle = MotCle::factory()->create(['nom' => 'Voyage', 'slug' => 'voyage']);

    $this->getJson('/api/mots-cles')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'voyage')
        ->assertJsonPath('data.0.livres_count', 0);

    $this->getJson('/api/mots-cles/'.$motCle->id)
        ->assertOk()
        ->assertJsonPath('data.slug', 'voyage');
});
