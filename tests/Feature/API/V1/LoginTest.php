<?php

declare(strict_types=1);

use App\Models\User;

test('user can login with valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->postJson(route('api.v1.auth.login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'token',
                'type',
            ],
        ]);
});

test('user cannot login with invalid credentials', function () {
    $user = User::factory()->create();

    $response = $this->postJson(route('api.v1.auth.login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'errors' => [
                'email',
            ],
        ]);
});
