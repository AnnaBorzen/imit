<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Преподаватель в JSON (GET /admin/teachersAll).
 * Внутренний путь к изображению (img_path) наружу не отдаётся.
 */
class TeacherResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'surname' => $this->surname,
            'name' => $this->name,
            'patronymic' => $this->patronymic,
            'post' => $this->post,
            'phone' => $this->phone,
            'email' => $this->email,
            'departments_id' => $this->departments_id !== null ? (int) $this->departments_id : null,
        ];
    }
}
