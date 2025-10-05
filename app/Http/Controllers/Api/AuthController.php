<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService )
    {
    }

    public function login(Request ): JsonResponse
    {
         = ->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

         = ->authService->login(['username'], ['password']);

        return response()->json([
            'token' => ['token'],
            'user' => ['user'],
        ]);
    }

    public function profile(Request ): JsonResponse
    {
        return response()->json(['user' => ->user()->load('roles')]);
    }

    public function logout(Request ): JsonResponse
    {
         = ->user()->currentAccessToken();
        if () {
            ->delete();
        }

        return response()->json(['message' => 'Sessao terminada']);
    }
}