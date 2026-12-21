<?php

namespace App\Http\Requests\Admin;

/**
 * Добавление записи общего расписания: PDF обязателен.
 */
class StoreScheduleRequest extends ScheduleRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'scheduleGeneral' => ['required', 'string'],
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ];
    }
}
