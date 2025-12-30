<?php

namespace App\Http\Resources\Booking;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Service\GeneralResource as ServiceResource;

class GeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $this->service->not_rerturn_dates = true;

        return [
            'id'                            => $this->id,

            'uuid'                          => $this->uuid,

            'booking_number'                => generateNumberWithHash($this->id),

            'booking_number_with_out_hash'  => generateNumberWithOutHash($this->id),

            'service'                       => ServiceResource::make($this->service),

            'receipt'                       => $this->when($this->receipt(), $this->receipt()),

            'tax_percentage'                => $this->tax,

            'amount'                        => $this->totalDemandNumber(),

            'price_with_out_tax'            => $this->price,

            'payment_method'                => $this->payment_method,

            'payment_method_text'           => $this->paymentMethodText(),

            'status'                        => $this->status,

            'arrived_status'                => $this->arrived_status,

            'arrived_status_text'           => $this->arrivedStatusText(),

            'arrived_status_colors'         => $this->arrivedStatusColors(),

            'start_date'                    => Carbon::parse($this->start_date)->locale('en')->translatedFormat('Y-m-d h:i A'),

            'end_date'                      => Carbon::parse($this->end_date)->locale('en')->translatedFormat('Y-m-d h:i A'),

            'created_at'                    => Carbon::parse($this->created_at)->inApplicationTimezone()->locale(app()->getLocale())->translatedFormat('Y-m-d h:i'),

            'bill_url'                      => $this->fresh()->status == \App\Models\Booking::ACTIVE ?  route('bookings.invoice', $this) : "",

            'qr'                            => $this->qr(),

            'qr_invert'                     => $this->qrInvert(),

            'since'                         => Carbon::parse($this->created_at)->locale(app()->getLocale())->diffForHumans(),
        ];
    }
}
