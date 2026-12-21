<?php

namespace App\Http\Requests\Admin;

use App\DTO\DNKScheduleDayData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Сохранение расписания ДНК (JSON-тело запроса, без файлов).
 * schedule = [{weekday: 1..7, items: [{id?, discipline_id, auditory, time_start, weekday}]}]
 */
class UpdateDNKScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'schedule' => ['present', 'array'],
            'schedule.*.weekday' => ['required', 'integer', 'between:1,7'],
            // present, а не required: день без пар — это пустой массив items
            'schedule.*.items' => ['present', 'array'],
            'schedule.*.items.*.id' => ['nullable', 'integer', 'exists:dnk_schedule,id'],
            'schedule.*.items.*.discipline_id' => ['required', 'integer', 'exists:dnk_discipline,id'],
            'schedule.*.items.*.auditory' => ['nullable', 'string', 'max:255'],
            // колонка time (HH:MM:SS), input[type=time] может прислать HH:MM
            'schedule.*.items.*.time_start' => ['nullable', 'date_format:H:i,H:i:s'],
            'schedule.*.items.*.weekday' => ['required', 'integer', 'between:1,7'],
        ];
    }

    /**
     * @return array<int, DNKScheduleDayData>
     */
    public function schedule(): array
    {
        return array_map(
            fn (array $day) => DNKScheduleDayData::fromArray($day),
            $this->validated()['schedule']
        );
    }
}
