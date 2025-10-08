<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\PagamentoStoreRequest;
use App\Models\Documento;
use App\Services\PagamentoService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PagamentoController extends Controller
{
    public function __construct(private readonly PagamentoService $pagamentos)
    {
    }

    public function store(PagamentoStoreRequest $request, Documento $documento): JsonResponse
    {
        $dados = $request->validated();

        $pagamento = $this->pagamentos->registrar(
            $documento,
            PaymentMethod::from(strtoupper($dados['meio'])),
            (float) $dados['valor'],
            $dados['referencia'] ?? null
        );

        return response()->json($pagamento, Response::HTTP_CREATED);
    }
}
