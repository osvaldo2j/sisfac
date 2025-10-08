<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class DocumentoEmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pagamentos' => ['nullable', 'array'],
            'pagamentos.*.meio' => ['required_with:pagamentos', new Enum(PaymentMethod::class)],
            'pagamentos.*.valor' => ['required_with:pagamentos', 'numeric', 'min:0.01'],
            'pagamentos.*.referencia' => ['nullable', 'string', 'max:120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('pagamentos') && is_array($this->input('pagamentos'))) {
            $pagamentos = collect($this->input('pagamentos'))
                ->map(function ($pagamento) {
                    if (is_array($pagamento) && isset($pagamento['meio']) && is_string($pagamento['meio'])) {
                        $pagamento['meio'] = strtoupper($pagamento['meio']);
                    }

                    return $pagamento;
                })
                ->all();

            $this->merge(['pagamentos' => $pagamentos]);
        }
    }
}
