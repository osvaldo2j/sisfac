<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Services\ClienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct(private readonly ClienteService $clientes)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Cliente::all());
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nif' => ['required', 'string', 'max:32'],
            'nome' => ['required', 'string', 'max:150'],
            'morada' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'telefone' => ['nullable', 'string', 'max:50'],
            'regime' => ['nullable', 'string', 'max:50'],
            'plafond' => ['nullable', 'numeric'],
            'estado' => ['nullable', 'in:ATIVO,INATIVO'],
        ]);

        $cliente = $this->clientes->criar($dados);

        return response()->json($cliente, 201);
    }

    public function show(Cliente $cliente): JsonResponse
    {
        return response()->json($cliente);
    }
}
