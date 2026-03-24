<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DesignResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,

            'images' => $this->images->map(function($image) {
                return [
                    'id' => $image->id,
                    'url' => asset('storage/' . $image->path),
                    'type' => $image->type,
                ];
            }),

            'measurements' => $this->measurementsDesign->map(function($measurement) {
                return [
                    'id' => $measurement->id,
                    'name' => $measurement->name,
                ];
            }),

            'options' => $this->design_options->map(function($option) {
                return [
                    'id' => $option->id,
                    'name' => $option->name,
                    'type' => $option->type,
                    'image' => $option->image ? asset('storage/' . $option->image) : null,
                ];
            }),
        ];
    }
}
