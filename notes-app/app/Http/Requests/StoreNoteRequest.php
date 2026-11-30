<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // чекбокс не надсилається, якщо не позначений
        $this->merge(['is_pinned' => $this->boolean('is_pinned')]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:120',
            'content' => 'required|string|max:5000',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date|after_or_equal:today',
            'is_pinned' => 'boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'назва',
            'content' => 'текст нотатки',
            'priority' => 'пріоритет',
            'deadline' => 'дедлайн',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обов\'язкове.',
            'max' => 'Поле «:attribute» не може бути довшим за :max символів.',
            'priority.in' => 'Оберіть пріоритет зі списку.',
            'deadline.date' => 'Вкажіть коректну дату.',
            'deadline.after_or_equal' => 'Дедлайн не може бути в минулому.',
        ];
    }
}
