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

                                {{$service->name}} - الفترات
                            </span>
                        </div>
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-actions ml-2">

                        <div class="btn-group" role="group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-task-square"></i>
                                    {{__('Operations')}}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                    style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">

                                    <li>

                                        <a class="dropdown-item DoAction acceptingBtn" data-toggle="modal"
                                            data-target="#remove_modal" href="javascript:;" data-url="/"
                                            data-desc="حذف">
                                            <i class="icon-trash"></i>
                                            <span>حذف الكل</span>
                                        </a>

                                    </li>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="kt-portlet__head-actions">
                        <button data-toggle="modal" data-target="#add_modal" href="javascript:;" data-url="/"
                            data-desc="حذف" class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                            wire:loading.class="loading" wire:loading.attr="disabled">
                            <div class="button_text">
                                <i class="fe-plus"></i>
                                إضافة
                            </div>
                        </button>


                    </div>


                </div>
            </div>
            <div class="kt-portlet__body">
                <form wire:submit='update'>
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="card mini-chart-item">
                                <div class="card-body">

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            السبت
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[1]->take(7) as $hour)
                                                <div class="selected-time loading">
                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>
                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[1])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(1)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[1]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الأحد
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[2]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[2])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(2)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[2]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الاثنين
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[3]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[3])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(3)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif

                                                @if(count($days[3]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الثلاثاء
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[4]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[4])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(4)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[4]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الاربعاء
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[5]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[5])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(5)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[5]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الخميس
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[6]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[6])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(6)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[6]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>


                                    <div class="times-items-wrapper">
                                        <div class="time-item-header">
                                            الجمعه
                                        </div>
                                        <div class="time-item-content">
                                            <div class="time-body">
                                                @foreach($days[7]->take(7) as $hour)
                                                <div class="selected-time">

                                                    <div class="clear">
                                                        <button wire:loading.class="loading"
                                                            wire:loading.attr="disabled" wire:target="deleteTime"
                                                            wire:click='setTimeToRemove({{$hour->id}})'
                                                            href="#delete_modal" data-toggle="modal"
                                                            data-target="#delete_modal" style="cursor: pointer"
                                                            data-status="new" data-status-ar="جديد"
                                                            class="has-spinner-link">
                                                            <div class="button_text">
                                                                <i class="fe-x"></i>
                                                            </div>
                                                        </button>

                                                    </div>

                                                    @if ($service->time_type == \App\Models\Service::HOUR)

                                                    <div class="time">
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}}
                                                        -
                                                        {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}}
                                                        - </div>
                                                    @endif
                                                    <div class="time"> {{$hour->specific_date}} </div>

                                                </div>
                                                @endforeach
                                                @if(count($days[7])>5)
                                                <div class="moreTimesBtn">
                                                    <button data-toggle="modal" wire:click='setDayNumber(7)'
                                                        data-target="#times_modal" href="javascript:;" data-url="/"
                                                        data-desc="حذف"
                                                        class="btn btn-main DoAction acceptingBtn has-spinner-link radius-10"
                                                        wire:loading.class="loading" wire:loading.attr="disabled">
                                                        <div class="button_text">
                                                            {{__('More')}}
                                                        </div>
                                                    </button>

                                                </div>
                                                @endif
                                                @if(count($days[7]) == 0)
                                                <div class="note note-info w-100">
                                                    <div class="alert-danger custom">
                                                        <span class="fi-rr-info ml-2"></span>
                                                        لا توجد فترات متاحة
                                                    </div>
                                                </div>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="w-100"></div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade" id="times_modal" role="dialog" aria-labelledby="staticBackdrop"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">جميع الفترات</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="content">
                        <div class="time-body modal_time">
                            @if ($model_days->count())
                            @foreach($model_days as $hour)
                            <div
                                class="selected-time @if ($service->time_type == \App\Models\Service::HOUR) hour @endif">
                                <div class="clear">
                                    <button wire:loading.class="loading" wire:loading.attr="disabled"
                                        wire:target="deleteTime" wire:click='setTimeToRemove({{$hour->id}})'
                                        href="#delete_modal" data-toggle="modal" data-target="#delete_modal"
                                        style="cursor: pointer" data-status="new" data-status-ar="جديد"
                                        class="has-spinner-link">
                                        <div class="button_text">
                                            <i class="fe-x"></i>
                                        </div>
                                    </button>
                                </div>
                                @if ($service->time_type == \App\Models\Service::HOUR)

                                <div class="time">
                                    {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_from)->format('h:i')}} -
                                    {{\Carbon\Carbon::createFromFormat('H:i:s',$hour->available_to)->format('h:i')}} -
                                </div>
                                @endif
                                <div class="time"> {{$hour->specific_date}} </div>

                            </div>
                            @endforeach
                            @endif

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة اوقات</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 tour-date-start">

                            <div class="form-group">
                                <label for="create_date">
                                    <span>
                                        من
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-calendar"></i>
                                        </span>
                                    </div>
                                    <input wire:model="create_date" type="text"
                                        class="form-control dateCustom datepicker_from radius-left-7"
                                        placeholder="المطلوب وضع فترة من و الى" name="create_date" id="create_date"
                                        aria-required="true" autocomplete="off">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>

                                @error('create_date')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>




                        </div>
                        <div class="col-md-6 tour-date-end">

                            <div class="form-group">
                                <label for="to_date">
                                    <span>
                                        الى
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-calendar"></i>
                                        </span>
                                    </div>
                                    <input wire:model="to_date" type="text"
                                        class="form-control dateCustom datepicker_to radius-left-7"
                                        placeholder="المطلوب وضع فترة من و الى" name="to_date" id="to_date"
                                        aria-required="true" autocomplete="off">
                                    <i class="la la-angle-down arrow-icon"></i>
                                </div>

                                @error('to_date')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>




                        </div>
                        @if ($service->time_type == \App\Models\Service::HOUR)
                        <div class="col-md-12">

                            <div class="times-wrap">

                                <label for="create_date">
                                    <span>
                                        المطلوب اختيار الاوقات المتاحة من و الى
                                    </span>
                                </label>

                                <div class="row text-center mx-0 time-selection-container">
                                    @foreach(['00:00:00', '01:00:00', '02:00:00', '03:00:00', '04:00:00', '05:00:00',
                                    '06:00:00', '07:00:00', '08:00:00', '09:00:00', '10:00:00', '11:00:00', '12:00:00',
                                    '13:00:00', '14:00:00', '15:00:00', '16:00:00', '17:00:00', '18:00:00', '19:00:00',
                                    '20:00:00', '21:00:00', '22:00:00', '23:00:00', '23:59:59'] as $time)
                                    <div class="col-md-2 col-4 px-2 time-item" data-index="{{ $loop->index }}">
                                        <div class="d-flex align-items-center mb-2 mt-2">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model.live="times_selected" type="checkbox"
                                                    value="{{ $time }}" @checked(in_array($time , $times_selected))
                                                    id="{{ $time }}" class="time-checkbox">
                                                <span></span>
                                            </label>
                                            <label for="{{ $time }}" class="mb-0 mr-3">
                                                @if ($time == '23:59:59')
                                                <span>{{ \Carbon\Carbon::createFromFormat('H:i:s',
                                                    '24:00:00')->format('H:i') }}</span>
                                                @else
                                                <span>{{ \Carbon\Carbon::createFromFormat('H:i:s', $time)->format('H:i')
                                                    }}</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach


                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='generateTimeOptions' type="button" class="btn btn-main has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div wire:ignore.self class="modal modalFade" id="remove_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body">
                    <div class="content">
                        <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                        <div class="msg">
                            <h3>{{__('Are you sure?')}}</h3>
                            <p>سوف تقوم بحذف جميع الاوقات المتاحه ؟</p>
                            <div class="approve-buttons text-center">
                                <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                                    data-bs-dismiss="modal" wire:click='removeAllTimes'>{{__('Yes, delete')}}</button>
                                <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                                    data-bs-dismiss="modal">{{__('No, cancel')}}</button>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>


    <div class="modal modalFade" id="delete_modal" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered" role="document">

            <div class="modal-content">

                <div class="modal-body">

                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>
                        <p>سوف تقوم بحذف هذه الفتره ؟</p>

                        <div class="approve-buttons">
                            <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                                data-bs-dismiss="modal" wire:click='deleteTime'>{{__('Yes, delete')}}</button>
                            <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                                data-bs-dismiss="modal">{{__('No, cancel')}}</button>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

