<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Country\GeneralResource as CountryResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $chat = $this->assistanceChat()->firstOrCreate();

        return [
            'id'                      => $this->id,
            'uuid'                    => $this->uuid,
            'name'                    => $this->name,
            'email'                   => $this->email,
            'phone_number'            => $this->phone_number,
            'gender'                  => (int) ($this->gender ?? \App\Enums\Gender::UNKNOWN),
            'dob'                     => optional($this->dob)->format('Y-m-d'),
            'client_random_id'        => $this->client_random_id,
            'locale'                  => $this->locale,
            'code_token'              => $this->when($this->code_token, $this->code_token),
            'verification_type'       => $this->when($this->verification_type, $this->verification_type),
            'is_verified'      => $this->isVerified(),

            'image'            => $this->image(),
            'thumbnail'        => $this->thumbnail(),
            'balance'          => (string) $this->totalBalance(),
            'unread_alerts'    => $this->alerts()->whereNull('read_at')->count(),
            'country'          => CountryResource::make($this->country),
            'assistance_chat'          => [
                'messages_count_client' => $chat->messages_count_client ?? 0
            ],
        ];
    }
}
