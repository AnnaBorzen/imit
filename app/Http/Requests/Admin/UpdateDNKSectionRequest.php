<?php

namespace App\Http\Requests\Admin;

/**
 * Обновление раздела ДНК: PDF можно не заменять.
 */
class UpdateDNKSectionRequest extends DNKSectionRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'section' => ['required', 'string'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->removeNonFilePdf();
    }
}
