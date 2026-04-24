<?php

namespace App\Http\Resources\Gym;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'amount'         => (float) $this->amount,
            'paid_at'        => $this->paid_at->format('Y-m-d H:i:s'),
            'payment_method' => $this->payment_method,
            'transaction_id' => $this->transaction_id,
            'status'         => $this->status,
            'notes'          => $this->notes,
        ];
    }
}
