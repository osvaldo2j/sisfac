<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoLinha extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento_id',
        'produto_id',
        'descricao',
        'quantidade',
        'preco_unitario',
        'desconto_percentual',
        'taxa_percentual',
        'imposto_valor',
        'total_linha',
        'motivo_isencao',
    ];

    protected $casts = [
        'quantidade' => 'decimal:4',
        'preco_unitario' => 'decimal:4',
        'desconto_percentual' => 'decimal:2',
        'taxa_percentual' => 'decimal:2',
        'imposto_valor' => 'decimal:2',
        'total_linha' => 'decimal:2',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
