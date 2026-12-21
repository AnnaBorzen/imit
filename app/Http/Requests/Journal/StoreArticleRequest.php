<?php

namespace App\Http\Requests\Journal;

/**
 * Создание статьи: PDF обязателен.
 */
class StoreArticleRequest extends ArticleRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->articleRules() + [
            'pdf_file' => ['required', 'file'],
        ];
    }
}
