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
                <a href="#" class="kt-subheader__breadcrumbs-link ">
                    تخصيص الوان اللوحة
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
                        تخصيص الوان اللوحة
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="feature-title">
                                لون الازرار
                            </label>
                            <input id="colorpicker" name="primary_color" required class="form-control colorpicker" value="#000">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="feature-title">
                                خلفية السايد بار
                            </label>
                            <input id="colorpicker" name="primary_color" required class="form-control colorpicker" value="#000">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="feature-title">
                                لون نصوص السايد بار
                            </label>
                            <input id="colorpicker" name="primary_color" required class="form-control colorpicker" value="#000">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="feature-title">
                                لون ايقونات السايد بار
                            </label>
                            <input id="colorpicker" name="primary_color" required class="form-control colorpicker" value="#000">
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

@push('js')
    <script>
        $('.colorpicker').spectrum({
            type: "text",
            showInput: true,
            showInitial: true,
            preferredFormat: 'hex',
            clickoutFiresChange: true,
            showInitial: true,
            cancelText: '{{__('Cancel')}}',
            chooseText: '{{__('Select')}}',
            showButtons: false,

        });
    </script>
@endpush
