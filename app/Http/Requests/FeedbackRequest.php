<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть ваше ім’я.',
            'name.min' => 'Ім’я має містити щонайменше 2 символи.',
            'email.required' => 'Вкажіть ваш email.',
            'email.email' => 'Введіть коректну адресу електронної пошти.',
            'message.required' => 'Напишіть текст повідомлення або VIN-код авто.',
            'message.min' => 'Повідомлення занадто коротке (мінімум 5 символів).',
        ];
    }
}
