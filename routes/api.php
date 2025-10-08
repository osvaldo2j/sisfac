<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\DocumentoController;
use App\Http\Controllers\Api\FornecedorController;
use App\Http\Controllers\Api\PagamentoController;
use App\Http\Controllers\Api\PosController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\SaftController;
use App\Http\Controllers\Api\SerieController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/series', [SerieController::class, 'index']);
    Route::post('/series', [SerieController::class, 'store']);
    Route::post('/series/{serie}/fechar-dia', [SerieController::class, 'fecharDia']);
    Route::post('/series/{serie}/abrir-dia', [SerieController::class, 'abrirDia']);

    Route::get('/clientes', [ClienteController::class, 'index']);
    Route::post('/clientes', [ClienteController::class, 'store']);
    Route::get('/clientes/{cliente}', [ClienteController::class, 'show']);

    Route::get('/fornecedores', [FornecedorController::class, 'index']);
    Route::post('/fornecedores', [FornecedorController::class, 'store']);

    Route::get('/produtos', [ProdutoController::class, 'index']);
    Route::post('/produtos', [ProdutoController::class, 'store']);
    Route::get('/produtos/{produto}', [ProdutoController::class, 'show']);

    Route::get('/documentos', [DocumentoController::class, 'index']);
    Route::post('/documentos', [DocumentoController::class, 'store']);
    Route::post('/documentos/{documento}/emitir', [DocumentoController::class, 'emitir']);
    Route::post('/documentos/{documento}/converter', [DocumentoController::class, 'converter']);
    Route::post('/documentos/{documento}/anular', [DocumentoController::class, 'anular']);
    Route::post('/documentos/{documento}/retificar', [DocumentoController::class, 'retificar']);
    Route::get('/documentos/extrato', [DocumentoController::class, 'extrato']);
    Route::get('/documentos/{documento}/pdf', [DocumentoController::class, 'pdf']);
    Route::get('/documentos/{documento}', [DocumentoController::class, 'show']);

    Route::post('/documentos/{documento}/pagamentos', [PagamentoController::class, 'store']);

    Route::post('/pos/eventos', [PosController::class, 'enqueue']);
    Route::get('/pos/eventos', [PosController::class, 'pending']);

    Route::get('/saft/export', [SaftController::class, 'export']);
    Route::post('/saft/enviar', [SaftController::class, 'enviar']);
});

