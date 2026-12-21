<?php

namespace App\Http\Requests\Admin;

use App\DTO\DNKSectionData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator as ValidatorFactory;
use Illuminate\Validation\Validator;

/**
 * Общая часть форм раздела ДНК: поле section — JSON-строка,
 * её содержимое проверяется вложенным Validator в after().
 */
abstract class DNKSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function sectionRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'disciplines' => ['required', 'array', 'min:1'],
            'disciplines.*.name' => ['required', 'string', 'max:255'],
            'disciplines.*.description' => ['nullable', 'string', 'max:255'],
            'disciplines.*.class_school' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $decoded = json_decode((string) $this->input('section'), true);

                if (! is_array($decoded)) {
                    $validator->errors()->add('section', 'Раздел должен быть корректным JSON-объектом.');

                    return;
                }

                $inner = ValidatorFactory::make($decoded, $this->sectionRules());

                foreach ($inner->errors()->messages() as $field => $messages) {
                    foreach ($messages as $message) {
                        $validator->errors()->add("section.{$field}", $message);
                    }
                }
            },
        ];
    }

    public function sectionData(): DNKSectionData
    {
        return DNKSectionData::fromArray(
            (array) json_decode((string) $this->input('section'), true)
        );
    }

    /**
     * pdf_file приходит строкой "null", если файл не выбран (Sections.vue).
     */
    protected function removeNonFilePdf(): void
    {
        if ($this->file('pdf_file') === null) {
            $this->files->remove('pdf_file');
            $this->request->remove('pdf_file');
        }
    }
}
