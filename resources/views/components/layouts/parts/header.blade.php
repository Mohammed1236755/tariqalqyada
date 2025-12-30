<!-- begin:: Header -->
<div id="kt_header" class="kt-header kt-grid__item kt-header--fixed">
    <div class="kt-aside__brand-tools">
        <button class="kt-aside__brand-aside-toggler" id="kt_aside_toggler">
            <span class="block-line"></span>
            <span class="block-line"></span>
            <span class="block-line"></span>
        </button>
    </div>
    <!-- begin:: Header Menu -->
    <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i
            class="la la-close"></i></button>
    <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
        <div id="kt_header_menu" class="kt-header-menu kt-header-menu-mobile  kt-header-menu--layout-default ">

            <ul class="kt-menu__nav">
                <li class="kt-menu__item  kt-menu__item--open kt-menu__item--here kt-menu__item--submenu kt-menu__item--rel kt-menu__item--open kt-menu__item--here kt-menu__item--active"
                    data-ktmenu-submenu-toggle="click" aria-haspopup="true"></a>
                </li>

            </ul>
        </div>
    </div>

    @livewire(\App\Livewire\Dashboard\MainSearch::class)
    <!-- begin:: Header Topbar -->
    <div class="kt-header__topbar">
        {{-- <div class="kt-header__topbar-item">
            <a href="javascript:void(0)" class="toggle-theme user_item" id="dark-theme-toggle">
                <span class="icon">
                    <i class="icon-sun"></i>
                    <i class="icon-moon"></i>
                </span>
            </a>
        </div> --}}


        <div class="kt-header__topbar-item">
            <div class="">
                <a href="javascript:;" id="btnGroupDrop1" class="dropdown-toggle app-title-dropdown"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span>
                        <svg id="maximize_linear" data-name="maximize/linear" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24">
                            <g id="vuesax_linear_maximize" data-name="vuesax/linear/maximize">
                                <g id="maximize">
                                    <path id="Vector" d="M0,7.98V7C0,2,2,0,7,0h6c5,0,7,2,7,7v6c0,5-2,7-7,7H12"
                                        transform="translate(2 2)" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                    <path id="Vector-2" data-name="Vector" d="M0,5.02,5.01,0H1"
                                        transform="translate(13 5.98)" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                    <path id="Vector-3" data-name="Vector" d="M0,0V4.01"
                                        transform="translate(18.01 5.98)" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                    <path id="Vector-4" data-name="Vector"
                                        d="M9,3.15v2.7C9,8.1,8.1,9,5.85,9H3.15C.9,9,0,8.1,0,5.85V3.15C0,.9.9,0,3.15,0h2.7C8.1,0,9,.9,9,3.15Z"
                                        transform="translate(2 13)" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                    <path id="Vector-5" data-name="Vector" d="M0,0H24V24H0Z" fill="none" opacity="0" />
                                </g>
                            </g>
                        </svg>

                    </span>
                </a>
                <div class="dropdown-menu app-content-dropdown" aria-labelledby="btnGroupDrop1"
                    x-placement="bottom-start"
                    style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                    <a class="dropdown-item website" target="_blank" href="{{ config('app.url') }}">
                        <i class="icon-global"></i>
                        <span>{{__('Website Page')}}</span>
                    </a>
                    @if (siteSettings()->app_store_link)
                    <a class="dropdown-item" target="_blank" href="{{ siteSettings()->app_store_link}}">
                        <i class="icon-apple"></i>
                        <span>
                            {{__('iPhone App')}}
                        </span>
                    </a>
                    @endif
                    @if (siteSettings()->google_play_link)
                    <a class="dropdown-item" target="_blank" href="{{ siteSettings()->google_play_link }}">
                        <i class="icon-google-play"></i>
                        <span>
                            {{__('Android App')}}
                        </span>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!--begin: Notifications -->
        @livewire(\App\Livewire\Dashboard\NotificationsSection::class, key('notifications-window'))
        <div class="kt-header__topbar-item kt-header__topbar-item--user">
            <div class="kt-header__topbar-wrapper  dropdown-toggle" data-toggle="dropdown" data-offset="0px,0px">
                <div class="kt-header__topbar-user">
                    <span class="kt-header__topbar-welcome kt-hidden-mobile"></span>
                    @livewire(\App\Livewire\Dashboard\Avatar::class)
                    <span class="kt-header__topbar-username kt-hidden-mobile">
                        <span>
                            {{__('Hello')}}
                            {{-- {{ optional(user())->roleCustomName() }} --}}
                        </span>
                        <span>
                            {{ optional(user())->name }}
                        </span>
                        <i class="fi-rr-angle-down user-text-arrow"></i>
                    </span>
                </div>
            </div>
            <div class="dropdown-menu profile-dropdown dropdown-menu-fit dropdown-menu-right dropdown-menu-anim">
                <!--end: Head -->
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

                    {{-- <a class="toggle-theme mobile dropdown-item user_item kt-notification__item">
                            @if(session()->has('dark_mode_enabled_flag'))
                            <span class="icon">
                                <i class="icon-moon"></i>
                                <span>النمط الداكن</span>
                            </span>
                            <label class="switchy switchy-sm">
                                <input id="dark-theme-toggle-mobile" type="checkbox" checked />
                            </label>
                            @else
                            <span class="icon">
                                <i class="icon-moon"></i>
                                <span>النمط الداكن</span>
                            </span>
                            <label class="switchy switchy-sm">
                                <input id="dark-theme-toggle-mobile" type="checkbox">
                            </label>
                            @endif
                        </a> --}}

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
                                            id="dark-theme-toggle-mobile"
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
        <!--end: User Bar -->
    </div>
    <!-- end:: Header Topbar -->
</div>
<!-- end:: Header -->
