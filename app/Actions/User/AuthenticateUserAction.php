<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final class AuthenticateUserAction
{
    public function handle(array $data): User
    {
        $this->validate($data);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        return $user;
    }

    private function validate(array $data): void
    {
        Validator::make($data, [
            'email' => [
                'required',
                'string',
                'email:filter',
                'max:255',
            ],
            'password' => ['required', 'string'],
        ])->validate();
    }
}
