<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'            => $this->id,
            'total_price'   => $this->total_price,
            'payment_method'=> $this->payment_method,
            'status'        => $this->status,
            'created_at'    => $this->created_at->toDateTimeString(),

            'user' => [
                'id'   => $this->user->id,
                'name' => $this->user->name,
                'email'=> $this->user->email,
            ],

            'address' => [
                'id'           => $this->address->id,
                'street'       => $this->address->street,
                'house_number' => $this->address->house_number,
                'city' => [
                    'id'   => $this->address->city->id,
                    'name' => $this->address->city->name,
                ],
            ],

            'items' => $this->items->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'design_id'=> $item->design_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->price,

                    'options' => $item->designOptionItems->map(function ($option) {
                        return [
                            'id'            => $option->id,
                            'option_id'     => $option->design_option_id,

                        ];

                    }),
                    'measurements' => $item->measurements->map(function ($measurement){
                        return [
                            'id' => $measurement->id,
                            'size' => $measurement->name
                        ];
                    })

                ];
            }),
            
        ];
    }
}
