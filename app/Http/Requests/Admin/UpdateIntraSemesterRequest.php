<?php

namespace App\Http\Requests\Admin;

use App\DTO\IntraSemesterData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Сохранение графика внутрисеместровой аттестации (JSON-тело запроса).
 */
class UpdateIntraSemesterRequest extends FormRequest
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
        $date = ['nullable', 'date'];

        return [
            'schedule' => ['present', 'array'],
            'schedule.*.id' => ['nullable', 'integer', 'exists:intra_semester_assessment,id'],
            'schedule.*.groups' => ['required', 'string', 'max:255'],
            'schedule.*.one_certification_date_start' => $date,
            'schedule.*.one_certification_date_end' => $date,
            'schedule.*.two_certification_date_start' => $date,
            'schedule.*.two_certification_date_end' => $date,
            'schedule.*.three_certification_date_start' => $date,
            'schedule.*.three_certification_date_end' => $date,
        ];
    }

    /**
     * @return array<int, IntraSemesterData>
     */
    public function intraSemesters(): array
    {
        return array_map(
            fn (array $item) => IntraSemesterData::fromArray($item),
            $this->validated()['schedule']
        );
    }
}
