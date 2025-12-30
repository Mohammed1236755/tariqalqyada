<?php

namespace App\Livewire\Dashboard\Booking;

use App\Livewire\Attributes\TranslatedTitle;
use App\Livewire\Dashboard\Subscription\BankTransfer;
use App\Models\Booking;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithFileUploads;

class Arrived extends Component
{
    use LivewireCrudTrait, WithFileUploads, BankTransfer;

    public $classModel = \App\Models\Booking::class;

    public $uuid, $booking;
    public $scan_lodeing = false;

    public function changeArrivedStatus()
    {
        $this->dispatch('success', message: 'يتم نقلك الان لصفحة الحجز', uri: route('bookings.show', $this->booking));
    }

    public function setArrivedUUID($uuid)
    {
        // $this->scan_lodeing = true;
        $this->uuid = $uuid;
     
        $this->booking = Booking::findByUuid($uuid);
     
        if (!$this->booking) {
            $this->dispatch('big-fail', message: __('QR Is Incorrect'));
            sleep(1);
            // $this->scan_lodeing = false;
        } else {
            if ($this->booking->qr_scaned && $this->booking->arrived_status == Booking::ARRIVED || $this->booking->arrived_status == Booking::ARRIVED) {
                $this->dispatch('big-fail', message: __(key: 'Booking complete, booking number :number', replace: ['number' => $this->booking->number()], locale: 'ar'));
                sleep(1);
                // $this->scan_lodeing = false;
            } else {
                $this->dispatch('success', uri: route('bookings.show', $this->booking));
                // $this->dispatch('open-modals', id:'change_arrived_status');
            }
        }
    }

    #[TranslatedTitle('Show Details')]
    public function render()
    {
        return view('livewire.dashboard.booking.arrived');
    }
}
