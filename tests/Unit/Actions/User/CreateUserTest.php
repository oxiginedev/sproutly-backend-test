<?php

declare(strict_types=1);

use App\Actions\User\CreateUserAction;
use App\Models\User;
use Illuminate\Validation\ValidationException;

test('can create user', function () {
    $action = new CreateUserAction;

    $user = $action->handle([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    expect($user)->toBeInstanceOf(User::class);
});

test('throws validation exception if email is not unique', function () {
    $user = User::factory()->create();

    $action = new CreateUserAction;

    expect(fn () => $action->handle([
        'name' => 'Another User',
        'email' => $user->email,
        'password' => 'password',
    ]))->toThrow(ValidationException::class);
});
