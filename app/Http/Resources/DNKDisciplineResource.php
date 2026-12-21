<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Дисциплина ДНК (GET /admin/disciplines) — используется при сборке расписания ДНК.
 */
class DNKDisciplineResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'dnk_section_id' => $this->dnk_section_id !== null ? (int) $this->dnk_section_id : null,
            'class_school' => $this->class_school,
        ];
    }
}
