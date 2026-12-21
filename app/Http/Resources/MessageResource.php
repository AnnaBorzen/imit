<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Сообщение чата в JSON: только поля, которые реально нужны ChatBox.vue.
 * id и sender_id приводятся к int — фронтенд сравнивает их строгим !==.
 */
class MessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'sender_id' => (int) $this->sender_id,
            'receiver_id' => (int) $this->receiver_id,
            'text' => $this->text,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
