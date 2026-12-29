<?php

namespace App\Http\Requests;

use App\Enums\ObjectivesEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProtocolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // autorização feita pela Policy (`can:treat,patient`) na rota
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'objective' => ['nullable', Rule::enum(ObjectivesEnum::class)],
            'message' => ['nullable', 'string', 'max:2000'],
            'meals' => ['required', 'array', 'min:1', 'max:12'],
            'meals.*.title' => ['required', 'string', 'max:50'],
            'meals.*.description' => ['nullable', 'string', 'max:200'],
            'meals.*.time' => ['required', 'date_format:H:i'],
            'meals.*.foods' => ['required', 'array', 'min:1', 'max:40'],
            'meals.*.foods.*.food_id' => ['required', 'integer', 'exists:foods,id'],
            'meals.*.foods.*.quantity' => ['required', 'numeric', 'gt:0', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'nome do protocolo',
            'end_date' => 'data final',
            'meals' => 'refeições',
            'meals.*.title' => 'nome da refeição',
            'meals.*.time' => 'horário',
            'meals.*.foods' => 'alimentos',
            'meals.*.foods.*.food_id' => 'alimento',
            'meals.*.foods.*.quantity' => 'quantidade',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'meals.min' => 'Adicione ao menos uma refeição.',
            'meals.*.foods.min' => 'Cada refeição precisa de ao menos um alimento.',
            'meals.*.foods.required' => 'Cada refeição precisa de ao menos um alimento.',
            'meals.*.time.date_format' => 'Informe o horário no formato HH:MM.',
            'meals.*.foods.*.quantity.gt' => 'A quantidade deve ser maior que zero.',
            'meals.*.foods.*.food_id.exists' => 'Alimento inválido.',
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ];
    }
}
