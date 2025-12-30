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
                <form wire:submit='store'>
                    <div class="row justify-content-center">
                        <div class="col">
                            <div class="form-group">
                                <label for="name">
                                    {{__('Name')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="name" type="text" class="form-control"
                                        placeholder="{{__('Name')}}" name="name" id="name" aria-required="true">
                                </div>
                                @error('name')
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
                                <label for="role_id">
                                    <span>
                                        {{__('User Role')}}
                                    </span>
                                </label>
                                <div wire:ignore class="input-group input-group-solid">
                                    <select class="form-control" name="role_id" id="role_id">
                                        <option value="">
                                            {{__('Select Role')}}
                                        </option>
                                        @foreach ($roles as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->custom_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('role_id')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col">
                            <div class="form-group">
                                <label for="email">
                                    {{__('Email')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="email" type="text" class="form-control "
                                        placeholder="{{__('Email Address')}}" name="email" id="email">
                                </div>
                                @error('email')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>

                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="send_to_email" type="checkbox" name="send_to_email"
                                        class="CheckedItem" id="send_to_email">
                                    <span></span>
                                </label>
                                <label for="send_to_email" class="mb-0 mr-2">
                                   {{__('Send Invitation via Email')}}
                                </label>
                                @error('send_to_email')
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
                                    {{__('Password')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <div class="input-icon-wrapper no-radius">
                                        <input wire:model="password" type="password" class="form-control "
                                            placeholder="{{__('Password')}}" name="password" id="password">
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
                                <label for="password_confirmation">
                                    {{__('Confirm Password')}}
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">

                                    <div class="input-icon-wrapper no-radius">
                                        <input wire:model="password_confirmation" type="password" class="form-control "
                                            placeholder="{{__('Confirm Password')}}" name="password_confirmation"
                                            id="password_confirmation">
                                        <i class="icon-eye-eye-slash icon toggle-password"></i>
                                    </div>

                                </div>
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model="status" type="checkbox" name="status" class="CheckedItem"
                                        id="status">
                                    <span></span>
                                </label>
                                <label for="status" class="mb-0 mr-3">
                                    {{__('Status')}}
                                </label>
                                @error('status')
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
<script>
    initSelect2();
        $('#role_id').on('change', function(e) {
            @this.set('role_id', e.target.value);
        });
</script>
@endpush
