<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PosEvento;
use Illuminate\Support\Collection;
use RuntimeException;

class PosOfflineService
{
    public function enfileirar(array $evento): PosEvento
    {
        if (empty($evento['client_tx_id'])) {
            throw new RuntimeException('client_tx_id e obrigatorio');
        }

        return PosEvento::query()->updateOrCreate(
            ['client_tx_id' => $evento['client_tx_id']],
            [
                'payload' => $evento['payload'] ?? [],
                'assinatura' => $evento['assinatura'] ?? '',
                'hash_local' => $evento['hash_local'] ?? null,
                'estado' => 'PENDENTE',
            ]
        );
    }

    public function listarPendentes(): Collection
    {
        return PosEvento::query()
            ->orderByDesc('created_at')
            ->get();
    }

    public function marcarProcessado(PosEvento $evento, int $documentoId): void
    {
        $evento->update([
            'estado' => 'PROCESSADO',
            'documento_id' => $documentoId,
            'processado_em' => now(),
        ]);
    }
}