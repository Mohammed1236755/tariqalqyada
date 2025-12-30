<?php

namespace App\Http\Resources\ApiVersion;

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
            'name'                 => $this->name,
            'is_need_update'       => $this->is_need_update,
            'must_update'          => $this->must_update,
            'must_update_ios'      => $this->must_update_ios,
            'must_update_android'  => $this->must_update_android,
        ];
    }
}