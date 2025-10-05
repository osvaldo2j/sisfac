<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificado extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'numero_serie',
        'emissor',
        'valido_de',
        'valido_ate',
        'algoritmo',
        'armazenamento',
        'metadados',
    ];

    protected $casts = [
        'valido_de' => 'date',
        'valido_ate' => 'date',
        'metadados' => 'array',
    ];

    public function series()
    {
        return $this->hasMany(Serie::class);
    }
}
