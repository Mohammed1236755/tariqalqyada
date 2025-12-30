<?php

namespace App\Livewire\Dashboard;

use App\Enums\Status;
use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Advertisement;
use App\Models\AdvertisementClick;
use App\Models\AdvertisementSeen;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Complaint;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Place;
use App\Models\Rating;
use App\Models\Status as ModelsStatus;
use App\Models\StatusClick;
use App\Models\StatusSeen;
use App\Models\Subscription;
use App\Traits\DateFilter;
use Carbon\Carbon;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;
use PDF;
use Illuminate\Support\Str;


class Reports extends Component
{

    use DateFilter, WithPagination;

    public $sections = [];

    public $selectedSection;
    public $loadOrders = false;
    public $cardsData = [];
    public $genderData = [];
    public $previousEndDate;
    public $ordersStatistics = [];
    public $countries_id_list = [];
    public $previousStartDate;
    public $bookingsStatistics = [];
    public $subscriptionsStatistics = [];
    public $perPage = 5;


    public function mount()
    {
        $start_date = Carbon::now()->startOfYear()->toDateString();

        $end_date = Carbon::now()->toDateString();

        $this->countries_id_list = globalizationSettings()->countries;

        $this->start_date = request()->query('start_date', $start_date);

        $this->end_date = request()->query('end_date', $end_date);

        $this->initializeSections();
    }


    public function initializeSections()
    {
        $permissions = [
            ['permissions' => ['client_report'], 'section' => 'clients', 'icon' => 'icon-profile-2user'],
            ['permissions' => ['booking_report'], 'section' => 'bookings', 'icon' => 'icon-calendar-tick'],
            // ['permissions' => ['order_report'], 'section' => 'orders', 'icon' => 'icon-box'],
            // ['permissions' => ['subscription_report'], 'section' => 'subscriptions', 'icon' => 'icon-card'],
            // ['permissions' => ['advertisement_report'], 'section' => 'advertisements', 'icon' => 'icon-note-2'],
            // ['permissions' => ['place_report'], 'section' => 'places', 'icon' => 'icon-award'],
            // ['permissions' => ['point_report'], 'section' => 'points', 'icon' => 'icon-moneys'],
        ];

        foreach ($permissions as $data) {
            // Check if the user has any of the specified permissions
            foreach ($data['permissions'] as $permission) {
                if (checkPermission($permission)) {
                    $this->sections[$data['section']] = $data['icon'];

                    // Set selected section only if not already set
                    if (empty($this->selectedSection)) {
                        $this->selectedSection = request()->query('selectedSection', $data['section']);
                    }

                    // Break out of the loop once the section is added
                    break;
                }
            }
        }
    }


    public function loadMore()
    {
        $this->perPage += 5;
    }

    public function setSectionFilter($section)
    {

        $this->loadOrders = false;
        $this->selectedSection = $section;
        $this->cardsData = [];
        $this->ordersStatistics = [];
        $this->genderData = [];
        $this->bookingsStatistics = [];
        $this->subscriptionsStatistics = [];

        $this->dispatch(
            'update-url',
            url: route('reports') . '?start_date=' . $this->start_date . '&end_date=' . $this->end_date . '&selectedSection=' . $section
        );
        // $this->loadData();
    }

    public function loadData()
    {
        $this->calculateDateRangeForPreviousPeriod();

        $loaders = [
            'clients' => 'loadClientsData',
            'bookings' => 'loadBookingsData',
            'orders' => 'loadOrdersData',
            'subscriptions' => 'loadSubscriptionsData',
            'advertisements' => 'loadAdvertisementsData',
            'places' => 'loadPlacesData',
        ];

        if (isset($loaders[$this->selectedSection])) {
            $this->{$loaders[$this->selectedSection]}();
        }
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
            'clients' => null,
            'bookings' => 'bookingsStatistics',
            'orders' => 'ordersStatistics',
            'subscriptions' => 'subscriptionsStatistics',
            'advertisements' => null,
            'places' => null,
        ];

        $bookingsStatistics = $this->bookingsStatistics;
        $ordersStatistics = $this->ordersStatistics;
        $subscriptionsStatistics = $this->subscriptionsStatistics;
        // Resolve the loader
        $loader = $loaders[$this->selectedSection] ?? null;

