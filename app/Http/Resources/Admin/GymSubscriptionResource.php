<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GymSubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'name'                 => $this->name,
            'current_plan'         => $this->plan,
            'subscription_ends_at' => $this->subscription_ends_at ? $this->subscription_ends_at->format('Y-m-d') : null,
            'is_active'            => $this->subscription_ends_at && $this->subscription_ends_at->isFuture(),
            'days_left'            => $this->subscription_ends_at ? now()->diffInDays($this->subscription_ends_at, false) : 0,
        ];
    }
}
