<?php

namespace App\DTO;

/**
 * Строка расписания ДНК (schedule[].items[]).
 * id = null означает создание новой строки.
 */
final readonly class DNKScheduleItemData extends Data
{
    public function __construct(
        public ?int $id,
        public int $disciplineId,
        public ?string $auditory,
        public ?string $timeStart,
        public int $weekday,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: self::nullableInt($data['id'] ?? null),
            disciplineId: (int) $data['discipline_id'],
            auditory: self::nullableString($data['auditory'] ?? null),
            timeStart: self::nullableString($data['time_start'] ?? null),
            weekday: (int) $data['weekday'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'auditory' => $this->auditory,
            'time_start' => $this->timeStart,
            'discipline_id' => $this->disciplineId,
            'weekday' => $this->weekday,
        ];
    }
}
