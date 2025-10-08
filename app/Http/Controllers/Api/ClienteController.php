<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteStoreRequest;
use App\Models\Cliente;
use App\Services\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClienteController extends Controller
{
    public function __construct(private readonly ClienteService $clientes)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min(100, (int) $request->input('per_page', 15)));

        return response()->json($this->clientes->listarClientes($perPage), Response::HTTP_OK);
    }

    public function store(ClienteStoreRequest $request): JsonResponse
    {
        $cliente = $this->clientes->criar($request->validated());

        return response()->json($cliente, Response::HTTP_CREATED);
    }

    public function show(Cliente $cliente): JsonResponse
    {
        return response()->json($cliente, Response::HTTP_OK);
    }
}
