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
                    @lang('Form Settings')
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
                            @lang('Form Settings')
                        </span>
                    </h3>
                </div>
                <div wire:ignore class="kt-portlet__head-toolbar">
                    <a href="javascript:void(0)" class="btn btn-xs btn-secondary mr-2 has-spinner-link"
                        data-toggle="modal" data-target="#pageFieldsCount">
                        <div class="button_text">
                            <i class="icon-element-plus"></i>
                            <span>{{__('Number of fields')}}</span>
                        </div>
                    </a>
                    @can('add_vacation')
                    <div class="kt-portlet__head-actions">
                        <div class="btn-group dropdown-overlay-wrapper" role="group">
                            <button id="btnGroupDrop1" type="button"
                                class="btn btn-xs btn-main mr-2 has-spinner-link dropdown-toggle dropdown-overlay-btn"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{__("Add")}}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::TEXT }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    <i class="icon-text"></i>
                                    <span>{{__('Small Text Field')}}</span>
                                </a>
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::TEXTAREA }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    <i class="icon-text-block"></i>
                                    <span>{{__('Large Text Field')}}</span>
                                </a>
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::SELECT }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    <i class="icon-task"></i>
                                    <span>{{__('Select Field')}}</span>
                                </a>
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::DATE }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    <i class="icon-calendar"></i>
                                    <span>{{__('Date Field')}}</span>
                                </a>
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::FILE }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    <i class="icon-document-upload"></i>
                                    <span>{{__('Upload File')}}</span>
                                </a>
                                <a wire:click='addInput("{{ \App\Classes\VacationInput::FILES }}")'
                                    class="dropdown-item dropdown-overlay-btn" href="javascript:void(0)">
                                    {{-- <i class="icon-document-upload"></i> --}}
                                    <svg id="vuesax_outline_document-upload" data-name="vuesax/outline/document-upload"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <g id="document-upload">
                                            <g id="Group_3090" data-name="Group 3090" transform="translate(-2)">
                                                <path id="Vector"
                                                    d="M2.748,7.5A.755.755,0,0,1,2,6.749V2.559l-.72.72a.75.75,0,0,1-1.06-1.06l2-2a.753.753,0,0,1,.82-.16.741.741,0,0,1,.46.69v6A.755.755,0,0,1,2.748,7.5Z"
                                                    transform="translate(6.252 10.252)" fill="#000" />
                                                <path id="Vector-2" data-name="Vector"
                                                    d="M2.747,3.5a.742.742,0,0,1-.53-.22l-2-2A.75.75,0,0,1,1.277.218l2,2a.754.754,0,0,1,0,1.06A.742.742,0,0,1,2.747,3.5Z"
                                                    transform="translate(8.252 10.253)" fill="#000" />
                                            </g>
                                            <path id="Vector-3" data-name="Vector"
                                                d="M13.75,21.5h-6C2.32,21.5,0,19.18,0,13.75v-6C0,2.32,2.32,0,7.75,0h5a.755.755,0,0,1,.75.75.755.755,0,0,1-.75.75h-5C3.14,1.5,1.5,3.14,1.5,7.75v6C1.5,18.36,3.14,20,7.75,20h6C18.36,20,20,18.36,20,13.75v-5a.75.75,0,0,1,1.5,0v5C21.5,19.18,19.18,21.5,13.75,21.5Z"
                                                transform="translate(1.25 1.25)" fill="#000" />
                                            <path id="Vector-4" data-name="Vector"
                                                d="M8.75,9.5h-4C1.33,9.5,0,8.169,0,4.749v-4A.741.741,0,0,1,.46.059a.757.757,0,0,1,.82.16l8,8A.751.751,0,0,1,8.75,9.5ZM1.5,2.559v2.19C1.5,7.329,2.17,8,4.75,8H6.94Z"
                                                transform="translate(13.25 1.251)" fill="#000" />
                                            <path id="Vector-5" data-name="Vector" d="M0,0H24V24H0Z" fill="none"
                                                opacity="0" />
                                            <g id="Group_3091" data-name="Group 3091" transform="translate(4)">
                                                <path id="Vector-6" data-name="Vector"
                                                    d="M2.748,7.5A.755.755,0,0,1,2,6.749V2.559l-.72.72a.75.75,0,0,1-1.06-1.06l2-2a.753.753,0,0,1,.82-.16.741.741,0,0,1,.46.69v6A.755.755,0,0,1,2.748,7.5Z"
                                                    transform="translate(6.252 10.252)" fill="#000" />
                                                <path id="Vector-7" data-name="Vector"
                                                    d="M2.747,3.5a.742.742,0,0,1-.53-.22l-2-2A.75.75,0,0,1,1.277.218l2,2a.754.754,0,0,1,0,1.06A.742.742,0,0,1,2.747,3.5Z"
                                                    transform="translate(8.252 10.253)" fill="#000" />
                                            </g>
                                        </g>
                                    </svg>

                                    <span>{{__('Upload Files')}}</span>
                                </a>
                            </div>
                        </div>
                        <div class="dropdown-overlay"></div>
                    </div>
                    @endcan

                </div>
            </div>
            <div id="sortable-tbody" wire:sortable="sort" class="kt-portlet__body">
                @forelse ($inputs as $index => $item)
                <div wire:sortable.item="{{ $index }}" wire:key="item-{{ $index }}" wire:ignore.self
                    class="accordion roles-settings-mode forms-settings" id="accordion_field_section_{{ $index }}">
                    <div class="card">
                        <div wire:ignore.self class="card-header" id="heading_field_section_{{$index}}">
                            <h3 class="mb-0 d-flex align-items-center">
                                @can('edit_vacation')
                                    <div wire:sortable.handle href="javascript:void(0)" class="moveCursor">
                                        <img src="{{ asset('/dashboard_assets/assets/images/icons/move-cursor.svg') }}"
                                            alt="icon">
                                        <span class="customTooltip">{{__('Swipe Up or Down')}}</span>
                                    </div>
                                @endcan
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapse_field_section_{{$index}}" aria-expanded="true"
                                    aria-controls="collapse_field_section_{{$index}}">
                                    <span>
                                        {{__('Field')}} @lang('inputs.'.$item['type'])
                                    </span>
                                </button>
                                @can('delete_vacation')
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger m-btn m-btn--custom mr-0 ml-2" {{--
                                    data-toggle="modal" data-target="#delete_modal" wire:click='setInput({{ $index }})'
                                    --}} wire:click='deleteInput({{ $index }})'>
                                    <i class="icon-trash p-0"></i>
                                </button>
                                @endcan

                            </h3>
                        </div>
                        <div wire:ignore.self id="collapse_field_section_{{$index}}" class="collapse show"
                            aria-labelledby="heading_field_section_{{$index}}"
                            data-parent="#accordion_field_section_{{ $index }}">
                            <div class="card p-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div x-data="{ languge : 'ar' , language_label : 'AR' }" class="col-md-6">
                                            <div style="position: relative;">
                                                <div wire:ignore class="tab_header">
                                                    <label for="content" class="form-label contentLabel">
                                                       {{__('Field Name')}}
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="btn-group lang-button-select" role="group">
                                                        <button x-text='language_label' id="btnGroupDrop1" type="button"
                                                            class="btn dropdown-toggle border-0" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1"
                                                            style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                                            <a x-on:click="languge ='ar' ; language_label = 'AR'"
                                                                class=" dropdown-item" href="javascript:void(0)">
                                                                <img src="https://flagpedia.net/data/flags/h120/sa.webp"
                                                                    alt="Saudi Arabia" width="20">
                                                                العربية
                                                            </a>
                                                            <a x-on:click="languge ='en' ; language_label = 'EN'"
                                                                class="dropdown-item" href="javascript:void(0)">
                                                                <img src="https://flagpedia.net/data/flags/h120/gb.webp"
                                                                    alt="United Kingdom" width="20">
                                                                English
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-content both_lang">
                                                    <div wire:ignore.self class="tab-pane fade"
                                                        :class="languge == 'ar' ? 'show active' : ''"
                                                        id="arabicTab_{{$index}}_name" role="tabpanel">
                                                        <div class="form-group mb-3">
                                                            <div class="input-group input-group-solid">
                                                                <input wire:model='inputs.{{$index}}.label.ar'
                                                                    type="text" class="form-control"
                                                                    placeholder="{{__('Enter Content')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div wire:ignore.self class="tab-pane fade"
                                                        :class="languge == 'en' ? 'show active' : ''"
                                                        id="englishTab_{{$index}}_name" role="tabpanel">
                                                        <div class="form-group mb-3">
                                                            <div class="input-group input-group-solid">
                                                                <input wire:model='inputs.{{$index}}.label.en'
                                                                    type="text" class="form-control"
                                                                    placeholder="{{__('Enter Content')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div x-data="{ languge : 'ar' , language_label : 'AR' }" class="col-md-6">
                                            <div style="position: relative;">
                                                <div wire:ignore class="tab_header">
                                                    <label for="content" class="form-label contentLabel">
                                                        @lang('Descriptive Explanation Optional')
                                                    </label>
                                                    <div class="btn-group lang-button-select" role="group">
                                                        <button x-text='language_label' id="btnGroupDrop1" type="button"
                                                            class="btn dropdown-toggle border-0" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1"
                                                            style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                                            <a x-on:click="languge ='ar' ; language_label = 'AR'"
                                                                class=" dropdown-item" href="javascript:void(0)">
                                                                <img src="https://flagpedia.net/data/flags/h120/sa.webp"
                                                                    alt="Saudi Arabia" width="20">
                                                                العربية
                                                            </a>
                                                            <a x-on:click="languge ='en' ; language_label = 'EN'"
                                                                class="dropdown-item" href="javascript:void(0)">
                                                                <img src="https://flagpedia.net/data/flags/h120/gb.webp"
                                                                    alt="United Kingdom" width="20">
                                                                English
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-content both_lang">
                                                    <div wire:ignore.self class="tab-pane fade"
                                                        :class="languge == 'ar' ? 'show active' : ''"
                                                        id="arabicTab_{{$index}}_placeholder" role="tabpanel">
                                                        <div class="form-group mb-3">
                                                            <div class="input-group input-group-solid">
                                                                <input wire:model='inputs.{{$index}}.placeholder.ar'
                                                                    type="text" class="form-control"
                                                                    placeholder="{{__('Enter Content')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div wire:ignore.self class="tab-pane fade"
                                                        :class="languge == 'en' ? 'show active' : ''"
                                                        id="englishTab_{{$index}}_placeholder" role="tabpanel">
                                                        <div class="form-group mb-3">
                                                            <div class="input-group input-group-solid">
                                                                <input wire:model='inputs.{{$index}}.placeholder.en'
                                                                    type="text" class="form-control"
                                                                    placeholder="{{__('Enter Content')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="d-flex align-items-center gap-05">
                                                <div class="d-flex align-items-center mt-2">
                                                    <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                        <input wire:model='inputs.{{$index}}.required' type="checkbox"
                                                            class="CheckedItem" id="required_{{$index}}">
                                                        <span></span>
                                                    </label>
                                                    <label for="required_{{$index}}" class="mb-0 mr-3">
                                                        <span>
                                                           @lang('Required')
                                                        </span>
                                                    </label>
                                                    <span class="form-text text-muted"></span>
                                                </div>
                                                @if ($item['type'] == \App\Classes\VacationInput::TEXT)
                                                <div class="d-flex align-items-center mt-2 mr-2">
                                                    <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                        <input wire:model='inputs.{{$index}}.only_numbers'
                                                            type="checkbox" class="CheckedItem"
                                                            id="only_numbers_{{$index}}">
                                                        <span></span>
                                                    </label>
                                                    <label for="only_numbers_{{$index}}" class="mb-0 mr-3">
                                                        <span>
                                                           @lang('Numbers Only')
                                                        </span>
                                                    </label>
                                                    <span class="form-text text-muted"></span>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($item['type'] == \App\Classes\VacationInput::SELECT)
                                        <div class="col-md-12">
                                            <div class="d-flex align-items-center mt-4">
                                                <label class="font-weight-bold m-0">
                                                   @lang('Field Options')
                                                </label>
                                                <button type="button"
                                                    class="btn btn-xs btn-main btn-sm has-spinner-link mr-3">
                                                    <div wire:click='addOptions({{ $index }})' class="button_text">
                                                        <i class="fe-plus"></i>
                                                        <span>{{__('Add')}}</span>
                                                    </div>
                                                </button>
                                            </div>
                                            @php
                                            isset($inputs[$index]['options']) ? '' : $inputs[$index]['options'] = [ ]
                                            @endphp
                                            @foreach ($inputs[$index]['options'] as $optionIndex => $option)
                                            <div class="form-group mt-3 mb-0">
                                                <div class="input-group input-group-solid">
                                                    <input
                                                        wire:model='inputs.{{$index}}.options.{{$optionIndex}}.content.ar'
                                                        type="text" class="form-control ml-3 radius-7"
                                                        placeholder="{{__('Enter Value (Arabic)')}}" name="content"
                                                        aria-required="true">
                                                    <input
                                                        wire:model='inputs.{{$index}}.options.{{$optionIndex}}.content.en'
                                                        type="text" class="form-control radius-7"
                                                        placeholder="{{__('Enter Value (English)')}}" name="content"
                                                        aria-required="true">
                                                    <button
                                                        wire:click='deleteOptions({{ $index }} , {{ $optionIndex }})'
                                                        type="button"
                                                        class="btn btn-sm btn-outline-danger m-btn m-btn--custom mr-3">
                                                        <i class="icon-trash ml-1"></i>
                                                        {{__('Delete')}}
                                                    </button>
                                                </div>
                                                <span class="form-text text-muted"></span>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="note note-info">
                    <div class="alert-danger custom">
                        <span class="fi-rr-info ml-2"></span>
                        @lang('No Information Available')
                    </div>
                </div>
                @endforelse
                <div class="col">
                    <div class="save-wrapper">
                        <button wire:click='save' type="button" class="btn btn-main has-spinner-link"
                            wire:loading.class="loading" wire:loading.attr="disabled">
                            <div class="button_text">
                                <i class="fe-check"></i>
                                <span>{{__('Save')}}</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!--End::Section-->
    </div>
    <!-- end:: Content -->
    <div wire:ignore.self class="modal modalFade" id="pageFieldsCount" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Number of fields')</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="inputs_count">@lang('Enter Number')</label>
                        <input wire:model='inputs_count' wire:message=id="inputs_count" type="text"
                            onkeypress="return isNumberKey(this, event);" placeholder="@lang('Number of fields')"
                            class="form-control">
                        @error('inputs_count')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='updateInputsCount' type="button" class="btn btn-main has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('livewire.dashboard.sheared.delete_modal')
