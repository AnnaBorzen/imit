<?php

namespace App\DTO;

/**
 * День недели расписания ДНК (schedule[]): weekday 1-7 + список пар.
 */
final readonly class DNKScheduleDayData extends Data
{
    /**
     * @param  array<int, DNKScheduleItemData>  $items
     */
    public function __construct(
        public int $weekday,
        public array $items,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            weekday: (int) $data['weekday'],
            items: array_map(
                fn (array $item) => DNKScheduleItemData::fromArray($item),
                $data['items'] ?? []
            ),
        );
    }
}
