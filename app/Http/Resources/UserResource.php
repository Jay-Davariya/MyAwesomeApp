<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'gym_id'            => $this->gym_id,
            'name'              => $this->name,
            'email'             => $this->email,
            'roles'             => $this->getRoleNames(),
            'permissions'       => $this->getAllPermissions()->pluck('name'),
            'is_otp_verified'   => (bool) $this->is_otp_verified,
            'has_2fa_enabled'   => $this->hasTwoFactorEnabled(),
            'created_at'        => $this->created_at->toDateTimeString(),
        ];
    }
}
