<!DOCTYPE html>
{{-- lang="{{ str_replace('_', '-', app()->getLocale()) }}" direction="rtl" style="direction: rtl;" --}}
<html @if(app()->getLocale() == "ar") dir="rtl" lang="ar" @else dir="ltr" lang="en" @endif>

@include('components.layouts.parts.head')

@livewireStyles

@stack('css')
<!-- begin::Body -->

<body
    class="kt-header--fixed kt-header-mobile--fixed kt-subheader--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading  @if (session()->has('dark_mode_enabled_flag')) dark-theme @endif">

    <div wire:ignore x-data="{ show :false }" x-init="show = false" x-show='show'
        style="background: transparent;position: fixed;top: 0;bottom: 0;right: 0;left: 0;z-index: 1000;display: block;"
        id="PageLoader">
        <div class="blockui" style="margin: 45vh auto;">
            <div class="theme_tail_circle">
                <div class="pace_activity"></div>
            </div>
        </div>
    </div>

    <div wire:ignore x-data="loadingIndicator" x-show="loading" x-cloak x-on:loading="loading = true"
        x-on:unloading="loading = false"
        style="background: transparent;position: fixed;top: 0;bottom: 0;right: 0;left: 0;z-index: 1000;display: block;"
        id="PageLoader">
        <div class="blockui" style="margin: 45vh auto;">
            <div class="theme_tail_circle">
                <div class="pace_activity"></div>
            </div>
        </div>
    </div>


    {{--
    <!-- Loader -->
    <div wire:loading wire:loading.delay
        class="fixed inset-0 flex items-center justify-center bg-gray-100 bg-opacity-75 z-50">
        <div class="loader">
            <!-- Customize your loader -->
            <div class="spinner-border animate-spin w-8 h-8 border-4 rounded-full"></div>
            <p class="text-gray-700 mt-2">Loading...</p>
        </div>
    </div> --}}

    <!-- begin:: Page -->

    <!-- begin:: Header Mobile -->
    <div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
        <div class="kt-header-mobile__logo">
            <a wire__navigate href="{{route('dashboard')}}">
                <img alt="Logo" class="kt-header-mobile__logo_img"
                    src="{{ asset('/dashboard_assets/assets/images/logo/icon-logo.png') }}" />
            </a>
        </div>
        <div class="kt-header-mobile__toolbar">
            {{-- <div class="kt-header__topbar-item">
                <a href="javascript:void(0)" class="toggle-theme user_item" id="dark-theme-toggle-mobile">
                    <span class="icon">
                        <i class="icon-sun"></i>
                        <i class="icon-moon"></i>
                        <span>النمط الداكن</span>
                    </span>
                </a>
            </div> --}}


            @livewire(\App\Livewire\Dashboard\NotificationsSection::class, key('notifications-mobile'))
            <div class="kt-header__topbar-item kt-header__topbar-item--user">
                <div class="kt-header__topbar-wrapper  dropdown-toggle" data-toggle="dropdown" data-offset="0px,0px">
                    <div class="kt-header__topbar-user">
                        <span class="kt-header__topbar-welcome kt-hidden-mobile"></span>
                        @livewire(\App\Livewire\Dashboard\Avatar::class)
                        <span class="kt-header__topbar-username kt-hidden-mobile">
                            <span>
                                {{__('Hello')}}
                            </span>
                            <span>
                                {{ optional(user())->name }}
                            </span>
                            <i class="fi-rr-angle-down user-text-arrow"></i>
                        </span>
                    </div>
                </div>
                <div class="dropdown-menu profile-dropdown dropdown-menu-fit dropdown-menu-right dropdown-menu-anim">
                    <!--begin: Navigation -->
                    <div wire:ignore class="kt-notification">
                        <a wire__navigate href="/profile" class="kt-notification__item">
                            <div class="kt-notification__item-icon">
                                <i class="icon-user"></i>

                            </div>
                            <div class="kt-notification__item-details">
                                <div class="kt-notification__item-title kt-font-bold">
                                    {{__('Personal Account')}}
                                </div>
                            </div>
                        </a>

                        @livewire(\App\Livewire\Dashboard\LanguageSwitcher::class)

                        <a class="kt-notification__item">
                            <div class="kt-notification__item-icon">
                                <i class="icon-moon"></i>
                            </div>
                            <div class="kt-notification__item-details">

                                <div wire:ignore class="d-flex justify-content-between align-items-center">
                                    <div class="kt-notification__item-title kt-font-bold">
                                        {{__('Dark Mode')}}
                                    </div>
                                    <label class="switchy switchy-sm mb-0">
                                        <input
                                            id="dark-theme-toggle"
                                            type="checkbox"
                                            {{ session()->has('dark_mode_enabled_flag') ? 'checked' : '' }}
                                        />
                                    </label>
                                </div>
                            </div>
                        </a>
                        <a href="/logout" class="kt-notification__item log_out">
                            <div class="kt-notification__item-icon">
                                <i class="icon-logout"></i>

                            </div>
                            <div class="kt-notification__item-details">
                                <div class="kt-notification__item-title kt-font-bold">
                                    {{__('Log Out')}}
                                </div>
                            </div>
                        </a>
                    </div>

                    <!--end: Navigation -->
                </div>
            </div>
            <button class="kt-header-mobile__toggler kt-header-mobile__toggler--left"
                id="kt_aside_mobile_toggler"><span></span></button>
            <button class="kt-header-mobile__toggler" id="kt_header_mobile_toggler"><span></span></button>
        </div>
    </div>

    <!-- end:: Header Mobile -->
    <div class="kt-grid kt-grid--hor kt-grid--root">
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">

            @include('components.layouts.parts.side')
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">


                <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
                    @include('components.layouts.parts.header')
                    @yield('page_content')
                    {{ $slot ?? '' }}
                </div>
                @include('components.layouts.parts.footer')
            </div>
        </div>
    </div>

    <!-- end:: Page -->

    <!-- begin::Scrolltop -->
    <div id="kt_scrolltop" class="kt-scrolltop">
        <i class="fa fa-arrow-up"></i>
    </div>

    <!-- end::Scrolltop -->

    <!-- begin::Global Config(global config for global JS sciprts) -->


    <!-- begin::Scrolltop -->
    <div id="kt_scrolltop" class="kt-scrolltop">
        <i class="fa fa-arrow-up"></i>
    </div>

    <!-- end::Scrolltop -->

    <!-- begin::Global Config(global config for global JS sciprts) -->
    <script >
        var KTAppOptions = {
            "colors": {
                "state": {
                    "brand": "#5d78ff",
                    "dark": "#282a3c",
                    "light": "#ffffff",
                    "primary": "#5867dd",
                    "success": "#34bfa3",
                    "info": "#36a3f7",
                    "warning": "#ffb822",
                    "danger": "#fd3995"
                },
                "base": {
                    "label": ["#c5cbe3", "#a1a8c3", "#3d4465", "#3e4466"],
                    "shape": ["#f0f3ff", "#d9dffa", "#afb4d4", "#646c9a"]
                }
            }
        };
    </script>

    <!-- end::Global Config -->
    <script >
        UrlForScripts = '{{ url('/') }}';
        UrlForAssets = '{{ url('/') }}';
    </script>

    @include('components.layouts.parts.scripts')
</body>
<!-- end::Body -->

</html>
