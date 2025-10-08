<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SerieStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:20'],
            'ano' => ['nullable', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 1)],
            'estabelecimento_id' => ['required', 'integer', 'exists:estabelecimentos,id'],
            'tipo_documento' => ['required', 'string', 'max:40'],
            'prox_numero' => ['nullable', 'integer', 'min:1'],
            'certificado_id' => ['nullable', 'integer', 'exists:certificados,id'],
            'fechado_dia' => ['nullable', Rule::in([true, false, 0, 1])],
        ];
    }
}
