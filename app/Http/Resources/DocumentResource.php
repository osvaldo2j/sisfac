<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\DocumentState;
use App\Enums\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tipo = $this->tipo instanceof DocumentType ? $this->tipo->value : (string) $this->tipo;
        $estado = $this->estado instanceof DocumentState ? $this->estado->value : (string) $this->estado;
        $numeroFormatado = $this->numero && $this->numero > 0
            ? sprintf('%s-%04d', $this->serie?->codigo ?? 'DOC', $this->numero)
            : 'RASCUNHO';

        return [
            'id' => $this->id,
            'serie_id' => $this->serie_id,
            'numero' => $this->numero,
            'numero_formatado' => $numeroFormatado,
            'tipo' => $tipo,
            'estado' => $estado,
            'moeda' => $this->moeda,
            'total' => (float) $this->total,
            'total_base' => (float) $this->total_base,
            'total_imposto' => (float) $this->total_imposto,
            'proforma' => (bool) $this->proforma,
            'extrato' => (bool) $this->extrato,
            'hash_atual' => $this->hash_atual,
            'hash_anterior' => $this->hash_anterior,
            'data' => optional($this->data)->toIso8601String(),
            'data_formatada' => optional($this->data)->format('Y-m-d'),
            'data_disponibilizacao' => optional($this->data_disponibilizacao)->toIso8601String(),
            'cliente' => $this->when($this->relationLoaded('cliente') || $this->cliente, function (): array {
                return [
                    'id' => $this->cliente?->id,
                    'nome' => $this->cliente?->nome,
                    'nif' => $this->cliente?->nif,
                    'email' => $this->cliente?->email,
                ];
            }),
            'serie' => $this->when($this->relationLoaded('serie') || $this->serie, function (): array {
                return [
                    'id' => $this->serie?->id,
                    'codigo' => $this->serie?->codigo,
                    'tipo_documento' => $this->serie?->tipo_documento,
                    'prox_numero' => $this->serie?->prox_numero,
                ];
            }),
            'linhas' => $this->whenLoaded('linhas', function () {
                return $this->linhas->map(function ($linha) {
                    return [
                        'id' => $linha->id,
                        'descricao' => $linha->descricao,
                        'quantidade' => (float) $linha->quantidade,
                        'preco_unitario' => (float) $linha->preco_unitario,
                        'taxa_percentual' => (float) $linha->taxa_percentual,
                        'desconto_percentual' => (float) $linha->desconto_percentual,
                        'motivo_isencao' => $linha->motivo_isencao,
                        'total_linha' => (float) $linha->total_linha,
                        'imposto_valor' => (float) $linha->imposto_valor,
                    ];
                });
            }),
            'pagamentos' => $this->whenLoaded('pagamentos', function () {
                return $this->pagamentos->map(function ($pagamento) {
                    return [
                        'id' => $pagamento->id,
                        'meio' => $pagamento->meio?->value ?? (string) $pagamento->meio,
                        'valor' => (float) $pagamento->valor,
                        'referencia' => $pagamento->referencia,
                        'data_registo' => optional($pagamento->data_registo)->toIso8601String(),
                    ];
                });
            }),
        ];
    }
}
