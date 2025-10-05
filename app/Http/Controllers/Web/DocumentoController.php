<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DocumentoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentoController extends Controller
{
    public function __construct(private readonly DocumentoService $documentos)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['tipo', 'estado', 'periodo', 'search']);
        $perPage = (int) $request->input('per_page', 15);
        if ($perPage <= 0) {
            $perPage = 15;
        }
        $perPage = min($perPage, 100);

        $lista = $this->documentos->listarDocumentos($filters, $perPage);

        $periodoFiltro = $filters['periodo'] ?? Carbon::now()->format('Y-m');
        try {
            $inicio = Carbon::createFromFormat('Y-m', $periodoFiltro)->startOfMonth();
        } catch (\Throwable $exception) {
            $inicio = Carbon::now()->startOfMonth();
        }
        $fim = $inicio->copy()->endOfMonth();

        $resumoPorTipo = $this->documentos->resumoPorTipo($inicio, $fim);

        return view('documentos', [
            'documentos' => $lista,
            'filters' => $filters,
            'resumoPorTipo' => $resumoPorTipo,
        ]);
    }
}