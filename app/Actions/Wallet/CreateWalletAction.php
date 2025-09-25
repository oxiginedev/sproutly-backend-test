<?php

declare(strict_types=1);

namespace App\Actions\Wallet;

use App\Enums\Currency;
use App\Models\User;
use App\Models\Wallet;

final class CreateWalletAction
{
    public function handle(User $user, Currency $currency): void
    {
        $user->wallets()->save(Wallet::forceCreate([
            'user_id' => $user->id,
            'currency' => $currency,
            'book_balance' => 0,
            'available_balance' => 0,
        ]));
    }
}
