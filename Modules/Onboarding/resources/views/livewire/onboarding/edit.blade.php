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
        <div class="row">
            <div class="col-lg-12">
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
                        <form wire:submit='update'>
                            <div class="row justify-content-center">
                                <div class="col-12">
                                    <label class="mb-4">{{__('Image')}}</label>
                                    <div class="userImage">
                                        <img
                                            src="{{ $image?->temporaryUrl() ?? ($onboarding->image() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg')) }}">
                                        <div class="upload-btn-wrapper">
                                            <button class="btn">
                                                <i class="fi-rr-upload"></i>
                                            </button>
                                            <input wire:model='image' type="file" name="value_text" class="logo">
                                        </div>
                                        <div wire:loading wire:target="image" class="has-spinner-link loading"></div>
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
                                        <livewire:language-tabs :old="$description" key="description_transalte"
                                            name='description' title="{{__('Description')}}" type='text' />
                                    </div>
                                </div>
                                <div class="w-100"></div>
                                <div class="col-md-12">
                                    <div class="d-flex align-items-center mb-4">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input wire:model="visible" type="checkbox" name="visible"
                                                class="CheckedItem" id="visible">
                                            <span></span>
                                        </label>
                                        <label for="visible" class="mb-0 mr-2">
                                            {{__('Display Status')}}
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
    </div>
</div>