        $pdfFilePath = storage_path('app/merger') . Str::random(30) . '.pdf';
        $statistics = $loader ? $this->$loader : null;
        $cards = $this->cardsData;

        $html = view('pdf.report', compact('generalSettings', 'statistics', 'cards'))->render();
        $this->dispatch(
            'print',
            html: $html
        );
        return;
        // PDF::loadView('pdf.report', compact('generalSettings', 'statistics', 'cards'))->save($pdfFilePath);
        // Render the PDF

        // Show the PDF in the browser

        // $oMerger->addPDF($pdfFilePath, 'all');
        // array_push($pdfFiles, $pdfFilePath);

        // $oMerger->merge();

        // $directory = storage_path('app/public/reports');

        // if (!file_exists($directory)) {
        //     mkdir($directory, 0755, true);
        // }

        // $oMerger->save($path = storage_path('app/public/reports/' . Str::random(30) . '.pdf'));

        // foreach ($pdfFiles as $file) {
        //     unlink($file);
        // }

        // return response()->download($path)->deleteFileAfterSend();
    }

    #[Computed]
    public function subscriptions()
    {
        return Subscription::latest()->with('client')->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED])->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()])->paginate($this->perPage, ['*'], 'subscriptions_page');
    }

    #[Computed]
    public function advertisements()
    {
        return Advertisement::withCount([
            'advertisementSeens as seens_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
            'advertisementClicks as clicks_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
        ])
            ->orderBy('seens_count', 'desc') // Sort by seens_count (or clicks_count)
            ->orderBy('clicks_count', 'desc')->paginate($this->perPage, ['*'], 'advertisements_page');
    }

    #[Computed]
    public function status()
    {
        return ModelsStatus::withCount([
            'statusSeens as seens_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
            'statusClicks as clicks_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            },
        ])
            ->orderBy('seens_count', 'desc') // Sort by seens_count
            ->orderBy('clicks_count', 'desc') // Secondary sort by clicks_count
            ->paginate($this->perPage, ['*'], 'status_page');
    }

    #[Computed]
    public function places()
    {
        return Place::withCount([
            'ratings as ratings_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            }
        ]) // Sort by seens_count
            ->withAvg('ratings as avg_stars', 'stars') // Calculate the average of stars
            ->orderBy('ratings_count', 'desc') // Secondary sort by clicks_count
            // ->orderBy('total_rate_db', 'desc') // Secondary sort by clicks_count
            ->paginate($this->perPage, ['*'], 'places_page');
    }

    #[Computed]
    public function clientsMustRating()
    {
        return Client::withCount([
            'ratings as ratings_count' => function ($query) {
                $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
            }
        ]) // Sort by seens_count
            ->orderBy('ratings_count', 'desc') // Order by ratings count
            ->paginate($this->perPage, ['*'], 'rating_clients_page');
    }


    #[Computed]
    public function orders()
    {
        return Order::with([
            'client'    => fn($query) => $query->select('id', 'name')->without('media'),
            'products'  => fn($query) => $query->without('media'),
            'coupon',
            'city.country',
            'shipping' => fn($query) => $query->select('id', 'name')->without('media')
        ])
            ->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->whereNotIn('status', [\App\Models\Order::UNPAIED, \App\Models\Order::CANCELED])->latest('id')->take(10)->get();

        // return ModelsStatus::withCount([
        //     'statusSeens as seens_count' => function ($query) {
        //         $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
        //     },
        //     'statusClicks as clicks_count' => function ($query) {
        //         $query->whereBetween('created_at', [$this->start_date, Carbon::parse($this->end_date)->addDay()]);
        //     },
        // ])
        // ->orderBy('seens_count', 'desc') // Sort by seens_count
        // ->orderBy('clicks_count', 'desc') // Secondary sort by clicks_count
        // ->paginate($this->perPage, ['*'], 'status_page');
    }

    #[Computed]
    public function latestSubscriptionsExpire()
    {
        return Subscription::where('expire_date', '>', Carbon::now()) // Not expired yet
            ->where('expire_date', '<=', Carbon::now()->addDays(90)) // Expires within 90 days
            ->orWhereBetween('expire_date', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->with('client')
            ->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED])
            ->orderBy('expire_date', 'asc')->paginate($this->perPage, ['*'], 'latestSubscriptionsExpire_page');
    }


    #[Computed]
    public function latestSubscriptionsExpired()
    {
        return Subscription::where(function ($query) {
            $query->where('expire_date', '<', Carbon::now()) // Expired
                ->orWhere('status', Subscription::CANCELED); // Or status is canceled
        })
            ->whereBetween('expire_date', [$this->start_date, Carbon::parse($this->end_date)->addDay()]) // Filter by start_date and end_date
            ->with('client')
            ->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED])
            ->orderBy('expire_date', 'asc')->paginate($this->perPage, ['*'], 'latestSubscriptionsExpired_page');
    }


    private function loadAdvertisementsData()
    {

        $cacheKey = $this->generateCacheKey('advertisements');
        // $data = cache()->remember($cacheKey, 0, function () {
        $total_status_seens = $this->calculateCountNew(StatusSeen::query());
        $total_status_clicks = $this->calculateCountNew(StatusClick::query());
        $total_advertisement_seens = $this->calculateCountNew(AdvertisementSeen::query());
        $total_advertisement_clicks = $this->calculateCountNew(AdvertisementClick::query());
        $data['cardsData'] = collect([
            [
                'permission' => 'view_advertisement',
                'title' => 'اجمالي مشاهدات للاعلانات',
                'count' => $total_advertisement_seens['count'],
                'percentChange' => $total_advertisement_seens['percentChange'],
                'icon' => 'icon-eye',
            ],
            [
                'permission' => 'view_advertisement',
                'title' => 'اجمالي النقرات للاعلانات',
                'count' => $total_advertisement_clicks['count'],
                'percentChange' => $total_advertisement_clicks['percentChange'],
                'icon' => 'icon-mouse-circle',
            ],
            [
                'permission' => 'view_status',
                'title' => 'اجمالي مشاهدات الحالات',
                'count' => $total_status_seens['count'],
                'percentChange' => $total_status_seens['percentChange'],
                'icon' => 'icon-eye',
            ],
            [
                'permission' => 'view_status',
                'title' => 'اجمالي النقرات للحالات',
                'count' => $total_status_clicks['count'],
                'percentChange' => $total_status_clicks['percentChange'],
                'icon' => 'icon-mouse-circle',
            ],
        ])
            ->filter(function ($card) {
                // Check if the user has the required permission
                return checkPermission($card['permission']);
            })
            ->map(function ($card) {
                // Remove the 'permission' key for cleaner data
                unset($card['permission']);
                return $card;
            })
            ->values()
            ->toArray();


        // foreach (Membership::get() as $key => $value) {


        // }
        // $data['TrendTotalSubscriptionsPrices'] = Membership::getAllMembershipsWithSubscriptionTrends($this->start_date, $this->end_date);
        //     return $data;
        // });

        $this->cardsData = $data['cardsData'];


        // $this->dispatch('updateSubscriptionCharts', TrendTotalSubscriptionsPrices: $TrendTotalSubscriptionsPrices);
    }

    private function loadPlacesData()
    {

        $cacheKey = $this->generateCacheKey('places');
        // $data = cache()->remember($cacheKey, 0, function () {
        $total_places = $this->calculateCountNew(Place::query());
        $total_ratings = $this->calculateCountNew(Rating::query());
        $total_clients = $this->calculateCountNew(Client::query());
        $total_complaints = $this->calculateCountNew(Complaint::query());
        $data['cardsData'] = collect([
            [
                'permission' => 'view_place',
                'title' => 'الكائنات',
                'count' => $total_places['count'],
                'percentChange' => $total_places['percentChange'],
                'icon' => 'icon-award',
            ],
            [
                'permission' => 'view_rating',
                'title' => 'التقييمات',
                'count' => $total_ratings['count'],
                'percentChange' => $total_ratings['percentChange'],
                'icon' => 'icon-star',
            ],
            // [
            //     'permission' => 'view_client',
            //     'title' => 'عدد المستخدمين',
            //     'count' => $total_clients['count'],
            //     'percentChange' => $total_clients['percentChange'],
            //     'icon' => 'icon-eye',
            // ],
            [
                'permission' => 'view_complaint',
                'title' => 'الشكاوي',
                'count' => $total_complaints['count'],
                'percentChange' => $total_complaints['percentChange'],
                'icon' => 'icon-warning-2',
            ],
        ])
            ->filter(function ($card) {
                // Check if the user has the required permission
                return checkPermission($card['permission']);
            })
            ->map(function ($card) {
                // Remove the 'permission' key for cleaner data
                unset($card['permission']);
                return $card;
            })
            ->values()
            ->toArray();


        // foreach (Membership::get() as $key => $value) {


        // }
        // $data['TrendTotalSubscriptionsPrices'] = Membership::getAllMembershipsWithSubscriptionTrends($this->start_date, $this->end_date);
        //     return $data;
        // });
        $data['trendData'] = Rating::dailyTrendCount($this->start_date, $this->end_date);

        $this->cardsData = $data['cardsData'];
        $this->dispatch(
            'updatePlaceCharts',
            trendData: $data['trendData'],
        );

        // $this->dispatch('updateSubscriptionCharts', TrendTotalSubscriptionsPrices: $TrendTotalSubscriptionsPrices);
    }

    private function loadSubscriptionsData()
    {

        $cacheKey = $this->generateCacheKey('subscriptions');
        // $data = cache()->remember($cacheKey, 0, function () {
        $data['subscriptionsStatistics'] = [
            'total_sub' => [
                'title' => 'إجمالي الاشتراكات',
                'type'  => 'plus',
                'icon' => 'fi-rr-receipt',
                'value' => $total_payment = Subscription::subscriptionsAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_payment = Subscription::subscriptionsAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_payment, $previous_total_payment),
            ],
            'coupon_value' => [
                'title' => 'الخصومات',
                'type'  => 'minus',
                'icon' => 'fi-rr-ticket',
                'value' => $total_coupon = 0,
                'previous_value' => $previous_total_coupon = 0,
                'percent' => $this->calculatePercentChange($total_coupon, $previous_total_coupon),
            ],
            'total_with_coupon' => [
                'title' => 'الاجمالي',
                'type'  => 'total',
                'icon' => 'fi-rr-dollar',
                'value' =>  $total_payment - $total_coupon,
                'previous_value' => $previous_total_payment - $previous_total_coupon,
                'percent' => $this->calculatePercentChange($total_payment - $total_coupon, $previous_total_payment - $previous_total_coupon),
            ],
            'total_tax' => [
                'title' => 'ضريبة القيمة المضافة',
                'type'  => 'plus',
                'icon' => 'fi-rr-document',
                'value' => $total_tax = Subscription::subscriptionsTaxAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_tax = Subscription::subscriptionsTaxAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_tax, $previous_total_tax),
            ],
            'total_with_coupon_with_tax' => [
                'title' => 'الاجمالي شامل ضريبة القيمة المضافة',
                'type'  => 'total',
                'icon' => 'fi-rr-calculator',
                'value' =>  $total_payment - $total_coupon + $total_tax,
                'previous_value' =>  $previous_total_payment - $previous_total_coupon + $previous_total_tax,
                'percent' => $this->calculatePercentChange($total_payment - $total_coupon + $total_tax, $previous_total_payment - $previous_total_coupon + $previous_total_tax),
            ],
        ];
        $data['cardsData'] = [];
        foreach (Membership::get() as $key => $value) {

            $total = $this->calculateCount($value->subscriptions()->whereNotIn('status', [Subscription::CANCELED, Subscription::REVIEW, Subscription::DECLINED, Subscription::UNPAIED]), 'count', 'subscriptions.created_at');
            $data['cardsData'][] =  [
                'title' => ' عضوية ' . str_replace('عضوية', '', $value->name),
                'count' => $total['count'], // wallet->balanceFloat
                'percentChange' => $total['percentChange'], // wallet->balanceFloat
                'icon' => 'icon-crown-2',
            ];
        }
        $data['TrendTotalSubscriptionsPrices'] = Membership::getAllMembershipsWithSubscriptionTrends($this->start_date, $this->end_date);
        //     return $data;
        // });

        $this->subscriptionsStatistics = $data['subscriptionsStatistics'];
        $this->cardsData = $data['cardsData'];
        $TrendTotalSubscriptionsPrices = $data['TrendTotalSubscriptionsPrices'];
        // dd($TrendTotalSubscriptionsPrices);


        $this->dispatch('updateSubscriptionCharts', TrendTotalSubscriptionsPrices: $TrendTotalSubscriptionsPrices);
    }

    private function loadClientsData()
    {

        // $cacheKey = $this->generateCacheKey('clients');
        // $data = cache()->remember($cacheKey, 0, function () {

        $data['genderData'] = Client::genderReport($this->start_date, $this->end_date);
        $data['trendData'] = Client::dailyTrendCount($this->start_date, $this->end_date);
        $data['topCitiesData'] = Client::topCitiesReport($this->start_date, $this->end_date);

        $clients_total = $this->calculateCountNew(Client::query());
        $active_clients_total = $this->calculateCountNew(Client::whereStatus(Status::ACTIVE));

        $inactive_clients_total = $this->calculateCountNew(Client::whereStatus(Status::INACTIVE));

        // $totalWalletBalance = $this->calculateCount(Client::leftjoin('wallets', function ($join) {
        //     $join->on('clients.id', '=', 'wallets.holder_id')
        //         ->where('wallets.holder_type', '=', Client::class);
        // }), 'wallets.balance', 'clients.created_at');

        $totalWalletBalance =  $this->calculateCountNew(\Bavix\Wallet\Models\Transaction::query()->where('confirmed', true), 'amount');

        $data['cardsData'] = [
            [
                'title' => 'عدد العملاء',
                'count' => $clients_total['count'],
                'percentChange' => $clients_total['percentChange'],
                'icon' => 'icon-profile-2user',
            ],
            [
                'title' => 'عدد العملاء المفعلين',
                'count' => $active_clients_total['count'],
                'percentChange' => $active_clients_total['percentChange'],
                'icon' => 'icon-profile-tick',
            ],
            [
                'title' => 'عدد العملاء الغير مفعلين',
                'count' => $inactive_clients_total['count'],
                'percentChange' => $inactive_clients_total['percentChange'],
                'icon' => 'icon-profile-delete',
            ],
            [
                'title' => 'قيمة محافظ العملاء',
                'amount' => true,
                'count' =>  to_fixed($totalWalletBalance['count']), // wallet->balanceFloat
                'percentChange' => $totalWalletBalance['percentChange'],
                'icon' => 'icon-wallet',
            ]
        ];
        //     return $data;
        // });

        $this->genderData = $data['genderData'];
        $this->cardsData = $data['cardsData'];

        $this->dispatch(
            'updateClientCharts',
            trendData: $data['trendData'],
            topCitiesData: $data['topCitiesData'],
            genderData: collect($data['genderData'])->unique()->values()->toArray()
        );

        // $this->dispatch('updateClientCharts', trendData: $trendData, topCitiesData: $topCitiesData, genderData: @json_decode(json_encode(collect($this->genderData)->unique()->values()->toArray())));
    }

    private function loadBookingsData()
    {

        $cacheKey = $this->generateCacheKey('bookings');
        // $data = cache()->remember($cacheKey, 0, function () {
        $data['trendTotalPricesData'] = Booking::TrendTotalPrices($this->start_date, $this->end_date);
        $data['trendCountData'] = Booking::TrendCount($this->start_date, $this->end_date);
        $data['trendArrivedCountData'] = Booking::TrendCount($this->start_date, $this->end_date, Booking::ARRIVED);




        $data['bookingsStatistics'] = [
            'total_sub' => [
                'title' => 'إجمالي الحجوزات',
                'type'  => 'plus',
                'icon' => 'fi-rr-receipt',
                'value' => $total_payment = Booking::bookingsAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_payment = Booking::bookingsAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_payment, $previous_total_payment),
            ],
            'coupon_value' => [
                'title' => 'الخصومات',
                'type'  => 'minus',
                'icon' => 'fi-rr-ticket',
                'value' => $total_coupon = Booking::bookingsCouponAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_coupon = Booking::bookingsCouponAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_coupon, $previous_total_coupon),
            ],
            'total_with_coupon' => [
                'title' => 'الاجمالي',
                'type'  => 'total',
                'icon' => 'fi-rr-dollar',
                'value' =>  $total_with_coupon = $total_payment - $total_coupon,
                'previous_value' => $previous_total_with_coupon =  $previous_total_payment - $previous_total_coupon,
                'percent' => $this->calculatePercentChange($total_with_coupon, $previous_total_with_coupon),
            ],
            'total_tax' => [
                'title' => 'ضريبة القيمة المضافة',
                'type'  => 'plus',
                'icon' => 'fi-rr-document',
                'value' => $total_tax = Booking::bookingsTaxAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_tax = Booking::bookingsTaxAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_tax, $previous_total_tax),
            ],
            'total_with_coupon_with_tax' => [
                'title' => 'الاجمالي شامل ضريبة القيمة المضافة',
                'type'  => 'total',
                'icon' => 'fi-rr-calculator',
                'value' =>  $total_with_coupon_with_tax = $total_payment - $total_coupon + $total_tax,
                'previous_value' => $previous_total_with_coupon_with_tax =  $previous_total_payment - $previous_total_coupon + $previous_total_tax,
                'percent' => $this->calculatePercentChange($total_with_coupon_with_tax, $previous_total_with_coupon_with_tax),
            ],
        ];

        $total_payment = $this->calculateCountNew(Booking::whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED]), 'price');
        $bookings_total = $this->calculateCountNew(Booking::whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])->whereArrivedStatus(Booking::ARRIVED));
        $active_bookings_total = $this->calculateCountNew(Booking::whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])->whereArrivedStatus(Booking::PENDING));
        $inactive_bookings_total = $this->calculateCountNew(Booking::whereNotIn('status', [Booking::REVIEW, Booking::DECLINED, Booking::UNPAIED, Booking::CANCELED])->whereArrivedStatus(Booking::BOOKING_CANCELED));

        $data['cardsData'] = [
            [
                'title' => 'قيمة الحجوزات',
                'amount' => true,
                'count' => to_fixed($total_payment['count']), // wallet->balanceFloat
                'percentChange' => $total_payment['percentChange'], // Adjust dynamically
                'icon' => 'icon-wallet',
            ],
            [
                'title' => 'عدد الحجوزات المكتملة',
                'count' => $bookings_total['count'],
                'percentChange' => $bookings_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-calendar-tick',
            ],
            [
                'title' => 'عدد الحجوزات الحالية',
                'count' => $active_bookings_total['count'],
                'percentChange' => $active_bookings_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-calendar',
            ],
            [
                'title' => 'عدد الحجوزات الملغية',
                'count' => $inactive_bookings_total['count'],
                'percentChange' => $inactive_bookings_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-calendar-remove',
            ]
        ];
        //     return $data;
        // });

        $trendTotalPricesData = $data['trendTotalPricesData'];
        $trendCountData = $data['trendCountData'];
        $trendArrivedCountData = $data['trendArrivedCountData'];

        $this->bookingsStatistics = $data['bookingsStatistics'];
        $this->cardsData = $data['cardsData'];

        $this->dispatch('updateBookingCharts', trendTotalPricesData: $trendTotalPricesData, trendCountData: $trendCountData, trendArrivedCountData: $trendArrivedCountData);
    }

    private function loadOrdersData()
    {
        $cacheKey = $this->generateCacheKey('orders');

        // $data = cache()->remember($cacheKey, 0, function () {


        $data['trendTotalPricesData'] = Order::TrendTotalPrices($this->start_date, $this->end_date);

        $data['trendCountData'] = Order::TrendCount($this->start_date, $this->end_date);
        $data['trendDeliveredCountData'] = Order::TrendCount($this->start_date, $this->end_date, Order::DELIVERED);

        $data['ordersStatistics'] = [
            'total_sub' => [
                'title' => 'اجمالي الطلبات',
                'type'  => 'plus',
                'icon' => 'fi-rr-receipt',
                'value' => $total_payment = Order::ordersAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_payment = Order::ordersAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_payment, $previous_total_payment),
            ],
            'coupon_value' => [
                'title' => 'الخصومات',
                'type'  => 'minus',
                'icon' => 'fi-rr-ticket',
                'value' => $total_coupon = Order::ordersCouponAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_coupon = Order::ordersCouponAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_coupon, $previous_total_coupon),
            ],
            'total_with_coupon' => [
                'title' => 'الاجمالي',
                'type'  => 'total',
                'icon' => 'fi-rr-dollar',
                'value' =>  $total_with_coupon = $total_payment - $total_coupon,
                'previous_value' =>  $previous_total_with_coupon = $previous_total_payment - $previous_total_coupon,
                'percent' => $this->calculatePercentChange($total_with_coupon, $previous_total_with_coupon),
            ],
            'total_tax' => [
                'title' => 'ضريبة القيمة المضافة',
                'type'  => 'plus',
                'icon' => 'fi-rr-document',
                'value' => $total_tax = Order::ordersTaxAmount($this->start_date, $this->end_date),
                'previous_value' => $previous_total_tax = Order::ordersTaxAmount($this->previousStartDate, $this->previousEndDate),
                'percent' => $this->calculatePercentChange($total_tax, $previous_total_tax),
            ],
            'total_with_coupon_with_tax' => [
                'title' => 'الاجمالي شامل ضريبة القيمة المضافة',
                'type'  => 'total',
                'icon' => 'fi-rr-calculator',
                'value' =>  $total_with_coupon_with_tax = $total_payment - $total_coupon + $total_tax,
                'previous_value' => $previous_total_with_coupon_with_tax =  $previous_total_payment - $previous_total_coupon + $previous_total_tax,
                'percent' => $this->calculatePercentChange($total_with_coupon_with_tax, $previous_total_with_coupon_with_tax),
            ],
        ];


        $orders_total = $this->calculateCountNew(Order::whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED]));
        $done_orders_total = $this->calculateCountNew(Order::whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])->whereShippingStatus(Order::DELIVERED));
        $active_orders_total = $this->calculateCountNew(Order::whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])->whereShippingStatus(Order::NEW));
        $inactive_orders_total = $this->calculateCountNew(Order::whereNotIn('status', [Order::REVIEW, Order::DECLINED, Order::UNPAIED, Order::CANCELED])->whereShippingStatus(Order::SHIPPING_CANCELED));

        $data['cardsData'] = [
            [
                'title' => 'الطلبات',
                'count' => $orders_total['count'],
                'percentChange' => $orders_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-box',
            ],
            [
                'title' => 'الطلبات المكتملة',
                'count' => $done_orders_total['count'],
                'percentChange' => $done_orders_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-box-tick',
            ],
            [
                'title' => 'الطلبات الحالية',
                'count' => $active_orders_total['count'],
                'percentChange' => $active_orders_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-box-time',
            ],
            [
                'title' => 'الطلبات الملغية',
                'count' => $inactive_orders_total['count'],
                'percentChange' => $inactive_orders_total['percentChange'], // Adjust dynamically
                'icon' => 'icon-box-remove',
            ]
        ];

        //     return $data;
        // });

        $trendTotalPricesData = $data['trendTotalPricesData'];
        $trendCountData = $data['trendCountData'];
        $trendDeliveredCountData = $data['trendDeliveredCountData'];
        // $this->orders = $data['orders'];
        $this->loadOrders = true;
        $this->ordersStatistics = $data['ordersStatistics'];
        $this->cardsData = $data['cardsData'];

        $this->dispatch('updateOrdersCharts', trendTotalPricesData: $trendTotalPricesData, trendCountData: $trendCountData, trendDeliveredCountData: $trendDeliveredCountData);
    }

    protected function calculateCount($query, $type = 'count', $date_colomn = 'created_at')
    {
        if ($type == 'count') {
            // Current period count
            $currentCount = $query->clone()
                ->when($this->start_date, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '>=', \Carbon\Carbon::parse($this->start_date));
                })
                ->when($this->end_date, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '<=', \Carbon\Carbon::parse($this->end_date));
                })->count();

            // Previous period count
            $previousCount = $query->clone()
                ->when($this->previousStartDate, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '>=', \Carbon\Carbon::parse($this->previousStartDate));
                })
                ->when($this->previousEndDate, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '<=', \Carbon\Carbon::parse($this->previousEndDate));
                })->count();
        } else {
            // Current period count
            $currentCount = $query->clone()
                ->when($this->start_date, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '>=', \Carbon\Carbon::parse($this->start_date));
                })
                ->when($this->end_date, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '<=', \Carbon\Carbon::parse($this->end_date));
                })->sum($type);

            // Previous period count
            $previousCount = $query->clone()
                ->when($this->previousStartDate, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '>=', \Carbon\Carbon::parse($this->previousStartDate));
                })
                ->when($this->previousEndDate, function ($query) use ($date_colomn) {
                    $query->whereDate($date_colomn, '<=', \Carbon\Carbon::parse($this->previousEndDate));
                })->sum($type);
        }

        // Calculate percent change
        $percentChange = $this->calculatePercentChange($currentCount, $previousCount);

        return [
            'count' => $currentCount,
            'percentChange' => $percentChange,
        ];
    }

    protected function calculateCountNew($query, $type = 'count', $date_colomn = 'created_at')
    {
        if ($type == 'count') {
            $counts = $query
                ->selectRaw("
                SUM(CASE
                    WHEN DATE($date_colomn) BETWEEN ? AND ? THEN 1
                    ELSE 0
                END) as current_count,
                SUM(CASE
                    WHEN DATE($date_colomn) BETWEEN ? AND ? THEN 1
                    ELSE 0
                END) as previous_count
            ", [
                    $this->start_date,
                    $this->end_date,
                    $this->previousStartDate,
                    $this->previousEndDate
                ])
                ->first();


            // Extract counts
            $currentCount = $counts->current_count ?? 0;
            $previousCount = $counts->previous_count ?? 0;
        } else {
            $sums = $query
                ->selectRaw("
                SUM(CASE
                    WHEN DATE($date_colomn) BETWEEN ? AND ? THEN $type
                    ELSE 0
                END) as current_sum,
                SUM(CASE
                    WHEN DATE($date_colomn) BETWEEN ? AND ? THEN $type
                    ELSE 0
                END) as previous_sum
            ", [
                    $this->start_date,
                    $this->end_date,
                    $this->previousStartDate,
                    $this->previousEndDate
                ])
                ->first();

            // Extract sums
            $currentCount = $sums->current_sum ?? 0;
            $previousCount = $sums->previous_sum ?? 0;
        }



        // Calculate percent change
        $percentChange = $this->calculatePercentChange($currentCount, $previousCount);

        return [
            'count' => $currentCount,
            'percentChange' => $percentChange,
        ];
    }

    protected function generateCacheKey(string $section): string
    {
        return sprintf(
            'reports:%s:%s:%s',
            $section,
            $this->start_date,
            $this->end_date
        );
    }

    public function refreshData()
    {
        // Clear the cache for the selected section
        cache()->forget($this->generateCacheKey($this->selectedSection));

        // Reload the data for the selected section
        $this->loadData();

        // Dispatch a notification or event to inform the user
        $this->dispatch('close-modals', message: 'Data refreshed successfully for ' . $this->selectedSection);
    }


    public function calculateDateRangeForPreviousPeriod()
    {
        // Calculate the date range for the previous period

        $start_date = Carbon::parse($this->start_date);
        $end_date = Carbon::parse($this->end_date);

        $diffInDays = $start_date->diffInDays($end_date);
        $this->previousStartDate = $start_date->copy()->subDays($diffInDays);
        $this->previousEndDate = $end_date->copy()->subDays($diffInDays);
    }

    protected function calculatePercentChange($current, $previous)
    {

        // Round down current and previous to the nearest multiple of 1000
        $current = $this->roundDownToNearest($current, 1000);
        $previous = $this->roundDownToNearest($previous, 1000);


        if ($previous <= 0) {
            return round((($current) / 1), 0);
        }


        return round((($current - $previous) / $previous) * 100, 0);
    }


    /**
     * Round a number down to the nearest multiple of the specified value.
     *
     * @param int|float $number
     * @param int $multiple
     * @return int
     */
    protected function roundDownToNearest($number, $multiple)
    {
        return floor($number / $multiple) * $multiple;
    }
    #[TranslatedTitle('Reports')]
    public function render()
    {
        return view('livewire.dashboard.reports');
    }
}
