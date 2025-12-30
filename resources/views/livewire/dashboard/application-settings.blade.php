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
                    {{__('Application Settings')}}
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
                                {{__('Application Settings')}}
                            </span>
                        </div>
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form wire:submit='save'>
                    <div class="row">
                        <div class="col-12">
                            <div class="custom-card-box">
                                <div class="card-body">
                                    <div class="row">
                                        <div wire:ignore class="col-12">
                                            <div class="accordion app-settings-mode" id="accordionLightMode">
                                                <div class="card">
                                                    <div class="card-header" id="headingOne">
                                                        <h3 class="mb-0">
                                                            <button class="btn btn-link" type="button"
                                                                data-toggle="collapse" data-target="#collapseLightMode"
                                                                aria-expanded="true" aria-controls="collapseLightMode">
                                                                @lang('App Colors') ( @lang('Light Mode') )
                                                            </button>
                                                        </h3>
                                                    </div>

                                                    <div id="collapseLightMode" class="collapse show"
                                                        aria-labelledby="headingOne" data-parent="#accordionLightMode">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="primary_background_color">
                                                                            <span>
                                                                                @lang('Primary Background Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('primary_background_color', this.value)"
                                                                            wire:model='primary_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('primary_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="secondary_background_color">
                                                                            <span> 
                                                                                @lang('Secondary Background Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('secondary_background_color', this.value)"
                                                                            wire:model='secondary_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('secondary_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="buttons_background_color">
                                                                            <span>
                                                                                @lang('Buttons Background Color')</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('buttons_background_color', this.value)"
                                                                            wire:model='buttons_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('buttons_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="buttons_text_color">
                                                                            <span>@lang('Buttons Text Color')</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('buttons_text_color', this.value)"
                                                                            wire:model='buttons_text_color'
                                                                            class="form-control colorpicker">
                                                                        @error('buttons_text_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="loader_color">
                                                                            <span>@lang('Loader Color')</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('loader_color', this.value)"
                                                                            wire:model='loader_color'
                                                                            class="form-control colorpicker">
                                                                        @error('loader_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label
                                                                            for="home_section_header_background_color">
                                                                            <span>
                                                                                @lang('Home Section Header Background Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('home_section_header_background_color', this.value)"
                                                                            wire:model='home_section_header_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('home_section_header_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="secondary_section_color">
                                                                            <span>
                                                                                @lang('Secondary Section Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('secondary_section_color', this.value)"
                                                                            wire:model='secondary_section_color'
                                                                            class="form-control colorpicker">
                                                                        @error('secondary_section_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="dusky_section_color">
                                                                            <span>
                                                                                @lang('Dusky Section Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dusky_section_color', this.value)"
                                                                            wire:model='dusky_section_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dusky_section_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div wire:ignore class="col-12">
                                            <div class="accordion app-settings-mode" id="accordionDarkMode">
                                                <div class="card">
                                                    <div class="card-header" id="headingTwo">
                                                        <h2 class="mb-0">
                                                            <button class="btn btn-link collapsed" type="button"
                                                                data-toggle="collapse" data-target="#collapseDarkMode"
                                                                aria-expanded="false" aria-controls="collapseDarkMode">
                                                                @lang('App Colors') ( @lang('Dark Mode') )
                                                            </button>
                                                        </h2>
                                                    </div>
                                                    <div id="collapseDarkMode" class="collapse"
                                                        aria-labelledby="headingTwo" data-parent="#accordionDarkMode">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="dark_background_color">
                                                                            <span>@lang('Dark Background Color')</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dark_background_color', this.value)"
                                                                            wire:model='dark_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dark_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="dark_section_color">
                                                                            <span> @lang('Dark Section Color') </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dark_section_color', this.value)"
                                                                            wire:model='dark_section_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dark_section_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="dark_buttons_background_color">
                                                                            <span>
                                                                                @lang('Dark Buttons Background Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dark_buttons_background_color', this.value)"
                                                                            wire:model='dark_buttons_background_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dark_buttons_background_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="dark_buttons_text_color">
                                                                            <span>
                                                                                @lang('Dark Buttons Text Color')
                                                                            </span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dark_buttons_text_color', this.value)"
                                                                            wire:model='dark_buttons_text_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dark_buttons_text_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="dark_loader_color">
                                                                            <span>@lang('Dark Loader Color')</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <input
                                                                            onchange="@this.set('dark_loader_color', this.value)"
                                                                            wire:model='dark_loader_color'
                                                                            class="form-control colorpicker">
                                                                        @error('dark_loader_color')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="custom-card-box">
                                <div class="card-body">
                                    <div class="row">
                                        <div wire:ignore class="col-12">
                                            <div class="accordion app-settings-mode" id="accordionAppSettings">
                                                <div class="card">
                                                    <div class="card-header" id="headingThree">
                                                        <h3 class="mb-0">
                                                            <button class="btn btn-link" type="button"
                                                                data-toggle="collapse"
                                                                data-target="#collapseAppSettings" aria-expanded="true"
                                                                aria-controls="collapseAppSettings">
                                                                @lang('Application Settings')
                                                            </button>
                                                        </h3>
                                                    </div>

                                                    <div id="collapseAppSettings" class="collapse show"
                                                        aria-labelledby="headingThree"
                                                        data-parent="#accordionAppSettings">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="form-group">

                                                                        <div class="w-100"></div>
                                                                        <label for="app_name">
                                                                            <span>{{__('App Name')}}</span>
                                                                            <span class="required_star">*</span>
                                                                        </label>
                                                                        <div class="input-group input-group-solid">
                                                                            <input wire:model="app_name" type="text"
                                                                                class="form-control"
                                                                                placeholder="{{__('Enter App Name')}}"
                                                                                name="app_name" id="app_name">
                                                                        </div>
                                                                        @error('app_name')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="w-100 mt-3"></div>
                                                                <div class="col-12">
                                                                    <h3 class="mb-3 mt-0 global-title">
                                                                        @lang('Splash')
                                                                    </h3>
                                                                    <div class="custom-card-box">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col">
                                                                                    <div class="form-group">
                                                                                        <div wire:ignore>
                                                                                            <x-filepond::upload
                                                                                                wire:model="splash_file" />
                                                                                        </div>
                                                                                        @error('splash_file')
                                                                                        <span class="text-danger">
                                                                                            {{ $message }}
                                                                                        </span>
                                                                                        @enderror
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="w-100 mt-3"></div>
                                                                <div wire:ignore class="col-12">
                                                                    <h3 class="mb-3 mt-0 global-title">
                                                                        @lang('Services')
                                                                    </h3>
                                                                    <div class="custom-card-box">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <label for="services_style">
                                                                                        <span>
                                                                                        @lang('Service Display Method in the App')
                                                                                        </span>
                                                                                        <span
                                                                                            class="required_star">*</span>
                                                                                    </label>
                                                                                    <div class="form-group">
                                                                                        <div class="wrapper-list-view">
                                                                                            <div class="card">
                                                                                                <input value="1"
                                                                                                    wire:model='services_style'
                                                                                                    class="input"
                                                                                                    type="radio"
                                                                                                    name="card"
                                                                                                    value="list-view">
                                                                                                <span
                                                                                                    class="check"></span>
                                                                                                <label class="label">
                                                                                                    <div class="title">
                                                                                                        @lang('List View')
                                                                                                    </div>
                                                                                                    <div class="icon">
                                                                                                        <i
                                                                                                            class="fi-rr-list"></i>
                                                                                                    </div>
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="card">
                                                                                                <input value="2"
                                                                                                    wire:model='services_style'
                                                                                                    class="input"
                                                                                                    type="radio"
                                                                                                    name="card"
                                                                                                    value="grid-view">
                                                                                                <span
                                                                                                    class="check"></span>
                                                                                                <label class="label">
                                                                                                    <div class="title">
                                                                                                        @lang('Grid View')
                                                                                                    </div>
                                                                                                    <div class="icon">
                                                                                                        <i class="fi-rr-apps"></i>
                                                                                                    </div>
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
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
                                                        <span>{{__('Save')}}</span>
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
    .sp-colorize-container {
        background: none;
    }
</style>
@endpush