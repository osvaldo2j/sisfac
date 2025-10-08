<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AuthService
{
    public function login(string $username, string $password): array
    {
        $identifier = trim($username);
        $user = User::query()->where('username', $identifier)->orWhere('email', $identifier)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw new RuntimeException('Credenciais invalidas');
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user->loadMissing('roles'),
        ];
    }
}
