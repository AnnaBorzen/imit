<?php

namespace App\Http\Requests\Journal;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Общие правила создания и редактирования статьи журнала.
 * Файл pdf_file отличается (при создании обязателен, при правке — нет),
 * поэтому его правило задают наследники.
 */
abstract class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function articleRules(): array
    {
        return [
            'title_ru' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'keywords_ru' => ['required', 'string', 'max:255'],
            'keywords_en' => ['required', 'string', 'max:255'],
            'annotation_ru' => ['required', 'string', 'max:255'],
            'annotation_en' => ['required', 'string', 'max:255'],
            'udc' => ['required', 'string', 'max:255'],
            'typeOfPublication' => ['required', 'integer', 'exists:types_of_publications,id'],
            'scientific_specialty' => ['required', 'string', 'max:255'],
        ];
    }
}
