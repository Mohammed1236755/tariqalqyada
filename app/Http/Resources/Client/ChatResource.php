<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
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
            'name'         => $this->name ?? __('New User'),
            'phone_number' => $this->phoneNumberWithCountryCode(),
            'image'        => $this->image(),
            'thumbnail'    => $this->thumbnail(),
        ];
    }
}
