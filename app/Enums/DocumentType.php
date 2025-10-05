<?php

declare(strict_types=1);

namespace App\Enums;

enum DocumentType: string
{
    case FACTURA = 'FACTURA';
    case FACTURA_RECIBO = 'FACTURA_RECIBO';
    case PROFORMA = 'PROFORMA';
    case EXTRATO = 'EXTRATO';
    case NOTA_CREDITO = 'NOTA_CREDITO';
    case NOTA_DEBITO = 'NOTA_DEBITO';
    case RECIBO = 'RECIBO';
}