<?php

namespace App\Enums;

/**
 * Роли пользователей портала.
 *
 * admin    — администратор, доступ только к панели /admin;
 * redactor — редактор журнала, кабинет /journal и список всех статей;
 * author   — автор журнала, кабинет /journal только со своими статьями.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case Redactor = 'redactor';
    case Author = 'author';

    /**
     * Человекочитаемое название роли (для сообщений пользователю).
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'администратор',
            self::Redactor => 'редактор',
            self::Author => 'автор',
        };
    }

    /**
     * Строковые значения ролей (для правил валидации и миграций).
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
