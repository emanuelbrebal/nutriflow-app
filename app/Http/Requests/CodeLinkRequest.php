<?php

namespace App\Http\Requests;

use App\Enums\AccountTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class CodeLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Não há regra `exists`: ela permitiria enumerar códigos. A existência é
     * tratada no service, com resposta única para qualquer falha.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'code' => ['required', 'string', 'size:6'],
        ];

        // Fluxo B (paciente informa o código do nutricionista): consentimento explícito.
        if ($this->user()?->account_type === AccountTypeEnum::Patient) {
            $rules['consent'] = ['accepted'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Informe o código.',
            'code.size' => 'O código deve ter exatamente 6 caracteres.',
            'consent.accepted' => 'Para vincular um nutricionista é preciso autorizar o acesso aos seus dados de saúde.',
        ];
    }
}
