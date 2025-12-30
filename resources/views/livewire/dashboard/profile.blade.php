<div>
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
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{__('My Data')}}
                </a>
            </div>
        </div>
    </div>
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
                <form wire:submit='save'>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">
                                            <span>
                                                {{__('Name')}}
                                            </span>
                                            <span class="required_star">*</span>
                                        </label>
                                        <div class="input-group input-group-solid">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i>
                                                        <svg id="user_linear" data-name="user/linear"
                                                            xmlns="http://www.w3.org/2000/svg" width="13"
                                                            height="13" viewBox="0 0 24 24">
                                                            <g id="vuesax_linear_user"
                                                                data-name="vuesax/linear/user">
                                                                <g id="user">
                                                                    <path id="Vector"
                                                                        d="M10,5A5,5,0,1,1,5,0,5,5,0,0,1,10,5Z"
                                                                        transform="translate(7 2)" fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        stroke-width="1.5" />
                                                                    <path id="Vector-2" data-name="Vector"
                                                                        d="M17.18,7c0-3.87-3.85-7-8.59-7S0,3.13,0,7"
                                                                        transform="translate(3.41 15)"
                                                                        fill="none" stroke="currentColor"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        stroke-width="1.5" />
                                                                    <path id="Vector-3" data-name="Vector"
                                                                        d="M0,0H24V24H0Z" fill="none"
                                                                        opacity="0" />
                                                                </g>
                                                            </g>
                                                        </svg>

                                                    </i>
                                                </span>
                                            </div>
                                            <input wire:model.live.debounce.150ms='name' type="text"
                                                class="form-control " placeholder="{{__('Name')}}" name="name"
                                                id="name" aria-required="true">
                                        </div>
                                        @error('name')
                                        <span class="text-danger">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                        <span class="form-text text-muted"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">
                                            <span>
                                                {{__('Email')}}
                                            </span>
                                            <span class="required_star">*</span>
                                        </label>
                                        <div class="input-group input-group-solid">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i>
                                                        <svg id="sms_linear" data-name="sms/linear"
                                                            xmlns="http://www.w3.org/2000/svg" width="13"
                                                            height="13" viewBox="0 0 24 24">
                                                            <g id="vuesax_linear_sms"
                                                                data-name="vuesax/linear/sms">
                                                                <g id="sms">
                                                                    <path id="Vector"
                                                                        d="M15,17H5c-3,0-5-1.5-5-5V5C0,1.5,2,0,5,0H15c3,0,5,1.5,5,5v7C20,15.5,18,17,15,17Z"
                                                                        transform="translate(2 3.5)" fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        stroke-width="1.5" />
                                                                    <path id="Vector-2" data-name="Vector"
                                                                        d="M10,0,6.87,2.5a3.166,3.166,0,0,1-3.75,0L0,0"
                                                                        transform="translate(7 9)" fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        stroke-width="1.5" />
                                                                    <path id="Vector-3" data-name="Vector"
                                                                        d="M0,0H24V24H0Z" fill="none"
                                                                        opacity="0" />
                                                                </g>
                                                            </g>
                                                        </svg>
                                                    </i>
                                                </span>
                                            </div>
                                            <input wire:model.live.debounce.150ms="email" type="text"
                                                class="form-control " placeholder="{{__('Email Address')}}"
                                                name="email" id="email">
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

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="timezone">
                                            <span>
                                                {{__('Time Zone')}}
                                            </span>
                                            <span class="required_star">*</span>
                                        </label>
                                        <div class="input-group input-group-solid flex-nowrap timezones-select">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                   <i class="icon-clock-1"></i>
                                                </span>
                                            </div>
                                            <div class="timezones-select-input" wire:ignore>
                                                <select onchange="@this.set('timezone', this.value)"
                                                    class="form-control" name="timezone" id="timezone">
                                                    <option value="">
                                                        {{__('Select')}}
                                                    </option>
                                                    @foreach ($timezones as $continent => $locations)
                                                    <optgroup label="{{ __($continent) }}">
                                                        @foreach ($locations as $location)
                                                        @foreach ($location as $timezone => $displayName)
                                                        <option @selected(user()->timezone == $timezone )
                                                            value="{{ $timezone }}">{{ $displayName }}
                                                        </option>
                                                        @endforeach
                                                        @endforeach
                                                    </optgroup>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @error('timezone')
                                        <span class="text-danger">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                        <span class="form-text text-muted"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <a wire__navigate href="{{ route('users.change-password') }}"
                                        style="margin: 25px auto;" class="btn btn-block btn-change-password"
                                        data-aaa="tooltip" title="تغيير كلمة المرور">
                                        <i>
                                            <svg id="eye_lock_linear" data-name="eye/lock/linear"
                                                xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                viewBox="0 0 24 24">
                                                <g id="vuesax_linear_lock" data-name="vuesax/linear/lock">
                                                    <g id="lock">
                                                        <path id="Vector" d="M0,8V6C0,2.69,1,0,6,0s6,2.69,6,6V8"
                                                            transform="translate(6 2)" fill="none"
                                                            stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="1.5" />
                                                        <path id="Vector-2" data-name="Vector"
                                                            d="M5,2.5A2.5,2.5,0,1,1,2.5,0,2.5,2.5,0,0,1,5,2.5Z"
                                                            transform="translate(9.5 13.5)" fill="none"
                                                            stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="1.5" />
                                                        <path id="Vector-3" data-name="Vector"
                                                            d="M15,12H5c-4,0-5-1-5-5V5C0,1,1,0,5,0H15c4,0,5,1,5,5V7C20,11,19,12,15,12Z"
                                                            transform="translate(2 10)" fill="none"
                                                            stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="1.5" />
                                                        <path id="Vector-4" data-name="Vector" d="M0,0H24V24H0Z"
                                                            transform="translate(24 24) rotate(180)" fill="none"
                                                            opacity="0" />
                                                    </g>
                                                </g>
                                            </svg>

                                        </i>
                                        <span>
                                           {{__('Change Password')}}
                                        </span>
                                    </a>
                                </div>
                                <div class="w-100"></div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>
                                            <span>
                                                {{__('Gender')}}
                                            </span>
                                        </label>
                                        <div class="wrapper-list-view gendar">
                                            <div class="card">
                                                <input wire:model='gender' value="{{ \App\Enums\Gender::MALE }}"
                                                    class="input" type="radio" name="gender" value="male-gendar">
                                                <span class="check"></span>
                                                <label class="label">
                                                    <div class="title">{{__('Male')}}</div>
                                                    <div class="icon">
                                                        <img src="{{ asset('/dashboard_assets/assets/images/user/User-Male.png') }}"
                                                            alt="Male" width="60" />
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="card">
                                                <input wire:model='gender'
                                                    value="{{ \App\Enums\Gender::FEMALE }}" class="input"
                                                    type="radio" name="gender" value="female-gendar">
                                                <span class="check"></span>
                                                <label class="label">
                                                    <div class="title">{{__('Female')}}</div>
                                                    <div class="icon">
                                                        <img src="{{ asset('/dashboard_assets/assets/images/user/User-Female.png') }}"
                                                            alt="Female" width="60" />
                                                    </div>
                                                </label>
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
                                <a wire__navigate href="{{ route('dashboard') }}" class="btn btn-outline-metal">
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
</div>

@push('js')
<script>
    $('#timezone').select2({
        minimumResultsForSearch: 1,
        language: {
            noResults: function() {
                return '{{__('No Results Found')}}';
            },
        }
    });

    $('#timezone').one('select2:open', function(e) {
        $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
    });
</script>
@endpush
