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
                    @can('calender_booking')
                    <a wire__navigate href="{{ route('services.show.calender' ,['booking', 0]) }}"
                        class="btn btn btn-secondary mr-2 has-spinner-link">
                        <div class="button_text">
                            <i class="icon-calendar"></i>
                            <span>{{__('Calender')}}</span>
                        </div>
                    </a>
                    @endcan

                    @canany(['arrived_booking','change_shipping_status_booking','edit_booking',
                    'delete_booking','view_booking'])
                    <div class="btn-group" role="group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle mr-2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="icon-task-square"></i>
                                {{__('Operations')}}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                @can('arrived_booking')
                                <li>
                                    <a wire__navigate href="{{route('bookings.arrived')}}" class="dropdown-item">
                                        <i class="fe-check"></i>
                                        <span>{{__('Verify booking')}}</span>
                                    </a>
                                </li>
                                @endcan

                                @can('change_shipping_status_booking')
                                <li class="dropdown-submenu custom-dropdown-filter bookings">
                                    <a tabindex="-1" href="javascript:void(0)" class="dropdown-item"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="icon-share m-icon"></i>
                                        <span>{{__('Change Status')}}</span>
                                    </a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="dropdown">
                                        <li wire:click='setArrivedStatus({{ \App\Models\Booking::PENDING }})'
                                            href="#change_arrived_status" data-toggle="modal"
                                            data-target="#change_arrived_status" class="dropdown-item status-change-all"
                                            style="cursor: pointer" data-status="new" data-status-ar="جديد">
                                            <label>
                                                <span>{{__('New')}}</span>
                                            </label>
                                        </li>
                                        <li wire:click='setArrivedStatus({{ \App\Models\Booking::ARRIVED }})'
                                            href="#change_arrived_status" data-toggle="modal"
                                            data-target="#change_arrived_status" class="dropdown-item status-change-all"
                                            style="cursor: pointer" data-status="new" data-status-ar="مكتمل">
                                            <label>
                                                <span>@lang('Complete')</span>
                                            </label>
                                        </li>
                                        <li wire:click='setArrivedStatus({{ \App\Models\Booking::BOOKING_CANCELED }})'
                                            href="#change_arrived_status" data-toggle="modal"
                                            data-target="#change_arrived_status" class="dropdown-item status-change-all"
                                            style="cursor: pointer" data-status="rejected" data-status-ar="ملغي">
                                            <label>
                                                <span>{{__('Canceled')}}</span>
                                            </label>
                                        </li>
                                    </ul>
                                </li>
                                @endcan


                                <li wire:click='$dispatch("loading");  $wire.printInvoices()'>
                                    <a class="dropdown-item" href="javascript:void(0)">
                                        <i class="icon-printer"></i>
                                        <span>{{__('Print Invoice')}}</span>
                                    </a>
                                </li>
                                @can('delete_booking')
                                <li>
                                    <a wire:click='$dispatch("loading"); $wire.isModelsSelected()'
                                        class="dropdown-item DoAction" data-toggle="modal"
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

                    <div class="kt-portlet__head-actions">
                        @can('create_booking')
                        <a wire__navigate href="{{route('bookings.create')}}"
                            class="btn btn-xs btn-main mr-2 has-spinner-link">
                            <div class="button_text">
                                <i class="fe-plus"></i>
                                <span>{{__('Add Booking')}}</span>
                            </div>
                        </a>
                        @endcan

                    </div>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row align-items-center">
                    @livewire(\App\Livewire\Dashboard\RangeFilter::class)
                    <div class="col-lg-8">
                        <div class="row m-0">
                            <div class="col">
                                <div class="d-flex justify-content-end align-items-center">
                                    <form wire:submit class="form-inline">
                                        <div class="form-group m-form__group search-group mb-2">
                                            <div class="input-group w-100 mb-0">
                                                <input wire:ignore wire:model.live='keyWord' type="text" name="name"
                                                    class="form-control m-input m-input--pill" placeholder="{{__('Search')}}">
                                                <div class="input-group-append">
                                                    <button wire:click='$dispatch("loading"); $wire.resetPage'
                                                        class="btn m-btn--pill btn-outline-info m-btn" type="button">
                                                        <i class="icon-search-normal"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <button id="filterBtnGroup" type="button"
                                        class="btn btn-secondary dropdown-toggle mb-2 mr-3" data-toggle="collapse"
                                        href="#customFilterMenu" role="button" aria-expanded="false"
                                        aria-controls="collapseExample">
                                        <i class="icon-filter"></i>
                                        {{__('Filter')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div wire:ignore.self class="collapse" id="customFilterMenu">
                            <div class="card card-body main-card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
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
                                                        <option value="5" data-image="tamara.png">{{__('Tabby')}}</option>
                                                        <option value="6" data-image="dashboard.png">{{__('Dashboard ')}}</option>
                                                        <option value="7" data-image="bank-transfer.png">{{__('Bank Transfer')}}</option>
                                                        <option value="8" data-image="wallet.svg">{{__('Wallet')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label> </label>
                                        <button wire:click='$dispatch("loading"); $wire.restSearchWithRestPage()'
                                            class="btn m-btn--pill btn-outline-info m-btn resetFilterBtn" type="reset">
                                            <i class="fe-x p-0"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="radio-status-inputs">
                    <div class="radio-container">
                        <label wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter()' @class([
                                'radio',
                                'state-all',
                                'active'=> $arrived_status_filter == null
                            ])>
                            <input id="all_statues" type="radio" class="status_select_second"
                                name="status_select_second" value="" checked>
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
                            wire:click="$dispatch('loading'); $wire.setArrivedStatusFilter({{\App\Models\Booking::PENDING}})" @class([
                                'radio',
                                'state-2',
                                'active'=> $arrived_status_filter == \App\Models\Booking::PENDING
                            ])>
                            <input type="radio" name="status_select_second" value="{{ \App\Models\Booking::PENDING }}"
                                class="status_select_second">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-calendar"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state2"></span>
                                        {{__('New')}}
                                    </span>
                                    <span>
                                        ( {{ $query->clone()->where('arrived_status',
                                        \App\Models\Booking::PENDING)->count() }} )
                                    </span>
                                </span>
                            </span>

                        </label>
                        @if ( $arrived_status_filter == \App\Models\Booking::PENDING)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter({{\App\Models\Booking::ARRIVED}})' @class([
                                'radio',
                                'state-4',
                                'active'=> $arrived_status_filter == \App\Models\Booking::ARRIVED
                            ])>
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="{{ \App\Models\Booking::ARRIVED }}">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-calendar-tick"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state4"></span>
                                        @lang('Complete')
                                    </span>
                                    <span>
                                        ({{$query->clone()->where('arrived_status',\App\Models\Booking::ARRIVED)->count()}})
                                    </span>
                                </span>
                            </span>
                        </label>
                        @if ( $arrived_status_filter == \App\Models\Booking::ARRIVED)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>

                    <div class="radio-container">
                        <label
                            wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter({{\App\Models\Booking::BOOKING_CANCELED}})'
                             @class([
                                'radio',
                                'state-5',
                                'active'=> $arrived_status_filter == \App\Models\Booking::BOOKING_CANCELED
                            ])>
                            <input type="radio" class="status_select_second" name="status_select_second"
                                value="{{ \App\Models\Booking::BOOKING_CANCELED }}">
                            <span class="name">
                                <span class="icon">
                                    <i class="icon-calendar-remove"></i>
                                </span>
                                <span class="stats">
                                    <span>
                                        <span class="circle state5"></span>
                                        {{__('Canceled')}}
                                    </span>
                                    <span>
                                        (
                                        {{$query->clone()->where('arrived_status',\App\Models\Booking::BOOKING_CANCELED)->count()}}
                                        )
                                    </span>
                                </span>
                            </span>

                        </label>
                        @if ( $arrived_status_filter == \App\Models\Booking::BOOKING_CANCELED)
                        <a href="javascript:void(0)" class="reset-icon"
                            wire:click='$dispatch("loading"); $wire.setArrivedStatusFilter()'>
                            <i class="fe-x"></i>
                        </a>
                        @endif
                    </div>
                </div>
                <div class="height_div">
                    @if ($items->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="5%" style="text-align: center;vertical-align: middle;">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input onchange="selectAll(window.Livewire)" wire:model='selectAll'
                                                type="checkbox" id="SelectAll">
                                            <span></span>
                                        </label>
                                    </th>
                                    <th>{{__('Number')}}</th>
                                    <th>{{__('Name')}}</th>
                                    <th>{{__('Country')}}</th>
                                    <th>{{__('Service Name')}}</th>
                                    <th>{{__('Date & Time')}}</th>
                                    <th>{{__('Payment')}}</th>
                                    <th>{{__('Total')}}</th>
                                    <th>{{__('Payment Status')}}</th>
                                    <th>{{__('Booking Status')}}</th>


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
                                            <a wire__navigate href="{{ route('bookings.show', $item) }}">
                                                {{ generateNumberWithHash($item->id) }}
                                                <span id="BookingNumID{{ $item->id }}" class="hide-txt">
                                                    {{ ltrim(generateNumberWithHash($item->id), '#') }}
                                                </span>
                                            </a>
                                            <a href="javascript:void(0)" class="copyBtn copyToClipboardBtn"
                                                data-clipboard-action="copy"
                                                data-clipboard-target="#BookingNumID{{ $item->id }}"><i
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
                                            @if ($item->client?->country)
                                            <img width="20" src="{{ $item?->client->country?->flagImage() }}">
                                            <span>{{ $item->client?->country?->name }}</span>
                                            @else
                                            <span>-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if ($item->service)
                                        <span>
                                            {{ optional($item->service)->name ?? '-' }}
                                        </span>
                                        @else
                                        <span>

                                            خدمة محذوفه ({{ $item->service_id }})
                                        </span>
                                        @endif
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
                                        <span
                                            class="paymentTypeImg @if($item->payment_method == \App\Models\Booking::TABBY_PAY) tabby @endif">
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
                                        @if ($item->status == \App\Models\Booking::REVIEW)
                                        <span class="badge badge-warning-3">
                                            <i class="fi-rr-time-quarter-past"></i>
                                            {{__('Pending')}}
                                        </span>

                                        @elseif ($item->status == \App\Models\Booking::DECLINED)
                                        <span class="badge badge-danger">
                                            <i class="fe-x p-0"></i>
                                            {{__('Declined')}}
                                        </span>
                                        @elseif ($item->status == \App\Models\Booking::UNPAIED)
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
                                        <span class="badge {{$item->arrivedStatusBadge() }}">
                                            {{ $item->arrivedStatusName() }}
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
                                                    <a wire__navigate href="{{ route('bookings.show', $item) }}"
                                                        class="dropdown-item action-icon">
                                                        <i class="icon-eye"></i>
                                                        {{__('View')}}
                                                    </a>
                                                    @can('accept_bank_transfer_booking')

                                                    @if ( ($item->status == \App\Models\Booking::REVIEW ||
                                                    $item->status
                                                    == \App\Models\Booking::DECLINED)
                                                    and
                                                    $item->payment_method == \App\Models\Booking::BANK_TRANSFER
                                                    )
                                                    <button wire:click='setBooking({{$item->id}})' href="javascript:;"
                                                        data-url="/" data-desc="قبول" data-toggle="modal"
                                                        data-target="#active_modal" class="dropdown-item action-icon">
                                                        <i class="fi-rr-checkbox"></i>
                                                        {{__('Accept / Reject Transfer')}}
                                                    </button>
                                                    @endif

                                                    @if ( ($item->status == \App\Models\Booking::REVIEW ||
                                                    $item->status
                                                    == \App\Models\Booking::DECLINED)
                                                    and
                                                    $item->payment_method == \App\Models\Booking::CASH
                                                    )
                                                    <button wire:click='setBooking({{$item->id}})' href="javascript:;"
                                                        data-url="/" data-desc="قبول" data-toggle="modal"
                                                        data-target="#active_modal_cash"
                                                        class="dropdown-item action-icon">
                                                        <i class="fi-rr-checkbox"></i>
                                                        تأكيد الدفع
                                                    </button>
                                                    @endif
                                                    @endcan

                                                    <a href="{{ route('bookings.invoice' , $item->uuid) }}"
                                                        target="_blank" class="dropdown-item action-icon">
                                                        <i class="fi-rr-print"></i>
                                                        {{__('Invoice')}}
                                                    </a>

                                                    @can('delete_booking')
                                                    <button type="button" data-toggle="modal"
                                                        data-target="#delete_modal" wire:click='setModel({{ $item }})'
                                                        data-skin="dark" title="حذف"
                                                        class="dropdown-item action-icon btn-del">
                                                        <i class="icon-trash"></i>
                                                        {{__('Delete')}}
                                                    </button>
                                                    @endcan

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

    <div class="modal modalFade default_modal_wrapper" id="change_arrived_status" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>
                        <p>{{__('Are You Sure You Want to Change the Execution Status To')}} {{ $arrived_new_status_name }}</p>

                        <button type="button" class="swal2-styled swal2-confirm " data-dismiss="modal"
                            data-bs-dismiss="modal"
                            wire:click='$dispatch("loading");  $wire.changeArrivedStatus()'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel " data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('delete_booking')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
    @include('livewire.dashboard.booking.active_modal')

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
                        <div class="swal2-icon bbooking-0" style="display: flex;">
                            <img src="{{ asset('/dashboard_assets/assets/images/payments/cash.png') }}"
                                alt="bank transfer" width="60">
                        </div>
                        <div class="msg">
                            <h3>{{__('Are you sure?')}}</h3>
                            <p>{{__('You will confirm the payment status ?')}}</p>
                        </div>
                    </div>
                    <div class="approve-buttons">
                        <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                            data-bs-dismiss="modal"
                            wire:click='$dispatch("loading"); $wire.activateBooking()'>{{__('Accept')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel"
                            wire:click='$dispatch("loading"); $wire.cancelBooking()' data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('Reject')}}</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@include('livewire.dashboard.sheared.select_all_scripts')
@assets
    <script>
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

    $('#payment_method_filter').select2({
        templateResult: formatOption,
        templateSelection: formatOption,
        minimumResultsForSearch: 1,
        language: {
            noResults: function() {
                return '{{__('No Results Found')}}';
            },
        }
    });

    $('#payment_method_filter').one('select2:open', function(e) {
        $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
    });

</script>
@endscript
