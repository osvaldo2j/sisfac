<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PosOfflineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function __construct(private readonly PosOfflineService $pos)
    {
    }

    public function enqueue(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'client_tx_id' => ['required', 'string', 'max:120'],
            'payload' => ['required', 'array'],
            'assinatura' => ['required', 'string'],
            'hash_local' => ['nullable', 'string'],
        ]);

        $evento = $this->pos->enfileirar($dados);

        return response()->json($evento, 201);
    }

    public function pending(): JsonResponse
    {
        return response()->json($this->pos->listarPendentes());
    }
}
