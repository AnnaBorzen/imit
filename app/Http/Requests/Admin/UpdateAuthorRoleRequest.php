<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Смена роли автора в админке (чекбокс «редактор»).
 */
class UpdateAuthorRoleRequest extends FormRequest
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
        ];
    }
}
