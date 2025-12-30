<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="{{ route('dashboard') }}" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire__navigate href="{{ $indexRoute }}" class="kt-subheader__breadcrumbs-link ">
                    {{ $pageTitle }}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ __('Show Details') }}
                </a>
            </div>
        </div>
    </div>
    <!-- end:: Content Head -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">


        <div class="card mini-chart-item">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="back_wrapper mb-4">
                        <a wire__navigate href="{{ route('bookings.index') }}" class="backIcon">
                            <i class="fi-rr-angle-right"></i>
                        </a>
                        <span>
                            {{ __('Show Details') }}
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class="fi-rr-hastag"></i>
                           {{__('Number')}}
                        </h3>
                        <p class="IdNumWrapper">
                            <span dir="ltr">{{ $booking->number() ?? '-' }}</span>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class=" fi-rr-calendar ml-2"></i>
                            {{__('Booking Date')}}
                        </h3>
                        <p>
                            {{
                            \Carbon\Carbon::parse($booking->created_at)
                            ->inApplicationTimezone()
                            ->locale(app()->getLocale())
                            ->translatedFormat('l,d M ,Y g:i:s A') }}
                        </p>
                    </div>
                    @can('change_shipping_status_booking')
                    <div wire:ignore="" class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class="icon-share ml-2"></i>
                            {{__('Booking Status')}}
                        </h3>
                        <select id="statusSelect" class="form-control mb-0 statusChangeItem">
                            <option value="" selected disabled>{{__('Change Booking Status')}}</option>
                            <option value="{{ \App\Models\Booking::PENDING }}" data-status="جديد">
                                {{__('New')}}
                            </option>

                            <option value="{{ \App\Models\Booking::ARRIVED }}" data-status="مكتمل">
                                {{__('Arrived')}}
                            </option>

                            <option value="{{ \App\Models\Booking::BOOKING_CANCELED }}" data-status="ملغي">
                                {{__('Canceled')}}
                            </option>
                        </select>
                    </div>
                    @endcan
                    <div class="col-md-4">
                        <p class="mb-0 mt-3">
                            <span>
                                <i class="icon-share ml-2"></i>
                                {{__('Current Booking Status')}} :
                            </span>
                            <span class="badge {{$booking->arrivedStatusBadge()}}">
                                {{ $booking->arrivedStatusName() ?? '-' }}
                            </span>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">
                           {{__('Booking Details')}}
                        </h3>
                        <p class="d-flex align-items-center">
                            <span>
                                <i class="icon-user ml-2"></i>
                                {{__('Client')}} :
                            </span>
                            <a wire__navigate href="javascript:void(0)" class="user-wrapper">
                                <img alt="user"
                                    src="{{ $booking?->client?->thumbnail() ?? $booking?->client?->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}"
                                    class="user-image-circle mini-30 mr-1 ml-1" />
                                @if ($booking->client)
                                <a wire__navigate href="{{ route('clients.show' , $booking->client) }}">
                                    @if ($booking->client->isVerified())

                                                        <img alt="user"
                                                        src="{{ asset('/dashboard_assets/assets/images/user/verify.png') }}" width="20" data-toggle="tooltip" data-placement="top" title=""  data-original-title="مستخدم موثوق">

                                                        @endif
                                    {{ optional($booking->client)->name ?? '-' }}
                                </a>
                                @else
                                <span>
                                    {{__('Deleted Account')}} ({{ $booking->client_id }})
                                </span>
                                @endif
                            </a>
                        </p>
                        <p>
                            <span>
                                <i class="icon-call ml-2"></i>
                                {{__('Phone Number')}} :
                            </span>
                            <span dir="ltr">

                                <a href="tel:{{ '+966' . ($booking->client?->phone_number ?? '-') }}">
                                    {{ '+966 ' . ($booking->client?->phone_number ?? '-') }}
                                </a>
                            </span>
                        </p>

                        <p>
                            <span>
                                <i class="icon-global ml-2"></i>
                                {{__('Country')}} :
                            </span>
                            <span class="flag-image start">
                                @if ($booking->client?->country)
                                <img width="20" src="{{ $booking?->client?->country?->flagImage() }}">
                                <span>{{ $booking->client?->country?->name }}</span>
                                @else
                                <span>-</span>
                                @endif
                            </span>
                        </p>

                        <p>
                            <span>
                                <i class="icon-security-card ml-2"></i>
                            {{__('Payment Status')}} :
                            </span>
                            @if ($booking->status == \App\Models\Booking::REVIEW)
                            <span class="badge badge-warning-3">
                                <i class="fi-rr-time-quarter-past"></i>
                                {{__('New')}}
                            </span>

                            @elseif ($booking->status == \App\Models\Booking::DECLINED)
                            <span class="badge badge-danger">
                                <i class="fe-x p-0"></i>
                                {{__('Declined')}}

                            </span>
                            @else
                            <span class="badge badge-success-two">
                                <i class="fi-rr-check check-icon"></i>
                                {{__('Paid')}}
                            </span>
                            @endif
                        </p>

                        <p>
                            <span>
                                <i class="icon-card ml-2"></i>
                                {{__('Payment Method ')}} :
                            </span>
                            <span
                                class="paymentTypeImg @if($booking->payment_method == \App\Models\Booking::TABBY_PAY) tabby @endif">
                                <img src="{{ $booking->paymentMethodImage() }}"
                                    width="{{ $booking->paymentImageWidth() }}">
                            </span>
                            <span class="mb-0 mr-1">
                                @if ($booking->canPrintTextInTable())
                                {{ $booking->paymentMethodText() }}
                                @endif
                            </span>
                        </p>




                        @if ($booking->start_date &&
                        Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') ==
                        Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d'))
                        <p>
                            <span>
                                <i class="icon-calendar ml-2"></i>
                                {{ __('Booking Date') }} :</span>
                            <span dir="ltr">{{
                                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d')
                                }}</span>
                        </p>
                        @endif

                        @if ($booking->start_date &&
                        Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') ==
                        Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d') &&
                        Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d h:i
                        A') != Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d
                        h:i A'))
                        <p>
                            <span>
                                <i class="icon-clock-1 ml-2"></i>
                                {{ __('The booking period') }} :
                                <span class="badge badge-info">
                                    <span>
                                        <span> {{ __('from') }} </span> :
                                        <span dir="ltr">{{
                                            Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('h:i
                                            A')}}</span>
                                    </span>
                                    <span>
                                        <span> {{ __('to') }} </span> :
                                        <span
                                            dir="ltr">{{Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('h:i
                                            A') }}</span>
                                    </span>
                                </span>
                        </p>

                        @elseif($booking->start_date &&
                        Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') !=
                        Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d'))
                        <p class="details">
                            <span>
                                <i class="icon-calendar ml-2"></i>
                                {{ __('Booking Date') }} : </span>
                            <span class="badge badge-info">
                                <span>
                                    <span> {{ __('from') }} </span> :
                                    <span dir="ltr">{{
                                        Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d')}}</span>
                                </span>
                                <span>
                                    <span> {{ __('to') }} </span> :
                                    <span
                                        dir="ltr">{{Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d')
                                        }}</span>
                                </span>
                            </span>
                        </p>



                        @endif
                        <p>
                            <span>
                                <svg width="15px" height="15px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 9h6V3H3zm1-5h4v4H4zm1 1h2v2H5zm10 4h6V3h-6zm1-5h4v4h-4zm1 1h2v2h-2zM3 21h6v-6H3zm1-5h4v4H4zm1 1h2v2H5zm15 2h1v2h-2v-3h1zm0-3h1v1h-1zm0-1v1h-1v-1zm-10 2h1v4h-1v-4zm-4-7v2H4v-1H3v-1h3zm4-3h1v1h-1zm3-3v2h-1V3h2v1zm-3 0h1v1h-1zm10 8h1v2h-2v-1h1zm-1-2v1h-2v2h-2v-1h1v-2h3zm-7 4h-1v-1h-1v-1h2v2zm6 2h1v1h-1zm2-5v1h-1v-1zm-9 3v1h-1v-1zm6 5h1v2h-2v-2zm-3 0h1v1h-1v1h-2v-1h1v-1zm0-1v-1h2v1zm0-5h1v3h-1v1h-1v1h-1v-2h-1v-1h3v-1h-1v-1zm-9 0v1H4v-1zm12 4h-1v-1h1zm1-2h-2v-1h2zM8 10h1v1H8v1h1v2H8v-1H7v1H6v-2h1v-2zm3 0V8h3v3h-2v-1h1V9h-1v1zm0-4h1v1h-1zm-1 4h1v1h-1zm3-3V6h1v1z"/><path fill="none" d="M0 0h24v24H0z"/></svg>
                                <span dir="rtl" class="mr-2">
                                    {{__('Booking QR')}}
                                </span>
                            </span>

                            <div class="paymentTypeImg @ qr-code">
                                <img src="{{ $booking->qr() }}" width="100">
                            </div>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">
                           {{__('Service Details')}}

                        </h3>
                        <p>
                            <img src="{{ optional($booking->service)->image() ?? '-' }}" alt=""
                                class="w-100 m-auto d-block radius-10">
                        </p>
                        <h3 class="sub_title text-center">
                            {{ optional($booking->service)->name ?? '-' }}
                        </h3>
                    </div>
                </div>
            </div>


        </div>



        <div class="row">
            @if ($booking->checkPaymentMethod('BANK_TRANSFER'))
            <div class="col-md-12">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">
                            {{__('Bank Transfer Information')}}

                        </h3>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <h4 class="sub_title mb-4 mt-4">{{__('Transfer Image')}}</h4>
                                    <div class="image-holder-wrapper">
                                        <a href="{{ optional($booking)->receipt() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}"
                                            target="_blank">
                                            <img alt="user"
                                                src="{{ optional($booking)->receipt() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}" />
                                        </a>
                                        <div class="actions_buttons">
                                            <a href="{{ optional($booking)->receipt() ?? '' }}" class="downloadLink">
                                                <svg id="receive-square_linear" data-name="receive-square/linear"
                                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                    viewBox="0 0 24 24">
                                                    <g id="vuesax_linear_receive-square"
                                                        data-name="vuesax/linear/receive-square">
                                                        <g id="receive-square">
                                                            <path id="Vector"
                                                                d="M7,20h6c5,0,7-2,7-7V7c0-5-2-7-7-7H7C2,0,0,2,0,7v6C0,18,2,20,7,20Z"
                                                                transform="translate(2 2)" fill="none" stroke="#fff"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5" />
                                                            <g id="Group">
                                                                <g id="Group-2" data-name="Group">
                                                                    <path id="Vector-2" data-name="Vector"
                                                                        d="M0,0,3,3,6,0" transform="translate(9 11.51)"
                                                                        fill="none" stroke="#fff" stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="1.5" />
                                                                    <path id="Vector-3" data-name="Vector" d="M0,8V0"
                                                                        transform="translate(12 6.51)" fill="none"
                                                                        stroke="#fff" stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="1.5" />
                                                                </g>
                                                                <path id="Vector-4" data-name="Vector"
                                                                    d="M0,0A18.949,18.949,0,0,0,12,0"
                                                                    transform="translate(6 16.51)" fill="none"
                                                                    stroke="#fff" stroke-linecap="round"
                                                                    stroke-linejoin="round" stroke-width="1.5" />
                                                            </g>
                                                            <path id="Vector-5" data-name="Vector" d="M0,0H24V24H0Z"
                                                                fill="none" opacity="0" />
                                                        </g>
                                                    </g>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($booking->status == \App\Models\Booking::REVIEW)
                            <div class="col-md-12">
                                <div class="text-center">
                                    <button data-toggle="modal" data-target="#active_modal" href="javascript:;"
                                        data-url="/" data-desc="حذف"
                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                        <div class="button_text">
                                            <i class="fi-rr-checkbox"></i>
                                            {{__('Accept / Reject Transfer')}}
                                        </div>
                                    </button>
                                    @include('livewire.dashboard.booking.active_modal')
                                </div>
                            </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            @endif

            @php
            $questions = $booking->getQuestionsWithoutDateInputs() ;
            @endphp
            @if ($questions)
            @if (count($questions))
            <div class="col-md-12">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">
                            {{__('Questions')}}

                        </h3>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            {{__('Address')}}
                                        </th>
                                        <th>
                                            {{__('Sent By Client')}}
                                        </th>
                                        <th>
                                            {{__('Type')}}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($questions as $item)
                                    <tr id="TR_{{ $item->id }}">
                                        <td>
                                            {{$item->name}}
                                        </td>
                                        <td>
                                            @if ($item->type == 'file')
                                            <div class="image-holder-wrapper mini">
                                                <a href="{{ $item->file_upload_url() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}"
                                                    target="_blank">
                                                    <img alt="user" src="{{  $item->file_upload_preview() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}" />
                                                </a>
                                                <div class="actions_buttons">
                                                    <a href="{{ $item->file_upload_url() ?? '' }}" class="downloadLink">
                                                        <svg id="receive-square_linear"
                                                            data-name="receive-square/linear"
                                                            xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                            viewBox="0 0 24 24">
                                                            <g id="vuesax_linear_receive-square"
                                                                data-name="vuesax/linear/receive-square">
                                                                <g id="receive-square">
                                                                    <path id="Vector"
                                                                        d="M7,20h6c5,0,7-2,7-7V7c0-5-2-7-7-7H7C2,0,0,2,0,7v6C0,18,2,20,7,20Z"
                                                                        transform="translate(2 2)" fill="none"
                                                                        stroke="#fff" stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="1.5" />
                                                                    <g id="Group">
                                                                        <g id="Group-2" data-name="Group">
                                                                            <path id="Vector-2" data-name="Vector"
                                                                                d="M0,0,3,3,6,0"
                                                                                transform="translate(9 11.51)"
                                                                                fill="none" stroke="#fff"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                stroke-width="1.5" />
                                                                            <path id="Vector-3" data-name="Vector"
                                                                                d="M0,8V0"
                                                                                transform="translate(12 6.51)"
                                                                                fill="none" stroke="#fff"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                stroke-width="1.5" />
                                                                        </g>
                                                                        <path id="Vector-4" data-name="Vector"
                                                                            d="M0,0A18.949,18.949,0,0,0,12,0"
                                                                            transform="translate(6 16.51)" fill="none"
                                                                            stroke="#fff" stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            stroke-width="1.5" />
                                                                    </g>
                                                                    <path id="Vector-5" data-name="Vector"
                                                                        d="M0,0H24V24H0Z" fill="none" opacity="0" />
                                                                </g>
                                                            </g>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>

                                            @else
                                            {{$item->value}}
                                            @endif
                                        </td>
                                        <td>
                                            {{__($item->type)}}
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>





                    </div>
                </div>
            </div>
            @endif
            @endif

            <div class="col-md-12">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <div class="tables_rows half_table">
                            <div class="table_card transparent">
                                <div class="table-card-item">
                                    <div class="table-item-title">
                                        {{__('Service Price')}}
                                    </div>
                                    <div class="table-item-content">
                                        {{$booking->priceWithOutTax()}}
                                         <i class="icon-currency-sar"></i>
                                    </div>
                                </div>
                                <div class="table-card-item">
                                    <div class="table-item-title">
                                        {{__('Discount')}}
                                    </div>
                                    <div class="table-item-content">
                                        {{$booking->discountValue()}}
                                         <i class="icon-currency-sar"></i>
                                    </div>
                                </div>

                                @if (generalSettings()->is_tax_active)
                                <div class="table-card-item">
                                    <div class="table-item-title">{{__('Tax')}}
                                        % 15
                                    </div>
                                    <div class="table-item-content">
                                        {{to_fixed($booking->taxValue())}}
                                         <i class="icon-currency-sar"></i>
                                    </div>
                                </div>
                                @endif

                                <div class="table-card-item">
                                    <div class="table-item-title">{{__('Total Including VAT')}}</div>
                                    <div class="table-item-content">
                                        <span>
                                            <b>
                                                {{$booking->totalDemand()}}
                                                 <i class="icon-currency-sar"></i>
                                            </b>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="d-flex justify-content-center mb-4">
                    <a class="btn btn-main DoAction width-max" target="_blank"
                        href="{{route('bookings.invoice' , $booking->uuid) }}">
                        <i class="icon-printer"></i>
                        <span>{{__('Invoice')}}</span>
                    </a>
                </div>
            </div>

            @can('logs_booking')
            <div class="col-md-12">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">
                            {{__('Transaction History')}}

                        </h3>


                        <ul class="StepProgress">

                            @foreach($logs as $item)
                            <li class="StepProgress-item current" id="TR_{{ $item->id }}">
                                <span class="day">
                                    {{ \Carbon\Carbon::parse($item->created_at)->inApplicationTimezone()->locale(app()->getLocale())->diffForHumans() }}
                                </span>
                                <div class="notifi-progress-list">
                                    <div>
                                        <i class="icon-note-favorite ml-2"></i>
                                        {{__('Status')}} :
                                        <span class="badge {{$item->arrivedStatusBadge()}}">
                                            {{$item->arrivedStatusName()}}
                                        </span>
                                    </div>
                                    <div>

                                        @if ($loop->first)

                                        <i class="icon-user ml-2"></i>
                                        {{__('Made')}}

                                        @if ($item->user_id)
                                        {{$item->user->name}} - Admin
                                        @else

                                        @if ($booking->client)
                                        <a wire__navigate href="{{ route('clients.show' , $booking->client) }}">
                                            {{ optional($booking->client)->name ?? '-' }}
                                        </a>
                                        @else
                                        <span>
                                            {{__('Deleted Account')}} ({{ $booking->client_id }})
                                        </span>
                                        @endif
                                        @endif

                                        {{__('a New Booking')}}

                                        @else

                                        <i class="icon-user ml-2"></i>
                                       {{__('Booking Status Changed By')}}

                                        @if ($item->user_id)
                                        {{$item->user->name}} - Admin
                                        @else

                                        @if ($booking->client)
                                        <a wire__navigate href="{{ route('clients.show' , $booking->client) }}">
                                            {{ optional($booking->client)->name ?? '-' }}
                                        </a>
                                        @else
                                        <span>
                                            {{__('Deleted Account')}} ({{ $booking->client_id }})
                                        </span>
                                        @endif
                                        @endif
                                        @endif



                                    </div>
                                    <div>
                                        <i class="icon-calendar ml-2"></i>
                                        {{__('Time')}} :
                                        <span>{{
                                            \Carbon\Carbon::parse($item->created_at)
                                            ->inApplicationTimezone()
                                            ->locale(app()->getLocale())
                                            ->translatedFormat('l,d M ,Y g:i:s A') }}</span>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endcan


        </div>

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
                        <p>{{__('Are You Sure You Want to Change the Execution Status To')}} {{ $arrivedNewStatusName }}</p>
                        <button type="button" class="swal2-styled swal2-confirm " data-dismiss="modal"
                            data-bs-dismiss="modal" wire:click='changeArrivedStatus'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel " data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade" id="logs_modal" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="content">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            {{__('Status')}}
                                        </th>
                                        <th>
                                            {{__('Who Changed the Status')}}
                                        </th>
                                        <th>
                                            {{__('Time')}}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logs as $item)
                                    <tr id="TR_{{ $item->id }}">
                                        <td>
                                            {{$item->arrivedStatusName()}}
                                        </td>
                                        <td>
                                            @if ($item->user_id)
                                            {{$item->user->name}} - Admin
                                            @else

                                            @if ($booking->client)
                                            <a wire__navigate href="{{ route('clients.show' , $booking->client) }}">
                                                {{ optional($booking->client)->name ?? '-' }}
                                            </a>
                                            @else
                                            <span>
                                                {{__('Deleted Account')}} ({{ $booking->client_id }})
                                            </span>
                                            @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{
                                            \Carbon\Carbon::parse($item->created_at)
                                            ->inApplicationTimezone()
                                            ->locale(app()->getLocale())
                                            ->translatedFormat('l,d M ,Y g:i:s A') }}
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="approve-buttons">

                        <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('Close')}}</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@push('css')
<style>
    .select2-container {
        width: 100% !important;

    }

    .custom-card-box {
        height: calc(87% - 2rem);

    }

    .select2-container--default .select2-results__option {
        padding: 1.1rem 1.2rem;
    }
</style>
@endpush
@push('js')
<script>
    function formatState (state) {
        if (!state.id) {
            return state.text;
        }
        var text = state.text.split(',')
        var $state = $(
            `<span class="state-icon" data-status="${text[0]}"></span><span>${text[0]}</span>`
        );
        return $state;
    };


    $('#statusSelect').select2({
        minimumResultsForSearch: -1,
        templateResult: formatState
    });


    $('#statusSelect').on('change', function(e) {
        @this.setArrivedStatus(e.target.value);
        $('#change_arrived_status').modal('show');
    });

    jQuery(document).ready(function() {
        // Find all elements with the downloadLink class
        var downloadLinks = document.querySelectorAll('.downloadLink');

        // Attach a click event listener to each download link
        downloadLinks.forEach(function (downloadLink) {
            downloadLink.addEventListener('click', function (event) {
                // Prevent the default link behavior (navigating to the href)
                event.preventDefault();

                // Get the image URL from the href attribute of the clicked link
                var imageUrl = downloadLink.getAttribute('href');


                if (!imageUrl) {
                   return toastr.error("{{ __('No Image To Download') }}");
                }

                // Fetch the image as a blob
                fetch(imageUrl)
                    .then(response => response.blob())
                    .then(blob => {
                        // Create a temporary anchor element
                        var tempLink = document.createElement('a');

                        // Create a URL for the blob and set it as the href attribute
                        var blobUrl = URL.createObjectURL(blob);
                        tempLink.href = blobUrl;

                        // Specify the download attribute to suggest the filename for the downloaded file
                        tempLink.setAttribute('download', 'image');

                        // Append the anchor element to the document body
                        document.body.appendChild(tempLink);

                        // Trigger a click event on the temporary anchor element
                        tempLink.click();

                        // Remove the temporary anchor element from the document
                        document.body.removeChild(tempLink);

                        // Revoke the blob URL to free up resources
                        URL.revokeObjectURL(blobUrl);
                    })
                    .catch(error => {
                        console.error('Error fetching the image:', error);
                    });
            });
        });
    });
</script>
@endpush

