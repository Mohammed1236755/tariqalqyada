<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Subscription;
use App\Traits\DateFilter;
use Carbon\Carbon;

class ShowReports extends Component
{
    use DateFilter;

    public $sections = [
        'clients_chart' => 'العملاء',
        'clients_genders_chart' => 'جنس العملاء',
        'clients_cities_chart' => 'اكثر المدن تسجيلاً',
        'bookings_total_prices_chart' => 'الحجوزات',
        'bookings_count_chart' => 'عدد الحجوزات',
        'bookings_arrived_count_chart' => 'عدد الحجوزات المكتملة',
        'orders_total_prices_chart' => 'الطلبات',
        'orders_count_chart' => 'عدد الطلبات',
        'orders_delivered_count_chart' => 'عدد الطلبات المكتملة',
        'subscriptions_total_prices_chart' => 'الاشتركات',
        'bookings_statistics' => 'تقرير الحجوزات',
        'subscriptions_statistics' => 'تقرير الاشتركات',
        'orders_statistics' => 'تقرير الطلبات',
    ];


    public $chart;
    public $data = [];

    public $selectedSection = 'clients';
    public $orders = [];
    public $subscriptions = [];


    public function mount()
    {


        $start_date = Carbon::now()->startOfYear()->toDateString();
        $end_date = Carbon::now()->toDateString();

        $this->start_date = request()->query('start_date', $start_date);
        $this->end_date = request()->query('end_date', $end_date);

        $this->loadData();
    }

    public function setSectionFilter($section)
    {


        $this->js("$('#PageLoader').fadeIn(800);");
        $this->selectedSection = $section;
        $this->dispatch('update-url',
            url : route('reports.show',['chart' => $this->chart]) . '?start_date=' . $this->start_date . '&end_date=' . $this->end_date
        );
        $this->loadData();
        $this->js("$('#PageLoader').fadeOut(800);");
    }

    private function loadData()
    {
        switch ($this->chart) {
            case 'clients_chart':
                $this->loadClientsChartData();
                break;
            case 'clients_genders_chart':
                $this->loadClientsGendersChartData();
                break;
            case 'clients_cities_chart':
                $this->loadClientsCitiesChartData();
                break;
            case 'bookings_total_prices_chart':
                $this->bookingsTotalPricesChartData();
                break;
            case 'bookings_count_chart':
                $this->bookingsCountChartData();
                break;
            case 'bookings_arrived_count_chart':
                $this->bookingsArrivedCountChartData();
                break;
            case 'orders_total_prices_chart':
                $this->ordersTotalPricesChartData();
                break;
            case 'orders_count_chart':
                $this->ordersCountChartData();
                break;
            case 'orders_delivered_count_chart':
                $this->ordersDeliveredCountChartData();
                break;
            case 'subscriptions_total_prices_chart':
                $this->subscriptionsTotalPricesChartData();
            case 'subscriptions_statistics':
                $this->subscriptionsStatisticsData();
            case 'bookings_statistics':
                $this->bookingsStatisticsData();
                break;
        }
    }

    private function loadClientsChartData()
    {
        $data = Client::dailyTrendCount($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data ,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'العملاء',
        );
    }

    private function loadClientsGendersChartData()
    {
        $data = Client::genderReport($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  @json_decode(json_encode(collect($data)->unique()->values()->toArray())) ,
            chartId : $this->chart,
            type : 'pie',
            var : 'count',
            label : 'name',
            title : 'جنس العملاء',
        );
    }

    private function loadClientsCitiesChartData()
    {
        $data = Client::topCitiesReport($this->start_date , $this->end_date);


        foreach ($data as $key => $value) {
            $value->name_ar = json_decode($value->country_name)->ar . ' : ' . json_decode($value->city_name)->ar;
        }

        $this->dispatch('updateCharts', data:  $data ,
            chartId : $this->chart,
            type : 'pie',
            var : 'count',
            label : 'name_ar',
            title : 'اكثر المدن تسجيلاً',
        );
    }

