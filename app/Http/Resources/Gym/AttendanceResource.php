<?php

namespace App\Http\Resources\Gym;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'user_id'   => $this->member->user_id ?? null,
            'date'   => $this->date->format('Y-m-d'),
            'status' => $this->status,
            'notes'  => $this->notes,
            'member' => new MemberResource($this->whenLoaded('member')),
        ];
    }
}
