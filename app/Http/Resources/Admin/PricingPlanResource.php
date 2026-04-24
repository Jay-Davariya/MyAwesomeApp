<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PricingPlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this['id'],
            'name'     => $this['name'],
            'price'    => $this['price'],
            'currency' => $this['currency'],
            'features' => $this['features'],
        ];
    }
}
