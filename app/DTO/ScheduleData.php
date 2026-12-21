<?php

namespace App\DTO;

/**
 * Содержимое поля scheduleGeneral (JSON) формы общего расписания.
 */
final readonly class ScheduleData extends Data
{
    public function __construct(
        public string $name,
        public string $dateStart,
        public string $dateEnd,
        public int $typeScheduleId,
        public ?string $groups,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            dateStart: (string) $data['date_start'],
            dateEnd: (string) $data['date_end'],
            typeScheduleId: (int) $data['type_schedule_id'],
            groups: self::nullableString($data['groups'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'date_start' => $this->dateStart,
            'date_end' => $this->dateEnd,
            'type_schedule_id' => $this->typeScheduleId,
            'groups' => $this->groups,
        ];
    }
}
