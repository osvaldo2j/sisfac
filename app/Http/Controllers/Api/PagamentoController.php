<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Services\PagamentoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PagamentoController extends Controller
{
    public function __construct(private readonly PagamentoService $pagamentos)
    {
    }

    public function store(Request $request, Documento $documento): JsonResponse
    {
        $dados = $request->validate([
            'meio' => ['required', 'string'],
            'valor' => ['required', 'numeric', 'min:0.01'],
            'referencia' => ['nullable', 'string', 'max:120'],
        ]);

        $pagamento = $this->pagamentos->registrar(
            $documento,
            PaymentMethod::from(strtoupper($dados['meio'])),
            $dados['valor'],
            $dados['referencia'] ?? null
        );

        return response()->json($pagamento, 201);
    }
}
