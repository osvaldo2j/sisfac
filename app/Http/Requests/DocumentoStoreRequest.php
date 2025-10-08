<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class DocumentoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'serie_id' => ['required', 'integer', 'exists:series,id'],
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'tipo' => ['required', new Enum(DocumentType::class)],
            'data' => ['nullable', 'date'],
            'moeda' => ['nullable', 'string', 'size:3'],
            'local_prestacao' => ['nullable', 'string', 'max:255'],
            'linhas' => ['nullable', 'array'],
            'linhas.*.produto_id' => ['nullable', 'integer', 'exists:produtos,id'],
            'linhas.*.descricao' => ['nullable', 'string', 'max:255'],
            'linhas.*.quantidade' => ['required_with:linhas', 'numeric', 'min:0.0001'],
            'linhas.*.preco_unitario' => ['required_with:linhas', 'numeric', 'min:0'],
            'linhas.*.desconto_percentual' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'linhas.*.taxa_percentual' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'linhas.*.motivo_isencao' => ['nullable', 'string', 'max:255'],
            'periodo_inicio' => ['nullable', 'date'],
            'periodo_fim' => ['nullable', 'date', 'after_or_equal:periodo_inicio'],
            'motivo_rjf' => ['nullable', 'string', 'max:255'],
            'metadados' => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tipo') && is_string($this->input('tipo'))) {
            $this->merge(['tipo' => strtoupper($this->input('tipo'))]);
        }
    }
}
