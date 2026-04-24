<?php

namespace App\Http\Resources\Gym;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'phone'             => $this->phone,
            'email'             => $this->email,
            'photo'             => $this->photo,
            'plan'              => new PlanResource($this->whenLoaded('plan')),
            'start_date'        => $this->start_date->format('Y-m-d'),
            'end_date'          => $this->end_date->format('Y-m-d'),
            'status'            => $this->status,
            'is_expired'        => $this->isExpired(),
            'address'           => $this->address,
            'emergency_contact' => $this->emergency_contact,
        ];
    }
}
