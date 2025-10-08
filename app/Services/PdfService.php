<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentType;
use App\Models\Documento;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;

class PdfService
{
    public function __construct(private readonly ViewFactory $views)
    {
    }

    public function documento(Documento $documento, string $layout = 'A4'): string
    {
        $layout = strtoupper($layout);

        $documento->loadMissing([
            'serie.estabelecimento',
            'serie.certificado',
            'cliente',
            'linhas.produto',
            'pagamentos',
            'assinaturas',
        ]);

        $html = $this->views->make('pdf.documento', [
            'documento' => $documento,
            'layout' => $layout,
        ])->render();

        return $this->renderPdf($html, $layout);
    }

    public function extrato(array $extrato, string $layout = 'A4'): string
    {
        $layout = strtoupper($layout);
        $documentos = $extrato['documentos'] instanceof Collection
            ? $extrato['documentos']
            : collect($extrato['documentos'] ?? []);

        $html = $this->views->make('pdf.extrato', [
            'extrato' => array_merge($extrato, ['documentos' => $documentos]),
            'layout' => $layout,
        ])->render();

        return $this->renderPdf($html, $layout);
    }

    public function extratoCsv(array $extrato): string
    {
        $lines = [];
        $lines[] = $this->csvLine(['Numero', 'Data', 'Tipo', 'Cliente', 'Total Base', 'Total Imposto', 'Total']);

        $documentos = $extrato['documentos'] instanceof Collection
            ? $extrato['documentos']
            : collect($extrato['documentos'] ?? []);

        foreach ($documentos as $documento) {
            $numero = $documento->numero > 0
                ? sprintf('%s-%04d', $documento->serie?->codigo ?? 'DOC', $documento->numero)
                : 'RASCUNHO';

            $tipo = $documento->tipo instanceof DocumentType ? $documento->tipo->value : (string) $documento->tipo;

            $lines[] = $this->csvLine([
                $numero,
                optional($documento->data)->format('Y-m-d'),
                $tipo,
                $documento->cliente?->nome ?? 'Consumidor final',
                number_format((float) $documento->total_base, 2, '.', ''),
                number_format((float) $documento->total_imposto, 2, '.', ''),
                number_format((float) $documento->total, 2, '.', ''),
            ]);
        }

        $lines[] = $this->csvLine([
            'Totais',
            '',
            '',
            '',
            number_format((float) ($extrato['total_base'] ?? 0), 2, '.', ''),
            number_format((float) ($extrato['total_imposto'] ?? 0), 2, '.', ''),
            number_format((float) ($extrato['total'] ?? 0), 2, '.', ''),
        ]);

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }

    public function filename(Documento $documento, string $layout = 'A4'): string
    {
        $numero = $documento->numero > 0 ? $this->formatNumero($documento) : 'documento-' . $documento->id;
        $suffix = strtolower($layout);

        return Str::slug($numero . '-' . $suffix) . '.pdf';
    }

    public function extratoFilename(array $extrato, string $extension = 'pdf'): string
    {
        $inicio = $extrato['periodo_inicio'] ?? now()->startOfMonth()->toDateString();
        $fim = $extrato['periodo_fim'] ?? now()->endOfMonth()->toDateString();

        return Str::slug('extrato-' . $inicio . '-' . $fim) . '.' . ltrim($extension, '.');
    }

    private function renderPdf(string $html, string $layout): string
    {
        if (class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            /** @var \Barryvdh\DomPDF\PDF $pdf */
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
            $pdf->setPaper($this->resolvePaper($layout), 'portrait');

            return $pdf->output();
        }

        if (! class_exists('Dompdf\\Dompdf')) {
            throw new RuntimeException('Motor PDF nao disponivel. Instale barryvdh/laravel-dompdf para gerar PDFs.');
        }

        $optionsClass = 'Dompdf\\Options';
        $options = class_exists($optionsClass) ? new $optionsClass() : null;
        if ($options !== null && method_exists($options, 'set')) {
            $options->set('isRemoteEnabled', true);
        }

        $dompdfClass = 'Dompdf\\Dompdf';
        /** @var \Dompdf\Dompdf $dompdf */
        $dompdf = $options !== null ? new $dompdfClass($options) : new $dompdfClass();
        $dompdf->loadHtml($html);
        $dompdf->setPaper($this->resolvePaper($layout), 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    private function resolvePaper(string $layout): string|array
    {
        return match ($layout) {
            'A5' => 'A5',
            '80MM', '80' => [226.772, 841.890],
            default => 'A4',
        };
    }

    private function csvLine(array $values): string
    {
        $quote = chr(34);

        return collect($values)->map(function ($valor) use ($quote) {
            $valorString = (string) ($valor ?? '');
            $escaped = str_replace($quote, $quote . $quote, $valorString);

            return $quote . $escaped . $quote;
        })->implode(';');
    }

    private function formatNumero(Documento $documento): string
    {
        $codigo = $documento->serie?->codigo ?? 'DOC';
        $numero = str_pad((string) $documento->numero, 4, '0', STR_PAD_LEFT);

        return $codigo . '-' . $numero;
    }
}
