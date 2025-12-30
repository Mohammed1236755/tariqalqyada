<?php

namespace App\Console\Commands;

use App\Classes\Tamara;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use App\Models\Booking;
use Carbon\Carbon;

class VerifyTamaraPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:verify-tamara-payments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify Tamara payments and update booking statuses accordingly';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('app:verify-tamara-payments started');

        Booking::whereIn('payed_by', ['tamara','tammara'])
            ->where('status', Booking::UNPAIED)
            ->where(function ($query) {
                $query->whereNull('payment_method')
                      ->orWhere('payment_method', Booking::TAMARA_PAY);
            })
            ->where('created_at', '<=', Carbon::now()->subDay())
            ->chunk(5000, function (Collection $bookings) {
                foreach ($bookings as $booking) {
                    $this->verifyTamaraPayment($booking);
                }
            });

        Log::info('app:verify-tamara-payments finished');
    }

    /**
     * Verify Tamara payment and update the booking status.
     *
     * @param  Booking $booking
     * @return void
     */
    protected function verifyTamaraPayment(Booking $booking)
    {
        // For this example, we assume the Booking ID is used as the order ID.
        $orderId = $booking->id;

        // Instantiate the Tamara service.
        $tamara = new Tamara();
        $orderDetail = $tamara->getOrderDetails($orderId);

        Log::info('Tamara order details order : ' . $orderId->id, $orderDetail);

        // Check if the payment status indicates approval.
        if (isset($orderDetail['status']) && in_array($orderDetail['status'], ['approved', 'authorised'])) {
            $authoriseOrder = $tamara->AuthoriseOrder($orderDetail['order_id']);

            Log::info('Tamara order Authorise', $authoriseOrder);

            if (isset($authoriseOrder['status']) && $authoriseOrder['status'] === 'authorised') {
                // Update booking record
                $booking->update([
                    'status'          => Booking::ACTIVE,   // Payment approved, so mark as active.
                    'payment_method'  => Booking::TAMARA_PAY,
                    'payment_details' => json_encode($orderDetail)
                ]);

                Log::info('Booking payment verified and updated', ['booking_id' => $booking->id]);
                return;
            }
        }

        // Log a failure or take further actions if payment verification fails.
        Log::warning('Tamara payment verification failed for booking', ['booking_id' => $booking->id]);
    }
}
