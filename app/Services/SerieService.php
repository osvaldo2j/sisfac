<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Serie;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SerieService
{
    public function listarTodas(): Collection
    {
        return Serie::query()
            ->with('estabelecimento')
            ->orderBy('codigo')
            ->orderByDesc('ano')
            ->get();
    }

    public function criar(array $dados): Serie
    {
        return Serie::query()->create([
            'codigo' => strtoupper($dados['codigo']),
            'ano' => (int) ($dados['ano'] ?? now()->year),
            'estabelecimento_id' => $dados['estabelecimento_id'],
            'tipo_documento' => strtoupper($dados['tipo_documento']),
            'prox_numero' => max(1, (int) ($dados['prox_numero'] ?? 1)),
            'fechado_dia' => (bool) ($dados['fechado_dia'] ?? false),
            'hash_ultimo' => $dados['hash_ultimo'] ?? null,
            'certificado_id' => $dados['certificado_id'] ?? null,
        ]);
    }

    public function reservarNumero(Serie $serie): array
    {
        return DB::transaction(function () use ($serie) {
            $row = Serie::query()->whereKey($serie->id)->lockForUpdate()->first();
            if (! $row) {
                throw new RuntimeException('Serie nao encontrada');
            }

            if ($row->fechado_dia) {
                throw new RuntimeException('Serie com dia fechado. Efetue abertura antes de emitir.');
            }

            $numero = $row->prox_numero;
            $row->update(['prox_numero' => $numero + 1]);

            return ['numero' => $numero, 'hash_anterior' => $row->hash_ultimo];
        }, attempts: 3);
    }

    public function atualizarHash(Serie $serie, string $hash): void
    {
        $serie->update(['hash_ultimo' => $hash]);
    }

    public function fecharDia(Serie $serie): void
    {
        $serie->update(['fechado_dia' => true]);
    }

    public function abrirDia(Serie $serie): void
    {
        $serie->update(['fechado_dia' => false]);
    }
}
