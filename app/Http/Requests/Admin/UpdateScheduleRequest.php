<?php

namespace App\Http\Requests\Admin;

/**
 * Обновление записи общего расписания: PDF можно не заменять.
 */
class UpdateScheduleRequest extends ScheduleRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'scheduleGeneral' => ['required', 'string'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Schedule.vue присылает pdf_file строкой "null", когда файл не выбран;
        // для валидации и контроллера такого файла просто нет
        if ($this->file('pdf_file') === null) {
            $this->files->remove('pdf_file');
            $this->request->remove('pdf_file');
        }
    }
}
