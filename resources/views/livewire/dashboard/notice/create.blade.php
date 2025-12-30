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
                    <a wire__navigate="" href="{{ route('notices.index') }}" class="backIcon">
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
            <div x-data="{ scheduled: false }" class="row justify-content-center">
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="title">
                            <span>{{__('Title')}}</span>
                            <span class="required_star">*</span>
                        </label>
                        <div class="input-group input-group-solid">
                            <input wire:model.live.debounce.500ms="title" type="text"
                                class="form-control" placeholder="{{__('Enter Title')}}" name="title" id="title">
                        </div>
                        @error('title')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                        <span class="form-text text-muted"></span>
                    </div>
                    <div class="form-group">
                        <label for="content">
                            <span>{{__('Content')}}</span>
                            <span class="required_star">*</span>
                        </label>
                        <div class="input-group input-group-solid">
                            <textarea wire:model.live.debounce.500ms="content"
                                placeholder="{{__('Enter Content')}}" class="form-control" name="content"
                                id="content" cols="30" rows="10"></textarea>
                        </div>
                        @error('content')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                        <span class="form-text text-muted"></span>
                    </div>
                    <div class="form-group mb-0">
                        <span class="mb-4 d-block">{{__('Attach Notification Image (Optional)')}}</span>
                        <div class="userImage">
                            <img src="{{ $image?->temporaryUrl() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}"
                                class="icon-upload">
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
                </div>
                <div class="col-md-7">
                    <div class="iphone-height-wrapper">
                        <div class="text-center">
                            <h3>{{__('Preview Before Sending')}}</h3>
                        </div>
                        <div class="iphone-x-wrapper">

                            <s wire:poll.15s>

                                @php
                                $now = now()->inApplicationTimezone();
                                @endphp

                                {{ $now->format('g:i') }}
                                <span>
                                    {{ $now->format('l') }},
                                    {{ $now->format('d') }}
                                    {{ $now->format('F')}}
                                </span>
                            </s>
                            <div class="notifcation-msg">
                                <div class="push__box">
                                    <div class="push__content">
                                        <div class="push__top">
                                            <div class="col">
                                                <div class="push__imgwrap">
                                                    <img class="push__icon"
                                                        src="{{asset('dashboard_assets/assets/images/logo/icon-logo-transparent.png?v=1.0')}}"
                                                        alt="logo" width="10">
                                                </div>
                                                <span class="push__title">{{__('Tareq alqeyada')}}</span>
                                            </div>
                                            <div class="col">
                                                <div class="push__time">{{__('Now')}}</div>
                                            </div>
                                        </div>
                                        <div class="push__main">
                                            <div class="push__person" id="notifi_iphone_title">
                                                {{ $title ? $title : __("Notification") }}
                                            </div>

                                            <p id="notifi_iphone_msg">

                                                {{ $content ? $content : __("Send Notification to Mobile App")}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <span>Left action button</span>
                            <span>Right action button</span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="col-md-12">

                        <label class="switchy switchy-sm mb-4 mt-4" wire:ignore>
                            <input x-model='scheduled' wire:model="scheduled"
                                type="checkbox" name="scheduled" class="CheckedItem" id="scheduled">
                           {{__('Enable Notification Scheduling?')}}
                        </label>
                        @error('scheduled')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                        <span class="form-text text-muted"></span>
                    </div>
                    <div class="w-100"></div>
                </div>
                <div :class="scheduled ? '' : 'd-none'" class="col-md-12">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date">
                                    <span>
                                        {{__('Send Date')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-calendar"></i>
                                        </span>
                                    </div>
                                    <input wire:model="date" type="text"
                                        class="form-control dateCustom datepicker radius-left-7"
                                        placeholder="إدخل تاريخ الإرسال" name="date" id="date"
                                        aria-required="true" autocomplete="off">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                                @error('date')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="time">
                                    <span>
                                       {{__('Sending time')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-clock"></i>
                                        </span>
                                    </div>
                                    <input wire:model="time" type="text"
                                        class="form-control timeCustom timepicker radius-left-7"
                                        placeholder="{{__('Sending time')}}" name="time" id="time"
                                        aria-required="true">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>
                                @error('time')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="save-wrapper">
                        <button type="submit" class="btn btn-main has-spinner-link"
                            wire:loading.class="loading" wire:loading.attr="disabled">
                            <div class="button_text">
                                <i class="fe-check"></i>
                                <span>{{__('Send')}}</span>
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
</div>

@push('js')
<script>
    function setInputListener(inputSelector, outputSelector) {
            const input_notification = document.querySelector(inputSelector);
            const output_notification = document.querySelector(outputSelector);

            input_notification.addEventListener("input", () => {
                output_notification.textContent = input_notification.value;
            });
        }

        // document.addEventListener("DOMContentLoaded", () => {
            setInputListener("#title", "#notifi_iphone_title");
            setInputListener("#content", "#notifi_iphone_msg");
        // });
</script>



<script>
    // jQuery(document).ready(function() {

    setTimeout(() => {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            startDate: '2000-01-01',
            autoclose: true,
            rtl: {{ app()->getLocale() == 'ar' ? 'true' : 'false' }},
            // todayHighlight: true
        }).on('changeDate', function(e) {
            @this.setDate($(this).val());
        });

        $('.timepicker').timepicker({
            showMeridian: true,
            minuteStep: 1
        }).on('changeTime.timepicker', function(e) {
            const selectedTime = $(this).val();
            @this.setTime(selectedTime);
        });
    }, 300);
        // });
</script>

@endpush
