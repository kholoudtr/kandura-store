<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

          $isFirstTime = is_null($this->read_at);

        if ($isFirstTime) {
            $this->markAsRead();
        }
        return[
            'id' => $this->id,
            'title' => $this->data['title'],
            'body' => $this->data['body'],
            // 'event' => $this->data['event'],
            // 'action' => $this->data['action'] ?? null,
            'order_id' => $this->data['order_id'] ?? ($this->data['design_id'] ?? null),
            'is_read' => !is_null($this->read_at),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
