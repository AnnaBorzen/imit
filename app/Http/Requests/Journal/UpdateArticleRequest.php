<?php

namespace App\Http\Requests\Journal;

/**
 * Редактирование статьи: PDF можно не заменять.
 */
class UpdateArticleRequest extends ArticleRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->articleRules() + [
            'pdf_file' => ['nullable', 'file'],
        ];
    }
}
