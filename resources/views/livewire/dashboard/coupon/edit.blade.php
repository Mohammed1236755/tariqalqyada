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
                            <a wire__navigate href="{{ route($pluralClassName.'.index',[$model_name]) }}" class="backIcon">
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
                <form wire:submit='update'>
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="code">
                                    <span>{{__('Coupon')}}</span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="code" type="text" class="form-control"
                                        placeholder="{{__('Enter Coupon')}}" name="code" id="code">
                                </div>
                                @error('code')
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
                                <label for="type">
                                    <span>
                                        {{__('Type')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <select class="form-control"  name="type" id="type">
                                        <option value="">
                                           {{__('Select Type')}}
                                        </option>
                                        <option  @selected($type == 1) value="1">
                                            نسبة
                                        </option>
                                        <option @selected($type == 2)  value="2">
                                            قيمة ثابته
                                        </option>
                                    </select>
                                </div>
                                @error('type')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="value">
                                    <span id="value_related">
                                        {{__('Value')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="value" type="text" class="form-control"
                                        placeholder="{{__('Enter Value')}}" name="value" id="value" aria-required="true"
                                        inputmode="numeric" onkeypress="return isNumberKey(this, event);">
                                </div>
                                @error('value')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="expire_date">
                                    <span>
                                        {{__('Expiration Date')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-calendar"></i>
                                        </span>
                                    </div>
                                    <input wire:model="expire_date" type="text"
                                        class="form-control dateCustom datepicker radius-left-7"
                                        placeholder="إدخل تاريخ الإنتهاء" name="expire_date" id="expire_date"
                                        aria-required="true" autocomplete="off">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                                @error('expire_date')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>

                        @if ($model_name == 'order')

                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="minimum_purchases">
                                        <span id="minimum_purchases_related">
                                            {{__('Minimum Purchase Value')}}
                                        </span>
                                    </label>
                                    <div class="input-group input-group-solid">
                                        <input wire:model="minimum_purchases" type="text"
                                            class="form-control" placeholder="{{__('Enter Minimum Purchase Value')}}"
                                            name="minimum_purchases" id="minimum_purchases" aria-required="true"
                                            inputmode="numeric" onkeypress="return isNumberKey(this, event);">
                                    </div>
                                    @error('minimum_purchases')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <span class="form-text text-muted"></span>
                                </div>
                            </div>
                        @endif
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="total_number_of_times_of_use">
                                    <span id="total_number_of_times_of_use_related">
                                        {{__('Usage Limit for All Customers')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="total_number_of_times_of_use" type="text"
                                        class="form-control" placeholder="{{__('Enter Usage Limit')}}"
                                        name="total_number_of_times_of_use" id="total_number_of_times_of_use"
                                        aria-required="true" inputmode="numeric"
                                        onkeypress="return isNumberKey(this, event);">
                                </div>
                                @error('total_number_of_times_of_use')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="total_number_of_times_of_use_for_one_customer">
                                    <span id="total_number_of_times_of_use_for_one_customer_related">
                                        {{__('Usage Limit Per User')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input
                                        wire:model="total_number_of_times_of_use_for_one_customer"
                                        type="text" class="form-control"
                                        placeholder="{{__('Enter Usage Limit Per User')}}"
                                        name="total_number_of_times_of_use_for_one_customer"
                                        id="total_number_of_times_of_use_for_one_customer" aria-required="true"
                                        inputmode="numeric" onkeypress="return isNumberKey(this, event);">
                                </div>
                                @error('total_number_of_times_of_use_for_one_customer')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        @if ($model_name == 'order')
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <div class="d-flex align-items-center mb-4">
                                    <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                        <input wire:model="except_discount_products" type="checkbox"
                                            name="except_discount_products" class="CheckedItem"
                                            id="except_discount_products">
                                        <span></span>
                                    </label>
                                    <label for="except_discount_products" class="mb-0 mr-3">
                                        <span>
                                            {{__('Exclude Discounted Products')}}
                                        </span>
                                    </label>
                                    @error('except_discount_products')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <span class="form-text text-muted"></span>
                                </div>
                            </div>
                        @endif
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="visible" type="checkbox" name="visible"
                                        class="CheckedItem" id="visible">
                                    <span></span>
                                </label>
                                <label for="visible" class="mb-0 mr-2">
                                    <span>
                                        {{__('Display Status')}}
                                    </span>
                                </label>
                                @error('visible')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="save-wrapper">
                                <button type="submit" class="btn btn-main has-spinner-link"
                                    wire:loading.class="loading" wire:loading.attr="disabled">
                                    <div class="button_text">
                                        <i class="fe-check"></i>
                                        <span>{{__('Save')}}</span>
                                    </div>
                                </button>
                                <a wire__navigate href="{{ route($pluralClassName.'.index',['model_name' , $model_name]) }}"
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
</div>
@push('js')
<script>
    initSelect2();

    $('#type').on('change', function(e) {
        @this.set('type', e.target.value);
    });

    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        startDate: '2000-01-01',
        autoclose: true,
        rtl: {{ app()->getLocale() == 'ar' ? 'true' : 'false' }},
         todayHighlight: true
    }).on('changeDate', function(e) {
        @this.setExpireDate($(this).val());
    });


</script>
@endpush
