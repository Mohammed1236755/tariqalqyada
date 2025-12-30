<?php

namespace App\Http\Resources\Alert;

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
        if (now()->format('Y') == Carbon::parse($this->created_at)->format('Y')) {
            $formatedDate = Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('l,d M');
        } else {
            $formatedDate = Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('l,d M ,Y');
        }

        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'content'    => $this->content,

            'model'      => $this->model,
            'model_id'   => $this->model_id,

            'date'       => $formatedDate,
            'time'       => Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('g:i A'),
            'is_read'    => (bool) $this->read_at,
            'since'      => Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->diffForHumans(),
            'created_at' => $this->created_at,
        ];
    }
}
