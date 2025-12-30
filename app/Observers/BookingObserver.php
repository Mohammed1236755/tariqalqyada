<?php

namespace App\Observers;

use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     */
    public function creating(Booking $booking): void
    {
        try {
            if (generalSettings()->is_tax_active) {

                $booking->tax   = generalSettings()?->tax;

                $booking->tax_on_merchant  = (bool) generalSettings()?->tax_on_merchant;
            }
        } catch (\Throwable $th) {

            Log::error('Booking@creating ' . $th->getMessage());

            throw ValidationException::withMessages([
                'package_id' => __('Package Has Been Deleted.'),
            ]);
        }

        if ($booking->coupon_id) {
            $booking->coupon_value = $booking->discountValueNumber();
        }

        if ($booking->payed_by == 'bank_transfer') {
            $booking->status = \App\Models\Booking::REVIEW;
        }


        if ($booking->payed_by == 'cash_on_delivary') {
            $booking->payment_method = \App\Models\Booking::CASH;
            $booking->status = \App\Models\Booking::REVIEW;
        }
    }

    public function created(Booking $booking): void
    {
        $booking->generateQR();

        $booking->logs()->create([
            'arrived_status' => $booking->arrived_status ?? \App\Models\Booking::PENDING,
            'user_id' => null,
        ]);

        forgetCacheForService();
    }


    public function updated(Booking $booking): void
    {
        forgetCacheForService();

        if (!$booking->logs->last() || $booking->logs->last()->arrived_status != $booking->arrived_status) {
            $booking->logs()->create([
                'arrived_status' => $booking->arrived_status,
                'user_id' => user() ? user()->id : null,
            ]);
        }

        if ($booking->isDirty('payment_method') and ($booking->isBankTransfer() or $booking->isCashOnDelivery())) {
            $booking->notifyDashboard();
        }

        if ($booking->isDirty('status') and $booking->isActive() and (!$booking->isBankTransfer() or $booking->isCashOnDelivery())) {
            $booking->notifyDashboard();
        }

        if ($booking->coupon_id) {
            \App\Models\Booking::withoutEvents(function () use ($booking) {
                $booking->coupon?->increment('counter');
            });
        }
    }
}
