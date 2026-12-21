<?php

namespace App\DTO;

/**
 * Базовый класс для DTO.
 *
 * DTO только типизирует уже провалидированные данные (валидация остаётся
 * за FormRequest); здесь есть лишь нормализация значений, например
 * приведение пустой строки к null.
 */
abstract readonly class Data
{
    protected static function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = (string) $value;

        return $value === '' ? null : $value;
    }

    protected static function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }
}
