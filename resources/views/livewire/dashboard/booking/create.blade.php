<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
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
                    {{ $subTitle }}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ $pageTitle }}
                </a>
            </div>
        </div>
    </div>
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
 <!--begin::Portlet-->
 <div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">
                <div class="back_wrapper">
                    <a wire__navigate href="{{ route($pluralClassName . '.index') }}" class="backIcon">
                        <i class="fi-rr-angle-right"></i>
                    </a>
                    <span>
                        {{ $pageTitle }}
                    </span>
                </div>
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        <form wire:submit='store'>
            <div class="row align-items-center">
                <div class="w-100"></div>
                <div wire:ignore.self class="col-md-12" id="service_id_div">
                    <label for="selectedUsers">{{__('Select Service')}}</label>
                    <div wire:ignore class="input-group input-group-solid">
                        <div class="w-100">
                            <select class="form-control service_id"
                                wire:model="service_id" name="service_id">
                                <option value=""> {{__('Select Service')}} </option>
                                @foreach ($services as $service)
                                <option value="{{ $service->id }}"> {{ $service->name }} </option>
                                @endforeach
                            </select>
                            <i class="la la-angle-down arrow-icon"></i>
                        </div>
                    </div>
                    @error('service_id')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
                <div class="w-100"></div>
                <div class="col-md-10 mt-4">
                    <div class="form-group">
                        <div wire:ignore>
                            <label for="client_id">{{__('Select Client')}}</label>
                            <div class="input-field">
                                <select name="client_id" id="client_id" class="form-control">
                                </select>
                            </div>
                        </div>
                        @error('client_id')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 mt-4 pt-4">
                    <div class="form-group">
                        <div wire:ignore>
                            <a data-toggle="modal" data-target="#add_client_modal" href="javascript:;"
                                data-url="/" data-desc="حذف"
                                class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                wire:loading.class="loading" wire:loading.attr="disabled">
                                <div class="button_text">
                                    <i class="fe-plus"></i>
                                    {{__('Add New Client')}}
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div wire:ignore.self class="col-md-12" id="payment_type_div">
                    <label for="selectedUsers">{{__('Choose Payment Method')}}</label>
                    <div class="input-group input-group-solid">
                        <div wire:ignore class="w-100">
                            <select class="form-control payment_type"
                                wire:model="payment_type" id="payment_type"
                                name="payment_type">
                                @foreach ($payment_types as $type)
                                <option value="{{ $type}}"> {{ [
                                    \App\Models\Booking::BANK_TRANSFER => __('Bank Transfer'),
                                    \App\Models\Booking::DASBOARD => __('Dashboard Pay'),
                                    ][$type] }} </option>
                                @endforeach
                            </select>
                            <i class="la la-angle-down arrow-icon"></i>
                        </div>
                    </div>
                    @error('payment_type')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
                @if ($payment_type == \App\Models\Booking::BANK_TRANSFER)
                <div class="w-100"></div>
                <div wire:ignore.self id="receipt_section_image_upload" class="col-12 ">
                    <label class="mb-4">{{__('Transfer Bank Image')}} البنكي</label>
                    <div class="userImage newUploading w-100">

                        <div id="receipt_image_empty" class="text receipt_image_wrap">
                            <img src="{{ $receipt?->temporaryUrl() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}"
                                @if($receipt?->temporaryUrl()) style="max-width: 100px;" @endif>
                            @if(!$receipt?->temporaryUrl())
                            <p>{{__('Drag and Drop Images Here')}}</p>
                            @endif
                            @if($receipt?->temporaryUrl())
                            <button class="btn">
                                <i class="fi-rr-upload"></i>
                            </button>
                            @endif
                        </div>
                        <div class="upload-btn-wrapper">
                            <button class="btn">
                                <i class="fi-rr-upload"></i>
                            </button>
                            <input wire:model='receipt' type="file" name="value_text" class="logo">
                        </div>
                        <div class="has-spinner-link loading" wire:loading wire:target="receipt"></div>
                    </div>
                    @error('receipt')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
                @endif
                @if ($selected_service && $selected_service->hasDateInputQuestions())
                <div class="w-100"></div>
                <div wire:ignore.self class="col-md-12 mt-4" id="date_div">
                    <label for="selectedUsers">{{__('Select date')}}</label>

                    <div class="input-group input-group-solid">
                        <div class="w-100">
                            <input type="text" class="form-control" id="summaryDateRange"
                                name="birthday" value="10/24/1984" />
                        </div>
                        <i class="la la-angle-down arrow-icon"></i>
                    </div>
                    @error('start_date')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
                @if ($isHour)
                <div class="w-100"></div>
                <div wire:ignore.self class="col-md-12 mt-4" id="time_from_to_div">
                    <label for="selectedUsers">{{__('Select period')}} :</label>
                    <div class="row">
                        @foreach ($times as $time)
                        <div class="col-md-3">
                            <div class="d-flex align-items-center custom-time-item">
                                <label
                                    class="kt-checkbox kt-checkbox--success kt-size-table {{!$time['available'] ? 'kt-checkbox--disabled' : ''}}">
                                    <input wire:model="select_time" type="radio"
                                        value="{{$time['from']}}_{{$time['to']}}" name="select_time"
                                        @disabled(!$time['available'])
                                        class="CheckedItem {{!$time['available'] ? 'disabled' : ''}}"
                                        id="{{$time['from']}}_{{$time['to']}}">
                                    <span></span>
                                </label>
                                <label for="{{$time['from']}}_{{$time['to']}}"
                                    class="custom-time-item-label mb-0 mr-1">
                                    <span dir="ltr"
                                        style="{{!$time['available'] ? 'text-decoration: line-through;' : ''}}">

                                        {{$time['to']}} - {{$time['from']}}
                                    </span>
                                </label>
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('time_from_to')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
                @endif
                @endif
                <div class="w-100"></div>
                @if ($selected_service && $selected_service->hasQuestions())
                <div class="kt-portlet border-0 mt-3">
                    <div class="kt-subheader-title p-3">
                        <h3 class="kt-subheader__title mb-0">{{__('Questions')}}</h3>
                    </div>
                    <div class="kt-portlet__body">
                        <form wire:submit.prevent='store'>
                            <div class="row">
                                <div class="col-md-12">
                                    @foreach ($service_questions as $index => $item)
                                    <div class="form-group">
                                        <label for="" class="mb-3">{{ $item->name }}</label>
                                        @switch($item->type)
                                        @case('text')
                                        <input wire:model="questions.{{ $index }}.value"
                                            type="text" class="form-control radius-7"
                                            placeholder="{{__('Enter the answer to the question')}}" name="name"
                                            aria-required="true">
                                        @break

                                        @case('date')
                                        <input wire:model="questions.{{ $index }}.value"
                                                type="date" class="form-control radius-7"
                                                placeholder="{{__('Enter the date')}}" name="name"
                                                aria-required="true">
                        
                                        @break
                                        @case('file')
                                        <div class="userImage">
                                            <img
                                                src="{{ isset($questions[$index]['value']) ? $questions[$index]['value']?->temporaryUrl() : asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}">
                                            <div class="upload-btn-wrapper">
                                                <button class="btn">
                                                    <i class="fi-rr-upload"></i>
                                                </button>
                                                <input wire:model='questions.{{ $index }}.value'
                                                    type="file" name="questions_{{ $index }}_value"
                                                    class="logo">
                                            </div>

                                             <div class="has-spinner-link loading" wire:loading wire:target="questions.{{ $index }}.value"></div>
                                        </div>
                                        @break
                                        @default
                                        @endswitch
                                        @error('questions')
                                        <span class="text-danger">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="w-100"></div>
                @endif
                <div class="col-md-12 mt-4">
                    <label class="mb-3">{{__('Grand Total')}}</label>
                    <div class="card mini-chart-item">
                        <div class="card-body pt-0 pb-0">
                            <div class="card-body p-0">
                                <div class="tables_rows half_table">
                                    <div class="table_card transparent">
                                        <div class="table-card-item">
                                            <div class="table-item-title">
                                                {{__('Service Price')}}
                                            </div>
                                            <div class="table-item-content">
                                                @php
                                                $coupon_value = 0;
                                                if ($tax_on_merchant && $is_tax_active){
        
                                                $price_without_tax = $total_price - taxValue($total_price, $tax_on_merchant, $tax) ?? 0;
    
                                                }else{
                                                    $price_without_tax = $total_price?? 0;
                                                }
                                                @endphp
                                                {{$price_without_tax}}  
                                                <i class="icon-currency-sar"></i>
                                            </div>
                                        </div>  
                                        <div class="table-card-item" wire:ignore.self>
                                            <div class="table-item-title">
                                                {{__('Discount')}}
                                                {{ 
                                                $coupon ? 'الكود : ' . $coupon->code . '
                                                ('.($coupon->type == \App\Models\Coupon::FIXED_AMOUNT ? 
                                                $coupon->value . ' __("SAR") ' : $coupon->value .'%' ).') ' :
                                                ''
                                                }}
                                            </div>
                                            @if ($coupon)
                                            <div class="table-item-content">
                                                @if ($coupon->type == \App\Models\Coupon::FIXED_AMOUNT)
                                                {{$coupon_value = $coupon->value}}
                                                @elseif ($coupon->type == \App\Models\Coupon::RATE)
                                                @php
                                                $coupon_value= $price_without_tax * ($coupon->value /100);
                                                @endphp
                                                {{ to_fixed($coupon_value)}}
                                                @endif
                                                 <i class="icon-currency-sar"></i>
                                            </div>
                                            @else
                                            <div class="table-item-content add-coupon"
                                                onclick="toggelCouponInput()">
                                                {{__('Do You Have a Discount Coupon')}}
                                            </div>
                                            @endif
                                        </div>
                                        @if (!$coupon)
                                        <div class="table-item-content d-none mt-4" id="coupon_div"
                                            wire:ignore.self>
                                            <div class="d-flex gap-05">
                                                <input type="text" class="form-control"
                                                    placeholder="{{__('Enter Code')}}" name="coupon_input"
                                                    id="coupon_input" aria-required="true">
                                                <button
                                                    class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                    onclick="checkCoupon()" type="button"
                                                    wire:loading.class="loading"
                                                    wire:loading.attr="disabled">
                                                    <div class="button_text">
                                                        {{__('Verify')}}
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                        @endif
                                        @if ($is_tax_active)
                                        <div class="table-card-item">
                                            <div class="table-item-title">{{__('Tax')}}
                                                % {{$tax}} {{$tax_on_merchant ? ' ' : ''}}
                                            </div>
                                            <div class="table-item-content">
                                                {{taxValue($total_price, $tax_on_merchant, $tax) ?? 0}}
                                                 <i class="icon-currency-sar"></i>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="table-card-item">
                                            <div class="table-item-title">
                                                {{__('Total Including VAT')}}
                                            </div>
                                            <div class="table-item-content">
                                                <span>
                                                    <b>
                                                        {{
                                                        $price_without_tax + 
                                                        taxValue($total_price, $tax_on_merchant, $tax) - $coupon_value ?? 0
                                                        }}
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
                <div class="w-100"></div>
                <div class="col">
                    <div class="save-wrapper">
                        <button type="submit" class="btn btn-main has-spinner-link"
                            wire:loading.class="loading" wire:loading.attr="disabled">
                            <div class="button_text">
                                <i class="fe-check"></i>
                                <span>{{__('Complete Booking')}}</span>
                            </div>
                        </button>
                        <a wire__navigate href="{{ route($pluralClassName . '.index') }}"
                            class="btn m-btn--pill m-btn--air btn-outline-metal m-btn m-btn--custom">
                            <i class="fe-x-circle"></i>
                            <span>{{__('Cancel')}}</span>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
    </div>
    <div class="modal modalFade" id="add_client_modal" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Add')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="content row">
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <label for="user_name">
                                    {{__('Name')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="user_name" type="text" class="form-control"
                                        placeholder="{{__('Name')}}" name="user_name" id="user_name" aria-required="true">
                                </div>
                                @error('user_name')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <label for="user_email">
                                    {{__('Email')}}
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="user_email" type="email" class="form-control "
                                        placeholder="{{__('Email Address')}}" name="user_email" id="user_email">
                                </div>
                                @error('user_email')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <label for="user_phone_number">
                                    {{__('Phone Number')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <input onkeypress="return isNumberKey(this, event);"
                                        wire:model="user_phone_number" type="text"
                                        class="form-control phone_number" placeholder="{{__('Phone Number')}}"
                                        name="user_phone_number" id="user_phone_number">
                                </div>
                                @error('user_phone_number')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>

                    </div>
                    <div class="approve-buttons text-left">
                        <button type="button" class="swal2-styled swal2-confirm" wire:click='userStore'>{{__('Save')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('Close')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('css')
    <link href="{{ asset('/dashboard_assets/assets/css/summary-style.css?version='. \Illuminate\Support\Str::random() ) }}" rel="stylesheet">

    @if(app()->getLocale() == "en")
        <link href="{{ asset('/dashboard_assets/assets/css/summary-style-en.css?version='. \Illuminate\Support\Str::random() ) }}" rel="stylesheet">
    @endif

summary-style-en.css
<style>
    .ck-editor__editable:not(.ck-editor__nested-editable) {
        min-height: 200px;
    }

    .ck-editor__editable:not(.ck-editor__nested-editable) {
        min-height: 200px;
    }

    .sp-replacer {
        width: 100%;
        height: 38.4px;
    }

    .sp-dd {
        display: none
    }

    .inputColorWrapper {
        position: relative;
    }

    .inputColorVal {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #fff;
    }

    .input-group i {
        color: inherit;
    }

    .kt-checkbox>span {
        top: -3px;
    }

    .daterangepicker td.disabled {
        color: #999 !important;
    }

    .select2-container .select2-selection--single {
        max-width: 100%;
    }

    .table-item-content.add-coupon {
        color: red;
        cursor: pointer;
        /* Makes it look like a button */
    }

    .custom-time-item {
        background-color: #f5f7f9;
        border: 1px solid #e9e9e9;
        padding: 0;
        border-radius: 10px;
        margin-bottom: 1rem;
        padding-right: 10px;
    }

    .custom-time-item .custom-time-item-label {
        padding: 10px;
        width: 100%;
        height: 100%;
    }

    .custom-time-item .kt-checkbox.kt-checkbox--success>span {
        border-radius: 50px
    }

    .custom-time-item>label {
        cursor: pointer;
    }

    #coupon_div {
        max-width: 50%;
    }

    #coupon_div input {
        height: 44px;
    }

    @media(max-width: 576px) {
        #coupon_div {
            max-width: 100%;
        }
    }

    .daterangepicker .drp-calendar {
        max-width: max-content;
    }

    .kt-header-mobile--fixed .kt-wrapper {
        padding-top: 55px;
    }

</style>
@endpush

@push('js')
<script>
    function formatImage(client) {
        if (!client.id) {
            return client.text;
        }
        var $client = $(
            `<span class="custom-user-select"> <img height="50px" hight src="${client.image}" class="user-image-circle mini-30 mr-2"> ${client.text}</span>`
        );
        return $client;
    }

    function toggelCouponInput() {
        let couponDiv =  $('#coupon_div');

            // Toggle the 'd-none' class (add if present, remove if not)
        couponDiv.toggleClass('d-none');


    }

    function checkCoupon() {
        // Get the value of the coupon code input
        let couponCode = document.getElementById('coupon_input').value;

        // Call the Livewire method and pass the coupon code
        @this.checkCoupon(couponCode);


    }

    function initMultiSelect2() {

            // destroy if exists
        if ($('#client_id').data('select2')) {
            $('#client_id').select2('destroy');
        }
        // $('#client_id').remove();


        $("#client_id").select2({
            placeholder: '{{__('Select')}}',
            minimumResultsForSearch: 0,
            language: {
                noResults: function() {
                    return '{{__('No Results Found')}}';
                },
                errorLoading: function() {
                    return '{{__('No Results Found')}}';
                }
            },
            templateResult: formatImage,
            formatSelection: function(element){
                return `<span class="custom-user-select"> <img height="50px" hight src="${element.image}" class="user-image-circle mini-30 mr-2"> ${element.text}</span>`;
            },
            ajax: {
                url: "{{ route('clients.search') }}",
                dataType: 'json',
                type: "GET",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: function(term) {
                    return {
                        search: term.term,
                        // selected_id: window.new_client_id
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            let text;

                            let image = item.original_url;

                            if (item.name) {
                                text = item.name;
                            } else {
                                text = item.client_id;
                            }
                            return {
                                text: text,
                                id: item.id,
                                image: image
                            }
                        })
                    };
                }
            }
        });

        $('#client_id').one('select2:open', function(e) {
            $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
        });


    }

    $('.service_id').on('change', function(e) {
        @this.set('service_id', e.target.value);
        @this.getQuestions(e.target.value);

    });


    $('#client_id').on('change', function(e) {
        @this.set('client_id', $('#client_id').val());
    });

    $('#payment_type').on('change', function(e) {
        @this.set('payment_type', $('#payment_type').val());
    });


    $(function() {
        window.availableDates = [];
        window.new_client_id = null;
    });

    jQuery(document).ready(function() {

        initSelect2();

        setTimeout(() => {

            initMultiSelect2();
        }, 500);


        Livewire.on('new-user', function(event) {

            // window.new_client_id = event.client.id ;

            // Manually add the new user to the Select2 options
            var newOption = new Option(event.client.text, event.client.id, true, true);
            $('#client_id').append(newOption).trigger('change'); // Add and select the new user


            // setTimeout(() => {
            //     // initMultiSelect2()
            // }, 500);
        });

        Livewire.on('updatedServiceDates', function(event) {
            window.availableDates = event.dates;
            setTimeout(() => {
                window.start = moment(),
                    window.end = moment();

                function cb(start, end) {
                    console.log('trest2');

                    $('#from_date').val(moment(new Date(start)).format('DD-MM-YYYY'));
                    $('#to_date').val(moment(new Date(end)).format('DD-MM-YYYY'));
                    $('#moment_from_date').val(moment(new Date(start)).format('YYYY/MM/DD'));
                    $('#moment_to_date').val(moment(new Date(end)).format('YYYY/MM/DD'));
                    moment.updateLocale('ar', {
                        months: [
                            "{{ __('January') }}",
                            "{{ __('February') }}",
                            "{{ __('March') }}",
                            "{{ __('April') }}",
                            "{{ __('May') }}",
                            "{{ __('June') }}",
                            "{{ __('July') }}",
                            "{{ __('August') }}",
                            "{{ __('September') }}",
                            "{{ __('October') }}",
                            "{{ __('November') }}",
                            "{{ __('December') }}"
                        ]
                    });
                    // $('#summaryDateRange span').html(moment(new Date(start)).format('MMMM D, YYYY') + ' - ' + moment(new Date(end)).format('MMMM D, YYYY'));
                    if (moment(new Date(start)).format('MMMM D, YYYY') != moment(new Date(end)).format(
                            'MMMM D, YYYY')) {
                        $('#summaryDateRange span').html(moment(new Date(start)).format('MMMM D, YYYY') +
                            ' - ' + moment(new Date(end)).format('MMMM D, YYYY'));
                    } else {
                        $('#summaryDateRange span').html(moment(new Date(end)).format('MMMM D, YYYY'));
                    }
                    var val = '';
                    val = '{{__("Custom Range")}}';

                    if (val != '') {
                        $('#summaryDateRange .filterd').text(' ( ' + val + ' ) ');
                    }

                    // $('#is_filter').val(1);

                    @this.setDate(moment(new Date(start)).format('YYYY-MM-DD'), moment(new Date(end))
                        .format('YYYY-MM-DD'));
                }

                $('#summaryDateRange').daterangepicker({
                    autoApply: false,
                    startDate: window.start,
                    singleDatePicker: event.isHour,
                    alwaysShowCalendars: true,
                    todayHighlight: false,
                    minDate: '{{ Carbon\Carbon::now()->inApplicationTimezone()->format('Y-m-d') }}',
                    // maxDate: '{{ Carbon\Carbon::now()->inApplicationTimezone()->addYears(2)->format('Y-m-d') }}',
                    endDate: end,
                    opens: "{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}",
                    isInvalidDate: (date) => {
                        let formattedDate = date.format('YYYY-MM-DD');
                        return !window.availableDates.some(d => d == formattedDate);
                    },
                    linkedCalendars: false,
                    ranges: {
                        // 'اليوم': [moment(), moment()],
                        // 'بالأمس': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        // 'آخر 7 أيام': [moment().subtract(6, 'days'), moment()],
                        // 'آخر 30 يوم': [moment().subtract(29, 'days'), moment()],
                        // 'منذ بداية الشهر': [moment().startOf('month'), moment().endOf('month')],
                        // 'منذ بداية السنة': [moment().startOf('year'), moment()],
                        // 'منذ البداية': [moment('2024-01-01T00:00:02'), moment()],
                        // 'السنة الماضية': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                        // 'الشهر الماضي': [moment().subtract(1, 'months').startOf('month'), moment().subtract(1, 'months').endOf('month')],
                    },
                    "locale": {
                        "direction": "{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}",
                        "format": "DD/MM/YYYY",
                        "separator": " - ",
                        "applyLabel": "{{ __('Apply') }}",
                        "cancelLabel": "{{ __('Reset') }}",
                        "fromLabel": "{{ __('From') }}",
                        "toLabel": "{{ __('To') }}",
                        "customRangeLabel": "{{ __('Custom Range') }}",
                        "weekLabel": "{{ __('Week') }}",
                        "daysOfWeek": [
                            "{{ __('Sun') }}",
                            "{{ __('Mon') }}",
                            "{{ __('Tue') }}",
                            "{{ __('Wed') }}",
                            "{{ __('Thu') }}",
                            "{{ __('Fri') }}",
                            "{{ __('Sat') }}"
                        ],
                        "monthNames": [
                            "{{ __('January') }}",
                            "{{ __('February') }}",
                            "{{ __('March') }}",
                            "{{ __('April') }}",
                            "{{ __('May') }}",
                            "{{ __('June') }}",
                            "{{ __('July') }}",
                            "{{ __('August') }}",
                            "{{ __('September') }}",
                            "{{ __('October') }}",
                            "{{ __('November') }}",
                            "{{ __('December') }}"
                        ]
                    },
                }, cb)

                cb(window.start, window.end);

                $('#summaryDateRange').on('cancel.daterangepicker', function(ev, picker) {
                    //do something, like clearing an input
                    $('#summaryDateRange').data('daterangepicker').setStartDate(new Date);
                    $('#summaryDateRange').data('daterangepicker').setEndDate(new Date);

                    $('#summaryDateRange .filterd').text('  ');
                    return cb(window.start, window.end);
                });

                $('#summaryDateRange').on('show.daterangepicker', function(event, picker) {
                    picker.container.find('.drp-calendar td').removeClass('active in-range start-date end-date');
                });


                $('body, html').on('click', '.daterangepicker .ranges li', function(e) {

                    var val = $(this).attr("data-range-key");
                    $('#summaryDateRange .filterd').text(' ( ' + val + ' ) ');
                    // $('<b>' + val + '</b>').appendTo('#summaryDateRange .filterd');
                });
            }, 1000);

        });
    });
</script>

<script>
    var phoneInput = document.querySelector(".phone_number");

    phoneInput.addEventListener("countrychange", function() {

        const countryData = iti.getSelectedCountryData();

        @this.set('iso2' , countryData.iso2);
    });
</script>
@endpush
