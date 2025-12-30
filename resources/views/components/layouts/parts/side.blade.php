<!-- begin:: Aside -->
<button class="kt-aside-close" id="kt_aside_close_btn">
    <i class="la la-close"></i>
</button>

<div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop" id="kt_aside">
    <!-- begin:: Aside -->
    <div class="kt-aside__brand kt-grid__item " id="kt_aside_brand">
        <div class="kt-aside__brand-logo">
            <a wire__navigate href="{{route('dashboard')}}"
                style="display: flex;align-items: center;position: relative;top: 4px;">
                <img alt="Logo" src="{{ asset('/dashboard_assets/assets/images/logo/logo-colord.png') }}" width="150">
            </a>
        </div>
    </div>
    <!-- end:: Aside -->
    <!-- begin:: Aside Menu -->
    <div class="kt-aside-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
        <div class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-horizontal="0" data-ktmenu-scroll="1"
            data-ktmenu-dropdown-timeout="500">
            <ul class="kt-menu__nav ">
                <li class="kt-menu__item {{ !request()->routeIs('dashboard') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">

                    {{-- stop wire__navigate for a short time --}}
                    <a href="{{ route('dashboard') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <i class="icon-home"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Home ')}}
                        </span>
                    </a>
                </li>

                @can('view_client')
                <li class="kt-menu__item {{ !pathContains('clients') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('clients.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-profile-2user"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Clients')}}
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_service')
                <li class="kt-menu__item {{ !pathContains('services') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('services.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-note-favorite"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Services')}}
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_booking')
                <li class="kt-menu__item {{ !pathContains('bookings') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('bookings.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-calendar-tick"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Bookings')}}
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_service_category')
                <li class="kt-menu__item {{ !pathContains('service-categories') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('servicecategories.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-layer"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Categories')}}
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_service_coupon')
                <li class="kt-menu__item {{ !pathContains('booking/coupons') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('coupons.index',['model_name' => 'booking']) }}"
                        class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-ticket-discount"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Coupons')}}
                        </span>
                    </a>
                </li>
                @endcan
                @can('view_banner')
                <li class="kt-menu__item {{!pathContains('banners') ?: 'kt-menu__item--active'  }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('banners.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-slider-vertical"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            @lang('Banners ')
                        </span>
                    </a>
                </li>
                @endcan
                @can('view_report')
                <li class="kt-menu__item {{ !request()->routeIs('reports') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a href="{{ route('reports') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <i class="icon-graph"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Reports')}}
                        </span>
                    </a>
                </li>
                @endcan
                @can('view_chat')
                <li class="kt-menu__item {{ !request()->routeIs('assistance.chat') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('assistance.chat') }}" class="kt-menu__link ">
                        <span class="kt-menu__link-icon">
                            <i class="icon-messages-1"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Chats')}}
                            @livewire(\App\Livewire\Dashboard\Side\Chat\UnreadMessages::class)
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_notice')
                <li class="kt-menu__item {{ !pathContains('notices') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('notices.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-notification-status"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Notifications')}}
                        </span>
                    </a>
                </li>
                @endcan

                @can('view_contact')
                <li class="kt-menu__item {{ !pathContains('contacts') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('contacts.index') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-call-calling"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Contacts')}}
                        </span>
                    </a>
                </li>
                @endcan
                @canany (['general_setting'
                ,'tax_setting'
                ,'sms_setting'
                ,'payment_setting'
                ,'view_api_version'
                ,'view_page'
                ,'view_section'
                ,'language_setting'
                ,'countries_setting'
                ,'view_onboarding'
                ,'site_setting'
                ,'application_setting'
                ,'api_setting'
                ,'view_user'
                ,'view_role'
                ,'view_about'
                ,'view_association'])
                <li class="kt-menu__item {{ !pathContains('settings') ?: 'kt-menu__item--active' }}"
                    aria-haspopup="true">
                    <a wire__navigate href="{{ route('settings') }}" class="kt-menu__link">
                        <span class="kt-menu__link-icon">
                            <i class="icon-setting-2"></i>
                        </span>
                        <span class="kt-menu__link-text">
                            {{__('Settings')}}
                        </span>
                    </a>
                </li>
                @endcanany
        </div>
    </div>
    <!-- end:: Aside Menu -->
</div>
<!-- end:: Aside -->