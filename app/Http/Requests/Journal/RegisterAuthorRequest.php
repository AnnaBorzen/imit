<?php

namespace App\Http\Requests\Journal;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Регистрация нового автора журнала (публичная форма /journalIMIT/registration).
 */
class RegisterAuthorRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'first_name_en' => ['required', 'string', 'max:255'],
            'last_name_en' => ['required', 'string', 'max:255'],
            'patronymic' => ['required', 'string', 'max:255'],
            'department' => ['required', 'integer', 'exists:departments,id'],
            'date_of_birth' => ['required', 'date'],
            'position' => ['required', 'integer', 'exists:positions,id'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users', 'unique:authors'],
            'academicDegres' => ['required', 'integer', 'exists:academic_degress,id'],
            // логин пользователя: в таблице users.name стоит уникальный индекс
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'password' => ['required', 'string', 'min:8'],
            'passwordRepeat' => ['required', 'same:password'],
            'agreement' => ['required', 'accepted'],
        ];
    }
}
