<?php

namespace App\Http\Resources\Gym;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'price'         => (float) $this->price,
            'duration_days' => $this->duration_days,
            'description'   => $this->description,
            'is_active'     => (bool) $this->is_active,
        ];
    }
}
