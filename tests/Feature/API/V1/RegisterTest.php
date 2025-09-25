<?php

declare(strict_types=1);

use App\Models\User;

test('new users can register', function () {
    $response = $this->post('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);

    $response->assertCreated()
        ->assertJsonStructure([
            'message',
            'data' => [
                'user',
                'access_token',
            ],
        ]);
});

test('registration requires name, email, and password', function () {
    $response = $this->post('/api/v1/auth/register', []);

    $this->assertDatabaseCount('users', 0);

    $response->assertUnprocessableEntity()
        ->assertJsonStructure([
            'message',
            'errors' => [
                'name',
                'email',
                'password',
            ],
        ]);
});

test('new user cannot register with duplicate email', function () {
    $user = User::factory()->create();

    $response = $this->post('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertDatabaseCount('users', 1);

    $response->assertUnprocessableEntity()
        ->assertJsonStructure([
            'message',
            'errors' => [
                'email',
            ],
        ]);
});
