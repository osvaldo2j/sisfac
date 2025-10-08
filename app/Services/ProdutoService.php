<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProdutoService
{
    public function listarProdutos(int $perPage = 12): LengthAwarePaginator
    {
        return Produto::query()
            ->orderBy('descricao')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function criar(array $dados): Produto
    {
        return Produto::query()->create([
            'sku' => strtoupper(Str::of($dados['sku'])->trim()),
            'gtin' => $dados['gtin'] ?? null,
            'descricao' => $dados['descricao'],
            'tipo' => $dados['tipo'] ?? 'PRODUTO',
            'unidade' => $dados['unidade'] ?? 'UN',
            'preco_base' => $dados['preco_base'],
            'iva_padrao' => $dados['iva_padrao'] ?? 14.0,
            'codigo_isencao' => $dados['codigo_isencao'] ?? null,
            'stock_atual' => $dados['stock_atual'] ?? null,
        ]);
    }

    public function obter(int $id): Produto
    {
        return Produto::query()->findOrFail($id);
    }
}
