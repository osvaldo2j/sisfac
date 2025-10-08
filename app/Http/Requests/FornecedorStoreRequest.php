<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FornecedorStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nif' => ['required', 'string', 'max:32'],
            'nome' => ['required', 'string', 'max:150'],
            'morada' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'telefone' => ['nullable', 'string', 'max:50'],
            'condicoes_pagamento' => ['nullable', 'string', 'max:150'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nif') && is_string($this->input('nif'))) {
            $this->merge(['nif' => strtoupper(trim($this->input('nif')))]);
        }
    }
}
