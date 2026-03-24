<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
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
            'name' =>$this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'profile_image' => $this->profile_image_url,
            'is_active' => true ?? false,
            'access_token' => $this->access_token ?? null,
            'wallet_amount' => $this->wallet->balance ?? null

        ];
    }
}
