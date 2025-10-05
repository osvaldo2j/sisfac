<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assinatura extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento_id',
        'algoritmo',
        'certificado_id',
        'assinatura_base64',
        'timestamp',
        'plataforma',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }
}
