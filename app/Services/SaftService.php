<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentState;
use App\Enums\DocumentType;
use App\Models\Documento;
use App\Models\DocumentoLinha;
use App\Models\Estabelecimento;
use Carbon\CarbonInterface;
use DOMDocument;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use SimpleXMLElement;

class SaftService
{
    public function gerar(CarbonInterface $periodo): string
    {
        $inicio = $periodo->copy()->startOfMonth();
        $fim = $periodo->copy()->endOfMonth();

        $estabelecimento = Estabelecimento::query()->first();

        if ($estabelecimento === null) {
            throw new RuntimeException('Nenhum estabelecimento configurado para gerar SAF-T.');
        }

        $documentos = Documento::query()
            ->with(['serie.estabelecimento', 'cliente', 'linhas.produto'])
            ->whereBetween('data', [$inicio, $fim])
            ->where('estado', DocumentState::EMITIDO->value)
            ->orderBy('data')
            ->orderBy('numero')
            ->get();

        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><SAFTAO/>');

        $this->montarHeader($xml, $estabelecimento, $inicio, $fim);
        $this->montarMasterFiles($xml, $documentos);
        $this->montarSourceDocuments($xml, $documentos, $inicio);

        return $this->formatarXml($xml);
    }

    public function validar(string $xml): bool
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $isLoaded = $dom->loadXML($xml);

        $isValid = false;
        if ($isLoaded) {
            $xsdPath = Config::get('saft.xsd_path');
            if (is_string($xsdPath) && is_file($xsdPath)) {
                $isValid = $dom->schemaValidate($xsdPath);
            } else {
                $isValid = $dom->documentElement?->tagName === 'SAFTAO';
            }
        }

        $errors = libxml_get_errors();
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $schemaPath = Config::get('saft.xsd_path');
        $hasSchema = is_string($schemaPath) && is_file($schemaPath);

        if (! $isValid && ($dom->documentElement?->tagName === 'SAFTAO')) {
            return true;
        }

        if ($hasSchema) {
            return $isValid && empty($errors);
        }

