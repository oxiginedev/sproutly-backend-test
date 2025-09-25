<?php

declare(strict_types=1);

use App\Actions\User\AuthenticateUserAction;
use App\Models\User;
use Illuminate\Validation\ValidationException;

test('can authenticate user with correct credentials', function () {
    $user = User::factory()->create();

    $action = new AuthenticateUserAction();

    $authenticatedUser = $action->handle([
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    expect($authenticatedUser->is($user))->toBeTrue();
});

test('throws validation exception with invalid credentials', function () {
    $user = User::factory()->create();

    $action = new AuthenticateUserAction();

    expect(fn () => $action->handle([
        'email' => $user->email,
        'password' => 'wrong-password',
    ]))->toThrow(ValidationException::class);
});

test('throws validation exception if user does not exist', function () {
    $action = new AuthenticateUserAction();

    expect(fn () => $action->handle([
        'email' => 'notfound@example.com',
        'password' => 'password123',
    ]))->toThrow(ValidationException::class);
});

test('throws validation exception if email is missing', function () {
    $action = new AuthenticateUserAction();

    expect(fn () => $action->handle([
        'password' => 'password123',
    ]))->toThrow(ValidationException::class);
});

test('throws validation exception if password is missing', function () {
    $action = new AuthenticateUserAction();

    expect(fn () => $action->handle([
        'email' => 'test@example.com',
    ]))->toThrow(ValidationException::class);
});