    private function bookingsTotalPricesChartData()
    {

        $data = Booking::TrendTotalPrices($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data ,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'الحجوزات',
        );
    }

    private function bookingsArrivedCountChartData()
    {
        $data = Booking::TrendCount($this->start_date , $this->end_date,Booking::ARRIVED);
        $this->dispatch('updateCharts', data:  $data,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'عدد الحجوزات المكتملة',
        );
    }



    private function bookingsCountChartData()
    {
        $data = Booking::TrendCount($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'عدد الحجوزات',
        );
    }



    private function ordersTotalPricesChartData()
    {

        $data = Order::TrendTotalPrices($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data ,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'الطلبات',
        );
    }

    private function ordersDeliveredCountChartData()
    {
        $data = Order::TrendCount($this->start_date , $this->end_date,Order::DELIVERED);
        $this->dispatch('updateCharts', data:  $data,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'عدد الطلبات المكتملة',
        );
    }

    private function subscriptionsTotalPricesChartData()
    {

        $data = Membership::getAllMembershipsWithSubscriptionTrends($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data,
            chartId : $this->chart,
            type : 'multi_area',
            varObject : 'membership.name.ar',
            dataObject : 'trend_data',
            var : 'aggregate',
            labelObject : 'trend_data',
            label : 'date',
            title : 'عدد الطلبات المكتملة',
        );
    }


    private function subscriptionsStatisticsData()
    {

        $this->data = [
            'total_sub' => [
                'title' => 'اجمالي المبيعات',
                'type'  => 'plus',
                'value' => $total_payment = Subscription::subscriptionsAmount($this->start_date , $this->end_date)
            ],
            'coupon_value' => [
                'title' => 'اجمالي الخصومات',
                'type'  => 'minus',
                'value' => $total_coupon = 0
            ],
            'total_with_coupon' => [
                'title' => 'الاجمالي',
                'type'  => 'total',
                'value' =>  $total_payment - $total_coupon
            ],
            'total_tax' => [
                'title' => 'اجمالي الضريبة المضافة',
                'type'  => 'plus',
                'value' => $total_tax = Subscription::subscriptionsTaxAmount($this->start_date , $this->end_date)
            ],
            'total_with_coupon_with_tax' => [
                'title' => 'الاجمالي شامل الضريبة المضافة',
                'type'  => 'total',
                'value' =>  $total_payment - $total_coupon + $total_tax
            ],
        ];

    }

    private function bookingsStatisticsData()
    {

        $this->data = [
            'total_sub' => [
                'title' => 'اجمالي المبيعات',
                'type'  => 'plus',
                'value' => $total_payment = Booking::bookingsAmount($this->start_date , $this->end_date)
            ],
            'coupon_value' => [
                'title' => 'اجمالي الخصومات',
                'type'  => 'minus',
                'value' => $total_coupon = Booking::bookingsCouponAmount($this->start_date , $this->end_date)
            ],
            'total_with_coupon' => [
                'title' => 'الاجمالي',
                'type'  => 'total',
                'value' =>  $total_payment - $total_coupon
            ],
            'total_tax' => [
                'title' => 'اجمالي الضريبة المضافة',
                'type'  => 'plus',
                'value' => $total_tax = Booking::bookingsTaxAmount($this->start_date , $this->end_date)
            ],
            'total_with_coupon_with_tax' => [
                'title' => 'الاجمالي شامل الضريبة المضافة',
                'type'  => 'total',
                'value' =>  $total_payment - $total_coupon + $total_tax
            ],
        ];

    }



    private function ordersCountChartData()
    {
        $data = Order::TrendCount($this->start_date , $this->end_date);
        $this->dispatch('updateCharts', data:  $data,
            chartId : $this->chart,
            type : 'area',
            var : 'aggregate',
            label : 'date',
            title : 'عدد الطلبات',
        );
    }

    #[TranslatedTitle('Reports')]
    public function render()
    {
        return view('livewire.dashboard.show-reports');
    }
}
