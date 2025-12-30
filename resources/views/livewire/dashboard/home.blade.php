<div id="vue-app" class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" style="margin-top: -44px;">
    <div class="kt-content normal kt-grid__item kt-grid__item--fluid" id="kt_content">

        {{-- <div class="kt-subheader-title">
            @can('view_booking')
                <h3 class="kt-subheader__title mb-3 mt-3">{{ __('Bookings') }}</h3>
            @endcan
        </div> --}}
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-8">
                        @can('view_subscription')
                            <div wire:ignore="" class="card mini-chart-item mb-0">
                                <div wire:ignore="" class="card-body p-0">

                                    <div class="summery_card vertical">

                                        <div class="main-statics">
                                            <div class="main-chart-title">
                                                <h6>
                                                    {{-- <span> 🎉 </span> --}}
                                                    <span><i class="icon-graph custom-icon"></i></span>
                                                    {{ __('Monthly Summary') }}
                                                    {{ now()->locale(app()->getLocale())->translatedFormat('M') }}
                                                    {{ now()->locale(app()->getLocale())->translatedFormat('Y') }}
                                                </h6>

                                            </div>
                                            <div
                                                class="statics-items {{ !count($cardsData) ? 'no-memberships' : '' }}">
                                                @forelse ($cardsData as $item)
                                                    <div class="item">
                                                        <div class="icon">
                                                            <i class="icon-personalcard"></i>
                                                        </div>
                                                        <div class="content">
                                                            <div class="content_text">
                                                                {{ $item['title'] }}
                                                                <div class="content_number">
                                                                    {{ $item['count'] }}
                                                                    @if ($item['amount'])
                                                                    <i class="icon-currency-sar"></i>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="col-md-12 note note-info">
                                                        <div class="alert-danger custom">
                                                            <span class="fi-rr-info ml-2"></span>
                                                            {{ __('No Information Available') }}
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                            <div class="statics-more">
                                                <a href="{{ route('reports') }}" class="more-arrow">
                                                    {{ __('Show More') }}
                                                    <i
                                                        @if (app()->getLocale() == 'ar') class="fi-rr-angle-left" @else
                                                        class="fi-rr-angle-right" @endif></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="main-chart">

                                            <api-chart start_date="{{$start_date_sub_days->format('Y-m-d')}}" end_date="{{$end_date->format('Y-m-d')}}" color="{{ getChartHexaColor() }}" :is-transparent="true"
                                                api-url="report/bookingTrendCount" />
                                            {{-- <div id="subscriptions_chart" height="100"></div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endcan

                    </div>
                    <div class="col-md-4">
                        @can('view_subscription')
                        <div wire:ignore class="card mini-chart-item mb-0">
                            <div wire:ignore="" class="card-body">
                                <div class="top_sub_head">
                                    <h3 class="mb-4">{{ __('Quick Statistics') }}</h3>

                                </div>
                                @php
                                function getPercentData($current, $previous) {
                                    if ($previous == 0) {
                                        return [
                                            'formatted' => '100',
                                            'isUp' => true,
                                            'class' => 'text-success',
                                            'color' => '#28a745',
                                            'transform' => 'rotate(0)'
                                        ];
                                    }

                                    $change = (($current - $previous) / $previous) * 100;
                                    $formatted = number_format($change, 2, '.', ',');
                                    $isUp = $change > 0;

                                    return [
                                        'formatted' => $formatted,
                                        'isUp' => $isUp,
                                        'class' => $isUp ? 'text-success' : 'text-danger',
                                        'color' => $isUp ? '#28a745' : '#f1556c',
                                        'transform' => $isUp ? 'rotate(0)' : 'rotate(180deg)'
                                    ];
                                }
                            @endphp
                            @foreach ([
                                // ['route' => 'bookings.index', 'icon' => 'icon-wallet', 'title' => __('Booking Value'), 'value' => to_fixed($bookings_total), 'previous' => 0, 'permission' => 'view_booking'],
                                // ['route' => 'bookings.index', 'icon' => 'icon-note-add', 'title' => __('Number of Bookings'), 'value' => to_fixed($bookings_count), 'previous' => 0, 'permission' => 'view_booking'],
                                ['route' => 'services.index', 'icon' => 'icon-note-favorite', 'title' => __('Number of Services'), 'value' => to_fixed($services_count), 'previous' => 0, 'permission' => 'view_service'],
                                ['route' => 'coupons.index', 'icon' => 'icon-ticket-discount', 'title' => __('Coupons'), 'value' => to_fixed($coupons_count), 'previous' => 0, 'permission' => 'view_coupon', 'params' => ['model_name' => 'booking']],
                                ['route' => 'contacts.index', 'icon' => 'icon-call-calling', 'title' => __('Contacts'), 'value' => to_fixed($contact_count), 'previous' => 0, 'permission' => 'view_contact']
                            ] as $card)
                                @can($card['permission'])
                                    <a  href="{{ route($card['route'], $card['params'] ?? []) }}" class="home-statics-card">
                                        <div class="icon">
                                            <i class="{{ $card['icon'] }}"></i>
                                        </div>
                                        <div class="inner">
                                            <h4 class="title">
                                                {{ $card['title'] }}

                                            </h4>
                                            <h3 class="counter title">
                                                <span>{{ $card['value'] }}</span>
                                            </h3>
                                        </div>
                                        <span class="go-arrow-icon">
                                            <i class="fi-rr-angle-left"></i>
                                        </span>
                                    </a>
                                @endcan
                            @endforeach
                            </div>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>


        </div>
    </div>
    {{-- <div class="kt-content normal kt-grid__item kt-grid__item--fluid pb-0 pt-0" id="kt_content">


        <div class="row">



        </div>
    </div> --}}
    @can('view_booking')
        <div class="kt-content normal kt-grid__item kt-grid__item--fluid pt-0" id="kt_content">

            <div wire:ignore="" class="card mini-chart-item">
                <div wire:ignore="" class="card-body">

                    <h3 class="mb-4">
                        {{ __('Bookings') }}
                    </h3>


                    <api-chart  type="area"  start_date="{{$start_date_sub_days->format('Y-m-d')}}" end_date="{{$end_date->format('Y-m-d')}}" color="{{ getChartHexaColor() }}"
                        :is-transparent="true" :is-payment="true"  api-url="report/bookingTrendTotalPrices" />
{{--
                    <api-chart color="#560dc4" type="area" :is-transparent="true"
                        api-url="report/ordersDailyTrendCount" /> --}}

                    {{-- <div id="orders_chart" height="100"></div> --}}

                </div>
            </div>

        </div>
    @endcan

</div>
@push('css')
    <style>
        .mini-chart-item {
            padding-bottom: 0;
        }

        .latest-subscriptions .table thead th {
            padding: 1.7rem 0.5rem
        }

        .latest-subscriptions .table th,
        .latest-subscriptions .table td {
            font-size: 0.9rem;
        }

        .apex-main-container {
            height: auto !important;
        }
    </style>
@endpush

@push('js')
    {{-- <script>
    var sales_by_days_days = [
        @foreach (\App\Models\Subscription::dailyTrendAmount() as $item)
            "{{ $item->date }}",
        @endforeach
    ];

    var sales_by_days_count = [{
        name: 'الاشتراكات',
        data: [
            @foreach (\App\Models\Subscription::dailyTrendAmount() as $item)
                {{ $item->aggregate }},
            @endforeach
        ]
    }];

    // Determine columnWidth based on the number of data points
    var columnWidth = sales_by_days_days.length < 3 ? '50%' : '33%';

    // Chart Total
    var options_subscriptions = {
        chart: {
            height: 250,
            type: "bar",
            fontFamily: "IBM Plex Sans Arabic",
            toolbar: {
                show: false
            },
            zoom: {
                enabled: false // Disables zooming on the chart
            },
            selection: {
                enabled: false // Disables selection on the chart
            }
        },
        grid: {
            show: false,
            padding: {
                top: 0,
                bottom: 0,
                left: 0
            }
        },
        dataLabels: {
            enabled: false
        },
        series: sales_by_days_count,
        title: {
            text: '',
            align: 'left',
            offsetY: 0,
            offsetX: 75,
            style: {
                fontWeight: '600'
            }
        },
        tooltip: {
            enabled: true,
            theme: '{{ modeStatus() }}',
            marker: {
                show: false // Hides the tooltip dot
            },
            y: {
                formatter: function(val) {
                    return val + '  <i class="icon-currency-sar"></i>';
                }
            }
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'left',
            offsetY: 5,
            offsetX: 20,
            show: true,
        },
        colors: ['{{ getChartHexaColor() }}'],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: columnWidth, // Dynamically set columnWidth
                endingShape: 'rounded', // Optional: Ensures the bar ends are rounded
                borderRadiusApplication: 'around',
                borderRadius: 5, // Adjust this value to control the roundness
            }
        },
        fill: {
            opacity: 1
        },
        yaxis: {
            show: false,
            reversed: false,
            labels: {
                formatter: function(val) {
                    return val + '  <i class="icon-currency-sar"></i>';
                }
            },
            axisBorder: {
                show: false,
                color: '#e1e3e6',
                offsetX: 37,
            },
        },
        xaxis: {
            tickPlacement: 'on',
            categories: sales_by_days_days,
            truncate: false,
            color: ['#1f5f6b'],
            labels: {
                rotate: 0,
                style: {
                    fontSize: '9px',
                    colors: '#560dc4',
                }
            },
            axisTicks: {
                show: false
            },
            axisBorder: {
                show: true
            },
            border: {
                show: false
            }
        },
        states: {
            hover: {
                filter: {
                    type: 'none' // Disables hover effect
                }
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 370,
                },
                title: {
                    align: 'left',
                    offsetY: 10,
                    offsetX: 100,
                },
            },
        }]
    };
