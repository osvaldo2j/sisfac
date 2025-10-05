<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Services\DocumentoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function __construct(private readonly DocumentoService $documentos)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = Documento::query()->with(['cliente', 'serie']);

        if ($request->filled('tipo')) {
            $query->where('tipo', strtoupper($request->string('tipo')));
        }

        return response()->json($query->latest('data')->paginate(25));
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $this->validateDocumento($request);
        $documento = $this->documentos->criarRascunho($dados, $request->user()?->id);

        return response()->json($documento->load(['linhas']), 201);
    }

    public function emitir(Request $request, Documento $documento): JsonResponse
    {
        $dados = $request->validate([
            'pagamentos' => ['nullable', 'array'],
            'pagamentos.*.meio' => ['required_with:pagamentos', 'string'],
            'pagamentos.*.valor' => ['required_with:pagamentos', 'numeric', 'min:0.01'],
            'pagamentos.*.referencia' => ['nullable', 'string', 'max:120'],
        ]);

        $emitido = $this->documentos->emitir($documento, $dados, $request->user()?->id);

        return response()->json($emitido);
    }

    public function converter(Request $request, Documento $documento): JsonResponse
    {
        $dados = $this->validateDocumento($request, true);
        $convertido = $this->documentos->converterProforma($documento, $dados, $request->user()?->id);

        return response()->json($convertido);
    }

    public function anular(Request $request, Documento $documento): JsonResponse
    {
        $dados = $request->validate([
            'motivo' => ['required', 'string', 'max:255'],
        ]);

        $anulado = $this->documentos->anular($documento, $dados['motivo'], $request->user()?->id);

        return response()->json($anulado);
    }

    public function retificar(Request $request, Documento $documento): JsonResponse
    {
        $dados = $this->validateDocumento($request);
        $retificado = $this->documentos->retificar($documento, $dados, $request->user()?->id);

        return response()->json($retificado);
    }

    public function extrato(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'inicio' => ['nullable', 'date'],
            'fim' => ['nullable', 'date'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
        ]);

        return response()->json($this->documentos->gerarExtrato($dados));
    }

    private function validateDocumento(Request $request, bool $converter = false): array
    {
        $rules = [
            'serie_id' => ['required', 'integer', 'exists:series,id'],
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'tipo' => ['required', 'string'],
            'data' => ['nullable', 'date'],
            'moeda' => ['nullable', 'string', 'size:3'],
            'local_prestacao' => ['nullable', 'string', 'max:255'],
            'linhas' => ['nullable', 'array'],
            'linhas.*.produto_id' => ['nullable', 'integer', 'exists:produtos,id'],
            'linhas.*.descricao' => ['nullable', 'string', 'max:255'],
            'linhas.*.quantidade' => ['required_with:linhas', 'numeric', 'min:0.0001'],
            'linhas.*.preco_unitario' => ['required_with:linhas', 'numeric', 'min:0'],
            'linhas.*.desconto_percentual' => ['nullable', 'numeric', 'min:0'],
            'linhas.*.taxa_percentual' => ['nullable', 'numeric', 'min:0'],
            'linhas.*.motivo_isencao' => ['nullable', 'string', 'max:255'],
            'periodo_inicio' => ['nullable', 'date'],
            'periodo_fim' => ['nullable', 'date'],
            'motivo_rjf' => ['nullable', 'string', 'max:255'],
        ];

        if ($converter) {
            $rules['tipo'] = ['nullable', 'string'];
            $rules['serie_id'] = ['required', 'integer', 'exists:series,id'];
        }

        return $request->validate($rules);
    }
}
