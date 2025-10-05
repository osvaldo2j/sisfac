<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosEvento extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_tx_id',
        'payload',
        'assinatura',
        'hash_local',
        'estado',
        'processado_em',
        'documento_id',
    ];

    protected $casts = [
        'payload' => 'array',
        'processado_em' => 'datetime',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }
}
