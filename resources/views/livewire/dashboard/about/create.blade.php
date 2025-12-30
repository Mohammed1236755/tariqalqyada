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
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <label class="mb-4">{{__('Image')}}</label>
                            <div class="userImage">
                                <img
                                    src="{{ $image?->temporaryUrl() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}">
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
                            <livewire:language-tabs key="name_transalte" name='name' title="{{__('Name')}}"
                                type='text' />
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <div wire:ignore>
                                    <label for="content_ar">
                                        <span>
                                            @lang('Page Content (in Arabic)')
                                        </span>
                                        <span class="required_star">*</span>
                                    </label>
                                    <div id="content_ar" class="editor">
                                        {!! $content_ar !!}
                                    </div>
                                    <span class="form-text text-muted"></span>
                                </div>
                                @error('content_ar')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="w-100"></div>
                        @if ($is_english_active)
                        <div class="col">
                            <div class="form-group">
                                <div wire:ignore>
                                    <label for="content_en">
                                        <span>
                                            @lang('Page Content (English)')
                                        </span>
                                        <span class="required_star">*</span>
                                    </label>
                                    <div id="content_en" class="editor">
                                        {!! $content_en !!}
                                    </div>
                                    <span class="form-text text-muted"></span>
                                </div>
                                @error('content_en')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        @endif
                        <div class="w-100"></div>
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
                        <div class="col">
                            <div class="save-wrapper">
                                <button type="submit" class="btn btn-main has-spinner-link" wire:loading.class="loading"
                                    wire:loading.attr="disabled">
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
</style>
@endpush

@push('js')
<script>
    ClassicEditor
            .create(document.querySelector('#content_ar'), {
                image: {
                resizeUnit: "%",
                },
                extraPlugins: [SimpleUploadAdapterPlugin],
                language: 'ar'
            })
            .then(editor => {    
                editor.model.document.on('change:data', () => {
                    @this.set('content_ar', editor.getData());
                })
            })
            .catch(error => {
                console.error(error);
            });
    

            @if ($is_english_active)

                ClassicEditor
                    .create(document.querySelector('#content_en'), {
                        image: {
                        resizeUnit: "%",
                        },
                        extraPlugins: [SimpleUploadAdapterPlugin],
                        language: 'ar'
                    })
                    .then(editor => {    
                        editor.model.document.on('change:data', () => {
                            @this.set('content_en', editor.getData());
                        })
                    })
                    .catch(error => {
                        console.error(error);
                    });
            @endif
</script>
@endpush