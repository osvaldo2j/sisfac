<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'gtin',
        'descricao',
        'tipo',
        'unidade',
        'preco_base',
        'iva_padrao',
        'codigo_isencao',
        'stock_atual',
    ];

    protected $casts = [
        'preco_base' => 'decimal:2',
        'iva_padrao' => 'decimal:2',
        'stock_atual' => 'decimal:3',
    ];

    public function linhas()
    {
        return $this->hasMany(DocumentoLinha::class);
    }
}
