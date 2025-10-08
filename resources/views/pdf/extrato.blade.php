<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 25pt; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #111; }
        h1 { font-size: 18pt; margin: 0 0 12pt 0; text-transform: uppercase; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 16pt; }
        .meta div { line-height: 1.4; }
        .summary-table, .documents-table { width: 100%; border-collapse: collapse; margin-bottom: 14pt; }
        .summary-table td { padding: 4pt 6pt; border: 1pt solid #ddd; }
        .summary-table td:first-child { font-weight: bold; background: #f4f4f4; }
        .documents-table th, .documents-table td { border: 1pt solid #ddd; padding: 6pt; font-size: 10.5pt; }
        .documents-table th { background: #f4f4f4; text-transform: uppercase; }
        .documents-table td.numeric { text-align: right; }
        .totals { font-weight: bold; background: #fafafa; }
        .footer { margin-top: 24pt; font-size: 9pt; text-align: center; color: #777; }
    </style>
</head>
<body>
    <h1>Extrato de Vendas</h1>
    <div class="meta">
        <div>
            <strong>Per?odo:</strong> {{ $extrato['periodo_inicio'] }} a {{ $extrato['periodo_fim'] }}<br>
            <strong>Total Documentos:</strong> {{ $extrato['documentos']->count() }}
        </div>
        <div style="text-align: right;">
            <strong>Emitido em:</strong> {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td>Total Base</td>
            <td class="numeric">{{ number_format((float) ($extrato['total_base'] ?? 0), 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Imposto</td>
            <td class="numeric">{{ number_format((float) ($extrato['total_imposto'] ?? 0), 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Geral</td>
            <td class="numeric">{{ number_format((float) ($extrato['total'] ?? 0), 2, ',', '.') }}</td>
        </tr>
    </table>

    @if(!empty($extrato['totais_por_tipo']))
        <table class="summary-table" style="margin-bottom: 18pt;">
            <tr>
                <td>Tipo</td>
                <td>Quantidade</td>
                <td>Total</td>
            </tr>
            @foreach($extrato['totais_por_tipo'] as $linha)
                <tr>
                    <td>{{ $linha['tipo'] }}</td>
                    <td class="numeric">{{ $linha['quantidade'] }}</td>
                    <td class="numeric">{{ number_format((float) $linha['total'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <table class="documents-table">
        <thead>
            <tr>
                <th>N?</th>
                <th>Data</th>
                <th>Tipo</th>
                <th>Cliente</th>
                <th class="numeric">Base</th>
                <th class="numeric">Imposto</th>
                <th class="numeric">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($extrato['documentos'] as $documento)
                <tr>
                    <td>{{ $documento->numero > 0 ? sprintf('%s-%04d', $documento->serie?->codigo ?? 'DOC', $documento->numero) : 'RASCUNHO' }}</td>
                    <td>{{ optional($documento->data)->format('d/m/Y') }}</td>
                    <td>{{ $documento->tipo instanceof \App\Enums\DocumentType ? $documento->tipo->value : (string) $documento->tipo }}</td>
                    <td>{{ $documento->cliente?->nome ?? 'Consumidor final' }}</td>
                    <td class="numeric">{{ number_format((float) $documento->total_base, 2, ',', '.') }}</td>
                    <td class="numeric">{{ number_format((float) $documento->total_imposto, 2, ',', '.') }}</td>
                    <td class="numeric">{{ number_format((float) $documento->total, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Extrato gerado via SISFAC ? Layout {{ $layout }}
    </div>
</body>
</html>
