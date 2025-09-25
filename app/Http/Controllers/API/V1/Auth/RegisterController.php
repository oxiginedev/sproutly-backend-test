<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\Auth;

use App\Actions\User\CreateUserAction;
use App\Http\Resources\AccessTokenResource;
use App\Http\Resources\UserResource;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RegisterController
{
    public function store(Request $request, CreateUserAction $createUserAction): JsonResponse
    {
        event(new Registered(
            $user = $createUserAction->handle($request->input())
        ));

        $accessToken = $user->createToken($request->ip());

        return response()->json([
            'message' => 'User registered',
            'data' => [
                'access_token' => AccessTokenResource::make($accessToken),
                'user' => UserResource::make($user),
            ],
        ], Response::HTTP_CREATED);
    }
}
