<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Informe a sua senha atual.',
            'current_password.current_password' => 'A senha atual está incorreta.',
            'password.required' => 'A nova senha é um campo obrigatório.',
            'password.min' => 'A nova senha precisa ter no mínimo 8 caracteres.',
        ];
    }
}
