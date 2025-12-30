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
                            <a wire__navigate href="{{ route($pluralClassName.'.index') }}" class="backIcon">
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
                            <label class="mb-4">{{__('Image')}}</label>
                            <div class="userImage userPage">
                                <img
                                    src="{{ $image?->temporaryUrl() ?? $client?->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}">
                                <div class="upload-btn-wrapper">
                                    <button class="btn">
                                        <i class="fi-rr-upload"></i>
                                    </button>
                                    <input wire:model='image' type="file" name="value_text" class="logo">
                                </div>
                                <div class="has-spinner-link loading" wire:loading wire:target="image"></div>
                            </div>
                            @error('image')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <label for="name">
                                    {{__('Name')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="name" type="text" class="form-control"
                                        placeholder="{{__('Name')}}" name="name" id="name" aria-required="true">
                                </div>
                                @error('name')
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
                                <label for="email">
                                    {{__('Email')}}
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="email" type="text" class="form-control "
                                        placeholder="{{__('Email Address')}}" name="email" id="email">
                                </div>
                                @error('email')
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
                                <label for="phone_number">
                                    {{__('Phone Number')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <input onkeypress="return isNumberKey(this, event);" wire:model="phone_number"
                                        type="tel" id="phone_number" class="form-control phone_number"
                                        placeholder="{{__('Phone Number')}}" name="phone_number">
                                </div>
                                @error('phone_number')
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
                                <label for="gender">
                                    <span>
                                        {{__('Gender')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <select class="form-control" name="gender" id="gender">
                                        <option value="">
                                            {{__('Select Gender')}}
                                        </option>
                                        <option @selected($gender==\App\Enums\Gender::MALE)
                                            value="{{\App\Enums\Gender::MALE}}">
                                            {{__('Male')}}
                                        </option>
                                        <option @selected($gender==\App\Enums\Gender::FEMALE)
                                            value="{{ \App\Enums\Gender::FEMALE }}">
                                            {{__('Female')}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="dob">
                                    <span>
                                        {{__('Date of Birth')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-calendar"></i>
                                        </span>
                                    </div>
                                    <input wire:model="dob" type="text"
                                        class="form-control dateCustom datepicker radius-left-7"
                                        placeholder="{{__('Date of Birth')}}" name="dob" id="dob" aria-required="true"
                                        autocomplete="off">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                                @error('dob')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="status" type="checkbox" name="status" class="CheckedItem"
                                        id="status">
                                    <span></span>
                                </label>
                                <label for="status" class="mb-0 mr-3">
                                    {{__('Status')}}
                                </label>
                                @error('status')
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
                                <button type="submit" class="btn btn-main has-spinner-link" wire:loading.class="loading"
                                    wire:loading.attr="disabled">
                                    <div class="button_text">
                                        <i class="fe-check"></i>
                                        <span>{{__('Save')}}</span>
                                    </div>
                                </button>
                                <a wire__navigate href="{{ route($pluralClassName.'.index') }}"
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
@script
<script>
    initSelect2();

    $('#gender').on('change', function(e) {
        @this.set('gender', e.target.value);
    });

    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        startDate: '2000-01-01',
        rtl: {{ app()->getLocale() == 'ar' ? 'true' : 'false' }},
        autoclose: true
    }).on('changeDate', function(e) {
        @this.setDob($(this).val());
    });

    var phoneInput = document.querySelector(".phone_number");

    setTimeout(() => {

        updateOnlyCountries('{{ $iso2 }}' , phoneInput);

        iti.setCountry('{{ $iso2 }}');
    }, 300);

    phoneInput.addEventListener("countrychange", function() {

        const countryData = iti.getSelectedCountryData();

        @this.set('iso2' , countryData.iso2);
    });

</script>
@endscript