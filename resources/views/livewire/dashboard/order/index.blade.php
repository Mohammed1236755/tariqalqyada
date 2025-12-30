@php
$query = $this->getQueryWithFilters();
@endphp
<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="/dashboard" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire:ignore href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ $pageTitle ?? 'Default' }}
                </a>
            </div>
        </div>
    </div>
    <!-- end:: Content Head -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
        <!--begin::Portlet-->
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <span wire:ignore>
                            {{$pageTitle ?? 'Default' }}
                        </span>
                        <span id="total_items_tr">
                            ( {{$items->total()}} )
                        </span>
                    </h3>
                </div>
                <div wire:ignore class="kt-portlet__head-toolbar">
                    @canany(['change_shipping_status_order','delete_order','view_order'])
                    <div class="btn-group" role="group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="icon-task-square"></i>
                                {{__('Operations')}}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                <li wire:click='$dispatch("loading");  $wire.printInvoices()'>
                                    <a class="dropdown-item" href="javascript:void(0)">
                                        <i class="icon-printer"></i>
                                        <span>{{__('Print Invoice')}}</span>
                                    </a>
                                </li>
                                @can('change_shipping_status_order')

                                <li class="dropdown-submenu custom-dropdown-filter status">
                                    <a tabindex="-1" href="javascript:void(0)" class="dropdown-item"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-share m-icon"></i>
                                        <span>{{__('Change Status')}}</span>
                                    </a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="dropdown">
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::NEW }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="new" data-status-ar="جديد">
                                            <label>
                                                <span>{{__('New')}}</span>
                                            </label>
                                        </li>
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::LICENSE_IN_PROGRESS }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="processing" data-status-ar="جاري التجهيز">
                                            <label>
                                                <span>{{__('Preparation')}}</span>
                                            </label>
                                        </li>
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::READY_SHIPPING }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="ready" data-status-ar="جاهزة للشحن">
                                            <label>
                                                <span>{{__('Shipped')}}</span>
                                            </label>
                                        </li>
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::DELIVERY_IS_IN_PROGRESS }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="delivering" data-status-ar="جاري التوصيل">
                                            <label>
                                                <span>{{__('Delivering')}}</span>
                                            </label>

                                        </li>
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::DELIVERED }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="completed" data-status-ar="تم التوصيل">
                                            <label>
                                                <span>{{__('Delivered')}}</span>
                                            </label>
                                        </li>
                                        <li wire:click='setShippingStatus({{ \App\Models\Subscription::SHIPPING_CANCELED }})'
                                            href="#change_shipping_status" data-toggle="modal"
                                            data-target="#change_shipping_status"
                                            class="dropdown-item status-change-all" style="cursor: pointer"
                                            data-status="rejected" data-status-ar="ملغي">
                                            <label>
                                                <span>{{__('Canceled')}}</span>
                                            </label>
                                        </li>
                                    </ul>
                                </li>
                                @endcan
                                @can('delete_order')
                                <li>
                                    <a wire:click='isModelsSelected' class="dropdown-item DoAction" data-toggle="modal"
                                        data-target="#pluck_delete_modal" href="javascript:;" data-url="/"
                                        data-desc="حذف">
                                        <i class="icon-trash"></i>
                                        <span>{{__('Delete')}}</span>
                                    </a>
                                </li>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcanany
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row align-items-center">
                    @livewire(\App\Livewire\Dashboard\RangeFilter::class)
                    <div class="col-lg-8">
                        <div class="d-flex justify-content-end align-items-center">
                            <form wire:submit class="form-inline">
                                <div class="form-group m-form__group search-group mb-3">
                                    <div class="input-group w-100 mb-0">
                                        <input wire:ignore wire:model.live='keyWord' type="text" name="name"
                                            class="form-control m-input m-input--pill" placeholder="{{__('Search')}}">
                                        <div class="input-group-append">
                                            <button wire:click='resetPage'
                                                class="btn m-btn--pill btn-outline-info m-btn" type="button">
                                                <i class="icon-search-normal"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <button id="filterBtnGroup" type="button"
                                class="btn btn-secondary dropdown-toggle mb-3 mr-3" data-toggle="collapse"
                                href="#customFilterMenu" role="button" aria-expanded="false"
                                aria-controls="collapseExample">
                                <i class="icon-filter"></i>
                                {{__('Filter')}}
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <div wire:ignore.self class="collapse" id="customFilterMenu">
                            <div class="card card-body main-card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="filter-column">
                                            <label>{{__('Payment Method ')}}</label>
                                            <div class="form-group mb-2">
                                                <div wire:ignore class="input-group">
                                                    <select onchange="@this.set('payment_method_filter', this.value)"
                                                        id="payment_method_filter" id="payment_method_filter"
                                                        name="status" class="form-control">
                                                        <option value=""> {{__('Payment Method ')}} </option>
                                                        <option value="3" data-image="apple_pay.png">Apple Pay</option>
                                                        <option value="2" data-image="mada.png">{{__('Mada')}}</option>
                                                        <option value="1" data-image="visa.png">{{__('Visa')}}</option>
                                                        <option value="4" data-image="mastercard.png">{{__('Mastercard')}}</option>
                                                        <option value="5" data-image="tabby.png">{{__('Tabby')}}</option>
                                                        <option value="6" data-image="dashboard.png">{{__('Dashboard ')}}</option>
                                                        <option value="7" data-image="bank-transfer.png">{{__('Bank Transfer')}}</option>
                                                        <option value="8" data-image="wallet.svg">{{__('Wallet')}}</option>
                                                        <option value="9" data-image="cash.png">{{__('Cash on Delivery')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="filter-column">
                                            <div class="form-group mb-2">
                                                <label>{{__('Country')}}</label>
                                                <div wire:ignore class="input-group">
                                                    <select onchange="@this.set('country_id_filter', this.value)"
                                                        id="country_id_filter" name="type" class="form-control">
                                                        <option value="">{{__('Country')}}</option>
                                                        @foreach ($countries as $item)
                                                        <option value="{{ $item->id }}">
                                                            {{ $item->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="filter-column">
                                            <label>{{__('City')}}</label>
                                            <div class="form-group mb-2">
                                                <div wire:ignore class="input-group">
                                                    <select onchange="@this.set('city_id_filter', this.value)"
                                                        id="city_id_filter" name="city_id_filter" class="form-control">
                                                        <option value="">{{__('City')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label> </label>
                                        <button wire:click='restSearchWithRestPage'
                                            class="btn m-btn--pill btn-outline-info m-btn resetFilterBtn" type="reset">
                                            <i class="fe-x p-0"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="radio-status-inputs p-0">
                    <div class="radio-container">
                        <label wire:click='$dispatch("loading");  $wire.setShippingStatusFilter()' @class([ 'radio'
                            , 'state-all' , 'active'=> $shipping_status_filter == null
                            ])
                            >
                            <input type="radio" class="status_select_second" name="status_select_second" value=""
                                checked>
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-share"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state6"></span>
                                        {{__('All')}}
                                    </span>
                                    <span>
                                        ( {{$query->clone()->count()}} )
                                    </span>
                                </span>
                            </span>
                        </label>
                    </div>

                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::NEW}})'
                            @class([ 'radio' , 'state-2' , 'active'=> $shipping_status_filter ==\App\Models\Order::NEW
                            ])
                            >
                            <input type="radio" name="status_select_second" value="new" class="status_select_second">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-box"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state2"></span>
                                        {{__('New')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',\App\Models\Order::NEW)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::NEW)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::LICENSE_IN_PROGRESS}})'
                            @class([ 'state-1' , 'radio' , 'active'=> $shipping_status_filter
                            ==\App\Models\Order::LICENSE_IN_PROGRESS
                            ])
                            >
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="processing">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-box-time"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state1"></span>
                                       {{__('Preparation')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',
                                        \App\Models\Order::LICENSE_IN_PROGRESS)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::LICENSE_IN_PROGRESS)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::READY_SHIPPING}})'
                            @class([ 'state-3' , 'radio' , 'active'=> $shipping_status_filter ==
                            \App\Models\Order::READY_SHIPPING
                            ])
                            >
                            <input type="radio" class="status_select_second" name="status_select_second" value="ready">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-box-add"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state3"></span>
                                        {{__('Shipped')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',
                                        \App\Models\Order::READY_SHIPPING)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::READY_SHIPPING)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::DELIVERY_IS_IN_PROGRESS}})'
                            @class([ 'state-7' , 'radio' , 'active'=> $shipping_status_filter
                            ==\App\Models\Order::DELIVERY_IS_IN_PROGRESS
                            ])>
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="delivering">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-truck-time"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state7"></span>
                                        {{__('Delivering')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',\App\Models\Order::DELIVERY_IS_IN_PROGRESS)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::DELIVERY_IS_IN_PROGRESS)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::DELIVERED}})'
                            @class([ 'state-4' , 'radio' , 'active'=> $shipping_status_filter ==
                            \App\Models\Order::DELIVERED])
                            >
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="completed">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-truck-tick"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state4"></span>
                                        {{__('Delivered')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',
                                        \App\Models\Order::DELIVERED)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::DELIVERED)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading");  $wire.setShippingStatusFilter({{\App\Models\Order::SHIPPING_CANCELED}})'
                            @class([ 'radio' , 'state-5' , 'active'=> $shipping_status_filter
                            ==\App\Models\Order::SHIPPING_CANCELED])
                            >
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="rejected">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-truck-remove"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state5"></span>
                                        {{__('Canceled')}}
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('shipping_status',\App\Models\Order::SHIPPING_CANCELED)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $shipping_status_filter == \App\Models\Order::SHIPPING_CANCELED)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click.prevent='$dispatch("loading"); $wire.setShippingStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                </div>
                <div class="height_div">
                    @if ($items->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover ordersTable">
                            <thead>
                                <tr>
                                    <th width="5%" style="text-align: center;vertical-align: middle;">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input onchange="selectAll(window.Livewire)" wire:model='selectAll'
                                                type="checkbox" id="SelectAll">
                                            <span></span>
                                        </label>
                                    </th>
                                    <th>{{__('Order Number')}}</th>
                                    <th>{{__('Name')}}</th>
                                    <th>{{__('Country')}}</th>
                                    <th>{{__('Date & Time')}}</th>
                                    <th>{{__('Shipping')}}</th>
                                    <th>{{__('Payment')}}</th>
                                    <th>{{__('Total')}}</th>
                                    <th>{{__('Payment Status')}}</th>
                                    <th>{{__('Order Status')}}</th>
                                    <th class="text-center">{{__('Actions')}} </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                <tr id="TR_{{ $item->id }}">
                                    <td style="text-align: center;vertical-align: middle;">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input wire:model='models' type="checkbox" value="{{ $item->id }}"
                                                name="Item[]" class="CheckedItem" id="che_{{ $item->id }}">
                                            <span></span>
                                        </label>
                                    </td>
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
                                            <a wire__navigate href="{{ route('clients.show' , $item->client) }}">
                                                @if ($item->client->isVerified())

                                                <img alt="user"
                                                    src="{{ asset('/dashboard_assets/assets/images/user/verify.png') }}"
                                                    width="20" data-toggle="tooltip" data-placement="top" title=""
                                                    data-original-title="مستخدم موثوق">

                                                @endif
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
                                                ->translatedFormat('l, d M, Y')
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
                                            class="paymentTypeImg @if($item->payment_method == \App\Models\Order::TABBY_PAY) tabby @endif">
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
                                        <span class="badge {{$item->shippingStatusBadge() }}">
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

                                                    @can('accept_bank_transfer_order')
                                                    @if ( ($item->status == \App\Models\Order::REVIEW ||
                                                    $item->status
                                                    == \App\Models\Order::DECLINED)
                                                    and
                                                    $item->payment_method == \App\Models\Order::BANK_TRANSFER
                                                    )
                                                    <button wire:click='setOrder({{$item->id}})' href="javascript:;"
                                                        data-url="/" data-desc="قبول" data-toggle="modal"
                                                        data-target="#active_modal" class="dropdown-item action-icon">
                                                        <i class="fi-rr-checkbox"></i>
                                                        {{__('Accept / Reject Transfer')}}
                                                    </button>
                                                    @endif
                                                    @if ( ($item->status == \App\Models\Order::REVIEW ||
                                                    $item->status
                                                    == \App\Models\Order::DECLINED)
                                                    and
                                                    $item->payment_method == \App\Models\Order::CASH
                                                    )
                                                    <button wire:click='setOrder({{$item->id}})' href="javascript:;"
                                                        data-url="/" data-desc="قبول" data-toggle="modal"
                                                        data-target="#active_modal_cash"
                                                        class="dropdown-item action-icon">
                                                        <i class="fi-rr-checkbox"></i>
                                                        تأكيد الدفع
                                                    </button>
                                                    @endif
                                                    @endcan


                                                    <a href="{{ route('orders.invoice' , $item->uuid) }}"
                                                        target="_blank" class="dropdown-item action-icon">
                                                        <i class="fi-rr-print"></i>
                                                        {{__('Invoice')}}
                                                    </a>
                                                    <button type="button" data-toggle="modal"
                                                        data-target="#delete_modal" wire:click='setModel({{ $item }})'
                                                        data-skin="dark" title="حذف"
                                                        class="dropdown-item action-icon btn-del">
                                                        <i class="icon-trash"></i>
                                                        {{__('Delete')}}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination_wrap d-flex justify-content-end align-items-center m-0 w-100">
                        <div class="form-group mt-2 mb-4 ml-2 page-view-items">
                            <div wire:ignore class="form-group  mb-0">
                                <select onchange="@this.set('per_page_select', this.value)" name="per_page_select"
                                    class="form-control itemCountSelect width-auto" id="per_page">
                                    @foreach ($per_page_selects as $item)
                                    <option value="{{$item}}">
                                        {{$item}}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {!! $items->links() !!}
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
        <!--End::Section-->
    </div>
    <!-- end:: Content -->

    <div class="modal modalFade default_modal_wrapper" id="change_shipping_status" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>
                        <p>{{__('Are You Sure You Want to Change the Execution Status To')}} {{ $shipping_new_status_name }}</p>

                        <button type="button" class="swal2-styled swal2-confirm " data-dismiss="modal"
                            data-bs-dismiss="modal"
                            wire:click='$dispatch("loading");  $wire.changeShippingStatus()'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel " data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('delete_order')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
    @include('livewire.dashboard.order.active_modal')

    <div class="modal modalFade activeModalStyle" id="active_modal_cash" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="content">
                        <div class="swal2-icon swal2-info swal2-animate-info-icon border-0" style="display: flex;">
                            <img src="{{ asset('/dashboard_assets/assets/images/payments/cash.png') }}" alt=""
                                width="60">
                        </div>
                        <div class="msg">
                            <h3>{{__('Are you sure?')}}</h3>
                            <p>{{__('You will confirm the payment status ?')}}</p>
                        </div>
                    </div>
                    <div class="approve-buttons">
                        <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                            data-bs-dismiss="modal" wire:click='activateOrder'>{{__('Accept')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel" wire:click='cancelOrder'
                            data-dismiss="modal" data-bs-dismiss="modal">{{__('Reject')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('livewire.dashboard.sheared.select_all_scripts')

@assets
<script>
    function initSearchSelect2(){
        $('#city_id_filter').select2({
            minimumResultsForSearch: 1,
            language: {
                noResults: function() {
                    return '{{__('No Results Found')}}';
                },
            }
        });

        $('#city_id_filter').one('select2:open', function(e) {
            $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
        });

        $('#country_id_filter').select2({
            minimumResultsForSearch: 1,
            language: {
                noResults: function() {
                    return '{{__('No Results Found')}}';
                },
            }
        });

        $('#country_id_filter').one('select2:open', function(e) {
            $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
        });
    }

    function formatOption(option) {
        if (!option.id) {
            return option.text;
        }

        var imgSrc = $(option.element).data('image');
        if (!imgSrc) {
            return option.text;
        }

        var $option = $(
            '<span><img src="/dashboard_assets/assets/images/payments/' + imgSrc + '" class="payment-select-icon"/> ' + option.text + '</span>'
        );

        return $option;
    }
</script>
@endassets

@script
<script>
    initSelect2();

    Livewire.on('export_on_process', (event) => {
        document.querySelector('#export_on_process').style.display = 'inline-block';
    });

    $wire.on('load-cities', (event) => {
        console.log(event);

        $('#city_id_filter').empty();

        var option = new Option("{{ __('City') }}", '', true, true);

        $('#city_id_filter').append(option).trigger('change');

        event.cities.forEach((element) => {
            var option = new Option(element.name, element.id, false, false);
            $('#city_id_filter').append(option).trigger('change');
        });
    });

    $wire.on('clear-cities', (event) => {
        $('#city_id_filter').empty();

        var option = new Option("{{ __('City') }}", '', true, true);

        $('#city_id_filter').append(option).trigger('change');
    });

    $wire.on('download-file' , function(event){
        window.open( event.url , '_blank');
    });

    initSearchSelect2();


    $('#payment_method_filter').select2({
        templateResult: formatOption,
        templateSelection: formatOption
    });
</script>
@endscript
