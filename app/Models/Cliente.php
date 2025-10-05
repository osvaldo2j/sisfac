<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nif',
        'nome',
        'morada',
        'email',
        'telefone',
        'regime',
        'plafond',
        'estado',
    ];

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }
}