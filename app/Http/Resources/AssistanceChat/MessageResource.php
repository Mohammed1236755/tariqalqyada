<?php

namespace App\Http\Resources\AssistanceChat;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if (now()->format('Y') == Carbon::parse($this->created_at)->format('Y')) {
            $formatedDate = Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('l,d M');
        } else {
            $formatedDate = Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('l,d M ,Y');
        }
        return [
            'id'             => $this->id,
            'content'        => $this->when($this->content, $this->content),
            'is_for_client'  => (bool) $this->client_id,
            'media'          => $this->when($this->media, $this->mediaUrls()),
            'date'           => $formatedDate,
            'time'           => Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('g:i A'),
            'created_at'     => Carbon::parse($this->created_at)->inApplicationTimezone()->format('Y-m-d H:m:i'),
        ];
    }
}