</div>

@push('css')
<link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/libraries/intro-js/introjs.css') }}">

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

    .times-wrap>label {
        margin-bottom: 1.5rem
    }

    .has-spinner-link.loading::before {
        background-size: contain;
    }

    .time-selection-container {
        user-select: none;
        /* Prevent text selection */
    }

    .time-item {
        position: relative;
    }

    .time-item.highlight {
        background-color: var(--side-active-bg);
        /* border-radius: 5px; */
        transition: background-color 0.2s ease-in-out;
    }

    .time-item.highlight:first-child {
        border-top-right-radius: 5px
    }

    .time-item.highlight:last-child {
        border-bottom-left-radius: 5px
    }

    .introjs-tooltipReferenceLayer * {
        font-family: "IBM Plex Sans Arabic", sans-serif !important;
    }

    .introjs-skipbutton .fe-x {
        font-size: 15px;
    }

    .introjs-skipbutton .fe-x:before {
        font-family: feather !important;
    }

    .introjs-helperLayer {
        border-radius: 10px !important;
        box-shadow: rgb(0 0 0 / 10%) 0px 0px 1px 2px, rgb(0 0 0 / 10%) 0px 0px 0px 5000px !important;
    }

    .introjs-disabled {
        border: 1px solid #ebedf2 !important;
        color: #6c7293 !important;
        background-color: #fff !important;
        border-radius: 10px !important;
        display: none !important;
    }

    .introjs-prevbutton {
        float: right !important;
    }

    .introjs-nextbutton {
        float: left !important;
    }

    .introjs-bullets ul {
        display: flex !important;
        justify-content: center;
    }

    .introjs-button {
        border: 1px solid #ebedf2 !important;
        color: #6c7293 !important;
        background-color: #fff !important;
        min-width: 75px;
        height: 28px;
        display: flex !important;
        border-radius: 10px !important;
        align-items: center;
        text-shadow: none !important;
        justify-content: center;
        padding: .4rem .2rem !important;
    }

    .introjs-button.introjs-disabled {
        display: none !important;
    }

    .introjs-button.introjs-nextbutton {
        background-color: var(--globalColor) !important;
        border-color: var(--globalColor) !important;
        color: #fff !important;
        text-shadow: none;
        border-radius: 10px;
    }

    .introjs-button.introjs-nextbutton:hover {
        color: #fff !important;
    }


    .introjs-bullets ul li a.active {
        background: var(--globalColor) !important;
    }
