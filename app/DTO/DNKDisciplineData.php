<?php

namespace App\DTO;

/**
 * Дисциплина внутри раздела ДНК (элемент section.disciplines[]).
 */
final readonly class DNKDisciplineData extends Data
{
    public function __construct(
        public string $name,
        public ?string $description,
        public ?string $classSchool,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            description: self::nullableString($data['description'] ?? null),
            classSchool: self::nullableString($data['class_school'] ?? null),
        );
    }

    /**
     * Атрибуты для DNKDiscipline (без dnk_section_id — его добавляет контроллер).
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'class_school' => $this->classSchool,
        ];
    }
}
