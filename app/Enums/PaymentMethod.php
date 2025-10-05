<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case DINHEIRO = 'DINHEIRO';
    case TPA = 'TPA';
    case TRANSFERENCIA = 'TRANSFERENCIA';
    case MULTICAIXA_EXPRESS = 'MULTICAIXA_EXPRESS';
    case CHEQUE = 'CHEQUE';
    case OUTRO = 'OUTRO';
}