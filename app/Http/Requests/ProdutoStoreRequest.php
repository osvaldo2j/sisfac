<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:60'],
            'descricao' => ['required', 'string', 'max:255'],
            'preco_base' => ['required', 'numeric', 'min:0'],
            'iva_padrao' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'gtin' => ['nullable', 'string', 'max:60'],
            'tipo' => ['nullable', 'string', 'max:50'],
            'unidade' => ['nullable', 'string', 'max:10'],
            'codigo_isencao' => ['nullable', 'string', 'max:20'],
            'stock_atual' => ['nullable', 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('sku') && is_string($this->input('sku'))) {
            $this->merge(['sku' => strtoupper(trim($this->input('sku')))]);
        }
    }
}
