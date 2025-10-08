<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 25pt;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
            color: #111;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16pt;
        }
        .header h1 {
            font-size: 16pt;
            margin: 0;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12pt;
        }
        .info-table td {
            padding: 2pt 4pt;
            vertical-align: top;
        }
        .lines-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14pt;
        }
        .lines-table th,
        .lines-table td {
            border: 1pt solid #ccc;
            padding: 6pt;
        }
        .lines-table th {
            background: #f4f4f4;
            text-transform: uppercase;
            font-size: 10pt;
        }
        .totals {
            margin-left: auto;
            width: 260pt;
            border-collapse: collapse;
        }
        .totals td {
            padding: 4pt 6pt;
        }
        .totals tr td:first-child {
            text-align: right;
            font-weight: bold;
        }
        .watermark {
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 48pt;
            color: rgba(180, 180, 180, 0.2);
            text-transform: uppercase;
            letter-spacing: 6pt;
        }
        .payments,
        .hash-block {
            margin-top: 12pt;
        }
        .hash-block {
            font-size: 9pt;
            color: #555;
        }
        .footer {
            margin-top: 24pt;
            font-size: 9pt;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
@if($documento->proforma)
    <div class="watermark">Proforma</div>
@endif

<div class="header">
    <div>
        <h1>{{ str_replace('_', ' ', strtolower($documento->tipo->value ?? $documento->tipo)) }}</h1>
        <p><strong>N?:</strong> {{ $documento->serie?->codigo ?? 'DOC' }}-{{ str_pad((string) $documento->numero, 4, '0', STR_PAD_LEFT) }}</p>
        <p><strong>Data:</strong> {{ optional($documento->data)->format('d/m/Y') }}</p>
    </div>
    <div style="text-align: right;">
        <p><strong>{{ $documento->serie?->estabelecimento?->nome }}</strong></p>
        <p>NIF: {{ $documento->serie?->estabelecimento?->nif }}</p>
        <p>{{ $documento->serie?->estabelecimento?->morada }}</p>
        <p>Contacto: {{ $documento->serie?->estabelecimento?->telefone ?? 'N/D' }}</p>
    </div>
</div>

<table class="info-table">
    <tr>
        <td>
            <strong>Cliente</strong><br>
            {{ $documento->cliente?->nome ?? 'Consumidor final' }}<br>
            NIF: {{ $documento->cliente?->nif ?? '999999999' }}<br>
            {{ $documento->cliente?->morada }}
        </td>
        <td>
            <strong>Local de presta??o</strong><br>
            {{ $documento->local_prestacao ?? $documento->serie?->estabelecimento?->morada }}
        </td>
        <td>
            <strong>Moeda</strong><br>
            {{ $documento->moeda }}
        </td>
    </tr>
</table>

<table class="lines-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Descri??o</th>
            <th>Qtd</th>
            <th>Pre?o</th>
            <th>IVA</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    @foreach($documento->linhas as $index => $linha)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $linha->descricao }}</td>
            <td style="text-align: right;">{{ number_format((float) $linha->quantidade, 2, ',', '.') }} {{ $linha->produto?->unidade ?? 'UN' }}</td>
            <td style="text-align: right;">{{ number_format((float) $linha->preco_unitario, 2, ',', '.') }}</td>
            <td style="text-align: right;">{{ number_format((float) $linha->taxa_percentual, 2, ',', '.') }}%</td>
            <td style="text-align: right;">{{ number_format((float) $linha->total_linha, 2, ',', '.') }}</td>
        </tr>
        @if($linha->motivo_isencao)
            <tr>
                <td colspan="6" style="font-size: 9pt; color:#666;">Motivo isen??o: {{ $linha->motivo_isencao }}</td>
            </tr>
        @endif
    @endforeach
    </tbody>
</table>

<table class="totals">
    <tr>
        <td>Base tribut?vel</td>
        <td style="text-align: right;">{{ number_format((float) $documento->total_base, 2, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Imposto</td>
        <td style="text-align: right;">{{ number_format((float) $documento->total_imposto, 2, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total</td>
        <td style="text-align: right; font-weight: bold;">{{ number_format((float) $documento->total, 2, ',', '.') }}</td>
    </tr>
</table>

@if($documento->pagamentos->isNotEmpty())
    <div class="payments">
        <strong>Pagamentos:</strong>
        <ul>
            @foreach($documento->pagamentos as $pagamento)
                <li>{{ $pagamento->meio->value ?? $pagamento->meio }} - {{ number_format((float) $pagamento->valor, 2, ',', '.') }} @if($pagamento->referencia) (Ref: {{ $pagamento->referencia }}) @endif</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="hash-block">
    <p><strong>Hash atual:</strong> {{ $documento->hash_atual ?? 'N/D' }}</p>
    <p><strong>Hash anterior:</strong> {{ $documento->hash_anterior ?? 'N/D' }}</p>
    @if($documento->assinaturas->isNotEmpty())
        <p><strong>Assinatura digital:</strong> {{ $documento->assinaturas->first()->assinatura_base64 }}</p>
    @endif
</div>

<div class="footer">
    Documento gerado via SISFAC ? Layout {{ $layout }} ? {{ now()->format('d/m/Y H:i') }}
</div>
</body>
</html>
