<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Actions\Wallet\CreateWalletAction;
use App\Enums\Currency;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateUserAction
{
    public function handle(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            return tap(User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]), function (User $user): void {
                // Create a default wallet in NGN for the user
                app(CreateWalletAction::class)->handle(
                    $user,
                    Currency::NGN
                );
            });
        });
    }
}
