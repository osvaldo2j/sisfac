<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentoAnularRequest;
use App\Http\Requests\DocumentoConverterRequest;
use App\Http\Requests\DocumentoEmitRequest;
use App\Http\Requests\DocumentoExtratoRequest;
use App\Http\Requests\DocumentoRetificarRequest;
use App\Http\Requests\DocumentoStoreRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Documento;
use App\Services\DocumentoService;
use App\Services\PdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentoController extends Controller
{
    public function __construct(
        private readonly DocumentoService $documentos,
        private readonly PdfService $pdfs
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['tipo', 'estado', 'periodo', 'search']);
        $perPage = max(1, min(100, (int) $request->input('per_page', 25)));

        $documentos = $this->documentos->listarDocumentos($filters, $perPage);

        return DocumentResource::collection($documentos)->response();
    }

    public function store(DocumentoStoreRequest $request): JsonResponse
    {
        $documento = $this->documentos->criarRascunho($request->validated(), $request->user()?->id);

        return (new DocumentResource($documento))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Documento $documento): DocumentResource
    {
        $documento->load(['serie.estabelecimento', 'cliente', 'linhas', 'pagamentos']);

        return new DocumentResource($documento);
    }

    public function emitir(DocumentoEmitRequest $request, Documento $documento): JsonResponse
    {
        $emitido = $this->documentos->emitir($documento, $request->validated(), $request->user()?->id);

        return (new DocumentResource($emitido))->response();
    }

    public function converter(DocumentoConverterRequest $request, Documento $documento): JsonResponse
    {
        $convertido = $this->documentos->converterProforma($documento, $request->validated(), $request->user()?->id);

        return (new DocumentResource($convertido))->response();
    }

    public function anular(DocumentoAnularRequest $request, Documento $documento): JsonResponse
    {
        $anulado = $this->documentos->anular($documento, $request->validated('motivo'), $request->user()?->id);

        return (new DocumentResource($anulado))->response();
    }

    public function retificar(DocumentoRetificarRequest $request, Documento $documento): JsonResponse
    {
        $retificado = $this->documentos->retificar($documento, $request->validated(), $request->user()?->id);

        return (new DocumentResource($retificado))->response();
    }

    public function extrato(DocumentoExtratoRequest $request)
    {
        $dados = $request->validated();
        $extrato = $this->documentos->gerarExtrato($dados);
        $formato = $dados['formato'] ?? 'json';

        if ($formato === 'pdf') {
            $layout = $dados['layout'] ?? 'A4';
            $binary = $this->pdfs->extrato($extrato, $layout);
            $filename = $this->pdfs->extratoFilename($extrato);

            return response($binary, Response::HTTP_OK, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        if ($formato === 'csv') {
            $csv = $this->pdfs->extratoCsv($extrato);
            $filename = $this->pdfs->extratoFilename($extrato, 'csv');

            return response($csv, Response::HTTP_OK, [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return response()->json($extrato, Response::HTTP_OK);
    }

    public function pdf(Documento $documento, Request $request): Response
    {
        $layout = strtoupper((string) $request->query('layout', 'A4'));
        $binary = $this->pdfs->documento($documento, $layout);
        $filename = $this->pdfs->filename($documento, $layout);

        return response($binary, Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
