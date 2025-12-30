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
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <livewire:language-tabs key="name_transalte" :old="$name" name='name' title="{{__('Name')}}"
                                type='text' />
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="price">
                                    <span>
                                        {{__('Price')}}
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="price" type="text" class="form-control" placeholder="1000"
                                        name="price" aria-required="true" onkeypress="return isNumberKey(this, event);">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" style="border-right: 0">
                                             <i class="icon-currency-sar"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('price')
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
                                <label>
                                    <span>{{__('Categories')}}</span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="cities_wrapper">
                                    <input wire:model.live='keyWord' type="text"
                                        class="search-query form-control border-bottom-0"
                                        placeholder="{{__('Search for Category')}}">
                                    <div id="cities_checks">
                                        <div class="citesSelectWrap city_dev_checked">
                                            @foreach ($categories as $category)
                                            <div class="checkbox checkbox-primary form-check-block"
                                                id="city_{{$category->id}}">
                                                <input onclick="selectSubCategories(event , {{ $category->id }})"
                                                    wire:model='selectedCategories' class="CheckedItemCity cityItem"
                                                    type="checkbox" id="cities_{{$category->id}}"
                                                    value="{{$category->id}}">
                                                <label for="cities_{{$category->id}}">
                                                    {{ $category->name }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-100"></div>

                        <div class="col">
                            <livewire:language-tabs key="short_description" :old="$short_description"
                                title="{{__('Short Description')}}" name='short_description' type='textarea' />
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <div wire:ignore>
                                    <label for="description_ar">
                                        <span>
                                            {{__('Service Details (in Arabic)')}}
                                        </span>
                                    </label>
                                    <div id="description_ar" class="editor">
                                        {!! $description_ar !!}
                                    </div>
                                    <span class="form-text text-muted"></span>
                                </div>
                                @error('description_ar')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        @if ($is_english_active)
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <div wire:ignore>
                                    <label for="description_en">
                                        <span>
                                            {{__('Service Details (in English)')}}
                                        </span>
                                    </label>
                                    <div id="description_en" class="editor">
                                        {!! $description_en !!}
                                    </div>
                                    <span class="form-text text-muted"></span>
                                </div>
                                @error('description_en')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        @endif
                        <div class="col-12">
                            <label class="mb-4">
                                {{__('Service Image')}}
                                <span class="required_star">*</span>
                            </label>
                            <div class="userImage">
                                <img
                                    src="{{ $image?->temporaryUrl() ?? $service?->image() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}">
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="quantity">
                                    <span> {{__('Sub Images')}} <span data-toggle="tooltip" data-placement="bottom"
                                            title="" class="mdi mdi-alert-circle infoTooltip"
                                            data-original-title="{{__('Preferred image size: 500px * 500px, maximum allowed size: 2MB, supported formats: PNG, JPG, JPEG.')}}"></span></span>
                                </label>
                                <x-filepond::upload multiple acceptedFileTypes="image/*" wire:model="gallery"
                                    max-files="10" />
                                @error('gallery')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-3">
                            <div class="form-group svg-select-wrapper">
                                <label for="icon">
                                    <span>
                                        {{__('Icon')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <select id="svg_icon" onchange="@this.set('svg_icon', this.value)"
                                        class="form-control icon-select" name="icon">
                                    </select>
                                </div>
                                @error('svg_icon')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                        </div>
                        <div class="w-100"></div>
                        <div wire:ignore class="col-12">
                            <div class="custom-card-box">
                                <div class="card-body">
                                    <div class="col-12">
                                        <label class="mb-4 d-block">
                                            {{__('Payment Methods')}}
                                        </label>
                                    </div>
                                    @if (generalSettings()->is_active_tabby)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" type="checkbox" value="tabby"
                                                    name="tabby" class="CheckedItem" id="tabby">
                                                <span></span>
                                            </label>
                                            <label for="tabby" class="mb-0 mr-3">
                                                <span>
                                                    {{__('Tabby')}}
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif
                                    @if (generalSettings()->is_active_tamara)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" type="checkbox" value="tamara"
                                                    name="tamara" class="CheckedItem" id="tamara">
                                                <span></span>
                                            </label>
                                            <label for="tamara" class="mb-0 mr-3">
                                                <span>
                                                    {{__('Tamara')}}
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif

                                    @if (generalSettings()->is_active_moyasar)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" type="checkbox" name="moyasar"
                                                    class="CheckedItem" value="moyasar" id="moyasar">
                                                <span></span>
                                            </label>
                                            <label for="moyasar" class="mb-0 mr-3">
                                                <span>
                                                    {{__('Moyasar')}}
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif

                                    @if (generalSettings()->is_active_bank_transfer)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" value="bank_transfer"
                                                    type="checkbox" name="bank_transfer" class="CheckedItem"
                                                    id="bank_transfer">
                                                <span></span>
                                            </label>
                                            <label for="bank_transfer" class="mb-0 mr-3">
                                                <span>
                                                    {{__('Bank Transfer')}}
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif

                                    @if (generalSettings()->is_active_applepay)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" type="checkbox" name="moyasar_apple"
                                                    value="moyasar_apple" class="CheckedItem" id="moyasar_apple">
                                                <span></span>
                                            </label>
                                            <label for="moyasar_apple" class="mb-0 mr-3">
                                                <span>
                                                    Apple Pay
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif

                                    @if (generalSettings()->is_active_wallet)
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="payment_methods" type="checkbox" name="wallet"
                                                    value="wallet" class="CheckedItem" id="wallet">
                                                <span></span>
                                            </label>
                                            <label for="wallet" class="mb-0 mr-3">
                                                <span>
                                                    {{__('Wallet')}}
                                                </span>
                                            </label>
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4 mt-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="is_date_input" type="checkbox" name="is_date_input"
                                        class="CheckedItem" id="is_date_input">
                                    <span></span>
                                </label>
                                <label for="is_date_input" class="mb-0 mr-3">
                                    <span>
                                        {{__('Do you want to add a date and periods?')}}
                                    </span>
                                </label>
                                @error('is_date_input')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="visible" type="checkbox" name="visible" class="CheckedItem"
                                        id="visible">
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
                        <div wire:ignore.self class="col-md-6 mb-4" id="schedule_type_div" style="display: none;">
                            <label for="schedule_type">
                                <span>
                                    {{__('Select Type')}}
                                    <span class="required_star">*</span>
                                </span>
                            </label>
                            <div class="input-group input-group-solid">
                                <div class="w-100">
                                    <select class="form-control schedule_type" wire:model="schedule_type"
                                        name="schedule_types">
                                        <option value="">{{__('Select Type')}} </option>
                                        <option value="{{\App\Models\Service::OPEN}}"
                                            @selected($schedule_type==\App\Models\Service::OPEN)> مفتوح طوال
                                            العام </option>
                                        <option value="{{\App\Models\Service::SPECIFIC_PERIOd}}"
                                            @selected($schedule_type==\App\Models\Service::SPECIFIC_PERIOd)>
                                            فترة محددة </option>
                                    </select>
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                            </div>
                            @error('type')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>

                        <div wire:ignore.self class="col-md-6 mb-4" id="time_type_div" style="display: none;">
                            <label for="time_type">
                                <span>
                                    {{__('Booking Method')}}
                                </span>
                                <span class="required_star">*</span>
                            </label>
                            <div class="input-group input-group-solid">
                                <div class="w-100">
                                    <select class="form-control time_type" wire:model="time_type" name="time_types">
                                        <option value=""> {{__('Choose Method')}} </option>
                                        <option value="{{\App\Models\Service::HOUR}}"
                                            @selected($time_type==\App\Models\Service::HOUR)> {{__('By Hour')}} </option>
                                        <option value="{{\App\Models\Service::DAYS}}"
                                            @selected($time_type==\App\Models\Service::DAYS)> {{__('By Days')}} </option>
                                    </select>
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                            </div>
                            @error('time_type')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                        <div wire:ignore.self class="col-md-6 mb-4" id="period_time_div" style="display: none;">
                            <label for="period_time">
                                <span>
                                    {{__('Period (in minutes)')}}
                                </span>
                                <span class="required_star">*</span>
                            </label>

                            <div class="input-group input-group-solid">

                                <input wire:model="period_time" type="text" class="form-control" placeholder="30"
                                    name="period_time" aria-required="true"
                                    onkeypress="return isNumberKey(this, event);">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="border-right: 0">
                                        {{__('Minute')}}
                                    </span>
                                </div>
                            </div>
                            @error('period_time')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>

                        <div wire:ignore.self class="col-md-6 mb-4" id="number_of_can_booking_div"
                            style="display: none;">
                            <label for="number_of_can_booking">
                                <span id="number_of_can_booking_related">
                                    {{__('Number of people who can book at the same period or day (put 0 for unlimited booking)')}}
                                    <span class="required_star">*</span>
                                </span>
                            </label>
                            <div class="input-group input-group-solid">
                                <input wire:model="number_of_can_booking" type="text" class="form-control"
                                    placeholder="أدخل عدد مرات الحجز" name="number_of_can_booking"
                                    id="number_of_can_booking" aria-required="true" inputmode="numeric"
                                    onkeypress="return isNumberKey(this, event);">
                            </div>
                            @error('number_of_can_booking')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span class="form-text text-muted"></span>
                        </div>
                        <div class="w-100"></div>

                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label for="total_number_of_times_of_booking">
                                    <span id="total_number_of_times_of_booking_related">
                                        {{__('Number of bookings for all customers')}}                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="total_number_of_times_of_booking" type="text"
                                        class="form-control" placeholder="{{__('Enter Usage Limit')}}"
                                        name="total_number_of_times_of_booking" id="total_number_of_times_of_booking"
                                        aria-required="true" inputmode="numeric"
                                        onkeypress="return isNumberKey(this, event);">
                                </div>
                                @error('total_number_of_times_of_booking')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>


                        <div class="kt-portlet border-0 mt-3">
                            <div class="kt-subheader-title p-3">
                                <h3 class="kt-subheader__title mb-0">{{__('Questions')}}</h3>
                            </div>

                            <div class="kt-portlet__head  border-0">

                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        {{__('Add Questions or Upload Files for the Service')}}
                                    </h3>
                                    <button type="button" class="btn btn-xs btn-main has-spinner-link mr-3"
                                        wire:click='addQuestion' wire:loading.class="loading"
                                        wire:loading.attr="disabled">
                                        <div class="button_text">
                                            <i class="fe-plus"></i>
                                            <span>{{__('Add')}}</span>
                                        </div>
                                    </button>
                                </div>
                            </div>
                            <div class="kt-portlet__body">
                                <form wire:submit.prevent='store'>
                                    <div class="row">
                                        <div class="col-md-12">
                                            @foreach ($questions as $index => $item)
                                            <div class="form-group">
                                                <div class="input-group input-group-solid">
                                                    <input wire:model="questions.{{ $index }}.name.ar" type="text"
                                                        class="form-control ml-3 radius-7"
                                                        placeholder="{{__('Enter Field Title (in Arabic)')}}" name="name"
                                                        aria-required="true">
                                                    @if ($is_english_active)
                                                    <input wire:model="questions.{{ $index }}.name.en" type="text"
                                                        class="form-control radius-7"
                                                        placeholder="{{__('Enter Field Title (in English)')}}" name="name"
                                                        aria-required="true">
                                                    @endif
                                                    <div class="col">
                                                        <div wire:ignore class="input-group input-group-solid">
                                                            <div class="w-100">
                                                                <select class="form-control questions_type"
                                                                    wire:model="questions.{{ $index }}.type"
                                                                    data-var="questions.{{ $index }}.type" name="type">
                                                                    <option @selected($questions[$index]['type']==null || $questions[$index]['type']=='text') value="text">
                                                                         {{__('Add Text')}}
                                                                     </option>
                                                                    <option @selected($questions[$index]['type']=='file') value="file">
                                                                         {{__('Upload File or Image')}}
                                                                    </option>
                                                                    <option @selected($questions[$index]['type']=='date') value="date">
                                                                        {{ __('Date') }}
                                                                    </option>
                                                                </select>
                                                                <i class="la la-angle-down arrow-icon"></i>
                                                            </div>
                                                        </div>
                                                        @error('type')
                                                        <span class="text-danger">
                                                            {{ $message }}
                                                        </span>
                                                        @enderror
                                                    </div>


                                                    <button type="button"
                                                        class="btn m-btn--pill btn-sm m-btn--air btn-outline-danger m-btn m-btn--custom mr-3"
                                                        wire:click='deleteQuestion({{ $index }})'>
                                                        <i class="icon-trash ml-1"></i>
                                                        {{__('Delete')}}
                                                    </button>
                                                </div>
                                                <span class="form-text text-muted"></span>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </form>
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

@push('css')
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

    .select2-container .select2-selection--single {
        max-width: 100%;
    }
</style>
@endpush

@push('js')
<script>
    ClassicEditor
        .create(document.querySelector('#description_ar'), {
            image: {
            resizeUnit: "%",
            },
            extraPlugins: [SimpleUploadAdapterPlugin],
            language: 'ar'
        })
        .then(editor => {
            editor.model.document.on('change:data', () => {
                @this.set('description_ar', editor.getData());
            })
        })
        .catch(error => {
            console.error(error);
        });

        @if ($is_english_active)

            ClassicEditor
                .create(document.querySelector('#description_en'), {
                    image: {
                    resizeUnit: "%",
                    },
                    extraPlugins: [SimpleUploadAdapterPlugin],
                    language: 'ar'
                })
                .then(editor => {
                    editor.model.document.on('change:data', () => {
                        @this.set('description_en', editor.getData());
                    })
                })
                .catch(error => {
                    console.error(error);
                });

        @endif

        initSelect2();
        function initIconsSelect2()
        {
            $(".icon-select").select2({
                placeholder: '{{__('Search')}}',
                dropdownParent: $('.svg-select-wrapper'),
                language: {
                    noResults: function() {
                        return '{{__('No Results Found')}}';
                    },
                    errorLoading: function() {
                        return '{{__('No Results Found')}}';
                    },
                    loadingMore: function() {
                        return $('<div>', {
                            class: 'loader-dots center',
                            text: '',
                        }).prop('outerHTML'); // Return as an HTML string
                    }
                },
                templateResult: formatImage,
                    ajax: {
                        url: "{{ route('icons.search') }}",
                        dataType: 'json',
                        type: "GET",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        cache: true,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page || 1 // Pagination
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        text: item.filename,
                                        id: item.id,
                                        image: item.path
                                    }
                                }),
                                pagination: {
                                    more: data.next_page_url !== null
                                }
                            };
                        }
                    }
                });

        }

    function formatImage(item) {
        return $(
            `<span class="custom-user-select"><img height="50px" width="50px" src="${item.image}" class="img-flag"> </span>`
        );
    }

        Livewire.hook('request', ({
            uri,
            options,
            payload,
            respond,
            succeed,
            fail
        }) => {
            succeed(({
                snapshot,
                effect
            }) => {
                queueMicrotask(() => {
                    setTimeout(() => {
                        initIconsSelect2();
                    }, 300);
                })
            })
        });

    initIconsSelect2();

    var icons = [];

    var icons = @json($icons);

    for (let index = 0; index < icons.length; index++) {

        var iconSelect = $(`#svg_icon`);

        var option = new Option(icons[index].filename, icons[index].id, true, true);

        $(iconSelect).append(option);
    }

