<?php

declare(strict_types=1);

test('user can retrieve wallet details', function () {
    $response = $this->get('/api/v1/wallets');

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
