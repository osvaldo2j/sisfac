<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estabelecimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'nif',
        'morada',
        'timezone',
        'estado_operacional',
    ];

    public function series()
    {
        return $this->hasMany(Serie::class);
    }
}
