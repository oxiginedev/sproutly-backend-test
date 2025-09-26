<?php

declare(strict_types=1);

namespace App\Enums;

use App\Actions\Wallet\CreateWalletAction;
use App\Models\User;
use App\Models\Wallet;

test('wallet can be created', function () {
    $user = User::factory()->create();

    expect($user->wallets)->toHaveCount(0);

    $action = new CreateWalletAction;
    $action->handle($user, Currency::NGN);

    $user->refresh();

    expect($user->wallets)->toHaveCount(1);
    expect($user->wallets)->each->toBeInstanceOf(Wallet::class);
    expect($user->wallets->first()->currency)->toBe(Currency::NGN);
    expect($user->wallets->first()->book_balance)->toBe(0);
    expect($user->wallets->first()->available_balance)->toBe(0);
});
