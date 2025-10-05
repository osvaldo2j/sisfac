<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AuthService
{
    public function login(string , string ): array
    {
         = User::query()->where('username', )->first();
        if (!  || ! Hash::check(, ->password)) {
            throw new RuntimeException('Credenciais invalidas');
        }

         = ->createToken('api-token')->plainTextToken;

        return [
            'token' => ,
            'user' => ->load('roles'),
        ];
    }
}