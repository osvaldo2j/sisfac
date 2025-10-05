<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Services\ProdutoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function __construct(private readonly ProdutoService $produtos)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Produto::all());
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'sku' => ['required', 'string', 'max:60'],
            'descricao' => ['required', 'string', 'max:255'],
            'preco_base' => ['required', 'numeric', 'min:0'],
            'iva_padrao' => ['nullable', 'numeric', 'min:0'],
            'gtin' => ['nullable', 'string', 'max:60'],
            'tipo' => ['nullable', 'string', 'max:50'],
            'unidade' => ['nullable', 'string', 'max:10'],
            'codigo_isencao' => ['nullable', 'string', 'max:20'],
            'stock_atual' => ['nullable', 'numeric'],
        ]);

        $produto = $this->produtos->criar($dados);

        return response()->json($produto, 201);
    }

    public function show(Produto $produto): JsonResponse
    {
        return response()->json($produto);
    }
}
