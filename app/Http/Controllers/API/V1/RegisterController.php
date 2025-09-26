<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1;

use App\Actions\User\CreateUserAction;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AccessTokenResource;
use Illuminate\Auth\Events\Registered;

final class RegisterController
{
    public function store(RegisterRequest $request, CreateUserAction $createUserAction): AccessTokenResource
    {
        event(new Registered(
            $user = $createUserAction->handle($request->validated())
        ));

        $accessToken = $user->createToken($request->ip());

        return new AccessTokenResource($accessToken);
    }
}
