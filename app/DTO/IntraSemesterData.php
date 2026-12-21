<?php

namespace App\DTO;

/**
 * Строка внутрисеместровой аттестации (schedule[]).
 * id = null означает создание новой записи.
 */
final readonly class IntraSemesterData extends Data
{
    public function __construct(
        public ?int $id,
        public string $groups,
        public ?string $oneCertificationDateStart,
        public ?string $oneCertificationDateEnd,
        public ?string $twoCertificationDateStart,
        public ?string $twoCertificationDateEnd,
        public ?string $threeCertificationDateStart,
        public ?string $threeCertificationDateEnd,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: self::nullableInt($data['id'] ?? null),
            groups: (string) $data['groups'],
            oneCertificationDateStart: self::nullableString($data['one_certification_date_start'] ?? null),
            oneCertificationDateEnd: self::nullableString($data['one_certification_date_end'] ?? null),
            twoCertificationDateStart: self::nullableString($data['two_certification_date_start'] ?? null),
            twoCertificationDateEnd: self::nullableString($data['two_certification_date_end'] ?? null),
            threeCertificationDateStart: self::nullableString($data['three_certification_date_start'] ?? null),
            threeCertificationDateEnd: self::nullableString($data['three_certification_date_end'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'groups' => $this->groups,
            'one_certification_date_start' => $this->oneCertificationDateStart,
            'one_certification_date_end' => $this->oneCertificationDateEnd,
            'two_certification_date_start' => $this->twoCertificationDateStart,
            'two_certification_date_end' => $this->twoCertificationDateEnd,
            'three_certification_date_start' => $this->threeCertificationDateStart,
            'three_certification_date_end' => $this->threeCertificationDateEnd,
        ];
    }
}
