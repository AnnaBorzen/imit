<?php

namespace App\Http\Requests\Journal;

use App\Models\Authors;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Редактирование профиля текущего автора (форма /journal/author/edit).
 * Профиль определяется по auth()->user(), id из запроса не используется.
 */
class UpdateAuthorProfileRequest extends FormRequest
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
        $userId = $this->user()->getKey();
        $authorId = Authors::where('user_id', $userId)->value('id');

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'first_name_en' => ['required', 'string', 'max:255'],
            'last_name_en' => ['required', 'string', 'max:255'],
            'patronymic' => ['required', 'string', 'max:255'],
            'department' => ['required', 'integer', 'exists:departments,id'],
            'date_of_birth' => ['required', 'date'],
            'position' => ['required', 'integer', 'exists:positions,id'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('authors', 'email')->ignore($authorId),
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'academicDegres' => ['required', 'integer', 'exists:academic_degress,id'],
        ];
    }
}
