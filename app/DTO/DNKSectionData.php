<?php

namespace App\DTO;

/**
 * Содержимое поля section (JSON) формы раздела ДНК.
 */
final readonly class DNKSectionData extends Data
{
    /**
     * @param  array<int, DNKDisciplineData>  $disciplines
     */
    public function __construct(
        public string $name,
        public ?string $description,
        public array $disciplines,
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
            disciplines: array_map(
                fn (array $discipline) => DNKDisciplineData::fromArray($discipline),
                $data['disciplines'] ?? []
            ),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}
