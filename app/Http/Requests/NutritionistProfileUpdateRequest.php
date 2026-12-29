<?php

namespace App\Http\Requests;

use App\Enums\NutritionistSpecialtyEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NutritionistProfileUpdateRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:20', Rule::unique('users', 'mobile_number')->ignore($this->user()?->id)],
            'crn' => ['required', 'string', 'regex:/^CRN-\d{1,2}\s\d+$/'],
            'specialty' => ['required', Rule::enum(NutritionistSpecialtyEnum::class)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'mobile_number' => 'número de celular',
            'crn' => 'CRN',
            'specialty' => 'especialidade',
            'profile_picture' => 'foto de perfil',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo é obrigatório.',
            'mobile_number.unique' => 'Este número de telefone já está em uso.',
            'crn.regex' => 'Este campo deve ser preenchido conforme o exemplo: CRN-X 12345.',
            'profile_picture.mimes' => 'A foto deve ser um arquivo JPG, PNG ou WEBP.',
            'profile_picture.image' => 'A foto deve ser uma imagem válida.',
        ];
    }
}
