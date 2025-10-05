<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentType;
use App\Enums\PaymentMethod;
use App\Models\Documento;
use App\Models\Pagamento;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PagamentoService
{
    public function registrar(Documento , PaymentMethod , float , ?string  = null): Pagamento
    {
        if (->tipo === DocumentType::EXTRATO) {
            throw new RuntimeException('Extratos nao aceitam pagamentos');
        }

        if (->tipo === DocumentType::FACTURA_RECIBO) {
             = ->pagamentos()->sum('valor');
            if (abs(( + ) - ->total) > 0.01) {
                throw new RuntimeException('Factura-Recibo exige pagamento total igual ao documento');
            }
        }

        return DB::transaction(function () use (, , , ) {
            return ->pagamentos()->create([
                'meio' => ,
                'valor' => ,
                'referencia' => ,
                'data_registo' => now(),
            ]);
        });
    }
}