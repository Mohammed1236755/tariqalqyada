<?php

namespace App\Http\Resources\Service;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SimpleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'icon'              => $this->getSvgIconUrl(),
            'short_description' => $this->short_description,
            'price'             => formatPrice($this->price),
            'image'             => $this->image(),
            'thumbnail'         => $this->thumbnail(),
        ];
    }
}
