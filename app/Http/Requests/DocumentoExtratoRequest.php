<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentoExtratoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inicio' => ['nullable', 'date'],
            'fim' => ['nullable', 'date', 'after_or_equal:inicio'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'formato' => ['nullable', 'in:json,pdf,csv'],
            'layout' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('formato') && is_string($this->input('formato'))) {
            $this->merge(['formato' => strtolower($this->input('formato'))]);
        }

        if ($this->has('layout') && is_string($this->input('layout'))) {
            $this->merge(['layout' => strtoupper($this->input('layout'))]);
        }
    }
}
