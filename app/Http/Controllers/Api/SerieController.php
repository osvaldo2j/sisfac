<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Serie;
use App\Services\SerieService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SerieController extends Controller
{
    public function __construct(private readonly SerieService )
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Serie::query()->with('estabelecimento')->get());
    }

    public function store(Request ): JsonResponse
    {
         = ->validate([
            'codigo' => ['required', 'string', 'max:20'],
            'ano' => ['nullable', 'integer'],
            'estabelecimento_id' => ['required', 'integer', 'exists:estabelecimentos,id'],
            'tipo_documento' => ['required', 'string', 'max:40'],
            'prox_numero' => ['nullable', 'integer', 'min:1'],
            'certificado_id' => ['nullable', 'integer', 'exists:certificados,id'],
        ]);

         = ->series->criar();

        return response()->json(, 201);
    }

    public function fecharDia(Serie ): JsonResponse
    {
        ->series->fecharDia();

        return response()->json(['message' => 'Fecho diario concluido']);
    }
}