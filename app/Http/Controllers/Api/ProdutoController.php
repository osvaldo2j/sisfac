<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoStoreRequest;
use App\Models\Produto;
use App\Services\ProdutoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProdutoController extends Controller
{
    public function __construct(private readonly ProdutoService $produtos)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min(100, (int) $request->input('per_page', 15)));

        return response()->json($this->produtos->listarProdutos($perPage), Response::HTTP_OK);
    }

    public function store(ProdutoStoreRequest $request): JsonResponse
    {
        $produto = $this->produtos->criar($request->validated());

        return response()->json($produto, Response::HTTP_CREATED);
    }

    public function show(Produto $produto): JsonResponse
    {
        return response()->json($produto, Response::HTTP_OK);
    }
}