</style>
@endpush

@push('js')
<script>
    initSelect2();


    $('#create_date').datepicker({
            format: 'yyyy-mm-dd',
            startDate: '{{$create_date}}',
            autoclose: true,
            rtl: {{ app()->getLocale() == 'ar' ? 'true' : 'false' }},
    })
    .datepicker("setDate", new Date("{{ $create_date }}"))
    .on('changeDate', function(e) {
        @this.setCreateDate($(this).val());
        $( "#to_date" ).datepicker({
            startDate : $(this).val()
        });
        $( "#to_date" ).datepicker( "setDate", $(this).val() );

    });

    $('#to_date').datepicker({
        format: 'yyyy-mm-dd',
        startDate: '{{$to_date}}',
        autoclose: true,
        rtl: {{ app()->getLocale() == 'ar' ? 'true' : 'false' }},
        onClose: function( selectedDate ) {
        }
    })
    .datepicker("setDate", new Date("{{ $to_date }}"))
    .on('changeDate', function(e) {
        @this.setToDate($(this).val());

    });
</script>

<script>
    document.addEventListener('livewire:load', function () {
        Livewire.on('updatedTimesSelected', function () {
            let checkboxes = document.querySelectorAll('[wire\\:model="times_selected"]');
            let selectedChecks = [];

            checkboxes.forEach(function (checkbox) {
                if (checkbox.checked) {
                    selectedChecks.push(checkbox);
                }
            });

            // Uncheck the earliest selected checkbox if more than 2 are selected
            if (selectedChecks.length > 2) {
                let firstSelected = selectedChecks.shift();
                firstSelected.checked = false;
                Livewire.emit('updatedTimesSelected', firstSelected.value); // Ensure Livewire updates the backend
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
    let isSelecting = false; // Flag to track if selection is active
    let startIndex = null; // Store starting data-index
    const timeItems = document.querySelectorAll('.time-item');

    // Listen for checkbox clicks
    document.querySelectorAll('.time-checkbox').forEach((checkbox) => {
        checkbox.addEventListener('click', (event) => {
            const currentIndex = parseInt(event.target.closest('.time-item').dataset.index, 10);
            if (!isSelecting) {
                // Start selection
                isSelecting = true;
                startIndex = currentIndex;
                highlightItem(currentIndex);
            } else {
                // End selection
                const endIndex = currentIndex;
                highlightRange(startIndex, endIndex);
                isSelecting = false;
                startIndex = null;
            }
        });
    });

    // Highlight items on mouse movement during selection
    timeItems.forEach((item) => {
        item.addEventListener('mouseover', (event) => {
            if (isSelecting) {
                const currentIndex = parseInt(item.dataset.index, 10);
                highlightRange(startIndex, currentIndex);
            }
        });
    });

    // Function to highlight a specific range
    function highlightRange(start, end) {
        const [min, max] = [Math.min(start, end), Math.max(start, end)];
        timeItems.forEach((item) => {
            const itemIndex = parseInt(item.dataset.index, 10);
            if (itemIndex >= min && itemIndex <= max) {
                item.classList.add('highlight');
            } else {
                item.classList.remove('highlight'); // Clear highlights outside the range
            }
        });
    }

    // Function to highlight a single item
    function highlightItem(index) {
        timeItems.forEach((item) => {
            const itemIndex = parseInt(item.dataset.index, 10);
            if (itemIndex === index) {
                item.classList.add('highlight');
            }
        });
    }

    // Reset selection when clicking outside
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.time-item') && !event.target.classList.contains('time-checkbox')) {
            isSelecting = false;
            startIndex = null;
        }
    });
});

