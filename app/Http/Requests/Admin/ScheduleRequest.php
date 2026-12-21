<?php

namespace App\Http\Requests\Admin;

use App\DTO\ScheduleData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator as ValidatorFactory;
use Illuminate\Validation\Validator;

/**
 * Общая часть форм общего расписания.
 *
 * Поле scheduleGeneral — это JSON-строка, поэтому её содержимое проверяется
 * вложенным Validator в after(): так правила для полей расписания остаются
 * обычными, а ошибки привязываются к ключам вида scheduleGeneral.name.
 */
abstract class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function scheduleRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date_start' => ['required', 'date'],
            'date_end' => ['required', 'date', 'after_or_equal:date_start'],
            'type_schedule_id' => ['required', 'integer', 'exists:type_schedule,id'],
            'groups' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $decoded = json_decode((string) $this->input('scheduleGeneral'), true);

                if (! is_array($decoded)) {
                    $validator->errors()->add('scheduleGeneral', 'Расписание должно быть корректным JSON-объектом.');

                    return;
                }

                $inner = ValidatorFactory::make($decoded, $this->scheduleRules());

                foreach ($inner->errors()->messages() as $field => $messages) {
                    foreach ($messages as $message) {
                        $validator->errors()->add("scheduleGeneral.{$field}", $message);
                    }
                }
            },
        ];
    }

    public function scheduleData(): ScheduleData
    {
        return ScheduleData::fromArray(
            (array) json_decode((string) $this->input('scheduleGeneral'), true)
        );
    }
}
