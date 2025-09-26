<?php

declare(strict_types=1);

use App\Actions\User\CreateUserAction;
use App\Enums\Currency;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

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
    ]))->toThrow(UniqueConstraintViolationException::class);
});

test('default wallet is created in NGN currency', function () {
    $action = new CreateUserAction;

    $user = $action->handle([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    expect($user->wallets)->toHaveCount(1);
    expect($user->wallets->first()->currency)->toBe(Currency::NGN);
    expect($user->wallets->first()->book_balance)->toBe(0);
    expect($user->wallets->first()->available_balance)->toBe(0);
});
