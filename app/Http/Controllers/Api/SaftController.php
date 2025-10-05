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

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
