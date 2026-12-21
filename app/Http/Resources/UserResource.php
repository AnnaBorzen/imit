<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Пользователь для Vue-пропсов чата (friend / currentUser).
 * Заменяет сериализацию всей модели User (email, даты, роль-в-сыром-виде).
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'role' => $this->role?->value,
        ];
    }
}
