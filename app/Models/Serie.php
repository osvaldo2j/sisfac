<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'ano',
        'estabelecimento_id',
        'tipo_documento',
        'prox_numero',
        'fechado_dia',
        'hash_ultimo',
        'certificado_id',
    ];

    protected $casts = [
        'fechado_dia' => 'boolean',
    ];

    public function estabelecimento()
    {
        return $this->belongsTo(Estabelecimento::class);
    }

    public function certificado()
    {
        return $this->belongsTo(Certificado::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }
}
