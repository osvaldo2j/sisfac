<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\LogAuditoria;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public function registrar(?int $userId, string $acao, string $alvo, array $payload = []): void
    {
        $ultimo = LogAuditoria::query()->latest('id')->first();
        $timestamp = now();
        $hashBase = implode('|', [
            $userId ?? 0,
            $acao,
            $alvo,
            $timestamp->toAtomString(),
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $ultimo?->hash ?? '',
        ]);

        LogAuditoria::query()->create([
            'user_id' => $userId,
            'acao' => $acao,
            'alvo' => $alvo,
            'payload' => $payload,
            'hash' => hash('sha256', $hashBase),
            'chain_prev_hash' => $ultimo?->hash,
            'created_at' => $timestamp,
            'origem_ip' => Request::ip(),
        ]);
    }
}
