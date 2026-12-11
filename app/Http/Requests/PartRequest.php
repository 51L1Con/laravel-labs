<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('parts', 'sku')->ignore($this->part),
            ],
            'brand' => ['required', 'string', 'min:2', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'quantity' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'suppliers' => ['nullable', 'array'],
            'suppliers.*' => ['integer', 'exists:suppliers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть назву автозапчастини.',
            'sku.required' => 'Вкажіть артикул (SKU).',
            'sku.unique' => 'Запчастина з таким артикулом вже існує в каталозі.',
            'brand.required' => 'Вкажіть виробника.',
            'price.required' => 'Вкажіть ціну.',
            'price.numeric' => 'Ціна має бути числом.',
            'price.min' => 'Ціна має бути більшою за 0.',
            'quantity.required' => 'Вкажіть кількість на складі.',
            'quantity.integer' => 'Кількість має бути цілим числом.',
            'quantity.min' => 'Кількість не може бути від’ємною.',
            'suppliers.*.exists' => 'Обрано неіснуючого постачальника.',
        ];
    }
}
