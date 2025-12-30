<!-- resources/views/livewire/reports/partials/orders.blade.php -->
@include('livewire.dashboard.reports.dynamic-cards', [
    'cards' => $cardsData,
])


@include('livewire.dynamic-statistics', [
    'chartId' => 'orders_statistics',
   'tableData' => $ordersStatistics,
   'moreLink' => route('reports.show',['chart' => 'orders_statistics'])
])


@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'الطلبات',
    'chartId' => 'orders_total_prices_chart',
    // 'show_more' => route('reports.show',['chart' => 'orders_total_prices_chart'])
])
@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'عدد الطلبات',
    'chartId' => 'orders_count_chart',
    // 'show_more' => route('reports.show',['chart' => 'orders_count_chart'])
])
@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'عدد الطلبات المكتملة',
        'chartId' => 'orders_delivered_count_chart',
        'width' => 12
    // 'show_more' => route('reports.show',['chart' => 'orders_delivered_count_chart'])
])


<div  class="col-md-12 page-break-before full-in-print">
    <div class="card mini-chart-item">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-10">
                    <h3 class="mb-4">آخر الطلبات</h3>
                </div>
                <div class="col-2 no-print">
                   <div @if(app()->getLocale() == "ar") class="text-left" @else class="text-right" @endif>
                    <a wire__navigate href="{{ route('orders.index') }}" class="btn btn-main mb-4 d-inline-block">
                        عرض الكل
                    </a>
                   </div>
                </div>
            </div>

            @if ($this->orders && $this->orders->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover ordersTable">
                        <thead>
                            <tr>
                                <th>{{__('Order Number')}}</th>
                                <th>{{__('Name')}}</th>
                                <th>{{__('Country')}}</th>
                                <th>{{__('Date & Time')}}</th>
                                <th>{{__('Shipping')}}</th>
                                <th>الدفع</th>
                                <th>{{__('Total')}}</th>
                                <th>{{__('Payment Status')}}</th>
                                <th>{{__('Order Status')}}</th>
                                <th class="text-center no-print">{{__('Actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->orders as $item)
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
                                        {{__('Declined')}}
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
                                <td class="text-center no-print">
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
                <div class="alert-danger custom">
                    <span class="fi-rr-info ml-2"></span> {{__('No Information Available')}}
                </div>
            @endif
        </div>
    </div>
</div>
