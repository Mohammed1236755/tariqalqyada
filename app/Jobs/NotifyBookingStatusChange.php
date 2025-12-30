<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyBookingStatusChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingIds;

    /**
     * Create a new job instance.
     *
     * @param array $bookingIds
     */
    public function __construct(array $bookingIds)
    {
        $this->bookingIds = $bookingIds;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $bookings = Booking::with('client')->whereIn('id', $this->bookingIds)->get();

        foreach ($bookings as $booking) {
            $booking->notifyAboutChangingStatus();
        }
    }
}
