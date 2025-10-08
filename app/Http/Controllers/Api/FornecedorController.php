<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FornecedorStoreRequest;
use App\Models\Fornecedor;
use App\Services\FornecedorService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class FornecedorController extends Controller
{
    public function __construct(private readonly FornecedorService $fornecedores)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Fornecedor::all(), Response::HTTP_OK);
    }

    public function store(FornecedorStoreRequest $request): JsonResponse
    {
        $fornecedor = $this->fornecedores->criar($request->validated());

        return response()->json($fornecedor, Response::HTTP_CREATED);
    }
}
