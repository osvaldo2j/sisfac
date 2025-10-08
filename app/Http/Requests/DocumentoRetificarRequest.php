<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class DocumentoRetificarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'serie_id' => ['required', 'integer', 'exists:series,id'],
            'tipo' => ['required', new Enum(DocumentType::class)],
            'motivo_rjf' => ['required', 'string', 'max:255'],
            'linhas' => ['required', 'array', 'min:1'],
            'linhas.*.produto_id' => ['nullable', 'integer', 'exists:produtos,id'],
            'linhas.*.descricao' => ['nullable', 'string', 'max:255'],
            'linhas.*.quantidade' => ['required', 'numeric', 'not_in:0'],
            'linhas.*.preco_unitario' => ['required', 'numeric'],
            'linhas.*.desconto_percentual' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'linhas.*.taxa_percentual' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'linhas.*.motivo_isencao' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tipo') && is_string($this->input('tipo'))) {
            $this->merge(['tipo' => strtoupper($this->input('tipo'))]);
        }
    }
}