</script>
<script src="{{ asset('/dashboard_assets/assets/libraries/intro-js/intro.js') }}"></script>

<script>
    $(document).ready(function () {
    $('#add_modal').on('shown.bs.modal', function () {
        // Check if the tour has already been shown
        if (!localStorage.getItem('tour_shown')) {
            setTimeout(function () {
                introJs().setOptions({
                    @if ($service->time_type == \App\Models\Service::HOUR)
                    steps: [
                        {
                            element: '.tour-date-start',
                            intro: 'حدد بداية التاريخ',
                            position: 'bottom'
                        },
                        {
                            element: '.tour-date-end',
                            intro: 'حدد نهاية التاريخ',
                            position: 'bottom'
                        },
                        {
                            element: '.time-item[data-index="0"]',
                            intro: 'اختر بداية الوقت المتاح',
                            position: 'bottom'
                        },
                        {
                            element: '.time-item[data-index="11"]',
                            intro: 'اختر نهاية الوقت المتاح',
                            position: 'bottom'
                        }
                    ],
                    @else
                    steps: [
                        {
                            element: '.tour-date-start',
                            intro: 'حدد بداية التاريخ',
                            position: 'bottom'
                        },
                        {
                            element: '.tour-date-end',
                            intro: 'حدد نهاية التاريخ',
                            position: 'bottom'
                        }
                    ],
                    @endif

                    nextLabel: 'التالي',
                    prevLabel: 'السابق',
                    skipLabel: '<i class="fe-x"></i>',
                    doneLabel: 'تم'
                }).start();

                // Mark the tour as shown
                localStorage.setItem('tour_shown', 'true');
            }, 200);
        }
    });
});
// localStorage.removeItem('tour_shown');

</script>

@endpush
