<?php

namespace App\Livewire\Dashboard\Service;

use Livewire\Component;
use App\Traits\WithTranslate;
use Livewire\WithPagination;
use App\Traits\LivewireCrudTrait;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceTime;
use App\Settings\GeneralSettings;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class Calender extends Component
{
    use LivewireCrudTrait;

    public $classModel = \App\Models\Service::class;

    public $service_id;
    public Service $service;
    public $type;

    public $services = [];
    public $have_more = [];
    public $bookings  = [];
    public bool $is_english_active;


    #[Validate]
    public $to_date;

    public function mount()
    {

        $this->page_permission = 'calender_booking' ;

        if ($this->service_id) {
            $this->service = Service::find($this->service_id)->load('times','paidBookings');
        }
        $this->services = Service::orderBy('order')->without('media')->haveDate()->get();
        // $this->create_date  = now()->inApplicationTimezone()->format('Y-m-d');
        // $this->to_date  = now()->inApplicationTimezone()->format('Y-m-d');
        $this->to_date = now()->startOfYear()->format('Y-m-d'); // Last day of the current year


        $this->is_english_active = (bool) app(GeneralSettings::class)->is_english_active;
    }

    public function update()
    {
    }





    public function setDate($date)
    {
        // $this->to_date = $date;
    }


    public function goToService($id)
    {

        if ($id == 0 ) {

            $this->dispatch('success',  uri: route('services.show.calender',['booking',0]) );
        }else{
            $this->type = 'service';
            $this->service = Service::find($id);
            $this->dispatch('serviceChanged',  uri: route('services.show.calender',['service',Service::find($id)]) );
        }
    }



    #[TranslatedTitle('Reservations - Calender')]
    public function render()
    {
        $have_more = [];

        if ($this->type == 'service') {

            $bookings =  $this->service->paidBookings()->select(['id','start_date','end_date','client_id','service_id'])->orderBy('start_date')->with([
                'client' => fn($query) => $query->without(['media']),
            ])->without('media')->get();
            $this->bookings = $bookings->groupBy('start_date')
            ->map(function ($group) use (&$have_more) { // Pass by reference with &
                if ($group->count() > 15) {
                    $have_more [$group->first()->start_date] = $group->count() - 15;
                }
                return $group->take(15); // Take 10 rows per group
            })
            ->flatten();

        }else{
            $bookings = Booking::PayedOrView()->select(['id','start_date','end_date','client_id','service_id'])->orderBy('start_date')->with([
                'client' => fn($query) => $query->without(['media']),
                'service'   => fn($query) => $query->without(['media']),
            ])->without('media')->whereNotNull('start_date')->get();
            $this->bookings = $bookings->groupBy('start_date')
            ->map(function ($group) use (&$have_more) { // Pass by reference with &
                if ($group->count() > 15) {
                    $have_more [$group->first()->start_date] = $group->count() - 15;
                }
                return $group->take(15); // Take 10 rows per group
            })
            ->flatten();
            // dd($have_more);
            // $this->bookings = Booking::PayedOrView()->select(['id','start_date','end_date','client_id','service_id'])->orderBy('start_date')->with('client:id,name','service')->without(['client.media','service.media','media'])->get();
        }

        $this->have_more = $have_more;

        return view('livewire.dashboard.service.calender');
    }
}