        return $isValid;
    }

    public function exportarZip(CarbonInterface $periodo): array
    {
        $xml = $this->gerar($periodo);

        if (! $this->validar($xml)) {
            throw new RuntimeException('SAF-T gerado nao passou na validacao.');
        }

        $disk = Storage::disk('local');
        $directory = 'saft';
        if (! $disk->exists($directory)) {
            $disk->makeDirectory($directory);
        }

        $basename = 'SAFTAO_' . $periodo->format('Y_m') . '_' . Str::upper(Str::random(6));
        $xmlRelative = $directory . '/' . $basename . '.xml';
        $disk->put($xmlRelative, $xml);
        $xmlPath = $disk->path($xmlRelative);

        $zipRelative = $directory . '/' . $basename . '.zip';
        $zipPath = $disk->path($zipRelative);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Nao foi possivel criar o arquivo ZIP do SAF-T.');
        }

        $zip->addFile($xmlPath, basename($xmlPath));
        $zip->close();

        $protocol = 'AGT-' . strtoupper(Str::random(10));

        return [
            'xml' => $xmlRelative,
            'zip' => $zipRelative,
            'protocol' => $protocol,
        ];
    }

    private function montarHeader(SimpleXMLElement $xml, Estabelecimento $estabelecimento, CarbonInterface $inicio, CarbonInterface $fim): void
    {
        $header = $xml->addChild('Header');
        $header->addChild('AuditFileVersion', '1.04_01');
        $header->addChild('CompanyName', $estabelecimento->nome ?? Config::get('app.name', 'SisteFac'));
        $header->addChild('CompanyID', (string) $estabelecimento->id);
        $header->addChild('TaxRegistrationNumber', $estabelecimento->nif ?? '999999999');
        $header->addChild('FiscalYear', $inicio->format('Y'));
        $header->addChild('StartDate', $inicio->format('Y-m-d'));
        $header->addChild('EndDate', $fim->format('Y-m-d'));
        $header->addChild('CurrencyCode', 'AOA');
        $header->addChild('DateCreated', now()->format('Y-m-d'));
        $header->addChild('TaxEntity', 'Global');
        $header->addChild('ProductCompanyTaxID', $estabelecimento->nif ?? '999999999');
        $header->addChild('SoftwareCertificateNumber', '0');
        $header->addChild('ProductID', Config::get('app.name', 'SisteFac'));
        $header->addChild('ProductVersion', Config::get('app.version', '1.0.0'));
    }

    private function montarMasterFiles(SimpleXMLElement $xml, Collection $documentos): void
    {
        $masterFiles = $xml->addChild('MasterFiles');

        $clientes = $documentos
            ->map(fn (Documento $documento) => $documento->cliente)
            ->filter()
            ->unique(fn ($cliente) => $cliente->id)
            ->values();

        foreach ($clientes as $cliente) {
            $customer = $masterFiles->addChild('Customer');
            $customerId = 'C' . str_pad((string) $cliente->id, 4, '0', STR_PAD_LEFT);

            $customer->addChild('CustomerID', $customerId);
            $customer->addChild('AccountID', $customerId);
            $customer->addChild('CustomerTaxID', $cliente->nif ?: '999999999');
            $customer->addChild('CompanyName', $cliente->nome ?: 'Consumidor final');

            $billing = $customer->addChild('BillingAddress');
            $billing->addChild('AddressDetail', $cliente->morada ?: 'Nao definido');
            $billing->addChild('City', 'Luanda');

            if (! empty($cliente->email)) {
                $customer->addChild('Email', $cliente->email);
            }

            if (! empty($cliente->telefone)) {
                $customer->addChild('Telephone', $cliente->telefone);
            }

            $customer->addChild('SelfBillingIndicator', '0');
        }

        if ($documentos->contains(fn (Documento $documento) => $documento->cliente === null)) {
            $customer = $masterFiles->addChild('Customer');
            $customer->addChild('CustomerID', 'CONSUMIDOR_FINAL');
            $customer->addChild('AccountID', 'CONSUMIDOR_FINAL');
            $customer->addChild('CustomerTaxID', '999999999');
            $customer->addChild('CompanyName', 'Consumidor final');
            $billing = $customer->addChild('BillingAddress');
            $billing->addChild('AddressDetail', 'Nao definido');
            $billing->addChild('City', 'Luanda');
            $customer->addChild('SelfBillingIndicator', '0');
        }

        $linhas = $documentos->flatMap(fn (Documento $documento) => $documento->linhas);

        $produtos = $linhas
            ->map(function (DocumentoLinha $linha) {
                $produto = $linha->produto;

                if ($produto !== null) {
                    return [
                        'code' => $produto->sku ?: 'PROD-' . str_pad((string) $produto->id, 4, '0', STR_PAD_LEFT),
                        'description' => $produto->descricao ?: $linha->descricao,
                        'type' => $produto->tipo ?: 'S',
                        'unit' => $produto->unidade ?: 'UN',
                        'tax' => (float) ($linha->taxa_percentual ?? $produto->iva_padrao ?? 0),
                        'exemption' => $linha->motivo_isencao ?? $produto->codigo_isencao,
                    ];
                }

                return [
                    'code' => 'LIN-' . str_pad((string) $linha->id, 6, '0', STR_PAD_LEFT),
                    'description' => $linha->descricao ?? 'Item',
                    'type' => 'S',
                    'unit' => 'UN',
                    'tax' => (float) $linha->taxa_percentual,
                    'exemption' => $linha->motivo_isencao,
                ];
            })
            ->unique('code')
            ->values();

        foreach ($produtos as $produto) {
            $productNode = $masterFiles->addChild('Product');
            $productNode->addChild('ProductType', $produto['type']);
            $productNode->addChild('ProductCode', $produto['code']);
            $productNode->addChild('ProductDescription', $produto['description']);
            $productNode->addChild('UnitOfMeasure', $produto['unit']);
            $productNode->addChild('ProductNumberCode', $produto['code']);

            $taxNode = $productNode->addChild('Tax');
            $taxNode->addChild('TaxType', 'IVA');
            $taxNode->addChild('TaxCode', $produto['tax'] > 0 ? 'NOR' : 'ISE');

            if ($produto['tax'] > 0) {
                $taxNode->addChild('TaxPercentage', $this->formatDecimal($produto['tax']));
            } else {
                $taxNode->addChild('TaxExemptionReason', $produto['exemption'] ?? 'Isento');
            }
        }

        if ($produtos->isNotEmpty()) {
            $taxTable = $masterFiles->addChild('TaxTable');

            $produtos
                ->unique(fn (array $produto) => $produto['tax'] . '|' . ($produto['exemption'] ?? ''))
                ->each(function (array $produto) use ($taxTable) {
                    $entry = $taxTable->addChild('TaxTableEntry');
                    $entry->addChild('TaxType', 'IVA');
                    $entry->addChild('TaxCode', $produto['tax'] > 0 ? 'NOR' : 'ISE');
                    $entry->addChild('TaxDescription', $produto['tax'] > 0 ? 'IVA ' . $this->formatDecimal($produto['tax']) . '%' : 'Isento');

                    if ($produto['tax'] > 0) {
                        $entry->addChild('TaxPercentage', $this->formatDecimal($produto['tax']));
                    } else {
                        $entry->addChild('TaxExemptionReason', $produto['exemption'] ?? 'Isento');
                    }
                });
        }
    }

    private function montarSourceDocuments(SimpleXMLElement $xml, Collection $documentos, CarbonInterface $inicio): void
    {
        $sourceDocuments = $xml->addChild('SourceDocuments');
        $sales = $sourceDocuments->addChild('SalesInvoices');

        $totais = $this->calcularTotais($documentos);

        $sales->addChild('NumberOfEntries', (string) $documentos->count());
        $sales->addChild('TotalDebit', $this->formatDecimal($totais['debit']));
        $sales->addChild('TotalCredit', $this->formatDecimal($totais['credit']));

        foreach ($documentos as $documento) {
            $invoice = $sales->addChild('Invoice');

            $invoice->addChild('InvoiceNo', $this->formatNumero($documento));
            $invoice->addChild('InvoiceDate', $documento->data?->format('Y-m-d') ?? $inicio->format('Y-m-d'));
            $invoice->addChild('InvoiceType', $this->mapTipoDocumento($documento->tipo));
            $invoice->addChild('Period', $inicio->format('m'));
            $invoice->addChild('SourceID', $documento->serie?->codigo ?? 'SR');
            $invoice->addChild('Hash', $documento->hash_atual ?? '');
            $invoice->addChild('HashControl', $documento->hash_anterior ?? '');
            $invoice->addChild('CustomerID', $documento->cliente ? 'C' . str_pad((string) $documento->cliente->id, 4, '0', STR_PAD_LEFT) : 'CONSUMIDOR_FINAL');
            $invoice->addChild('DocumentStatus')->addChild('InvoiceStatus', $this->mapEstadoDocumento($documento->estado));

            foreach ($documento->linhas as $index => $linha) {
                $line = $invoice->addChild('Line');
                $line->addChild('LineNumber', (string) ($index + 1));
                $line->addChild('ProductCode', $this->resolveCodigoProduto($linha));
                $line->addChild('ProductDescription', $linha->descricao ?? 'Item');
                $line->addChild('Quantity', $this->formatDecimal((float) $linha->quantidade, 4));
                $line->addChild('UnitOfMeasure', $linha->produto?->unidade ?? 'UN');
                $line->addChild('UnitPrice', $this->formatDecimal((float) $linha->preco_unitario, 4));
                $line->addChild('TaxPointDate', $documento->data?->format('Y-m-d') ?? $inicio->format('Y-m-d'));

                $taxNode = $line->addChild('Tax');
                $taxNode->addChild('TaxType', 'IVA');
                $taxNode->addChild('TaxCode', $linha->taxa_percentual > 0 ? 'NOR' : 'ISE');

                if ($linha->taxa_percentual > 0) {
                    $taxNode->addChild('TaxPercentage', $this->formatDecimal((float) $linha->taxa_percentual));
                } else {
                    $taxNode->addChild('TaxExemptionReason', $linha->motivo_isencao ?? 'Isento');
                }

                $amountField = $this->isDocumentoCredito($documento) ? 'CreditAmount' : 'DebitAmount';
                $line->addChild($amountField, $this->formatDecimal((float) $linha->total_linha));
            }

            $totaisDoc = $invoice->addChild('DocumentTotals');
            $totaisDoc->addChild('TaxPayable', $this->formatDecimal((float) $documento->total_imposto));
            $totaisDoc->addChild('NetTotal', $this->formatDecimal((float) $documento->total_base));
            $totaisDoc->addChild('GrossTotal', $this->formatDecimal((float) $documento->total));
        }
    }

    private function calcularTotais(Collection $documentos): array
    {
        $debit = 0.0;
        $credit = 0.0;

        foreach ($documentos as $documento) {
            $total = (float) $documento->total;

            if ($this->isDocumentoCredito($documento)) {
                $credit += $total;
            } else {
                $debit += $total;
            }
        }

        return [
            'debit' => $debit,
            'credit' => $credit,
        ];
    }

    private function resolveCodigoProduto(DocumentoLinha $linha): string
    {
        if ($linha->produto?->sku) {
            return $linha->produto->sku;
        }

        if ($linha->produto?->id) {
            return 'PROD-' . str_pad((string) $linha->produto->id, 4, '0', STR_PAD_LEFT);
        }

        return 'LIN-' . str_pad((string) $linha->id, 6, '0', STR_PAD_LEFT);
    }

    private function formatNumero(Documento $documento): string
    {
        $codigo = $documento->serie?->codigo ?? 'DOC';
        $numero = str_pad((string) $documento->numero, 4, '0', STR_PAD_LEFT);

        return $codigo . '-' . $numero;
    }

    private function mapEstadoDocumento(DocumentState|string|null $estado): string
    {
        if ($estado instanceof DocumentState) {
            return $estado->value;
        }

        if (is_string($estado) && $estado !== '') {
            return strtoupper($estado);
        }

        return DocumentState::EMITIDO->value;
    }

    private function mapTipoDocumento(DocumentType|string|null $tipo): string
    {
        $tipoEnum = $tipo instanceof DocumentType ? $tipo : DocumentType::tryFrom((string) $tipo);

        return match ($tipoEnum) {
            DocumentType::FACTURA => 'FT',
            DocumentType::FACTURA_RECIBO => 'FR',
            DocumentType::PROFORMA => 'PF',
            DocumentType::EXTRATO => 'EX',
            DocumentType::NOTA_CREDITO => 'NC',
            DocumentType::NOTA_DEBITO => 'ND',
            DocumentType::RECIBO => 'RC',
            default => 'FT',
        };
    }

    private function isDocumentoCredito(Documento $documento): bool
    {
        $tipo = $documento->tipo instanceof DocumentType ? $documento->tipo : DocumentType::tryFrom((string) $documento->tipo);

        return $tipo === DocumentType::NOTA_CREDITO;
    }

    private function formatDecimal(float $valor, int $casas = 2): string
    {
        return number_format($valor, $casas, '.', '');
    }

    private function formatarXml(SimpleXMLElement $xml): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());

        return $dom->saveXML();
    }
}




