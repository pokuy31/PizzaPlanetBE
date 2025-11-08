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
            'id' => $this->id,
            'pizza_id' => $this->pizza_id,
            'pizza_type' => optional($this->whenLoaded('pizza', $this->pizza))->slug ?? optional($this->pizza)->slug,
            'toppings' => $this->whenLoaded('toppings', fn () => $this->toppings->pluck('slug')->values()->all(), []),
            'payment_method' => $this->payment_method,
            'total' => $this->total,
            'currency' => $this->currency,
            'name' => $this->name,
            'address' => $this->address,
            'contact_number' => $this->contact_number,
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}

