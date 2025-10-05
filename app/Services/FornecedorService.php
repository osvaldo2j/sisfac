<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Fornecedor;

class FornecedorService
{
    public function criar(array $dados): Fornecedor
    {
        return Fornecedor::query()->create([
            'nif' => $dados['nif'],
            'nome' => $dados['nome'],
            'morada' => $dados['morada'],
            'email' => $dados['email'] ?? null,
            'telefone' => $dados['telefone'] ?? null,
            'condicoes_pagamento' => $dados['condicoes_pagamento'] ?? null,
        ]);
    }
}
