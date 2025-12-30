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
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->

        <div class="card mini-chart-item">
            <div class="card-body">
                <div class="back_wrapper mb-4">
                    <a wire__navigate href="{{ route('orders.index') }}" class="backIcon">
                        <i class="fi-rr-angle-right"></i>
                    </a>
                    <span>
                        {{ __('Show Details') }}
                    </span>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class="fi-rr-hastag"></i>
                            {{__('Order Number')}}
                        </h3>
                        <p class="IdNumWrapper">
                            <span>
                                <span id="OrderNum" class="hide-txt">{{
                                    generateNumberWithHash($order->id) ?? '-'
                                    }}
                                </span>
                            </span>
                            {{ generateNumberWithHash($order->id) ?? '-' }}
                            <a href="javascript:void(0)" class="copyBtn copyToClipboardBtn" data-clipboard-action="copy"
                                data-clipboard-target="#OrderNum">
                                <i class="icon-copy"></i>
                            </a>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class=" fi-rr-calendar ml-2"></i>
                            {{__('Order Date')}}
                        </h3>
                        <p>
                            @if (app()->getLocale() == 'ar')
                            {{
                            \Carbon\Carbon::parse($order->created_at)
                            ->inApplicationTimezone()
                            ->locale(app()->getLocale())
                            ->translatedFormat('l,d M ,Y g:i:s A')
                            }}
                            @else
                            {{
                            \Carbon\Carbon::parse($order->created_at)
                            ->inApplicationTimezone()
                            ->locale('en')
                            ->translatedFormat('l,d M ,Y g:i:s A')
                            }}
                            @endif

                        </p>
                    </div>
                    @can('change_shipping_status_order')
                    <div wire:ignore class="col-md-4">
                        <h3 class="sub_title mb-3 mt-4">
                            <i class="icon-share ml-2"></i>
                            {{__('Order Status')}}
                        </h3>
                        <select id="statusSelect" class="form-control mb-0 statusChangeItem">
                            <option value="" selected disabled>{{__('Change Order Status')}}</option>
                            <option value="{{ \App\Models\Order::NEW }}" data-status="{{__('New')}}">
                                {{__('New')}}
                            </option>

                            <option value="{{ \App\Models\Order::LICENSE_IN_PROGRESS }}" data-status="{{ __('Preparation') }}">
                                {{__('Preparation')}}
                            </option>

                            <option value="{{ \App\Models\Order::READY_SHIPPING }}" data-status="{{ __('Shipped') }}">
                                {{__('Shipped')}}
                            </option>

                            <option value="{{ \App\Models\Order::DELIVERY_IS_IN_PROGRESS }}" data-status="{{ __('Delivering') }}">
                                {{__('Delivering')}}
                            </option>

                            <option value="{{ \App\Models\Order::DELIVERED }}" data-status="{{ __('Delivered') }}">
                                {{__('Delivered')}}
                            </option>

                            <option value="{{ \App\Models\Order::SHIPPING_CANCELED }}" data-status="{{ __('Canceled') }}">
                                {{__('Canceled')}}
                            </option>
                        </select>
                    </div>
                    @endcan

                    <div class="col-md-4">
                        <p class="mb-0 mt-3">
                            <span>
                                <i class="icon-share ml-2"></i>
                                {{__('Order Status')}} {{__('Current')}} :
                            </span>
                            <span class="badge {{ $order->shippingStatusBadge() }}">
                                {{ $order->shippingStatusName() ?? '-' }}
                            </span>
                        </p>
                    </div>
                </div>

                <br>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-4">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <h3 class="sub_title mb-4">{{__('Client information')}}</h3>
                        <p class="d-flex align-items-center">
                            <span>
                                <i class="icon-user ml-2"></i>
                                {{__('Client')}} :
                            </span>
                            <a wire__navigate href="{{ route('clients.show', $order->client_id) }}" class="user-wrapper">
                                <img alt="user"
                                    src="{{ $order->client?->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}"
                                    class="user-image-circle mini-30 mr-1 ml-1" />
                                @if ($order->client->isVerified())
                                <img alt="user" src="{{ asset('/dashboard_assets/assets/images/user/verify.png') }}"
                                    width="20" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="مستخدم موثوق">

                                @endif
                                {{ $order->client?->name ?? '-' }}
                            </a>
                        </p>
                        <p>
                            <span>
                                <i class="icon-call ml-2"></i>
                                {{__('Phone Number')}} :
                            </span>
                            <span dir="ltr">

                                <a href="tel:{{ $order->client?->phoneNumberWithCountryCode() }}">
                                    {{ $order->client?->phoneNumberWithCountryCode() }}
                                </a>
                            </span>
                        </p>
                        <p>
                            <span>
                                <i class="icon-global ml-2"></i>
                                {{__('Country')}} :
                            </span>
                            <span class="flag-image start">
                                @if ($order->client?->country)
                                <img width="20" src="{{ $order->client?->country?->flagImage() }}">
                                <span>{{ $order->client?->country?->name }}</span>
                                @else
                                <span>-</span>
                                @endif
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mini-chart-item height gray orderUserInfo">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="sub_title mb-0">{{__('Delivery')}}</h3>
                            <span class="image_shipp text-left">
                                <img width="50px"
                                    src="{{$order->shipping->image() ?? asset('/dashboard_assets/assets/images/icons/default_shipping.png')}}"
                                    alt="">
                            </span>
                        </div>
                        <div class="orderArrangeItems">
                            <p>
                                <span class="mb-0">{{__('Shipping Method')}}</span>
                            </p>
                            <p title="{{__('Shipping Company')}}">
                                <span>
                                    {{__('Shipping Company')}} :
                                </span>
                                <span>
                                    {{ $order->shipping?->name ?? '-' }}
                                </span>
                            </p>
                            <p>
                                <span> {{__('Type')}} :</span>
                                <span>{{ __($order->location?->type) ?? '-' }}</span>
                            </p>
                            <p>
                                <span>{{__('Country')}} :</span>
                                <span>{{ $order->city?->country?->name ?? '-'}}</span>
                            </p>
                            <p>
                                <span>{{__('City')}} :</span>
                                <span>{{ $order->city->name ?? '-' }}</span>
                            </p>
                            <p>
                                <span>
                                    {{__('Phone Number')}} :
                                </span>
                                <span dir="ltr">{{ $order->phoneNumberWithCountryCode() ?? '-' }}</span>
                            </p>
                            <p>
                                <span>
                                    <i class="fi-rr-map ml-2"></i>
                                    {{__('Address')}} :
                                </span>
                                <span>{{ $order->location?->details ?? '-' }}</span>
                            </p>
                            <p>
                                <span>
                                    <i class="fi-rr-clock ml-2"></i>
                                    {{__('Delivery Time')}} :
                                </span>
                                <span>{{ $order->shipping?->delivery_time ?? '-' }}</span>
                            </p>
                            <p>
                                <span>{{__('Address on Map')}} :</span>
                                <a target="_blank"
                                    href="http://maps.google.com/?q={{ $order->location?->lat }},{{ $order->location?->lng }}"
                                    class="location_link">
                                    {{__('Click Here')}}
                                    <i class="fi-rr-marker"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mini-chart-item height gray">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="sub_title mb-4">{{__('Payment Method ')}}</h3>

                            <div class="mb-4">
                                <span class="paymentTypeImg ">
                                    <img src="{{ $order->paymentMethodImage() }}"
                                        width="{{ $order->paymentImageWidth() }}">
                                </span>
                            </div>
                        </div>
                        <br>
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="sub_title mb-4">{{__('Payment Status')}}</h3>
                            @if ($order->status == \App\Models\Order::REVIEW)
                            <span class="badge badge-warning-3">
                                <i class="fi-rr-time-quarter-past"></i>
                                {{__('Pending')}}
                            </span>

                            @elseif ($order->status == \App\Models\Order::DECLINED)
                            <span class="badge badge-danger">
                                <i class="fe-x p-0"></i>
                                {{__('Declined')}}
                            </span>
                            @elseif ($order->status == \App\Models\Order::UNPAIED)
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
                        </div>
                        @if ($order->payment_method == \App\Models\Order::BANK_TRANSFER)
                        <h3 class="sub_title mb-4">{{__('Bank Transfer Information')}}</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <h4 class="sub_title mb-4">{{__('Transfer Bank Image')}}</h4>
                                    <div class="image-holder-wrapper">
                                        <a href="{{ $order->receipt() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}"
                                            target="_blank">
                                            <img alt="user"
                                                src="{{ $order->receipt() ?? asset('/dashboard_assets/assets/images/icons/upload_icon.svg') }}" />
                                        </a>
                                        <div class="actions_buttons">
                                            <a href="{{ $order->receipt() }}" class="downloadLink">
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
                            @if ($order->status == \App\Models\Order::REVIEW)
                            <div class="col-md-12">
                                <div class="text-center">
                                    <button data-toggle="modal" data-target="#active_modal" href="javascript:;"
                                        data-url="/" data-desc="حذف"
                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10 w-100"
                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                        <div class="button_text">
                                            <i class="fi-rr-checkbox"></i>
                                            {{__('Accept / Reject Transfer')}}
                                        </div>
                                    </button>
                                    @include('livewire.dashboard.order.active_modal')
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card mini-chart-item">
                    <div class="card-body">
                        <h3 class="sub_title mb-4 mr-2">{{__('Products')}}</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="width-70">#</th>
                                        <th>{{__('Product')}}</th>
                                        <th>{{__('Name')}}</th>
                                        <th>{{__('Product Code')}}</th>
                                        <th>{{__('Quantity')}}</th>
                                        <th>{{__('Price')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->products as $item)
                                    <tr>
                                        <td>
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            <img class="user-image-rounded"
                                                src="{{ $item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}">
                                        </td>
                                        <td>
                                            {{-- Edit Product Link --}}
                                            <a href="{{ route('products.edit' , $item) }}">{{ $item->name }}</a>
                                        </td>
                                        <td>
                                            {{ $item->sku }}
                                        </td>
                                        <td>
                                            {{ $item->pivot->quantity }}
                                        </td>
                                        <td>
                                            {{ $item->pivot->cost }}
                                             <i class="icon-currency-sar"></i>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card mini-chart-item">
                    <div class="card-body">
                        <h3 class="sub_title mb-4 mr-2">
                            {{__('Order Notes')}}
                        </h3>
                        <div class="orderNotesBox">
                            {{ $order->notes ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card mini-chart-item">
                    <div class="card-body pt-0 pb-0">
                        <div class="card-body">
                            <div class="tables_rows half_table">
                                <div class="table_card transparent">
                                    <div class="table-card-item">
                                        <div class="table-item-title">
                                            {{__('Total Product Price')}}
                                        </div>
                                        <div class="table-item-content">
                                            {{ $order->totalPriceOfProductsWithCoupon() }}
                                             <i class="icon-currency-sar"></i>
                                        </div>
                                    </div>
                                    <div class="table-card-item">
                                        <div class="table-item-title">{{__('Shipping')}}</div>
                                        <div class="table-item-content">
                                            {{ $order->shipping_price }}
                                             <i class="icon-currency-sar"></i>
                                        </div>
                                    </div>
                                    <div class="table-card-item">
                                        <div class="table-item-title">{{__('Cash on Delivery')}}</div>
                                        <div class="table-item-content">
                                            {{ $order->cash_on_delivary_price }}
                                             <i class="icon-currency-sar"></i>
                                        </div>
                                    </div>
                                    @if ($order->discountValue())
                                    <div class="table-card-item">
                                        <div class="table-item-title"> {{ __('Discount Value') }} </div>
                                        <div class="table-item-content">
                                            {{ $order->discountValue() }}
                                             <i class="icon-currency-sar"></i>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="table-card-item">
                                        <div class="table-item-title">{{__('Tax')}}
                                            % {{ $order->tax }}
                                        </div>
                                        <div class="table-item-content">
                                            {{ $order->productsTax() }}
                                             <i class="icon-currency-sar"></i>
                                        </div>
                                    </div>
                                    <div class="table-card-item">
                                        <div class="table-item-title"> {{__('Total Order')}}</div>
                                        <div class="table-item-content">
                                            <span>
                                                <b>
                                                    {{ $order->totalDemand() }}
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
            </div>
            <div class="col-md-12">
                <div class="text-center">
                    <a href="{{ route('orders.invoice' , $order) }}" target="_blank"
                        class="btn btn-main d-inline-block">
                        <i class="icon-printer mr-1"></i>
                        {{__('Print Invoice')}}
                    </a>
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
                        <p>{{__('Are You Sure You Want to Change the Execution Status To')}} {{ $shippingNewStatusName
                            }}</p>
                        <button type="button" class="swal2-styled swal2-confirm" data-bs-dismiss="modal"
                            data-dismiss="modal" wire:click='changeShippingStatus'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel" data-bs-dismiss="modal"
                            data-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
        @this.setShippingStatus(e.target.value);
        $('#change_shipping_status').modal('show');
    });

</script>

<script>
    jQuery(document).ready(function() {
            // Find all elements with the downloadLink class
            var downloadLinks = document.querySelectorAll('.downloadLink');

            // Attach a click event listener to each download link
            downloadLinks.forEach(function(downloadLink) {
                downloadLink.addEventListener('click', function(event) {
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

@push('css')
<style>
    .select2-container--default .select2-results__option {
        padding: 1.1rem 1.2rem;
    }

    .select2-container--default .select2-results>.select2-results__options {
        max-height: 100%;
    }
</style>
@endpush
