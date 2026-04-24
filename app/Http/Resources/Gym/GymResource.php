<?php

namespace App\Http\Resources\Gym;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GymResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'owner_name' => $this->owner_name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'logo'       => asset('images/branded-logo.png'), // Standard app logo
            'branding'   => [
                'primary' => '#FF821C', // Softened Orange
                'dark'    => '#0F172A', // Slate Dark
                'blue'    => '#1E40AF', // Blue
            ],
        ];
    }
}
