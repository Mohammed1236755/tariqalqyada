<?php

namespace App\Http\Controllers\API\Vue;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\AdvertisementClick;
use App\Models\AdvertisementSeen;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Complaint;
use App\Models\Coupon;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Place;
use App\Models\Rating;
use App\Models\StatusClick;
use App\Models\StatusSeen;
use App\Models\Subscription;
use Bavix\Wallet\Models\Transaction;
use Carbon\Carbon;
use App\Models\Status as ModelsStatus;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;
use Illuminate\Support\Facades\Concurrency;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Point\Models\ClientPoint;

class ReportsController extends Controller
{
    protected $start_date;
    protected $end_date;
    protected $country_id = 0;
    protected $previousStartDate;
    protected $previousEndDate;
    protected $selectedSection;
    protected $perPage = 15;

    public function __construct()
    {
        $this->selectedSection = request()->query('selected_section', null);
        $this->country_id = request()->query('country_id', 0);
        $this->initializeDateRange();
    }

    public function clients()
    {
        $data = [
            'genderData' => collect(Client::genderReport($this->start_date, $this->end_date))->unique()->values()->toArray(),
            'trendData' => Client::dailyTrendCount($this->start_date, $this->end_date),
            // 'topCitiesData' => Client::topCitiesReport($this->start_date, $this->end_date),
            'cardsData' => [
                $this->createCard(__('Number of Clients'), Client::query()->when($this->country_id != 0, fn($q) => $q->where('country_id', $this->country_id))->without('media'), 'icon-profile-2user'),
                $this->createCard(__('Number of Active Clients'), Client::query()->when($this->country_id != 0, fn($q) => $q->where('country_id', $this->country_id))->whereStatus(Status::ACTIVE)->without('media'), 'icon-profile-tick'),
                $this->createCard(__('Number of Inactive Clients'), Client::query()->when($this->country_id != 0, fn($q) => $q->where('country_id', $this->country_id))->whereStatus(Status::INACTIVE)->without('media'), 'icon-profile-delete'),
                $this->createCard(__('Client Wallet Value'), Transaction::query()->when($this->country_id != 0, fn($q) => $q->whereHas('payable', fn($q) => $q->where('country_id', $this->country_id)))->where('confirmed', true)->without('media'), 'icon-wallet', '#', 'amount','created_at',false),
            ],
        ];
        return customResource(['data' => $data]);
    }

    // public function clients()
    // {
    //     // $results = Parallel::map([
    //     //     fn () => Client::genderReport($this->start_date, $this->end_date),
    //     //     fn () => Client::dailyTrendCount($this->start_date, $this->end_date),
    //     //     fn () => Client::topCitiesReport($this->start_date, $this->end_date),
    //     //     fn () => $this->createCard('عدد العملاء', Client::query()->without('media'), 'icon-profile-2user'),
    //     //     fn () => $this->createCard('عدد العملاء المفعلين', Client::whereStatus(Status::ACTIVE)->without('media'), 'icon-profile-tick'),
    //     //     fn () => $this->createCard('عدد العملاء الغير مفعلين', Client::whereStatus(Status::INACTIVE)->without('media'), 'icon-profile-delete'),
    //     //     fn () => $this->createCard('قيمة محافظ العملاء', Transaction::query()->where('confirmed', true)->without('media'), 'icon-wallet', '#', 'amount'),
    //     // ]);

    //     [$userCount, $orderCount] = Concurrency::run([
    //         fn () => DB::table('users')->count(),
    //         fn () => DB::table('orders')->count(),
    //     ]);
    //     dd($userCount, $orderCount);
    //     // $data = [
    //     //     'genderData' => collect($results[0])->unique()->values()->toArray(),
    //     //     'trendData' => $results[1],
    //     //     'topCitiesData' => $results[2],
    //     //     'cardsData' => [
    //     //         $results[3],
    //     //         $results[4],
    //     //         $results[5],
    //     //         $results[6],
    //     //     ],
    //     // ];