</script>

<script>
    jQuery(document).ready(function() {
            // console.log('navigated.',
            // window.vue);

            if (window.vueInstance) {
                window.vueInstance.$destroy();
                console.log('Vue instance destroyed.');
            }

            var subscriptions_chart_element = document.querySelector("#subscriptions_chart");
            var subscriptions_chart = new ApexCharts(subscriptions_chart_element, options_subscriptions);
            if (subscriptions_chart_element) {
                subscriptions_chart_element.innerHTML = '';
                subscriptions_chart.render();
            }
        });
</script> --}}

    {{--
<script>
    var orders_by_days_days = [
        @foreach (\App\Models\Order::dailyTrendCount() as $item)
             "{{ $item->date }}",
        @endforeach
    ];
        var orders_by_days_count = [{
            name: 'الطلبات',
            data: [
                @foreach (\App\Models\Order::dailyTrendCount() as $item)
                    {{ $item->aggregate}},
                @endforeach
            ]
        }];

        // Chart Total
        var options_orders = {
            chart: {
                height: 350,
                type: "area",
                fontFamily: "IBM Plex Sans Arabic",
                toolbar: {
                    show: false
                },
            },
            grid: {
                show: false,
                padding: {
                    top: 0,
                    bottom: 20,
                    left: 50
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
            },
            series: orders_by_days_count,
            title: {
                text: 'الإجمالي',
                align: 'left',
                offsetY: 0,
                offsetX: 75,
                style: {
                    fontWeight: '600'
                }
            },
            tooltip: {
                theme: '{{ modeStatus() }}',
                enabled: true,
                y: {
                    formatter: function(value) {
                        return number_format_short(value);
                    }
                }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'left',
                offsetY: 5,
                offsetX: 20,
                show: true,
            },
            colors: ['#560dc4'],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    gradientToColors: ['#F9DD4C'], // Use your gradient colors here
                    shadeIntensity: .5,
                    type: 'horizontal',
                    opacityFrom: 0.2,
                    opacityTo: 0.3,
                    stops: [0, 0, 0, 0]
                }
            },
            yaxis: {
                reversed: false,
                labels: {
                    formatter: function(val) {
                        return number_format_short(val);
                    }
                },
                axisBorder: {
                    show: false,
                    color: '#e1e3e6',
                    offsetX: 37,
                },
            },
            xaxis: {
                tickPlacement: 'on',
                categories: orders_by_days_days,
                truncate: false,
                labels: {
                    rotate: 0,
                    style: {
                        fontSize: '9px'
                    }
                },
                axisTicks: {
                    show: false
                },
                border: {
                    show: false
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 370,
                    },
                    title: {
                        align: 'left',
                        offsetY: 10,
                        offsetX: 100,
                    },
                },
            }, ]
        };
</script>

<script>
    jQuery(document).ready(function() {

            var orders_chart_element = document.querySelector("#orders_chart");
            var orders_chart = new ApexCharts(orders_chart_element, options_orders);

            if (orders_chart_element) {
                orders_chart_element.innerHTML = '';
                orders_chart.render();
            }

        });
</script> --}}
@endpush
