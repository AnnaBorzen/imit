<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Заявка в ДНК (публичная форма FormSchool.vue).
 *
 * Форма отправляется через axios и ждёт 422 + errors по полям,
 * поэтому сообщения об ошибках — по-русски и по-полевые.
 */
class StoreDNKApplicationRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'max:255'],
            'certificate' => ['required', 'string', 'max:255'],
            'class_number' => ['required', 'integer', 'between:1,11'],
            'school' => ['required', 'string', 'max:255'],
            'full_name_parent' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'direction' => ['required', 'array', 'min:1', 'max:2'],
            'direction.*' => ['required', 'integer', 'distinct', 'exists:dnk_discipline,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Укажите ФИО ученика.',
            'full_name.max' => 'ФИО ученика не должно превышать 255 символов.',
            'certificate.required' => 'Укажите номер сертификата.',
            'certificate.max' => 'Номер сертификата не должен превышать 255 символов.',
            'class_number.required' => 'Укажите класс.',
            'class_number.integer' => 'Номер класса должен быть числом.',
            'class_number.between' => 'Номер класса должен быть от 1 до 11.',
            'school.required' => 'Укажите название школы.',
            'school.max' => 'Название школы не должно превышать 255 символов.',
            'full_name_parent.required' => 'Укажите ФИО родителя.',
            'full_name_parent.max' => 'ФИО родителя не должно превышать 255 символов.',
            'phone.required' => 'Укажите телефон.',
            'phone.max' => 'Телефон не должен превышать 50 символов.',
            'email.required' => 'Укажите email.',
            'email.email' => 'Введите корректный email.',
            'email.max' => 'Email не должен превышать 255 символов.',
            'direction.required' => 'Выберите хотя бы одно направление.',
            'direction.array' => 'Направления должны быть переданы списком.',
            'direction.min' => 'Выберите хотя бы одно направление.',
            'direction.max' => 'Можно выбрать не более 2 направлений.',
            'direction.*.required' => 'Выберите хотя бы одно направление.',
            'direction.*.integer' => 'Некорректное направление.',
            'direction.*.distinct' => 'Направления не должны повторяться.',
            'direction.*.exists' => 'Выбрано несуществующее направление.',
        ];
    }
}
