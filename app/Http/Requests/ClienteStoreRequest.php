<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteStoreRequest extends FormRequest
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
            'regime' => ['nullable', 'string', 'max:50'],
            'plafond' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['nullable', 'in:ATIVO,INATIVO'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nif') && is_string($this->input('nif'))) {
            $this->merge(['nif' => strtoupper(trim($this->input('nif')))]);
        }
    }
}
