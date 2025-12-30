<?php

namespace App\Livewire\Dashboard\Booking;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Country;
use App\Models\Service;
use App\Rules\HasTwoWords;
use App\Settings\GeneralSettings;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Create extends Component
{
    use  LivewireCrudTrait, WithTranslate, WithFileUploads;

    public $classModel = \App\Models\Booking::class;

    #[Validate]
    public $service_id;

    #[Validate]
    public $client_id;

    #[Validate]
    public $questions;

    #[Validate]
    public $start_date;

    #[Validate]
    public $end_date;

    #[Validate]
    public $select_time;

    #[Validate]
    public $coupon_id;

    public $isHour;

    // #[Validate]
    public $total_price = 0;

    public $payment_types = [
        Booking::DASBOARD,
        Booking::BANK_TRANSFER,
    ];

    #[Validate]
    public $payment_type = Booking::DASBOARD;

    // for bank transfer
    public $receipt;

    public $service_questions = [];
    public $times = [];
    public $selected_service = null;

    // for add client
    #[Validate]
    public $user_name;

    #[Validate]
    public $user_email;

    #[Validate]
    public $user_phone_number;

    #[Validate]
    public $user_country_id;

    public $iso2;


    // end for add client

    public bool $is_english_active;

    public bool $tax_on_merchant;
    public bool $is_tax_active;
    public $tax = 0;
    public $discount = 0;
    public $coupon;

    public function mount()
    {
        $this->is_english_active    = (bool) app(GeneralSettings::class)->is_english_active;
        $this->is_tax_active        = (bool) app(GeneralSettings::class)->is_tax_active;
        $this->tax_on_merchant      = (bool) app(GeneralSettings::class)->tax_on_merchant;
        $this->tax                  = app(GeneralSettings::class)->tax;

        $this->user_country_id      = Country::KSA;
    }

    public function rules()
    {
        return [
            'service_id'             => ['required', Rule::exists('services', 'id')],
            'payment_type'           => ['required'],
            'client_id'              => ['required', Rule::exists('clients', 'id')],
            'coupon_id'              => ['nullable', Rule::exists('coupons', 'id')],
            'receipt'                => [Rule::when(condition: $this->payment_type ==  Booking::BANK_TRANSFER, rules: ['required'], defaultRules: ['nullable']), 'image', 'max:10240'],
            'start_date'             => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
            'end_date'               => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
            'select_time'            => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions() && $this->isHour, rules: ['required'], defaultRules: ['nullable']), 'string'],
            'questions'              => [Rule::when(condition: $this->selected_service && $this->selected_service->hasQuestions(), rules: ['required'], defaultRules: ['nullable']), 'array', 'min:0'],
            'questions.*.value'      => [Rule::when(condition: $this->selected_service && $this->selected_service->hasQuestions(), rules: ['required'], defaultRules: ['nullable'])],
        ];
    }

    public function userRules()
    {
        return [
            'user_name'          => ['required', new HasTwoWords],
            'user_email'         => ['nullable', 'email', Rule::unique('clients', 'email')->withoutTrashed()],
            'user_phone_number'  => ['required', Rule::unique('clients', 'phone_number')->withoutTrashed()],
            'user_country_id'    => ['required', Rule::exists('countries', 'id')->withoutTrashed()]
        ];
    }


    public function updatedIso2($value)
    {
        if ($value) {
            $this->user_country_id = \App\Models\Country::where('payload->iso2',  str($value)->upper())->select('id')->first()->id;
        }
    }

    public function userStore()
    {
        $this->validate($this->userRules(), [
            'start_date.required' => 'برجاء تعديل التاريخ'
        ]);

        /** @var \App\Models\Client */
        $client = Client::create([
            'name'         => $this->user_name,
            'email'        => $this->user_email,
            'phone_number' => $this->user_phone_number,
            'country_id'   => $this->user_country_id
        ]);

        $this->dispatch('close-modals', message: __('Stored Successfully'));

        $this->dispatch('new-user', client: [
            'id'    => $client->id,
            'text'  => $client->name,
            'image' => $client->thumbnail() ?? $client->image() ?? asset('/logo/user/default-user.png'),
        ]);

        $this->pull([
            'user_name',
            'user_email',
            'user_phone_number',
        ]);
    }

    public function getQuestions($service_id)
    {
        $this->selected_service = Service::find($service_id);
        if ($this->selected_service) {
            $this->service_questions = $this->selected_service->getQuestionsWithoutDateInputs();
            $this->isHour = $this->selected_service->time_type == \App\Models\Service::HOUR && $this->selected_service->schedule_type != \App\Models\Service::OPEN;
            $this->questions = [];
            foreach ($this->service_questions as $key => $value) {
                $this->questions[] = [
                    'id' => $value->id,
                    'type' => $value->type,
                    'name' => $value->getTranslations('name'),
                    'value' => null
                ];
            }

            if ($this->selected_service->has_time_options) {
                $this->dispatch('updatedServiceDates', isHour: $this->isHour, dates: @json_decode(json_encode(collect($this->selected_service->availableDates())->unique()->values()->toArray()), true));
            }

            $this->total_price = $this->selected_service->price;
        }
    }

    public function checkCoupon($code)
    {

        if (!$this->client_id) {
            $this->dispatch('fail', message: 'قم بأختيار العميل اولاً');
            return;
        }

        try {
            $coupon = \App\Models\Coupon::where('code', $code)->whereIn('model_name', ['booking', 'client'])->first();

            if (!$coupon?->visible) {
                $this->dispatch('fail', message: __('code is inactive.'));
            } else {

                if ($coupon->model_name == 'client') {
                    $coupon->model_name = 'booking';
                }

                \App\Models\Coupon::verify($coupon, Client::find($this->client_id));

                $this->coupon_id = $coupon->id;
                $this->coupon = $coupon;
            }
        } catch (\Throwable $th) {
            $this->dispatch('fail', message: $th->getMessage());
        }
    }

    public function store()
    {

        $this->validate($this->rules());

        if ($this->selected_service && $this->selected_service->total_number_of_times_of_booking != null && $this->selected_service->total_number_of_times_of_booking != 0 && $this->selected_service->total_number_of_times_of_booking <= $this->selected_service->paidBookings()->count()) {
            $this->dispatch('fail', message: __('The booking for this service has been completed.'));
        }

        list($has_date, $date_from, $date_to) = $this->getDate();

        $booking = Booking::create([
            'service_id'       => $this->service_id,
            'coupon_id'        => $this->coupon_id,
            'price'            => $this->total_price,
            'start_date'       => $date_from,
            'end_date'         => $date_to,
            'client_id'        => $this->client_id,
            'payed_by'         => $this->payment_type == Booking::DASBOARD ? 'dashboard' : 'bank_transfer',
            'status'           => \App\Models\Booking::ACTIVE,
            'payment_method'   => $this->payment_type,
        ]);


        if ($this->receipt && ($booking->payed_by == 'bank_transfer')) {
            $booking
                // ->addMediaFromString($this->receipt->get())
                ->addMedia($this->receipt)
                // ->usingFileName($this->receipt->getFilename())
                ->toMediaCollection('receipt');
        }

        foreach ($this->questions as $question) {
            $questionDB = $booking->questions()->create([
                'type'                => $question['type'],
                'name'                => $question['name'],
                'value'               => $question['type'] == 'file' ? null : (is_array($question['value']) ?  json_encode($question['value']) : $question['value']),
            ]);

            if ($question['type'] == 'file') {
                $questionDB
                    // ->addMediaFromString($question['value']->get())
                    ->addMedia($question['value'])
                    // ->usingFileName($question['value']->getFilename())
                    ->toMediaCollection('file_upload');
            }
        }



        $this->pull([
            'service_id',
            'total_price',
            'start_date',
            'end_date',
            'client_id',
            'questions',
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }


    public function setDate($start, $end)
    {
        $date_from = Carbon::parse($start);

        $date_to = Carbon::parse($end);

        $daysDifference = $date_from->diffInDays($date_to);

        if ($daysDifference <= 1) {
            $daysDifference = 1;
        }

        if ($date_from->eq($date_to)) {
            $date_to->addDay();
        }


        if ($this->selected_service->time_type == \App\Models\Service::DAYS || $this->selected_service->schedule_type == \App\Models\Service::OPEN) {
            $interval = \Carbon\CarbonInterval::days(1);
        } else {
            $interval = \Carbon\CarbonInterval::minutes($this->selected_service->period_time ?? 60); // Get the interval based on duration
        }

        $timeSlotType = 'day';
        if ($this->selected_service->schedule_type != \App\Models\Service::OPEN && $this->selected_service->time_type == \App\Models\Service::HOUR) {

            $timeSlotType = \App\Models\Service::HOUR;
        }
        // $interval = \Carbon\CarbonInterval::days(1);
        // Loop through each day from startDate to endDate
        while ($date_from->lt($date_to)) {
            $slotStart = $date_from->clone();
            $slotEnd = $date_from->clone()->add($interval);
            // If slot end exceeds the end date, break out of the loop
            if ($slotEnd->gt($date_to)) {
                break;
            }

            // Check if the time slot is available using custom logic
            if ($timeSlotType == 'day' && !$this->selected_service->isTimeSlotAvailable($slotStart, $slotEnd, $timeSlotType)) {
                $this->start_date = null;
                $this->end_date = null;
                $this->times = [];
                $this->total_price = $this->selected_service->price;
                // $this->dispatch('reset-date');
                $this->validate([
                    'start_date'  => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
                    'end_date'  => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
                ], [
                    'start_date.required' => 'برجاء تعديل التاريخ'
                ]);
                $this->dispatch('fail', message: 'هذا التاريخ غير متاح : ' . $slotStart->toDateString());
                return;
            }
            // Move to the next time slot by adding the interval to the start date
            $date_from->add($interval);
        }


        $this->start_date = $start;
        $this->end_date = $end;

        $this->validate([
            'start_date'  => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
            'end_date'  => [Rule::when(condition: $this->selected_service && $this->selected_service->hasDateInputQuestions(), rules: ['required'], defaultRules: ['nullable']), 'date'],
        ]);

        if ($this->selected_service->time_type == \App\Models\Service::HOUR && $this->selected_service->schedule_type != \App\Models\Service::OPEN) {
            $this->times = $this->selected_service->availableTimes($start, $start)['times'];
        }

        $this->total_price = $this->total_price *  $daysDifference;
    }

    #[TranslatedTitle('Create Booking')]
    public function render()
    {

        $this->sendErrors();
        return view('livewire.dashboard.booking.create', [
            'services'   => \App\Models\Service::orderBy('order')
                ->get(),

        ]);
    }



    /**
     * Calculate the booking price based on the service && question data.
     *
     * @param  \App\Models\Service  $service
     * @param  array  $questions
     * @return float
     */
    public function getDate(): array
    {
        $has_date = false;
        $has_time = false;
        $date_from = null;
        $date_to = null;
        // Check if there's a date range question to adjust the price
        if ($this->start_date && $this->end_date) {
            $has_date = true;
            // $date_from = $this->start_date;
            $date_from = Carbon::parse($this->start_date); // Parse date as Carbon
            $date_to = Carbon::parse($this->end_date);     // Parse date as Carbon
            // $date_to = $question['value']['date_to'];
        }
        if ($this->select_time) {

            $has_time = true;

            // Split the value using the underscore (_) as the delimiter
            $times = explode('_', $this->select_time);

            // Get the first && second parts, && trim any extra spaces
            $time_from = isset($times[0]) ? trim($times[0]) : null; // e.g., "12:00 AM"
            $time_to = isset($times[1]) ? trim($times[1]) : null;   // e.g., "01:00 AM"
        }


        if ($has_time) {
            // Append the time to the date
            $date_from = $date_from->format('Y-m-d') . " " . $time_from;
            $date_to = $date_to->format('Y-m-d') . " " . $time_to;

            // Re-parse the combined date && time to Carbon for proper datetime h&&ling
            $date_from = Carbon::parse($date_from);
            $date_to = Carbon::parse($date_to);
        };

        return [$has_date, $date_from, $date_to];
    }
}
