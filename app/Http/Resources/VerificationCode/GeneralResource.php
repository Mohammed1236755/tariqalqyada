<?php

namespace App\Http\Resources\VerificationCode;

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
            'code_token'     => $this->uuid,
            'phone_number'   => $this->when($this->phone_number, $this->phone_number),
            'email'          => $this->when($this->email, $this->email),
        ];
    }
}
