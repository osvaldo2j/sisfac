<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fornecedor;
use App\Services\FornecedorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function __construct(private readonly FornecedorService $fornecedores)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Fornecedor::all());
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nif' => ['required', 'string', 'max:32'],
            'nome' => ['required', 'string', 'max:150'],
            'morada' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'telefone' => ['nullable', 'string', 'max:50'],
            'condicoes_pagamento' => ['nullable', 'string', 'max:150'],
        ]);

        $fornecedor = $this->fornecedores->criar($dados);

        return response()->json($fornecedor, 201);
    }
}
