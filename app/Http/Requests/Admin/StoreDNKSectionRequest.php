<?php

namespace App\Http\Requests\Admin;

/**
 * Создание раздела ДНК: PDF необязателен (колонка file_path nullable).
 */
class StoreDNKSectionRequest extends DNKSectionRequest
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
