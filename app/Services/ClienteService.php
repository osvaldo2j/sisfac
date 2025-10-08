<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentState;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\Pagamento;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ClienteService
{
    public function listarClientes(int $perPage = 12): LengthAwarePaginator
    {
        $query = Cliente::query()
            ->select('clientes.*')
            ->selectSub(
                Documento::query()
                    ->selectRaw('COALESCE(SUM(total), 0)')
                    ->whereColumn('cliente_id', 'clientes.id')
                    ->where('estado', DocumentState::EMITIDO->value),
                'total_emitido'
            )
            ->selectSub(
                Pagamento::query()
                    ->selectRaw('COALESCE(SUM(valor), 0)')
                    ->whereIn('documento_id', function ($sub) {
                        $sub->select('id')
                            ->from('documentos')
                            ->whereColumn('cliente_id', 'clientes.id')
                            ->where('estado', DocumentState::EMITIDO->value);
                    }),
                'total_pago'
            )
            ->with(['documentos' => function ($query) {
                $query->orderByDesc('data')->limit(1);
            }])
            ->orderBy('nome');

        $clientes = $query->paginate($perPage);

        $clientes->getCollection()->transform(function (Cliente $cliente) {
            $totalEmitido = (float) ($cliente->getAttribute('total_emitido') ?? 0);
            $totalPago = (float) ($cliente->getAttribute('total_pago') ?? 0);
            $saldo = max($totalEmitido - $totalPago, 0);
            $ultimoDocumento = $cliente->documentos->first();

            return [
                'cliente' => $cliente,
                'total_emitido' => $totalEmitido,
                'total_pago' => $totalPago,
                'saldo_em_aberto' => $saldo,
                'ultimo_documento' => $ultimoDocumento,
            ];
        });

        return $clientes;
    }

    public function criar(array $dados): Cliente
    {
        return Cliente::query()->create([
            'nif' => strtoupper(Str::of($dados['nif'])->trim()),
            'nome' => $dados['nome'],
            'morada' => $dados['morada'] ?? '',
            'email' => $dados['email'] ?? null,
            'telefone' => $dados['telefone'] ?? null,
            'regime' => $dados['regime'] ?? null,
            'plafond' => $dados['plafond'] ?? null,
            'estado' => $dados['estado'] ?? 'ATIVO',
        ]);
    }

    public function obter(int $id): Cliente
    {
        return Cliente::query()->findOrFail($id);
    }
}