var scheduleTypeDiv = document.getElementById('schedule_type_div');
var timeTypeDiv = document.getElementById('time_type_div');
var periodTimeDiv = document.getElementById('period_time_div');
var numberOfCanBookingDiv = document.getElementById('number_of_can_booking_div');


$('#type').on('change', function(e) {

    @this.set('type', e.target.value);
});

$('.schedule_type').on('change', function(e) {
    console.log(e.target);

      // Toggle visibility based on checkbox status
    if (e.target.value != '{{\App\Models\Service::OPEN}}') {
        timeTypeDiv.style.display = 'block';
        if($('.time_type').val() == '{{\App\Models\Service::HOUR}}'){
            periodTimeDiv.style.display = 'block';
        }
    } else {
        timeTypeDiv.style.display = 'none';
        periodTimeDiv.style.display = 'none';
    }


    @this.set('schedule_type', e.target.value);
});

$('.time_type').on('change', function(e) {
    console.log(e.target);

     // Toggle visibility based on checkbox status
     if (e.target.value == '{{\App\Models\Service::HOUR}}') {
        periodTimeDiv.style.display = 'block';
    } else {
        periodTimeDiv.style.display = 'none';
    }

    @this.set('time_type', e.target.value);
});

// $('.questions_type').on('change', function(e) {
//     console.log(e.target);

