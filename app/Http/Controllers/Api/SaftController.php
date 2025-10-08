<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SaftService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SaftController extends Controller
{
    public function __construct(private readonly SaftService $saft)
    {
    }

    public function export(Request $request): Response
    {
        $periodo = Carbon::parse(($request->string('periodo')->toString() ?: now()->format('Y-m')) . '-01');
        $xml = $this->saft->gerar($periodo);
        $valid = $this->saft->validar($xml);

        return response($xml, Response::HTTP_OK, [
            'Content-Type' => 'application/xml',
            'X-Saft-Valid' => $valid ? '1' : '0',
        ]);
    }

    public function enviar(Request $request): JsonResponse
    {
        $periodo = Carbon::parse(($request->string('periodo')->toString() ?: now()->format('Y-m')) . '-01');
        $arquivo = $this->saft->exportarZip($periodo);

        return response()->json([
            'message' => 'SAF-T gerado, validado e arquivado com sucesso.',
            'arquivos' => $arquivo,
        ], Response::HTTP_CREATED);
    }
}
