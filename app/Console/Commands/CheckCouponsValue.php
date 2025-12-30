<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Order;
use Carbon\Carbon;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class CheckCouponsValue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-coupon-value';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check coupon value in Orders and Bookings ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('app:check-coupon-value');

        // Handle Bookings with coupon_value == 0
        $this->updateBookingCouponValues();
    }

    /**
     * Update bookings where coupon_value == 0.
     */
    protected function updateBookingCouponValues()
    {
        Log::info('Updating Bookings with coupon_value == 0');

        Booking::where('coupon_value', 0)->whereNotNull('coupon_id')->with('coupon')
            ->chunk(500, function (Collection $bookings) {
                foreach ($bookings as $booking) {
                    $discountValue = $booking->discountValueNumber();

                    $booking->update([
                        'coupon_value' => $discountValue,
                    ]);

                    Log::info("Booking ID {$booking->id} updated with coupon_value: {$discountValue}");
                }
            });
    }
}
