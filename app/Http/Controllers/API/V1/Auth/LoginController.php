<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\Auth;

use App\Actions\User\AuthenticateUserAction;
use App\Http\Resources\AccessTokenResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LoginController
{
    public function store(Request $request, AuthenticateUserAction $authenticateUserAction): JsonResponse
    {
        $user = $authenticateUserAction->handle($request->input());

        $accessToken = $user->createToken($request->ip());

        return response()->json([
            'message' => 'Logged in',
            'data' => [
                'access_token' => AccessTokenResource::make($accessToken),
                'user' => UserResource::make($user),
            ],
        ]);
    }
}
