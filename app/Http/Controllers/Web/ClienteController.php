<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ClienteService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function __construct(private readonly ClienteService $clientes)
    {
    }

    public function index(Request $request): View
    {
        $perPage = (int) $request->input('per_page', 12);
        if ($perPage <= 0) {
            $perPage = 12;
        }
        $perPage = min($perPage, 100);

        $clientes = $this->clientes->listarClientes($perPage);

        return view('clientes', [
            'clientes' => $clientes,
        ]);
    }
}