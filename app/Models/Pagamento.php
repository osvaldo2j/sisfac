<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento_id',
        'meio',
        'valor',
        'referencia',
        'data_registo',
    ];

    protected $casts = [
        'meio' => PaymentMethod::class,
        'valor' => 'decimal:2',
        'data_registo' => 'datetime',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }
}
