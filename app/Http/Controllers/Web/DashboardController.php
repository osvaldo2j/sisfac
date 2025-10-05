<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DocumentoService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DocumentoService $documentos)
    {
    }

    public function index(): View
    {
        $metrics = $this->documentos->resumoDashboard();
        $timeline = $this->documentos->linhaDoTempo();

        $agora = Carbon::now();
        $resumoPorTipo = $this->documentos->resumoPorTipo($agora->copy()->subDay(), $agora);

        $timelineColors = [
            'verde' => 'bg-emerald-400',
            'azul' => 'bg-indigo-400',
            'amarelo' => 'bg-amber-400',
            'cinza' => 'bg-slate-400',
        ];

        return view('dashboard', [
            'metrics' => $metrics,
            'timeline' => $timeline,
            'timelineColors' => $timelineColors,
            'resumoPorTipo' => $resumoPorTipo,
        ]);
    }
}