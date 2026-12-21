<?php

namespace App\Http\Requests\Journal;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Взятие статьи в работу редактором и смена её статуса
 * (форма /journal/author/edit/redactor/{id}).
 */
class UpdateArticleStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // чекбокс без value присылает "on", а неотмеченный не приходит вовсе
        $this->merge(['role' => $this->boolean('role')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role' => ['sometimes', 'boolean'],
            'status' => ['nullable', 'integer', 'exists:journal_status,id'],
        ];
    }
}
