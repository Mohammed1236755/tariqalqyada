<?php

namespace App\Livewire\Dashboard\Booking;

use App\Livewire\Attributes\TranslatedTitle;
use App\Livewire\Dashboard\Subscription\BankTransfer;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithFileUploads;

class Show extends Component
{
    use LivewireCrudTrait, WithFileUploads, BankTransfer;

    public \App\Models\Booking $booking;

    public $classModel = \App\Models\Booking::class;

    public $arrived_status, $arrivedNewStatusName;

    public $logs = [];

    public function changeArrivedStatus()
    {
        $this->booking->update([
            'arrived_status' => $this->arrived_status,
        ]);

        $this->booking->notifyAboutChangingStatus();

        $this->dispatch('close-modals', message: __('The operation was completed successfully'));
    }

    public function setArrivedStatus($arrived_status)
    {
        $this->arrived_status = $arrived_status;

        $this->arrivedNewStatusName = [
            \App\Models\Booking::PENDING          => __('Pending'),
            \App\Models\Booking::ARRIVED          => __('Arrived'),
            \App\Models\Booking::BOOKING_CANCELED => __('Canceled'),
        ][$arrived_status];
    }

    #[TranslatedTitle('Show Details')]
    public function render()
    {
        $this->booking->load(['service', 'coupon', 'questions', 'logs.user']);

        $this->logs = $this->booking->logs;

        return view('livewire.dashboard.booking.show');
    }
}
