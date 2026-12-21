<?php

namespace App\Http\Requests\Admin;

use App\DTO\InfoBlockData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Сохранение информационных блоков (JSON-тело запроса).
 */
class UpdateInfoBlockRequest extends FormRequest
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
            // present, а не required: пустой список — это «ничего не менять»
            'info_block' => ['present', 'array'],
            'info_block.*.id' => ['nullable', 'integer', 'exists:info_block,id'],
            'info_block.*.text' => ['required', 'string', 'max:65535'],
            // типы и цвета — фиксированные списки из InfoBlockForm.vue
            'info_block.*.color' => ['nullable', 'integer', 'in:1,2,3'],
            'info_block.*.type' => ['required', 'integer', 'in:1,2,3'],
        ];
    }

    /**
     * @return array<int, InfoBlockData>
     */
    public function infoBlocks(): array
    {
        return array_map(
            fn (array $item) => InfoBlockData::fromArray($item),
            $this->validated()['info_block']
        );
    }
}