</div>

@assets
<style>
    .tab_header {
        display: flex;
        align-items: center;
        justify-content: space-between
    }

    .tab-content {
        /* margin-bottom: 0; */
        min-height: 60px;
    }

    .tab-content.both_lang {
        min-height: 60px;
    }

    .custom-nav-tabs {
        /* float: left; */
        margin-bottom: 0
    }

    .nav-tabs .nav-item .nav-link {
        padding: 0.8rem 1.8rem;
        border: 0;
        background: #f5f7f9;
        border-top-right-radius: 8px;
        border-top-left-radius: 8px;
    }

    .nav-tabs .nav-item .nav-link.active,
    .nav-tabs .nav-item .nav-link:active {
        color: #ffffff;
        background: #111;
        border-color: #111;
    }

    .char_counter {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 22;
    }


    .lang-button-select {
        position: absolute;
        top: 30px;
        left: 0;
        z-index: 22;
    }

    .lang-button-select>button {
        height: 44px;
    }

    .form-control.both_lang {
        border-top-left-radius: 10px;
        padding: 0.65rem 1rem 0.65rem 5rem;
    }

    .lang-button-select .dropdown-menu {
        min-width: 120px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .1);
    }

    .lang-button-select .dropdown-menu .dropdown-item {
        padding: 1rem;
    }

    .lang-button-select .dropdown-menu .dropdown-item>img {
        object-fit: contain;
        max-width: 22px;
        margin-left: 10px;
        vertical-align: middle;
    }

    .roles-settings-mode forms-settings .card .card-header {
        padding-right: 10px
    }

    .roles-settings-mode forms-settings .btn-link {
        padding: 15px 5px 15px 12px;
    }

    .moveCursor {
        position: relative;
        right: 0;
    }

    .roles-settings-mode.forms-settings>.card {
        overflow: visible;
    }

    .customTooltip {
        font-size: 11px
    }

    .customTooltip::before {
        z-index: -1;
    }
</style>
@endassets

@script
<script>
    $(".dropdown-overlay-btn").click(function (e) {
            $('.dropdown-overlay').toggleClass('active');
            $('.dropdown-overlay-wrapper').css('z-index', $('.dropdown-overlay').hasClass('active') ? '1100' : '');

            // Toggle CSS for the button itself
            $(this).toggleClass('active-btn'); // Add/remove a class for styling
        });

        // Close overlay when clicking anywhere outside
        $(window).click(function () {
            if ($('.dropdown-overlay').hasClass('active')) {
                $('.dropdown-overlay').removeClass('active');
                $('.dropdown-overlay-wrapper').css('z-index', '');

                // Remove the button active state
                $(".dropdown-overlay-btn").removeClass('active-btn');
            }
        });

</script>
@endscript
