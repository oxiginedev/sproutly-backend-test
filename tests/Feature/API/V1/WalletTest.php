<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('user can retrieve wallet details', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/wallets');

    $response->assertOk()
        ->assertJsonStructure([
            'message',
            'data' => [
                '*' => [
                    'id',
                    'user_id',
                    'currency',
                    'book_balance',
                    'available_balance',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});
