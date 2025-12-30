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
                <a href="{{ route('settings') }}" class="kt-subheader__breadcrumbs-link ">
                    {{__('Settings')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link ">
                    {{__('General Settings')}}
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
                            <a wire__navigate href="{{ route('settings') }}" class="backIcon">
                                <i class="fi-rr-angle-right"></i>
                            </a>
                            <span>
                                {{__('General Settings')}}
                            </span>
                        </div>

                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form x-data="{ is_english_active: {{ $is_english_active ? 'true': 'false'}} }"
                    wire:submit='save'>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="x">
                                    <span id="x_related">
                                        {{__('X')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <svg version="1.1" id="svg5" xmlns:svg="http://www.w3.org/2000/svg"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                viewBox="0 0 1668.56 1221.19"
                                                style="enable-background:new 0 0 1668.56 1221.19;"
                                                xml:space="preserve" fill="#a7abc3" width="18" height="18">
                                                <g id="layer1" transform="translate(52.390088,-25.058597)">
                                                    <path id="path1009"
                                                        d="M283.94,167.31l386.39,516.64L281.5,1104h87.51l340.42-367.76L984.48,1104h297.8L874.15,558.3l361.92-390.99
                                                h-87.51l-313.51,338.7l-253.31-338.7H283.94z M412.63,231.77h136.81l604.13,807.76h-136.81L412.63,231.77z" />
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <input wire:model="x" type="text" class="form-control"
                                        placeholder="{{__('X')}}" name="x" id="x">
                                </div>
                                @error('x')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="instagram">
                                    <span id="instagram_related">
                                        {{__('Instagram')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fe-instagram"></i>
                                        </span>
                                    </div>
                                    <input wire:model="instagram" type="text"
                                        class="form-control" placeholder="{{__('Instagram')}}" name="instagram"
                                        id="instagram">
                                </div>
                                @error('instagram')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tiktok">
                                    <span id="tiktok_related">
                                        {{__('TikTok')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2859 3333"
                                                width="14" height="12" shape-rendering="geometricPrecision"
                                                text-rendering="geometricPrecision"
                                                image-rendering="optimizeQuality" fill-rule="evenodd"
                                                clip-rule="evenodd" fill="#a7abc3">
                                                <path
                                                    d="M2081 0c55 473 319 755 778 785v532c-266 26-499-61-770-225v995c0 1264-1378 1659-1932 753-356-583-138-1606 1004-1647v561c-87 14-180 36-265 65-254 86-398 247-358 531 77 544 1075 705 992-358V1h551z">
                                                </path>
                                            </svg>
                                        </span>
                                    </div>
                                    <input wire:model="tiktok" type="text" class="form-control"
                                        placeholder="{{__('TikTok')}}" name="tiktok" id="tiktok">
                                </div>
                                @error('tiktok')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="snapchat">
                                    <span id="snapchat_related">
                                        {{__('Snapchat')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fab fa-snapchat"></i>
                                        </span>
                                    </div>
                                    <input wire:model="snapchat" type="text" class="form-control"
                                        placeholder="{{__('Snapchat')}}" name="snapchat" id="snapchat">
                                </div>
                                @error('snapchat')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="youtube">
                                    <span id="youtube_related">
                                        {{__('YouTube')}}
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fab fa-youtube"></i>
                                        </span>
                                    </div>
                                    <input wire:model="youtube" type="text" class="form-control"
                                        placeholder="{{__('YouTube')}}" name="youtube" id="youtube">
                                </div>
                                @error('youtube')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col mt-4">
                            <div class="form-group">
                                <label for="about_us_ar">
                                    <span id="about_us_ar_related">
                                        {{__('Description (Arabic)')}}
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model="about_us_ar" class="form-control"
                                        name="about_us_ar" id="about_us_ar" cols="30" rows="10"></textarea>
                                </div>
                                @error('about_us_ar')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                            <div class="w-100"></div>
                            <div x-show='is_english_active' class="form-group">
                                <label for="about_us_en">
                                    <span id="about_us_en_related">
                                        {{__('Description (English)')}}
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model="about_us_en" class="form-control"
                                        name="about_us_en" id="about_us_en" cols="30" rows="10"></textarea>
                                </div>
                                @error('about_us_en')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                            <div class="w-100"></div>
                            <div class="save-wrapper">
                                <button type="submit" class="btn btn-main has-spinner-link"
                                    wire:loading.class="loading" wire:loading.attr="disabled">
                                    <div class="button_text">
                                        <i class="fe-check"></i>
                                        <span>{{__('Save')}}</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--End::Section-->
    </div>
</div>

@push('css')
<style>
    .ck-editor__editable:not(.ck-editor__nested-editable) {
        min-height: 200px;
    }
</style>
<style>
    .kt-checkbox>span {
        top: -3px;
    }

    .mini-spin {
        width: 18px;
        height: 18px;
        border: 2px solid currentColor;
        border-left-color: transparent;
        margin-left: 5px;
    }

    .btn-danger.disabled,
    .btn-danger:disabled {
        color: #fff;
        background-color: #de3333;
        border-color: #de3333;
    }

    .countries_wrapper .checkbox input[type="checkbox"]:disabled+label {
        opacity: 1;
    }
</style>
@endpush
