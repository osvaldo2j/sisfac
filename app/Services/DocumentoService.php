<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentState;
use App\Enums\DocumentType;
use App\Enums\PaymentMethod;
use App\Models\Assinatura;
use App\Models\Documento;
use App\Models\Estabelecimento;
use App\Models\PosEvento;
use App\Models\Serie;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DocumentoService
{
    public function __construct(
        private readonly SerieService $series,
        private readonly ClienteService $clientes,
        private readonly PagamentoService $pagamentos,
        private readonly AuditService $audit,
    ) {
    }

    public function listarDocumentos(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Documento::query()
            ->with(['cliente', 'serie'])
            ->orderByDesc('data');

        if (! empty($filters['tipo'])) {
            $tipoNormalized = strtoupper((string) $filters['tipo']);
            if (DocumentType::tryFrom($tipoNormalized) !== null) {
                $query->where('tipo', $tipoNormalized);
            }
        }

        if (! empty($filters['estado'])) {
            $estadoNormalized = strtoupper((string) $filters['estado']);
            if (DocumentState::tryFrom($estadoNormalized) !== null) {
                $query->where('estado', $estadoNormalized);
            }
        }

        if (! empty($filters['periodo'])) {
            try {
                $inicio = Carbon::createFromFormat('Y-m', (string) $filters['periodo'])->startOfMonth();
                $fim = $inicio->copy()->endOfMonth();
                $query->whereBetween('data', [$inicio, $fim]);
            } catch (\Throwable $exception) {
                // ignora periodo invalido
            }
        }

        if (! empty($filters['search'])) {
            $search = (string) $filters['search'];
            $query->where(function ($innerQuery) use ($search) {
                $innerQuery
                    ->where('numero', 'like', "%{$search}%")
                    ->orWhereHas('cliente', function ($clienteQuery) use ($search) {
                        $clienteQuery
                            ->where('nome', 'like', "%{$search}%")
                            ->orWhere('nif', 'like', "%{$search}%");
                    });
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function resumoDashboard(): array
    {
        $hoje = Carbon::today();
        $ontem = Carbon::yesterday();

        $emitidosHoje = Documento::query()
            ->whereDate('data', $hoje)
            ->where('estado', DocumentState::EMITIDO->value)
            ->count();

        $emitidosOntem = Documento::query()
            ->whereDate('data', $ontem)
            ->where('estado', DocumentState::EMITIDO->value)
            ->count();

        $hashValidos = Documento::query()
            ->where('estado', DocumentState::EMITIDO->value)
            ->whereNotNull('hash_atual')
            ->count();

        $hashTotal = Documento::query()
            ->where('estado', DocumentState::EMITIDO->value)
            ->count();

        $hashPercentual = $hashTotal > 0 ? (int) round(($hashValidos / $hashTotal) * 100) : 0;

        $posPendentes = PosEvento::query()->where('estado', 'PENDENTE')->count();

        $notasPendentes = Documento::query()
            ->whereIn('tipo', [DocumentType::NOTA_CREDITO->value, DocumentType::NOTA_DEBITO->value])
            ->where('estado', DocumentState::RASCUNHO->value)
            ->count();

        return [
            [
                'label' => 'Documentos emitidos',
                'value' => (string) $emitidosHoje,
                'delta' => $this->formatDelta($emitidosHoje, $emitidosOntem),
            ],
            [
                'label' => 'Hash validado',
                'value' => $hashPercentual . '%',
                'delta' => $hashTotal > 0 ? $hashValidos . ' de ' . $hashTotal . ' emitidos' : 'Sem documentos emitidos',
            ],
            [
                'label' => 'POS offline',
                'value' => (string) $posPendentes,
                'delta' => $posPendentes > 0 ? 'Fila pronta para envio' : 'Tudo sincronizado',
            ],
            [
                'label' => 'Notas em aprovacao',
                'value' => (string) $notasPendentes,
                'delta' => $notasPendentes > 0 ? 'Aguardando fiscal' : 'Sem pendencias',
            ],
        ];
    }

    public function linhaDoTempo(int $limit = 6): Collection
    {
        $documentos = Documento::query()
            ->with('cliente')
            ->orderByDesc('updated_at')
            ->limit($limit)
            ->get();

        return $documentos->map(function (Documento $documento) {
            $tipo = $documento->tipo instanceof DocumentType ? $documento->tipo->value : (string) $documento->tipo;
            $estado = $documento->estado instanceof DocumentState ? $documento->estado->value : (string) $documento->estado;

            $status = match ($estado) {
                DocumentState::EMITIDO->value => 'verde',
                DocumentState::RETIFICADO->value => 'azul',
                DocumentState::ANULADO->value => 'cinza',
                default => 'amarelo',
            };

            $descricaoBase = sprintf(
                '%s %s %s',
                ucfirst(strtolower(str_replace('_', ' ', $tipo))),
                $this->formatNumero($documento),
                strtolower($estado)
            );

            $descricao = $documento->cliente
                ? $descricaoBase . ' para ' . $documento->cliente->nome
                : $descricaoBase;

            $hora = optional($documento->updated_at)->format('H:i') ?? $documento->data->format('H:i');

            return [
                'hora' => $hora,
                'descricao' => $descricao,
                'status' => $status,
            ];
        });
    }

    public function resumoPorTipo(Carbon $inicio, Carbon $fim): array
    {
        $rows = Documento::query()
            ->select('tipo', DB::raw('COUNT(*) as emitidos'), DB::raw('SUM(total) as valor_total'))
            ->whereBetween('data', [$inicio->copy()->startOfDay(), $fim->copy()->endOfDay()])
            ->where('extrato', false)
            ->groupBy('tipo')
            ->orderBy('tipo')
            ->get();

        return $rows->map(function ($row) {
            $tipo = $row->tipo instanceof DocumentType ? $row->tipo->value : (string) $row->tipo;

            return [
                'tipo' => ucfirst(strtolower(str_replace('_', ' ', $tipo))),
                'emitidos' => (int) $row->emitidos,
                'valor_total' => (float) $row->valor_total,
            ];
        })->toArray();
    }

    public function criarRascunho(array $dados, ?int $userId = null): Documento
    {
        $tipo = DocumentType::from(strtoupper($dados['tipo']));
        $cliente = $this->clientes->obter($dados['cliente_id']);
        $serie = Serie::query()->findOrFail($dados['serie_id']);

        if ($tipo !== DocumentType::EXTRATO && empty($dados['linhas'])) {
            throw new RuntimeException('Documento deve conter pelo menos uma linha');
        }

        return DB::transaction(function () use ($dados, $tipo, $cliente, $serie, $userId) {
            $linhas = $this->normalizarLinhas($dados['linhas'] ?? []);
            $totais = $this->calcularTotais($linhas);

            if ($tipo !== DocumentType::EXTRATO && $totais['total'] <= 0) {
                throw new RuntimeException('Total do documento deve ser maior que zero');
            }

            $documento = Documento::query()->create([
                'serie_id' => $serie->id,
                'numero' => $dados['numero'] ?? 0,
                'tipo' => $tipo,
                'data' => $dados['data'] ?? now(),
                'moeda' => $dados['moeda'] ?? 'AOA',
                'cliente_id' => $cliente->id,
                'local_prestacao' => $dados['local_prestacao'] ?? $cliente->morada,
                'total_base' => $totais['base'],
                'total_imposto' => $totais['imposto'],
                'total' => $totais['total'],
                'estado' => DocumentState::RASCUNHO,
                'proforma' => $tipo === DocumentType::PROFORMA,
                'extrato' => $tipo === DocumentType::EXTRATO,
                'periodo_inicio' => $dados['periodo_inicio'] ?? null,
                'periodo_fim' => $dados['periodo_fim'] ?? null,
                'origem_documento_id' => $dados['origem_documento_id'] ?? null,
                'motivo_rjf' => $dados['motivo_rjf'] ?? null,
                'metadados' => $dados['metadados'] ?? [],
            ]);

            if (! $documento->extrato) {
                $this->guardarLinhas($documento, $linhas);
            }

            $this->audit->registrar($userId, 'documento_rascunho_criado', (string) $documento->id, [
                'tipo' => $documento->tipo->value,
                'total' => $documento->total,
            ]);

            return $documento->refresh()->load(['linhas', 'serie', 'cliente']);
        });
    }

    public function emitir(Documento $documento, array $dados, ?int $userId = null): Documento
    {
        if ($documento->estado !== DocumentState::RASCUNHO) {
            throw new RuntimeException('Documento nao esta em estado rascunho');
        }

        if ($documento->tipo === DocumentType::PROFORMA) {
            throw new RuntimeException('Use a conversao para emitir uma Proforma');
        }

        $documento->load(['serie.estabelecimento', 'linhas', 'cliente']);
        $pagamentosInput = $dados['pagamentos'] ?? [];

        return DB::transaction(function () use ($documento, $pagamentosInput, $userId) {
            $linhas = $documento->linhas;
            if (! $documento->extrato && $linhas->isEmpty()) {
                throw new RuntimeException('Documento sem linhas');
            }

            $linhasNormalizadas = $linhas->map(fn ($linha) => $linha->toArray());
            $totais = $this->calcularTotais($linhasNormalizadas);
            if (! $documento->extrato && $totais['total'] <= 0) {
                throw new RuntimeException('Total invalido para emissao');
            }

            $serie = $documento->serie;
            $estabelecimento = $serie->estabelecimento ?? Estabelecimento::query()->findOrFail($serie->estabelecimento_id);

            $hashAnterior = $documento->hash_anterior;
            $numero = $documento->numero;

            if (! $documento->extrato) {
                if ($numero <= 0) {
                    $reserva = $this->series->reservarNumero($serie);
                    $numero = $reserva['numero'];
                    $hashAnterior = $reserva['hash_anterior'];
                }

                if ($documento->tipo === DocumentType::FACTURA_RECIBO) {
                    if (empty($pagamentosInput)) {
                        throw new RuntimeException('Factura-Recibo exige pagamento total no ato');
                    }
                    $totalPagamentos = $this->registarPagamentos($documento, $pagamentosInput);
                    if (abs($totalPagamentos - $totais['total']) > 0.01) {
                        throw new RuntimeException('Total de pagamentos deve coincidir com o total do documento');
                    }
                    $documento->recibo_valor = $totais['total'];
                    $documento->recibo_meio = implode(',', array_unique(array_map(fn ($item) => strtoupper((string) $item['meio']), $pagamentosInput)));
                }

                $hashAtual = $this->gerarHashDocumento(
                    $serie->codigo,
                    $numero,
                    $documento->data,
                    $estabelecimento->nif,
                    $totais['total'],
                    $hashAnterior
                );

                $documento->hash_anterior = $hashAnterior;
                $documento->hash_atual = $hashAtual;
                $this->series->atualizarHash($serie, $hashAtual);
                $this->gerarAssinaturaPlaceholder($documento, $hashAtual);
            }

            $documento->fill([
                'numero' => $numero,
                'estado' => DocumentState::EMITIDO,
                'data_disponibilizacao' => now(),
                'total_base' => $totais['base'],
                'total_imposto' => $totais['imposto'],
                'total' => $totais['total'],
            ])->save();

            $this->audit->registrar($userId, 'documento_emitido', (string) $documento->id, [
                'numero' => $documento->numero,
                'tipo' => $documento->tipo->value,
            ]);

            return $documento->refresh()->load(['linhas', 'pagamentos', 'serie', 'cliente', 'assinaturas']);
        });
    }

    public function converterProforma(Documento $proforma, array $dados, ?int $userId = null): Documento
    {
        if ($proforma->tipo !== DocumentType::PROFORMA) {
            throw new RuntimeException('Documento informado nao e Proforma');
        }

        $novoTipo = DocumentType::from(strtoupper($dados['tipo'] ?? DocumentType::FACTURA->value));
        if (! in_array($novoTipo, [DocumentType::FACTURA, DocumentType::FACTURA_RECIBO], true)) {
            throw new RuntimeException('Conversao suportada apenas para Factura ou Factura-Recibo');
        }

        $novaSerie = Serie::query()->findOrFail($dados['serie_id']);
        $linhas = $proforma->linhas()->get();

        $novoDocumento = DB::transaction(function () use ($proforma, $novoTipo, $novaSerie, $linhas, $userId) {
            $documento = Documento::query()->create([
                'serie_id' => $novaSerie->id,
                'numero' => 0,
                'tipo' => $novoTipo,
                'data' => now(),
                'moeda' => $proforma->moeda,
                'cliente_id' => $proforma->cliente_id,
                'local_prestacao' => $proforma->local_prestacao,
                'total_base' => $proforma->total_base,
                'total_imposto' => $proforma->total_imposto,
                'total' => $proforma->total,
                'estado' => DocumentState::RASCUNHO,
                'proforma' => false,
                'extrato' => false,
                'origem_documento_id' => $proforma->id,
            ]);

            $this->guardarLinhas($documento, collect($linhas->map(fn ($linha) => $linha->toArray())));
            $this->audit->registrar($userId, 'proforma_convertida', (string) $proforma->id, ['factura_id' => $documento->id]);

            return $documento;
        });

        $proforma->update(['estado' => DocumentState::EMITIDO]);

        return $this->emitir($novoDocumento, $dados, $userId);
    }

    public function anular(Documento $documento, string $motivo, ?int $userId = null): Documento
    {
        if ($documento->estado !== DocumentState::EMITIDO) {
            throw new RuntimeException('Apenas documentos emitidos podem ser anulados');
        }

        $documento->update([
            'estado' => DocumentState::ANULADO,
            'motivo_rjf' => $motivo,
        ]);

        $this->audit->registrar($userId, 'documento_anulado', (string) $documento->id, ['motivo' => $motivo]);

        return $documento->refresh();
    }

    public function retificar(Documento $documento, array $dados, ?int $userId = null): Documento
    {
        if ($documento->estado !== DocumentState::EMITIDO) {
            throw new RuntimeException('Documento origem deve estar emitido');
        }

        $tipoNota = DocumentType::from(strtoupper($dados['tipo'] ?? DocumentType::NOTA_CREDITO->value));
        if (! in_array($tipoNota, [DocumentType::NOTA_CREDITO, DocumentType::NOTA_DEBITO], true)) {
            throw new RuntimeException('Tipo de retificacao invalido');
        }

        if (empty($dados['motivo_rjf'])) {
            throw new RuntimeException('Motivo RJF obrigatorio para retificacao');
        }

        $novaSerie = Serie::query()->findOrFail($dados['serie_id']);
        $linhas = $this->normalizarLinhas($dados['linhas'] ?? []);
        if ($linhas->isEmpty()) {
            throw new RuntimeException('Nota deve conter linhas');
        }

        $nota = DB::transaction(function () use ($documento, $tipoNota, $novaSerie, $linhas, $dados, $userId) {
            $totais = $this->calcularTotais($linhas);

            $nota = Documento::query()->create([
                'serie_id' => $novaSerie->id,
                'numero' => 0,
                'tipo' => $tipoNota,
                'data' => now(),
                'moeda' => $documento->moeda,
                'cliente_id' => $documento->cliente_id,
                'local_prestacao' => $documento->local_prestacao,
                'total_base' => $totais['base'],
                'total_imposto' => $totais['imposto'],
                'total' => $totais['total'],
                'estado' => DocumentState::RASCUNHO,
                'origem_documento_id' => $documento->id,
                'motivo_rjf' => $dados['motivo_rjf'],
            ]);

            $this->guardarLinhas($nota, $linhas);
            $this->audit->registrar($userId, 'nota_emitida', (string) $nota->id, [
                'origem' => $documento->id,
                'tipo' => $tipoNota->value,
            ]);

            return $nota;
        });

        $documento->update(['estado' => DocumentState::RETIFICADO]);

        return $this->emitir($nota, $dados, $userId);
    }

    public function gerarExtrato(array $filtros): array
    {
        $inicio = isset($filtros['inicio']) ? Carbon::parse($filtros['inicio']) : Carbon::now()->startOfMonth();
        $fim = isset($filtros['fim']) ? Carbon::parse($filtros['fim']) : Carbon::now()->endOfMonth();

        $query = Documento::query()
            ->whereBetween('data', [$inicio->copy()->startOfDay(), $fim->copy()->endOfDay()])
            ->where('extrato', false)
            ->whereIn('estado', [DocumentState::EMITIDO->value, DocumentState::RETIFICADO->value]);

        if (! empty($filtros['cliente_id'])) {
            $query->where('cliente_id', $filtros['cliente_id']);
        }

        $documentos = $query->with(['cliente', 'serie'])->orderBy('data')->get();

        $totaisPorTipo = $documentos
            ->groupBy(fn (Documento $doc) => $doc->tipo instanceof DocumentType ? $doc->tipo->value : (string) $doc->tipo)
            ->map(fn ($itens, $tipo) => [
                'tipo' => $tipo,
                'quantidade' => $itens->count(),
                'total' => round((float) $itens->sum('total'), 2),
            ])->values();

        return [
            'periodo_inicio' => $inicio->toDateString(),
            'periodo_fim' => $fim->toDateString(),
            'total_base' => round((float) $documentos->sum('total_base'), 2),
            'total_imposto' => round((float) $documentos->sum('total_imposto'), 2),
            'total' => round((float) $documentos->sum('total'), 2),
            'totais_por_tipo' => $totaisPorTipo,
            'documentos' => $documentos,
        ];
    }
    private function normalizarLinhas(array $linhas): Collection
    {
        return collect($linhas)->map(function (array $linha) {
            $quantidade = (float) ($linha['quantidade'] ?? 0);
            $preco = (float) ($linha['preco_unitario'] ?? 0);
            $desconto = (float) ($linha['desconto_percentual'] ?? 0);
            $taxa = (float) ($linha['taxa_percentual'] ?? 0);

            if ($quantidade <= 0 || $preco < 0) {
                throw new RuntimeException('Linha com quantidade ou preco invalido');
            }

            if ($taxa <= 0 && empty($linha['motivo_isencao'])) {
                throw new RuntimeException('Motivo de isencao obrigatorio quando taxa igual a zero');
            }

            $base = $quantidade * $preco;
            if ($desconto > 0) {
                $base *= 1 - ($desconto / 100);
            }
            $base = round($base, 2);
            $imposto = round($base * ($taxa / 100), 2);
            $totalLinha = round($base + $imposto, 2);

            return [
                'produto_id' => $linha['produto_id'] ?? null,
                'descricao' => $linha['descricao'] ?? Str::of($linha['produto_nome'] ?? 'Item')->limit(255),
                'quantidade' => $quantidade,
                'preco_unitario' => $preco,
                'desconto_percentual' => $desconto,
                'taxa_percentual' => $taxa,
                'imposto_valor' => $imposto,
                'total_linha' => $totalLinha,
                'motivo_isencao' => $linha['motivo_isencao'] ?? null,
            ];
        });
    }

    private function calcularTotais(Collection $linhas): array
    {
        $base = $linhas->sum(fn ($linha) => $linha['total_linha'] - $linha['imposto_valor']);
        $imposto = $linhas->sum('imposto_valor');
        $total = $linhas->sum('total_linha');

        return [
            'base' => round($base, 2),
            'imposto' => round($imposto, 2),
            'total' => round($total, 2),
        ];
    }

    private function guardarLinhas(Documento $documento, Collection $linhas): void
    {
        $documento->linhas()->delete();
        $documento->linhas()->createMany($linhas->all());
    }

    private function registarPagamentos(Documento $documento, array $pagamentos): float
    {
        $total = 0.0;

        foreach ($pagamentos as $pagamento) {
            $valor = (float) ($pagamento['valor'] ?? 0);
            if ($valor <= 0) {
                throw new RuntimeException('Pagamento com valor invalido');
            }

            $metodo = PaymentMethod::tryFrom(strtoupper((string) ($pagamento['meio'] ?? '')));
            if ($metodo === null) {
                throw new RuntimeException('Meio de pagamento invalido');
            }

            $this->pagamentos->registrar($documento, $metodo, $valor, $pagamento['referencia'] ?? null);
            $total += $valor;
        }

        return round($total, 2);
    }

    private function gerarHashDocumento(string $serieCodigo, int $numero, $data, string $nifEmissor, float $total, ?string $hashAnterior): string
    {
        $dataFormatada = Carbon::parse($data)->format('Y-m-d');
        $payload = implode('|', [
            $serieCodigo,
            $numero,
            $dataFormatada,
            $nifEmissor,
            number_format($total, 2, '.', ''),
            $hashAnterior ?? '',
        ]);

        return hash('sha256', $payload);
    }

    private function gerarAssinaturaPlaceholder(Documento $documento, string $hash): void
    {
        $secret = Config::get('app.key', 'secret');
        $assinatura = base64_encode(hash_hmac('sha256', $hash, $secret, true));

        Assinatura::query()->create([
            'documento_id' => $documento->id,
            'algoritmo' => 'HMAC-SHA256',
            'certificado_id' => $documento->serie->certificado_id ?? 1,
            'assinatura_base64' => $assinatura,
            'timestamp' => now(),
            'plataforma' => 'placeholder',
        ]);
    }

    private function formatNumero(Documento $documento): string
    {
        $codigo = $documento->serie?->codigo ?? 'DOC';
        $numero = str_pad((string) $documento->numero, 4, '0', STR_PAD_LEFT);

        return $codigo . '-' . $numero;
    }

    private function formatDelta(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? '+100% (novo)' : 'Sem historico';
        }

        $delta = (($current - $previous) / $previous) * 100;
        $prefix = $delta >= 0 ? '+' : '';

        return $prefix . number_format($delta, 1, '.', '') . '% vs periodo anterior';
    }
}