//     @this.set(e.target.dataset.var, e.target.value);
// });

$(document).on('change', '.questions_type', function(e) {
    const variable = $(this).data('var');
    const value = $(this).val();

    console.log(variable, value);

    if (variable) {
        @this.set(variable, value);
    }
});



var is_date_input = document.getElementById('is_date_input');

is_date_input.addEventListener('change', function() {
    // Toggle visibility based on checkbox status
    if (this.checked) {
        scheduleTypeDiv.style.display = 'block';
        // timeTypeDiv.style.display = 'block';
        // periodTimeDiv.style.display = 'block';
        numberOfCanBookingDiv.style.display = 'block';
    } else {
        scheduleTypeDiv.style.display = 'none';
        timeTypeDiv.style.display = 'none';
        periodTimeDiv.style.display = 'none';
        numberOfCanBookingDiv.style.display = 'none';
    }
});
// Toggle visibility based on checkbox status
if ({{$is_date_input ? 'true' : 'false'}}) {
    scheduleTypeDiv.style.display = 'block';
    if ({{$schedule_type != \App\Models\Service::OPEN ? 'true' : 'false'}}) {
        timeTypeDiv.style.display = 'block';

        if ({{$time_type == \App\Models\Service::HOUR ? 'true' : 'false'}}) {
            periodTimeDiv.style.display = 'block';
        }

    }

    numberOfCanBookingDiv.style.display = 'block';
} else {
    scheduleTypeDiv.style.display = 'none';
    timeTypeDiv.style.display = 'none';
    periodTimeDiv.style.display = 'none';
    numberOfCanBookingDiv.style.display = 'none';
}

function selectSubCategories(event , id)
{
    if (event.target.checked) {
        @this.addToSelectedCategories(id)
    }else{
        @this.removeFromSelectedCategories(id)
    }
}

</script>
@endpush
