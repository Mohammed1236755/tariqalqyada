<div id="vue-app" class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" style="margin-top: -44px;">
    <div class="kt-content normal kt-grid__item kt-grid__item--fluid" id="kt_content">

        <div class="kt-subheader-title">
            @can('view_booking')
            <h3 class="kt-subheader__title mb-3 mt-3">{{__('Bookings')}}</h3>
            @endcan
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    @can('view_booking')
                    <div class="col-md-4 col-lg-4 col-6">
                        <div class="login_card_item icon_bg_1 horizontal bg_2">
                            <div class="inner">
                                <h3 class="counter title">
                                    <span>
                                        {{to_fixed($bookings_total)}}
                                    </span>
                                    <span> <i class="icon-currency-sar"></i></span>
                                </h3>
                                <h4 class="title">
                                    {{__('Booking Value')}}
                                    @php
                                    $percentChange = $bookings_total;
                                    $percentChangeFormatted = substr(number_format($percentChange, 0, '.', ','), 0, 2);
                                    $isUp = $percentChange > 1000;
                                    $percentClass = $isUp ? 'text-success' : 'text-danger';
                                    @endphp
                                    <span class="{{ $percentClass }}"
                                        style="color: {{ $isUp ? '#28a745' : '#f1556c' }} !important;">
                                        <span class="">
                                            <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                style="{{ $isUp ? '    transform: rotate(0);' : 'transform: rotate(180deg);' }} !important;">

                                                <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <g id="ic_fluent_arrow_trending_24_regular" fill="currentColor"
                                                        fill-rule="nonzero">
                                                        <path
                                                            d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z"
                                                            id="🎨-Color">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                        {{ $percentChangeFormatted }}%
                                    </span>
                                </h4>
                            </div>
                            <div class="icon">
                                <i class="icon-wallet"></i>
                            </div>
                        </div>
                    </div>
                    @endcan
                    @can('view_booking')
                    <div class="col-md-4 col-lg-4 col-6">
                        <div class="login_card_item icon_bg_2 horizontal bg_2">
                            <div class="inner">
                                <h3 class="counter title">
                                    {{$bookings_count}}
                                </h3>
                                <h4 class="title">
                                    {{__('Number of Bookings')}}
                                    @php
                                    $percentChange = $bookings_count;
                                    $percentChangeFormatted = substr(number_format($percentChange, 0, '.', ','), 0, 2);
                                    $isUp = $percentChange > 45;
                                    $percentClass = $isUp ? 'text-success' : 'text-danger';
                                    $iconClass = $isUp ? 'fi-rr-angle-small-up' : 'fi-rr-angle-small-down';
                                    @endphp

                                    <span class="{{ $percentClass }}"
                                        style="color: {{ $isUp ? '#28a745' : '#f1556c' }} !important;">

                                        <span class="">
                                            <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                style="{{ $isUp ? '    transform: rotate(0);' : 'transform: rotate(180deg);' }} !important;">

                                                <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <g id="ic_fluent_arrow_trending_24_regular" fill="currentColor"
                                                        fill-rule="nonzero">
                                                        <path
                                                            d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z"
                                                            id="🎨-Color">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                        {{ $percentChangeFormatted }}%
                                    </span>
                                </h4>
                            </div>
                            <div class="icon">
                                <i class="icon-note-add"></i>
                            </div>
                        </div>
                    </div>
                    @endcan
                    @can('view_service')
                    <div class="col-md-4 col-lg-4 col-6">
                        <div class="login_card_item icon_bg_3 horizontal bg_2">
                            <div class="inner">
                                <h3 class="counter title">
                                    {{$services_count}}
                                </h3>
                                <h4 class="title">
                                    {{__('Number of Services')}}
                                    @php
                                    $percentChange = $bookings_count;
                                    $percentChangeFormatted = substr(number_format($percentChange, 0, '.', ','), 0, 2);
                                    $isUp = $percentChange > 15;
                                    $percentClass = $isUp ? 'text-success' : 'text-danger';
                                    $iconClass = $isUp ? 'fi-rr-angle-small-up' : 'fi-rr-angle-small-down';
                                    @endphp
                                    <span class="{{ $percentClass }}"
                                        style="color: {{ $isUp ? '#28a745' : '#f1556c' }} !important;">
                                        <span class="">
                                            <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                style="{{ $isUp ? '    transform: rotate(0);' : 'transform: rotate(180deg);' }} !important;">

                                                <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <g id="ic_fluent_arrow_trending_24_regular" fill="currentColor"
                                                        fill-rule="nonzero">
                                                        <path
                                                            d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z"
                                                            id="🎨-Color">

                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                        {{ $percentChangeFormatted }}%
                                    </span>
                                </h4>
                            </div>
                            <div class="icon">
                                <i class="icon-note-favorite"></i>
                            </div>
                        </div>
                    </div>
                    @endcan

                    @can('view_subscription')
                    <div class="col-md-12">
                        <div wire:ignore="" class="card mini-chart-item mt-3">
                            <div wire:ignore="" class="card-body p-0">

                                <div class="summery_card vertical">

                                    <div class="main-statics">
                                        <div class="main-chart-title">
                                            <h6>
                                                <span> 🎉 </span>
                                                {{__('Monthly Summary')}}
                                                {{ now()->locale(app()->getLocale())->translatedFormat('M') }}
                                                {{ now()->locale(app()->getLocale())->translatedFormat('Y') }}
                                            </h6>

                                        </div>
                                        <div
                                            class="statics-items {{ $memberships->isEmpty() ? 'no-memberships' : '' }}">
                                            @forelse ($memberships as $item)
                                            <div class="item">
                                                <div class="icon">
                                                    <i class="icon-personalcard"></i>
                                                </div>
                                                <div class="content">
                                                    <div class="content_text">
                                                        {{ $item->name }}
                                                        <div class="content_number"> {{
                                                            to_fixed($item->subscriptions_count) }} </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @empty
                                            <div class="col-md-12 note note-info">
                                                <div class="alert-danger custom">
                                                    <span class="fi-rr-info ml-2"></span>
                                                    {{__('No Information Available')}}
                                                </div>
                                            </div>
                                            @endforelse
                                        </div>
                                        <div class="statics-more">
                                            <a href="{{ route('reports') }}" class="more-arrow">
                                                {{__('Show More')}}
                                                <i @if(app()->getLocale() == "ar") class="icon-arrow-left-2" @else
                                                    class="icon-arrow-right-2" @endif></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="main-chart">

                                        <api-chart color="{{getChartHexaColor()}}" :is-transparent="true"
                                            api-url="report/subscriptionsDailyTrendAmount" />
                                        {{-- <div id="subscriptions_chart" height="100"></div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>

            <div class="col-md-4">
                @can('view_subscription')
                <div wire:ignore="" class="card mini-chart-item latest-subscriptions">
                    <div wire:ignore="" class="card-body">
                        <div class="top_sub_head">
                            <h3 class="mb-4">{{__('Latest Subscriptions')}}</h3>
                            <a wire__navigate href="{{ route('subscriptions.index') }}" class="more-arrow">
                                {{__('Show More')}}
                                <i @if(app()->getLocale() == "ar") class="icon-arrow-left-2" @else
                                    class="icon-arrow-right-2" @endif></i>
                            </a>
                        </div>
                        @if (count($subscriptions))
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>{{__('Name')}}</th>

                                        <th>{{__('Subscription Value')}}</th>

                                        <th>{{__('Payment Method ')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($subscriptions as $item)
                                    <tr>
                                        <td>
                                            <a href="javascript:void(0)" class="text-body-link">
                                                @if ($item->client)
                                                <a wire__navigate href="{{ route('clients.show', $item->client) }}">
                                                    {{ optional($item->client)->name ?? '-' }}
                                                </a>
                                                @else
                                                <span>
                                                    {{__('Deleted Account')}} ({{ $item->client_id }})
                                                </span>
                                                @endif
                                            </a>
                                        </td>
                                        <td>
                                            {{ $item->totalAmount() }}  <i class="icon-currency-sar"></i>
                                        </td>
                                        <td>
                                            <span class="paymentTypeImg ">
                                                <img src="{{ $item->paymentMethodImage() }}"
                                                    width="{{ $item->paymentImageWidth() }}">
                                            </span>
                                            <p class="mb-0 mt-1" style="font-size: 10px">
                                            </p>
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="col-md-12 note note-info">
                            <div class="alert-danger custom">
                                <span class="fi-rr-info ml-2"></span>
                                {{__('No Information Available')}}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endcan
            </div>

        </div>
    </div>
    {{-- <div class="kt-content normal kt-grid__item kt-grid__item--fluid pb-0 pt-0" id="kt_content">


        <div class="row">



        </div>
    </div> --}}
    @can('view_order')
    <div class="kt-content normal kt-grid__item kt-grid__item--fluid pt-0" id="kt_content">

        <div wire:ignore="" class="card mini-chart-item">
            <div wire:ignore="" class="card-body">

                <h3 class="mb-4">
                    {{__('Orders')}}
                </h3>

                <api-chart color="#560dc4" type="area" :is-transparent="true" api-url="report/ordersDailyTrendCount" />

                {{-- <div id="orders_chart" height="100"></div> --}}

            </div>
        </div>
        <div wire:ignore="" class="card mini-chart-item">
            <div wire:ignore="" class="card-body">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h3 class="mb-4">
                            {{__('Latest Orders')}}
                        </h3>
                    </div>
                    <div class="col-6">
                        <div @if(app()->getLocale() == "ar") class="text-left" @else class="text-right" @endif>
                            <a wire__navigate href="{{ route('orders.index') }}"
                                class="btn btn-main mb-4 d-inline-block">
                                {{__('View All')}}
                            </a>
                        </div>
                    </div>
                </div>
                @if ($orders->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover ordersTable">
                        <thead>
                            <tr>
                                <th>{{__('Order Number')}}</th>
                                <th>{{__('Name')}}</th>
                                <th>{{__('Country')}}</th>
                                <th>{{__('Date & Time')}}</th>
                                <th>{{__('Shipping')}}</th>
                                <th>{{__('Payment')}}</th>
                                <th>{{__('Total')}}</th>
                                <th>{{__('Payment Status')}}</th>
                                <th>{{__('Order Status')}}</th>
                                <th class="text-center">{{__('Actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $item)
                            <tr id="TR_{{ $item->id }}">
                                <td>
                                    <div class="IdNumWrapper">
                                        <a wire__navigate href="{{ route('orders.show', $item) }}">
                                            {{ generateNumberWithHash($item->id) }}
                                            <span id="OrderNumID{{ $item->id }}" class="hide-txt">
                                                {{ ltrim(generateNumberWithHash($item->id), '#') }}
                                            </span>
                                        </a>
                                        <a href="javascript:void(0)" class="copyBtn copyToClipboardBtn"
                                            data-clipboard-action="copy"
                                            data-clipboard-target="#OrderNumID{{ $item->id }}"><i
                                                class="icon-copy"></i></a>
                                    </div>
                                </td>
                                <td>
                                    <a href="javascript:void(0)" class="text-body-link">
                                        @if ($item->client)
                                        <a wire__navigate href="{{ route('clients.show', $item->client) }}">
                                            {{ optional($item->client)->name ?? '-' }}
                                        </a>
                                        @else
                                        <span>
                                            {{__('Deleted Account')}} ({{ $item->client_id }})
                                        </span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <div class="flag-image">
                                        @if ($item->city)
                                        <img width="20" src="{{ $item->city?->country?->flagImage() }}">
                                        <span>{{ $item->city?->country?->name }}</span>
                                        @else
                                        <span>-</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <p class="m-0">
                                            {{
                                            \Carbon\Carbon::parse($item->created_at)
                                            ->locale(app()->getLocale())
                                            ->inApplicationTimezone()
                                            ->translatedFormat('l,d M, Y')
                                            }}
                                        </p>
                                        <p class="m-0">
                                            {{
                                            \Carbon\Carbon::parse($item->created_at)
                                            ->locale(app()->getLocale())
                                            ->inApplicationTimezone()
                                            ->translatedFormat('g:i:s A')
                                            }}
                                        </p>
                                    </div>
                                </td>
                                <td>
                                    {{ $item->shipping?->name ?? '-' }}
                                </td>
                                <td>
                                    <span
                                        class="paymentTypeImg @if ($item->payment_method == \App\Models\Order::TABBY_PAY) tabby @endif">
                                        <img src="{{ $item->paymentMethodImage() }}"
                                            width="{{ $item->paymentImageWidth() }}">
                                    </span>
                                    <p class="mb-0 mt-1" style="font-size: 10px">
                                        @if ($item->canPrintTextInTable())
                                        {{ $item->paymentMethodText() }}
                                        @endif
                                    </p>
                                </td>
                                <td>
                                    {{ $item->totalDemand() }}  <i class="icon-currency-sar"></i>
                                </td>
                                <td>
                                    @if ($item->status == \App\Models\Order::REVIEW)
                                    <span class="badge badge-warning-3">
                                        <i class="fi-rr-time-quarter-past"></i>
                                        {{__('Pending')}}
                                    </span>
                                    @elseif ($item->status == \App\Models\Order::DECLINED)
                                    <span class="badge badge-danger">
                                        <i class="fe-x p-0"></i>
                                        تم الرفض
                                    </span>
                                    @elseif ($item->status == \App\Models\Order::UNPAIED)
                                    <span class="badge badge-danger">
                                        <i class="fe-x p-0"></i>
                                        {{__('Unpaid')}}
                                    </span>
                                    @else
                                    <span class="badge badge-success-two">
                                        <i class="fi-rr-check check-icon"></i>
                                        {{__('Paid')}}
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $item->shippingStatusBadge() }}">
                                        {{ $item->shippingStatusName() }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="itemOptinos">
                                        <div class="dropdown">
                                            <a href="javascript:void(0)" class="dropdown-toggle arrow-none"
                                                data-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a wire__navigate href="{{ route('orders.show', $item) }}"
                                                    class="dropdown-item action-icon">
                                                    <i class="icon-eye"></i>
                                                    {{__('View')}}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @else
                <div class="col-md-12 note note-info">
                    <div class="alert-danger custom">
                        <span class="fi-rr-info ml-2"></span>
                        {{__('No Information Available')}}
                    </div>
                </div>
                @endif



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

@assets
<!-- @vite('resources/js/app.js') -->

@endassets
@push('js')


{{-- <script data-navigate-once>
    var sales_by_days_days = [
        @foreach (\App\Models\Subscription::dailyTrendAmount() as $item )
            "{{ $item->date }}",
@endforeach
];

var sales_by_days_count = [{
name: 'الاشتراكات',
data: [
@foreach (\App\Models\Subscription::dailyTrendAmount() as $item )
{{ $item->aggregate }},
@endforeach
]
}];

// Determine columnWidth based on the number of data points
var columnWidth = sales_by_days_days.length < 3 ? '50%' : '33%' ;

    // Chart Total
    var options_subscriptions={
    chart: {
    height: 250,
    type: "bar" ,
    fontFamily: "IBM Plex Sans Arabic" ,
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
    text: '' ,
    align: 'left' ,
    offsetY: 0,
    offsetX: 75,
    style: {
    fontWeight: '600'
    }
    },
    tooltip: {
    enabled: true,
    theme: '{{ modeStatus() }}' ,
    marker: {
    show: false // Hides the tooltip dot
    },
    y: {
    formatter: function(val) {
    return val + '  <i class="icon-currency-sar"></i>' ;
    }
    }
    },
    legend: {
    position: 'bottom' ,
    horizontalAlign: 'left' ,
    offsetY: 5,
    offsetX: 20,
    show: true,
    },
    colors: ['{{ getChartHexaColor() }}'],
    plotOptions: {
    bar: {
    horizontal: false,
    columnWidth: columnWidth, // Dynamically set columnWidth
    endingShape: 'rounded' , // Optional: Ensures the bar ends are rounded
    borderRadiusApplication: 'around' ,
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
    return val + '  <i class="icon-currency-sar"></i>' ;
    }
    },
    axisBorder: {
    show: false,
    color: '#e1e3e6' ,
    offsetX: 37,
    },
    },
    xaxis: {
    tickPlacement: 'on' ,
    categories: sales_by_days_days,
    truncate: false,
    color: ['#1f5f6b'],
    labels: {
    rotate: 0,
    style: {
    fontSize: '9px' ,
    colors: '#560dc4' ,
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
    align: 'left' ,
    offsetY: 10,
    offsetX: 100,
    },
    },
    }]
    };
    </script>

    <script data-navigate-once>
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
<script data-navigate-once>
    var orders_by_days_days = [
        @foreach (\App\Models\Order::dailyTrendCount() as $item )
             "{{ $item->date }}",
    @endforeach
    ];
    var orders_by_days_count = [{
    name: 'الطلبات',
    data: [
    @foreach (\App\Models\Order::dailyTrendCount() as $item )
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

    <script data-navigate-once>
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