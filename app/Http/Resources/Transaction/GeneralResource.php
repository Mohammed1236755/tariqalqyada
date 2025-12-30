<?php

namespace App\Http\Resources\Transaction;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'uuid'         => $this->uuid,
            'amount_cents' => $this->amount,
            'amount'       => to_fixed($this->amountFloat),
            'confirmed'    => $this->confirmed,
            'type'         => $this->type,
            'title'        => ($this->type == 'withdraw') ? __('Procurement discount') : __('Recharge balance'),
            'created_at'   => Carbon::parse($this->created_at)->inApplicationTimezone()->format('d/m/Y - g:i A'),
        ];
    }
}
