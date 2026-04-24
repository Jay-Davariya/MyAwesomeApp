<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PushNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'message'      => $this->message,
            'image_url'    => $this->image_url,
            'type'         => $this->type,
            'status'       => $this->status,
            'sent_at'      => $this->sent_at ? $this->sent_at->toDateTimeString() : null,
            'relative_time'=> $this->sent_at ? $this->sent_at->diffForHumans() : null,
        ];
    }
}
