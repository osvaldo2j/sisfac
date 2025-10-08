<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function login(AuthLoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $payload = $this->authService->login($credentials['username'], $credentials['password']);

        return response()->json($payload, Response::HTTP_OK);
    }

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()?->load('roles'),
        ], Response::HTTP_OK);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token !== null) {
            $token->delete();
        }

        return response()->json(['message' => 'Sessao terminada'], Response::HTTP_OK);
    }
}
