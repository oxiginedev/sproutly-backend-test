<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Actions\Wallet\CreateWalletAction;
use App\Enums\Currency;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

final class CreateUserAction
{
    public function handle(array $data): User
    {
        $this->validate($data);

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

    private function validate(array $data): void
    {
        Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email:filter',
                'max:255',
                'unique:users,email',
            ],
            'password' => ['required', 'string', Password::default()],
        ])->validate();
    }
}
