<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Booking;
use Illuminate\Support\Carbon;

class Home extends Component
{
    public $start_date;
    public $start_date_sub_days;
    public $end_date;
    public $previousStartDate;
    public $previousEndDate;

    public function mount()
    {

        $this->start_date_sub_days = Carbon::now()->subDays(9);

        $this->start_date = Carbon::now()->startOfMonth(); // First day of the current month (00:00:00)
        $this->end_date = Carbon::now();

        $dateDifference = $this->start_date->diffInDays($this->end_date);

        $this->previousStartDate = $this->start_date->copy()->subDays($dateDifference);
        $this->previousEndDate = $this->end_date->copy()->subDays($dateDifference);
    }

    #[TranslatedTitle('Dashboard')]
    public function render()
    {


        return view('livewire.dashboard.home', [
            'orders'    => collect(),

            'subscriptions' => collect(),

            'memberships'   => collect(),

            'cardsData' => [
                $this->createCard(__('Booking Value'), Booking::without('media')->CountryId()->whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED]), 'icon-wallet', '#', 'price','created_at',false),
                $this->createCard(
                    __('Number of Completed Bookings'),
                    Booking::without('media')->CountryId()->whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])
                        ->whereArrivedStatus(Booking::ARRIVED),
                    'icon-calendar-tick'
                ),
                $this->createCard(
                    __('Number of Current Bookings'),
                    Booking::without('media')->CountryId()->whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])
                        ->whereArrivedStatus(Booking::PENDING),
                    'icon-calendar'
                ),
                $this->createCard(
                    __('Number of Canceled Bookings'),
                    Booking::without('media')->CountryId()->whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])
                        ->whereArrivedStatus(Booking::BOOKING_CANCELED),
                    'icon-calendar-remove'
                ),
            ],
            'services_count'   => \App\Models\Service::without('media')->count(),
            // 'bookings_count'   => \App\Models\Booking::without('media')->payedOrView()->count(),
            // 'bookings_total'   => \App\Models\Booking::without('media')->payedOrView()->sum('price'),
            'orders_total'   => 0,
            'orders_count'   => 0,
            'coupons_count'   => \App\Models\Coupon::where('model_name', 'booking')->count(),
            'contact_count'   => \App\Models\Contact::count(),
        ]);
    }



    protected function calculatePercentChange($current, $previous)
    {
        return round((($current - $previous) / max($previous, 1)) * 100, 2);
    }

    private function createCard($title, $query, $icon, $url = '#', $type = 'count', $date_colomn = 'created_at', $isCount = true)
    {

        $stats = $this->calculateCountNew($query, $type, $date_colomn);

        return [
            'title' => $title,
            'amount' => !$isCount && $type != 'count',
            'count' => to_fixed(round($stats['count'])),
            'percentChange' => to_fixed(round($stats['percentChange'])),
            'icon' => $icon,
            'url' => $url,
        ];
    }

    protected function calculateCountNew($query, $type = 'count', $dateColumn = 'created_at')
    {

        $field = $type === 'count' ? '1' : $type; // Use 1 for counting rows, or the column name for summing.


        $aggregates = $query->selectRaw("
            SUM(CASE WHEN DATE($dateColumn) BETWEEN ? AND ? THEN $field ELSE 0 END) as current,
            SUM(CASE WHEN DATE($dateColumn) BETWEEN ? AND ? THEN $field ELSE 0 END) as previous
        ", [
            $this->start_date,
            $this->end_date,
            $this->previousStartDate,
            $this->previousEndDate,
        ])
            ->first();

        $current = $aggregates->current ?? 0;
        $previous = $aggregates->previous ?? 0;
        return [
            'count' => $current,
            'percentChange' => $this->calculatePercentChange($current, $previous),
        ];
    }
}
