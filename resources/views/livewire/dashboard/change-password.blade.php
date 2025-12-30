<div>
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-subheader   kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
                <span class="kt-subheader__separator kt-hidden"></span>
                <div class="kt-subheader__breadcrumbs">
                    <a href="#" class="kt-subheader__breadcrumbs-home">
                        <i class="icon-home"></i>
                        {{__('Home ')}}
                    </a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <a href="{{ route('users.profile') }}" class="kt-subheader__breadcrumbs-link ">
                        {{__('My Data')}}
                    </a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                        {{__('Chnage Password')}}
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
                            {{__('My Data')}}
                        </h3>
                    </div>
                </div>
                <div class="kt-portlet__body">
                    <form wire:submit.prevent='save'>
                        <div class="row justify-content-center">
                            <div class="col">
                                <div class="form-group">
                                    <label for="old_password">
                                        <span>
                                           {{__('Current Password')}}
                                        </span>
                                        <span class="required_star">*</span>
                                    </label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fe-lock"></i>
                                            </span>
                                        </div>
                                        <div class="input-icon-wrapper">
                                            <input wire:model='old_password' type="password"
                                            class="form-control " placeholder="{{__('Enter Current Password')}}"
                                            name="old_password" id="old_password">
                                            <i class="icon-eye-eye-slash icon toggle-password"></i>
                                        </div>
                                    </div>
                                    @error('old_password')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <span class="form-text text-muted"></span>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col">
                                <div class="form-group">
                                    <label for="password">
                                        <span>
                                           {{__('New Password')}}
                                        </span>
                                        <span class="required_star">*</span>
                                    </label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fe-lock"></i>
                                            </span>
                                        </div>
                                        <div class="input-icon-wrapper">
                                            <input wire:model='password' type="password"
                                            class="form-control" placeholder="{{__('Enter New Password')}}"
                                            name="password" id="password">
                                            <i class="icon-eye-eye-slash icon toggle-password"></i>
                                        </div>

                                    </div>
                                    @error('password')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                    <span class="form-text text-muted"></span>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col">
                                <div class="form-group">
                                    <label for="password">
                                        <span>
                                           {{__('Confirm New Password')}}
                                        </span>
                                        <span class="required_star">*</span>
                                    </label>
                                    <div class="input-group input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fe-lock"></i>
                                            </span>
                                        </div>
                                        <div class="input-icon-wrapper">
                                            <input wire:model='password_confirmation' type="password"
                                            class="form-control" placeholder="{{__('Enter Confirm New Password')}}"
                                            name="password_confirmation" id="password_confirmation">
                                            <i class="icon-eye-eye-slash icon toggle-password"></i>
                                        </div>

                                    </div>
                                    <span class="form-text text-muted"></span>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col">
                                <div class="save-wrapper">
                                    <button type="submit" class="btn btn-main">
                                        <i class="fe-check"></i>
                                        <span>{{__('Save')}}</span>
                                    </button>
                                    <a wire__navigate href="{{ route('dashboard') }}"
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
            <!--End::Section-->
        </div>
        <!-- end:: Content -->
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
