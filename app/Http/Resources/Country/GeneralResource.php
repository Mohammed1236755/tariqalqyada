<?php

namespace App\Http\Resources\Country;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use stdClass;

class GeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = json_decode($this->payload);

        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'phone_code'      => addPlusIfNeeded($payload->phone_code),
            'flag'            => $this->flagImage(),
            'iso2'            => $payload->iso2,
            'mobile_digits'   => (int) $payload->mobile_digits,
        ];
    }
}
