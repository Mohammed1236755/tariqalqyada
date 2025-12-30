<?php

namespace App\Http\Resources\Wallet;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WalletPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'cost'        => $this->cost,
            'balance'     => $this->balance,
            'image'       => $this->image(),
            'thumbnail'   => $this->thumbnail(),
            'created_at'  => Carbon::parse($this->created_at)->locale(app()->getLocale())
                ->inApplicationTimezone()
                ->translatedFormat('Y-m-d H:i')
        ];
    }
}
