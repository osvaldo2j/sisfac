<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SerieStoreRequest;
use App\Models\Serie;
use App\Services\SerieService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SerieController extends Controller
{
    public function __construct(private readonly SerieService $series)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->series->listarTodas(), Response::HTTP_OK);
    }

    public function store(SerieStoreRequest $request): JsonResponse
    {
        $serie = $this->series->criar($request->validated());

        return response()->json($serie->load('estabelecimento'), Response::HTTP_CREATED);
    }

    public function fecharDia(Serie $serie): JsonResponse
    {
        $this->series->fecharDia($serie);

        return response()->json(['message' => 'Fecho diario concluido'], Response::HTTP_OK);
    }

    public function abrirDia(Serie $serie): JsonResponse
    {
        $this->series->abrirDia($serie);

        return response()->json(['message' => 'Dia reaberto'], Response::HTTP_OK);
    }
}
