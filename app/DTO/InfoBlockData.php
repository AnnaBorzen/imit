<?php

namespace App\DTO;

/**
 * Информационный блок (info_block[]).
 * id = null означает создание новой записи.
 */
final readonly class InfoBlockData extends Data
{
    public function __construct(
        public ?int $id,
        public string $text,
        public ?int $color,
        public int $type,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: self::nullableInt($data['id'] ?? null),
            text: (string) $data['text'],
            color: self::nullableInt($data['color'] ?? null),
            type: (int) $data['type'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'color' => $this->color,
            'type' => $this->type,
        ];
    }
}
