<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentState;
use App\Enums\DocumentType;
use App\Enums\PaymentMethod;
use App\Models\Documento;
use App\Models\Pagamento;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PagamentoService
{
    public function registrar(Documento $documento, PaymentMethod $metodo, float $valor, ?string $referencia = null): Pagamento
    {
        if ($valor <= 0) {
            throw new RuntimeException('Pagamento com valor invalido');
        }

        if ($documento->extrato) {
            throw new RuntimeException('Extratos nao aceitam pagamentos');
        }

        return DB::transaction(function () use ($documento, $metodo, $valor, $referencia) {
            $pagamento = $documento->pagamentos()->create([
                'meio' => $metodo,
                'valor' => round($valor, 2),
                'referencia' => $referencia,
                'data_registo' => now(),
            ]);

            if ($documento->tipo === DocumentType::FACTURA_RECIBO) {
                $totalPagamentos = (float) $documento->pagamentos()->sum('valor');
                $totalDocumento = (float) $documento->total;

                if ($documento->estado === DocumentState::EMITIDO) {
                    if (abs($totalPagamentos - $totalDocumento) > 0.01) {
                        throw new RuntimeException('Factura-Recibo exige pagamento total igual ao documento');
                    }
                } elseif ($totalPagamentos - $totalDocumento > 0.01) {
                    throw new RuntimeException('Total de pagamentos nao pode exceder total do documento');
                }
            }

            return $pagamento;
        });
    }
}
