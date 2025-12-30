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
                <div class="col-md-12">
                    <div class="form-group mb-2">
                        <livewire:language-tabs key="custom_name_transalte" :old="$custom_name"
                            name='custom_name' title="{{__('Job Role Name')}}" type='text' />
                    </div>
                </div>
                <div class="w-100"></div>
                @include('livewire.dashboard.role.permissions')
                @error('selectedPermissions')
                <span class="text-danger">
                    {{ $message }}
                </span>
                @enderror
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


@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
            const toggleIcons = document.querySelectorAll('.toggle-password');

            toggleIcons.forEach(icon => {
                icon.addEventListener('click', function () {
                    // Find the input related to the clicked icon
                    const input = icon.previousElementSibling; // Get the input element (previous sibling)
                    const type = input.type === 'password' ? 'text' : 'password';
                    input.type = type;

                    // Toggle icon classes
                    icon.classList.toggle('icon-eye-eye-slash');
                    icon.classList.toggle('icon-eye'); // Assuming you have an 'eye-off' icon for hiding
                });
            });
        });

</script>
@endpush
