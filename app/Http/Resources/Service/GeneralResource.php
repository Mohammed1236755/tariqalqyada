<?php

namespace App\Http\Resources\Service;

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
        $dates = $this->not_rerturn_dates == false  ? @json_decode(json_encode(collect($this->availableDates())->unique()->values()->toArray())) : [];

        return [
            'id'                        => $this->id,
            'name'                      => $this->name,
            'short_description'         => $this->short_description,
            'description'               => $this->description,
            'booking_completed'         => (int) $this->total_number_of_times_of_booking <= $this->paid_bookings_count,
            'booking_completed_text'    => __('The booking for this service has been completed.'),
            'webview'                   => route('services.webview', $this->id),
            'price'                     => formatPrice($this->price),
            'payment_methods'           => $this->allowedMethods(),
            'questions'                 => QuestionResource::collection($this->whenLoaded('questions')),
            'has_time_options'          => $this->has_time_options,
            'select_multi_days'         => $this->time_type != \App\Models\Service::HOUR ,
            'available-dates'           => $this->when($this->has_time_options , $dates, []),
            'image'                     => $this->image(),
            'icon'                      => $this->getSvgIconUrl(),
            'have_description'          => !empty($this->description),
            'images'                    => $this->gallery()
        ];
    }
}