    //     // return customResource(['data' => $data]);
    // }


    public function bookings()
    {

        $current = [
            'payment'   => Booking::bookingsAmount($this->start_date, $this->end_date),
            'coupon'    => Booking::bookingsCouponAmount($this->start_date, $this->end_date),
            'tax'       => Booking::bookingsTaxAmount($this->start_date, $this->end_date),
        ];
        $previous = [
            'payment'   => Booking::bookingsAmount($this->previousStartDate, $this->previousEndDate),
            'coupon'    => Booking::bookingsCouponAmount($this->previousStartDate, $this->previousEndDate),
            'tax'       => Booking::bookingsTaxAmount($this->previousStartDate, $this->previousEndDate),
        ];

        $data = [
            'trendCountData' => Booking::TrendCount($this->start_date, $this->end_date),
            'trendArrivedCountData' => Booking::TrendCount($this->start_date, $this->end_date, Booking::ARRIVED),
            'trendTotalPricesData' => Booking::TrendTotalPrices($this->start_date, $this->end_date),
            'statistics' => [
                'total_sub' => $this->formatStatistic(__('Booking Value'), 'plus', 'fi-rr-receipt', $current['payment'], $previous['payment']),
                'coupon_value' => $this->formatStatistic(__('Discounts'), 'minus', 'fi-rr-ticket', $current['coupon'], $previous['coupon']),
                'total_with_coupon' => $this->formatStatistic(
                    __('Grand Total'),
                    'total',
                    'fi-rr-dollar',
                    $current['payment'] - $current['coupon'],
                    $previous['payment'] - $previous['coupon']
                ),
                'total_tax' => $this->formatStatistic(__('VAT'), 'plus', 'fi-rr-document', $current['tax'], $previous['tax']),
                'total_with_coupon_with_tax' => $this->formatStatistic(
                    __('Total Including VAT'),
                    'total',
                    'fi-rr-calculator',
                    $current['payment'] - $current['coupon'] + $current['tax'],
                    $previous['payment'] - $previous['coupon'] + $previous['tax']
                ),
            ],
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
        ];

        return customResource(['data' => $data]);
    }

