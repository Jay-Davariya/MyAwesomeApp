<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'metrics' => [
                'total_members'   => $this['metrics']['total_members'] ?? 0,
                'active_members'  => $this['metrics']['active_members'] ?? 0,
                'expired_members' => $this['metrics']['expired_members'] ?? 0,
                'expiring_today'  => $this['metrics']['expiring_today'] ?? 0,
                'monthly_revenue' => $this['metrics']['monthly_revenue'] ?? 0,
            ],
            'gym_subscription' => $this['gym_subscription'] ?? null,
            'expiring_soon'     => $this['expiring_soon'] ?? [],
        ];
    }
}
