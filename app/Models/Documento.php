<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DocumentState;
use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'serie_id',
        'numero',
        'tipo',
        'data',
        'moeda',
        'cliente_id',
        'local_prestacao',
        'data_disponibilizacao',
        'total_base',
        'total_imposto',
        'total',
        'hash_atual',
        'hash_anterior',
        'estado',
        'proforma',
        'extrato',
        'periodo_inicio',
        'periodo_fim',
        'recibo_valor',
        'recibo_meio',
        'origem_documento_id',
        'motivo_rjf',
        'metadados',
    ];

    protected $casts = [
        'tipo' => DocumentType::class,
        'estado' => DocumentState::class,
        'data' => 'datetime',
        'data_disponibilizacao' => 'datetime',
        'periodo_inicio' => 'datetime',
        'periodo_fim' => 'datetime',
        'total_base' => 'decimal:2',
        'total_imposto' => 'decimal:2',
        'total' => 'decimal:2',
        'recibo_valor' => 'decimal:2',
        'proforma' => 'boolean',
        'extrato' => 'boolean',
        'metadados' => 'array',
    ];

    public function serie()
    {
        return $this->belongsTo(Serie::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function linhas()
    {
        return $this->hasMany(DocumentoLinha::class);
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class);
    }

    public function assinaturas()
    {
        return $this->hasMany(Assinatura::class);
    }

    public function origem()
    {
        return $this->belongsTo(self::class, 'origem_documento_id');
    }
}
