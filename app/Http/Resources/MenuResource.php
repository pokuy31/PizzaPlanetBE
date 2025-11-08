<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $pizzas = $this->resource['pizzas'] ?? [];
        $rules = $this->resource['rules'] ?? [];

        return [
            'pizzas' => $pizzas,
            'rules' => $rules,
        ];
    }
}

