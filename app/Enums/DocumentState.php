<?php

declare(strict_types=1);

namespace App\Enums;

enum DocumentState: string
{
    case RASCUNHO = 'RASCUNHO';
    case EMITIDO = 'EMITIDO';
    case ANULADO = 'ANULADO';
    case RETIFICADO = 'RETIFICADO';
}