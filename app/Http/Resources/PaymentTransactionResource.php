<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentTransactionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'transaction_date' => $this->transaction_date?->format('Y-m-d'),
            'payment_from' => $this->payment_from,
            'payment_to' => $this->payment_to,
            'amount' => (float) $this->amount,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'reference_no' => $this->reference_no,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}