    public function orders()
    {

        $current = [
            'payment'   => Order::ordersAmount($this->start_date, $this->end_date),
            'coupon'    => Order::ordersCouponAmount($this->start_date, $this->end_date),
            'tax'       => Order::ordersTaxAmount($this->start_date, $this->end_date),
        ];
        $previous = [
            'payment'   => Order::ordersAmount($this->previousStartDate, $this->previousEndDate),
            'coupon'    => Order::ordersCouponAmount($this->previousStartDate, $this->previousEndDate),
            'tax'       => Order::ordersTaxAmount($this->previousStartDate, $this->previousEndDate),
        ];


        $data = [
            'trendTotalPricesData' => Order::TrendTotalPrices($this->start_date, $this->end_date),
            'trendDeliveredCountData' => Order::TrendCount($this->start_date, $this->end_date, Order::DELIVERED),
            'trendCountData' => Order::TrendCount($this->start_date, $this->end_date),
            'statistics' => [
                'total_sub' => $this->formatStatistic(__('Total Orders'), 'plus', 'fi-rr-receipt', $current['payment'], $previous['payment']),
                'coupon_value' => $this->formatStatistic(__('Discounts'), 'minus', 'fi-rr-ticket', $current['coupon'], $previous['coupon']),
                'total_with_coupon' => $this->formatStatistic(
                    __('Grand Total'),
                    'total',
                    'fi-rr-dollar',
                    $current['payment'] - $current['coupon'],
                    $previous['payment'] - $previous['coupon']
                ),
                'total_tax' => $this->formatStatistic(__('VAT'), 'plus', 'fi-rr-document', $current['tax'], $previous['tax']),
                'total_with_coupon_with_tax' => $this->formatStatistic(
                    __('Total Including VAT'),
                    'total',
                    'fi-rr-calculator',
                    $current['payment'] - $current['coupon'] + $current['tax'],
                    $previous['payment'] - $previous['coupon'] + $previous['tax']
                ),
            ],
            'cardsData' => [
                $this->createCard(__('Order Value'), Order::without('media')->CountryId()->whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED]), 'icon-wallet','#','grand_total','created_at',false),
                $this->createCard(
                    __('Number of Completed Orders'),
                    Order::without('media')->CountryId()->whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])
                        ->whereShippingStatus(Order::DELIVERED),
                    'icon-calendar-tick'
                ),
                $this->createCard(
                    __('Number of Current Orders'),
                    Order::without('media')->CountryId()->whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])
                        ->whereShippingStatus(Order::NEW),
                    'icon-calendar'
                ),
                $this->createCard(
                    __('Number of Canceled Orders'),
                    Order::without('media')->CountryId()->whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])
                        ->whereShippingStatus(Order::SHIPPING_CANCELED),
                    'icon-calendar-remove'
                ),
            ],
        ];

        return customResource(['data' => $data]);
    }

    public function subscriptions()
    {



        $current = [
            'payment'   => Subscription::subscriptionsAmount($this->start_date, $this->end_date),
            'coupon'    => 0,
            'tax'       => Subscription::subscriptionsTaxAmount($this->start_date, $this->end_date),
        ];
        $previous = [
            'payment'   => Subscription::subscriptionsAmount($this->previousStartDate, $this->previousEndDate),
            'coupon'    => 0,
            'tax'       => Subscription::subscriptionsTaxAmount($this->previousStartDate, $this->previousEndDate),
        ];


        $data = [
            'TrendTotalSubscriptionsPrices' => Membership::getAllMembershipsWithSubscriptionTrends($this->start_date, $this->end_date),
            'statistics' => [
                'total_sub' => $this->formatStatistic(__('Total Subscriptions'), 'plus', 'fi-rr-receipt', $current['payment'], $previous['payment']),
                'coupon_value' => $this->formatStatistic(__('Discounts'), 'minus', 'fi-rr-ticket', $current['coupon'], $previous['coupon']),
                'total_with_coupon' => $this->formatStatistic(
                    __('Grand Total'),
                    'total',
                    'fi-rr-dollar',
                    $current['payment'] - $current['coupon'],
                    $previous['payment'] - $previous['coupon']
                ),
                'total_tax' => $this->formatStatistic(__('VAT'), 'plus', 'fi-rr-document', $current['tax'], $previous['tax']),
                'total_with_coupon_with_tax' => $this->formatStatistic(
                    __('Total Including VAT'),
                    'total',
                    'fi-rr-calculator',
                    $current['payment'] - $current['coupon'] + $current['tax'],
                    $previous['payment'] - $previous['coupon'] + $previous['tax']
                ),
            ],
            'cardsData' => [],
        ];

        foreach (Membership::with('packages')->get() as $key => $value) {

            $data['cardsData'][] = $this->createCard(__('Membership') .' ' . str_replace('عضوية', '', $value->name), Subscription::whereIn('package_id', $value->packages->pluck('id'))->CountryId()->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED]), 'icon-crown-2', '#',);
        }
        return customResource(['data' => $data]);
    }

    public function advertisements()
    {
        $data = [
            'cardsData' => [
                $this->createCard(__('Total Ad Views'), StatusSeen::query()->without('media'), 'icon-eye'),
                $this->createCard(__('Total Ad Clicks'), StatusClick::query()->without('media'), 'icon-mouse-circle'),
                $this->createCard(__('Total Story Views'), AdvertisementSeen::query()->without('media'), 'icon-eye'),
                $this->createCard(__('Total Story Clicks'), AdvertisementClick::query()->without('media'), 'icon-mouse-circle'),
            ],
        ];

        return customResource(['data' => $data]);
    }

    public function places()
    {
        $data = [
            'trendData' => Rating::dailyTrendCount($this->start_date, $this->end_date),
            'cardsData' => [
                $this->createCard(__('Places'), Place::query()->without('media'), 'icon-award', route('places.index')),
                $this->createCard(__('Reviews'), Rating::query()->without('media'), 'icon-star', route('ratings.index')),
                $this->createCard(__('Complaints'), Complaint::query()->without('media'), 'icon-warning-2', route('complaints.index')),
            ],
        ];

        return customResource(['data' => $data]);
    }

    public function points()
    {
        $data = [
            'trendData' => ClientPoint::dailyTrendCount($this->start_date, $this->end_date),
            'cardsData' => [
                $this->createCard(
                    __('Total Points'),
                    ClientPoint::query()
                        ->when($this->country_id != 0, function ($query) {
                            return $query->whereHas('client', function ($q) {
                                $q->where('country_id', $this->country_id);
                            });
                        }),
                    'icon-award',
                    route('points.clients.index'),
                    'points'
                ),

                $this->createCard(__('Number of Members with Points'), Client::query()->when($this->country_id != 0, fn($q) => $q->where('country_id', $this->country_id))->without('media')->has('pointsRelation'), 'icon-award', route('points.clients.index')),
                $this->createCard(__('Number of Coupons'), Coupon::query()->where('model_name','client')->without('media'), 'icon-ticket-discount', route('points.coupons.index')),
            ],
        ];

        return customResource(['data' => $data]);
    }


    public function subscriptionsDailyTrendAmount()
    {

        $data = [
            'trendData' => Subscription::dailyTrendAmount(),
        ];

        return customResource(['trendData' => $data['trendData']]);
    }

    public function ordersDailyTrendCount()
    {

        $data = [
            'trendData' => Order::TrendCount(),
        ];

        return customResource(['trendData' => $data['trendData']]);
    }

    public function bookingTrendTotalPrices()
    {

        $data = [
            'trendData' => Booking::TrendTotalPrices($this->start_date, $this->end_date),
        ];

        return customResource(['trendData' => $data['trendData']]);
    }

    public function bookingTrendCount()
    {

        $data = [
            'trendData' => Booking::TrendCount($this->start_date, $this->end_date),
        ];

        return customResource(['trendData' => $data['trendData']]);
    }


    private function initializeDateRange()
    {
        $currentStart = Carbon::parse('2020-01-01T00:00:02');

        $currentEnd = Carbon::now();
        $this->start_date = request()->query('start_date', $currentStart->toDateString());
        $this->end_date = request()->query('end_date', $currentEnd->toDateString());
        $dateDifference = $currentStart->diffInDays($currentEnd);

        $this->previousStartDate = $currentStart->copy()->subDays($dateDifference);
        $this->previousEndDate = $currentEnd->copy()->subDays($dateDifference);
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

    private function formatStatistic($title, $type, $icon, $current, $previous)
    {
        return [
            'title' => $title,
            'type' => $type,
            'icon' => $icon,
            'value' => to_fixed($current),
            'previous_value' => to_fixed($previous),
            'percent' => to_fixed($this->calculatePercentChange($current, $previous)),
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

    protected function calculatePercentChange($current, $previous)
    {
        return round((($current - $previous) / max($previous, 1)) * 100, 2);
    }


    public function getSubscriptions()
    {
        // Fetch subscriptions with eager loading and filters
        $subscriptions = Subscription::latest()
            ->with('client')
            ->CountryId()
            ->whereNotIn('status', [
                Subscription::CANCELED,
                Subscription::REVIEW,
                Subscription::DECLINED,
                Subscription::UNPAIED,
            ])
            ->whereBetween('created_at', [
                $this->start_date,
                Carbon::parse($this->end_date)->addDay(),
            ])
            ->paginate($this->perPage);

        // Transform the subscriptions into the desired format
        $data = [
            'data' => $subscriptions->map(function ($model) {
                return [
                    'client' => $model->client
                        ? '<a href="' . route('clients.show', $model->client) . '">' . $model->client->name . '</a>'
                        : 'حساب محذوف (' . $model->client_id . ')',
                    'total' => $model->totalAmount() . '<i class="icon-currency-sar"></i>',
                    'paymentMethod' => '<span class="paymentTypeImg"><img src="' . $model->paymentMethodImage() . '" width="' . $model->paymentImageWidth() . '"></span>',
                ];
            }),
            'current_page' => $subscriptions->currentPage(),
            'last_page' => $subscriptions->lastPage(),
        ];

        return $data;
    }

    public function getAdvertisements()
    {
        $advertisements = Advertisement::withCount([
            'advertisementSeens as seens_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
            'advertisementClicks as clicks_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
        ])
            ->orderBy('seens_count', 'desc') // Sort by seens_count (or clicks_count)
            ->orderBy('clicks_count', 'desc')->paginate($this->perPage);

        $data = [
            'data' => $advertisements->map(function ($item) {
                return [
                    'client' => [
                        'type' => 'image',
                        'value' =>
                        $item->thumbnail() ??
                            ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
                    ],
                    'tyoe' => $item->type == 'bannar'
                        ? '<span class="badge badge-success">بنر</span>'
                        : '<span class="badge badge-info">بوب اب</span>',
                    'seens_count' => to_fixed($item->seens_count),
                    'clicks_count' => to_fixed($item->clicks_count),
                    'visible' => $item->visible
                        ? '<span class="badge badge-success">فعال</span>'
                        : '<span class="badge badge-danger">غير فعال</span>',
                ];
            }),
            'current_page' => $advertisements->currentPage(),
            'last_page' => $advertisements->lastPage(),
        ];

        return $data;
    }

    public function status()
    {
        $ModelsStatus = ModelsStatus::withCount([
            'statusSeens as seens_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
            'statusClicks as clicks_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
        ])
            ->orderBy('seens_count', 'desc') // Sort by seens_count
            ->orderBy('clicks_count', 'desc') // Secondary sort by clicks_count
            ->paginate($this->perPage);

        $data = [
            'data' => $ModelsStatus->map(function ($item) {
                return [
                    'client' => [
                        'type' => 'image',
                        'value' =>
                        $item->thumbnail() ??
                            ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
                    ],
                    'seens_count' => to_fixed($item->seens_count),
                    'clicks_count' => to_fixed($item->clicks_count),
                    'visible' => $item->visible
                        ? '<span class="badge badge-success">فعال</span>'
                        : '<span class="badge badge-danger">غير فعال</span>',
                ];
            }),
            'current_page' => $ModelsStatus->currentPage(),
            'last_page' => $ModelsStatus->lastPage(),
        ];

        return $data;
    }

    public function getPlaces()
    {
        $places = Place::withCount([
            'ratings as ratings_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            }
        ]) // Sort by seens_count
            ->withAvg('ratings as avg_stars', 'stars') // Calculate the average of stars
            ->orderBy('ratings_count', 'desc') // Secondary sort by clicks_count
            // ->orderBy('total_rate_db', 'desc') // Secondary sort by clicks_count
            ->paginate($this->perPage);


        // Transform the places into the desired format
        $data = [
            'data' => $places->map(function ($item) {
                return [
                    'client' => [
                        'type' => 'image',
                        'value' =>
                        $item->thumbnail() ??
                            ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
                    ],
                    'name' => $item->name,
                    'ratings_count' => to_fixed($item->ratings_count),
                    'rating' => '<span class="d-flex align-items-center gap-05"><span wire:ignore class="rate-yo" data-value="' . ($item->avg_stars ? round(truncatedNumber($item->avg_stars ?? 0), 1) : 0) . '"></span>
                                                            <span>
                                                                ( ' . ($item->avg_stars ? round(truncatedNumber($item->avg_stars ?? 0), 1) : 0) . ' )
                                                            </span></span>',
                ];
            }),
            'current_page' => $places->currentPage(),
            'last_page' => $places->lastPage(),
        ];

        return $data;
    }

    public function clientsMustRating()
    {
        $clients = Client::withCount([
            'ratings as ratings_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            }
        ]) // Sort by seens_count
            ->CountryId()
            ->orderBy('ratings_count', 'desc') // Order by ratings count
            ->paginate($this->perPage);



        $data = [
            'data' => $clients->map(function ($item) {
                return [
                    'client' => [
                        'type' => 'image',
                        'value' =>
                        $item->thumbnail() ??
                            ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                    ],
                    'name' => ($item->isVerified()
                        ? '<img alt="user" src="' . asset('/dashboard_assets/assets/images/user/verify.png') . '"
                            width="20" data-toggle="tooltip" data-placement="top"
                            title="" data-original-title="مستخدم موثوق"> '
                        : '') . $item->name,

                    'ratings_count' => to_fixed($item->ratings_count),
                ];
            }),
            'current_page' => $clients->currentPage(),
            'last_page' => $clients->lastPage(),
        ];

        return $data;
    }

    public function clientsMustPointing()
    {
        $clients = Client::withSum([
            'points as points_count' => function ($query) {
                $query->whereBetween('client_point.created_at', [
                    $this->start_date,
                    Carbon::parse($this->end_date)->endOfDay() // Ensure the end date includes the entire day
                ])->whereHas('point', function ($q) {
                    $q->whereNotIn('key', [
                        'affiliate-point',
                        'settlement-point',
                        'settlement-affiliate-point',
                        'client-affiliate-point',
                        'remove-point'
                    ]);
                });// Explicitly sum the `points.points` column
            }
        ],'points') // Sort by seens_count
            ->CountryId()
            ->orderBy('points_count', 'desc') // Order by ratings count
            ->paginate($this->perPage);



        $data = [
            'data' => $clients->map(function ($item) {
                return [
                    'client' => [
                        'type' => 'image',
                        'value' =>
                        $item->thumbnail() ??
                            ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                    ],
                    'name' => ($item->isVerified()
                        ? '<img alt="user" src="' . asset('/dashboard_assets/assets/images/user/verify.png') . '"
                            width="20" data-toggle="tooltip" data-placement="top"
                            title="" data-original-title="مستخدم موثوق"> '
                        : '') . $item->name,

                    'points_count' => to_fixed($item->points_count),
                ];
            }),
            'current_page' => $clients->currentPage(),
            'last_page' => $clients->lastPage(),
        ];

        return $data;
    }


    public function getOrders()
    {
        $model = Order::with([
            'client'    => fn($query) => $query->select('id', 'name')->without('media'),
            'products'  => fn($query) => $query->without('media'),
            'coupon',
            'city.country',
            'shipping' => fn($query) => $query->select('id', 'name')->without('media')
        ])
            ->CountryId()
            ->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->whereNotIn('status', [\App\Models\Order::UNPAIED, \App\Models\Order::CANCELED])->latest('id')->paginate($this->perPage);

        $data = [
            'data' => $model->map(function ($item) {
                return [
                    'client' => $item->client ? '<a href="' . route('clients.show', $item->client) . '">' . $item->client->name . '</a>' : 'حساب محذوف (' . $item->client_id . ')',
                    'total' => $item->totalAmount() . '<i class="icon-currency-sar"></i>',
                    'daysLeft' => $item->daysLeft() . ' يوم',
                ];
            }),
            'current_page' => $model->currentPage(),
            'last_page' => $model->lastPage(),
        ];

        return $data;
    }

    public function latestSubscriptionsExpire()
    {
        $model = Subscription::where('expire_date', '>', Carbon::now()) // Not expired yet
            ->where('expire_date', '<=', Carbon::now()->addDays(90)) // Expires within 90 days
            ->orWhereBetween('expire_date', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->with('client')
            ->CountryId()
            ->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED])
            ->orderBy('expire_date', 'asc')->paginate($this->perPage);

        $data = [
            'data' => $model->map(function ($item) {
                return [
                    'client' => $item->client ? '<a href="' . route('clients.show', $item->client) . '">' . $item->client->name . '</a>' : 'حساب محذوف (' . $item->client_id . ')',
                    'total' => $item->totalAmount() . '<i class="icon-currency-sar"></i>',
                    'daysLeft' => $item->daysLeft() . ' يوم',
                ];
            }),
            'current_page' => $model->currentPage(),
            'last_page' => $model->lastPage(),
        ];

        return $data;
    }


    public function latestSubscriptionsExpired()
    {
        $model = Subscription::where(function ($query) {
            $query->where('expire_date', '<', Carbon::now()) // Expired
                ->orWhere('status', Subscription::CANCELED); // Or status is canceled
        })
            ->whereBetween('expire_date', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->with('client')
            ->CountryId()
            ->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED])
            ->orderBy('expire_date', 'asc')->paginate($this->perPage);

        $data = [
            'data' => $model->map(function ($item) {
                return [
                    'client' => $item->client ? '<a href="' . route('clients.show', $item->client) . '">' . $item->client->name . '</a>' : 'حساب محذوف (' . $item->client_id . ')',
                    'total' => $item->totalAmount() . '<i class="icon-currency-sar"></i>',
                    'expireDateFormated' => $item->expireDateFormated(),
                ];
            }),
            'current_page' => $model->currentPage(),
            'last_page' => $model->lastPage(),
        ];

        return $data;
    }



    public function print()
    {

        $sectionPermissions = [
            'clients' => ['client_report'],
            'bookings' => ['booking_report'],
            'orders' => ['order_report'],
            'subscriptions' => ['subscription_report'],
            'advertisements' => ['advertisement_report'], // Multiple permissions
            'places' => ['place_report'], // Multiple permissions
            'points' => ['point_report'],
        ];

        // Check if the user has the required permission for the selectSed section
        $requiredPermission = $sectionPermissions[$this->selectedSection] ?? null;

        // Check if the user has at least one required permission for the selected section
        $requiredPermissions = $sectionPermissions[$this->selectedSection] ?? null;

        if ($requiredPermissions && !collect($requiredPermissions)->contains(fn($permission) => checkPermission($permission))) {
            $permissionNames = collect($requiredPermissions)
                ->map(fn($permission) => __('roles_tr.permissions.' . implode('_', array_slice(explode('_', $permission), 0, -1))) . ' ' . __('roles_tr.' . explode('_', $permission)[1]))
                ->join(' أو '); // Combine multiple permissions with "or" for display

            $this->dispatch('fail', message: permissiondeniedMessage($permissionNames));
            return;
        }

        $oMerger = PDFMerger::init();

        $pdfFiles = [];

        $generalSettings = generalSettings();

        $loaders = [
            'clients' => 'clients',
            'bookings' => 'bookings',
            'orders' => 'orders',
            'subscriptions' => 'subscriptions',
            'advertisements' => 'advertisements',
            'places' => 'places',
            'points' => 'points',
        ];

        $loader = $loaders[$this->selectedSection] ?? null;
        $cards = isset($this->$loader()['data']['data']['cardsData']) ? $this->$loader()['data']['data']['cardsData'] : [];
        $statistics = isset($this->$loader()['data']['data']['statistics']) ? $this->$loader()['data']['data']['statistics'] : [];

        $html = view('pdf.report', compact('generalSettings', 'statistics', 'cards'))->render();


        return $html;
    }
}
