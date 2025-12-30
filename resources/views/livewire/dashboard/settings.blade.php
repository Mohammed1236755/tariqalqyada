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
                    {{__('Settings')}}
                </a>
            </div>
        </div>
    </div>
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        @if(checkPermission('general_setting')||
        checkPermission('tax_setting')||checkPermission('sms_setting')||checkPermission('payment_setting')||checkPermission('view_api_version')||checkPermission('view_page')||checkPermission('view_section')||checkPermission('language_setting')||checkPermission('countries_setting'))
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">
                    {{__('Settings')}}
                </h3>
                <div class="general-settings">
                    <div class="general-settings-items">
                        @can('general_setting')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('general.settings') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-setting-2"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('General Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('App Description, Social Media Accounts')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('tax_setting')
                        <div data-toggle="modal" data-target="#tax_settings" class="general-s-item">
                            <a href="#tax_settings" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="fe-dollar-sign"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Tax Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Tax')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        {{-- @can('affiliate_setting')
                        <div data-toggle="modal" data-target="#affiliate_settings" class="general-s-item">
                            <a href="#tax_settings" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="fi-rr-megaphone"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Registration Invitations')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Invitation Settings')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan --}}
                        {{-- @can('point_setting')
                        <div data-toggle="modal" data-target="#point_settings" class="general-s-item">
                            <a href="#point_settings" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="fi-rr-megaphone"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            إعدادات نقاط الولاء
                                        </span>
                                        <span class="describe">
                                            إعدادات نقاط الولاء
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan --}}
                        @can('sms_setting')
                        <div data-toggle="modal" data-target="#sms_settings" class="general-s-item">
                            <a href="#sms_settings" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-sms"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('SMS Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Link Login and Registration OTP')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('payment_setting')
                        <div data-toggle="modal" data-target="#payment_settings" class="general-s-item">
                            <a href="#payment_settings" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-card"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Payment Gateway')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Moyasar Integration, Tabby Installments Integration, Wallet')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('view_api_version')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('api-versions') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-setting-3"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('App Versions')}}
                                        </span>
                                        <span class="describe">
                                            {{__('App Versions')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('view_page')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('pages.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-document-text"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Terms and Conditions Pages')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Terms and Conditions, Privacy Policy')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('view_section')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('sections.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-element-3"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Sections - Contact Us')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Sections - Contact Us')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('language_setting')
                        <div data-toggle="modal" data-target="#language_settings" class="general-s-item">
                            <a href="javascript:void(0)" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-language-square"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Language Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Activate English Language')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        {{-- @can('countries_setting')
                        <div data-toggle="modal" data-target="#countries_settings" class="general-s-item">
                            <a href="javascript:void(0)" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-global"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Country Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Activate Countries, Available Countries for Registration')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan --}}
                    </div>
                </div>

            </div>
        </div>
        @endif
        @if(checkPermission('view_onboarding')||
        checkPermission('site_setting')||checkPermission('application_setting')||checkPermission('api_setting'))
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">
                    {{__('Others')}}
                </h3>
                <div class="general-settings">
                    <div class="general-settings-items">
                        @can('view_onboarding')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('onboardings.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-grid-5"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('App Introduction Screens')}}
                                        </span>
                                        <span class="describe">
                                            {{__('App Screens')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('site_setting')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('site') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-grid-edit"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Landing Page Settings')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Landing Page Settings')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('application_setting')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('application') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-brush-4"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('App Design')}}
                                        </span>
                                        <span class="describe">
                                            {{__('App Colors Settings, Splash Screen')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if(checkPermission('view_user')|| checkPermission('view_role'))
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">
                    {{__('Permissions (Team)')}}
                </h3>
                <div class="general-settings">
                    <div class="general-settings-items">
                        @can('view_user')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('users.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-user"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('System Users')}}
                                        </span>
                                        <span class="describe">
                                            {{__('System Users Settings')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                        @can('view_role')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('roles.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-people"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Roles')}}
                                        </span>
                                        <span class="describe">
                                            {{__('System Users Roles Settings')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if(checkPermission('view_about'))
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">
                    {{__('Abouts')}}
                </h3>
                <div class="general-settings">
                    <div class="general-settings-items">
                        @can('view_about')
                        <div class="general-s-item">
                            <a wire__navigate href="{{ route('abouts.index') }}" class="s-item">
                                <span class="content">
                                    <span class="icon">
                                        <i class="icon-document-text"></i>
                                    </span>
                                    <span class="content-text">
                                        <span>
                                            {{__('Abouts')}}
                                        </span>
                                        <span class="describe">
                                            {{__('Introduction to the company')}}
                                        </span>
                                    </span>
                                </span>
                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                        viewBox="0 0 7.272 12.136">
                                        <g id="Group_55448" data-name="Group 55448"
                                            transform="translate(7.272 12.136) rotate(180)">
                                            <g id="previous" transform="translate(7.272 12.136) rotate(180)">
                                                <path id="Path_38383" data-name="Path 38383"
                                                    d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                    transform="translate(0 0)" fill="#d0d5dc"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    {{-- modals --}}
    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="countries_settings" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Country Settings')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <label class="mb-3">{{__('Available Countries for Registration')}}</label>
                    <div class="countries_wrapper">
                        <div class="countriesSearchWrap">
                            <input wire:model.live.debounce.500ms='countrySearch' type="text" id="countrySearch"
                                class="searchInput form-control" placeholder="{{__('Search')}}...">
                        </div>
                        <div class="countriesSelectWrap">
                            <div class="row">
                                <div class="col-12">
                                    <div class="checkbox checkbox-primary form-check-block">
                                        <input class="CheckedItemCountry" type="checkbox" id="SelectAll"
                                            wire:model='selectAll'>
                                        <label for="SelectAll">
                                            {{__('Select All')}}
                                        </label>
                                    </div>
                                </div>
                                @foreach ($countries as $country)
                                <div class="col-md-12 country-check-block">
                                    <div class="checkbox checkbox-primary form-check-block">
                                        <input wire:model='selectedCountries' class="countryItem"
                                            value="{{$country->id}}" type="checkbox" id="country_{{$country->id}}">
                                        <label for="country_{{$country->id}}">
                                            <img src="{{ $country->flagImage() }}">
                                            {{ $country->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='saveCountries' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="language_settings" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Language Settings')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input x-model='is_english_active' wire:model="is_english_active" type="checkbox"
                                        name="is_english_active" class="CheckedItem" id="is_english_active">
                                    {{__('Enable English Language')}}
                                </label>

                                @error('is_english_active')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='saveLanguage' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="sms_settings" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('SMS Settings')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="sms_user_name">
                                                <span id="sms_user_name_label">
                                                    SMS Username
                                                </span>
                                                <span class="required_star">*</span>
                                            </label>
                                            <div class="input-group input-group-solid">
                                                <input id="sms_user_name" wire:model="sms_user_name" type="text"
                                                    class="form-control" placeholder="SMS Username" name="sms_user_name"
                                                    id="sms_user_name" aria-required="true">
                                            </div>
                                            @error('sms_user_name')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="sms_user_sender">
                                                <span>
                                                    SMS User Sender
                                                </span>
                                                <span class="required_star">*</span>
                                            </label>
                                            <div class="input-group input-group-solid">
                                                <input wire:model="sms_user_sender" type="text" class="form-control"
                                                    placeholder="SMS User Sender" name="sms_user_sender"
                                                    id="sms_user_sender" aria-required="true">
                                            </div>
                                            @error('sms_user_sender')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-0">
                                            <label for="sms_api_key">
                                                <span>
                                                    SMS API key
                                                </span>
                                                <span class="required_star">*</span>
                                            </label>
                                            <div class="input-group input-group-solid">
                                                <input wire:model="sms_api_key" type="text" class="form-control"
                                                    placeholder="SMS API key" name="sms_api_key" id="sms_api_key"
                                                    aria-required="true">
                                            </div>
                                            @error('sms_api_key')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='saveSMS' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="tax_settings" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Tax Settings')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4">
                                            <label class="switchy switchy-sm" wire:ignore>
                                                <input x-model='is_tax_active' wire:model="is_tax_active"
                                                    type="checkbox" name="is_tax_active" class="CheckedItem"
                                                    id="is_tax_active">
                                                {{__('Enable VAT')}}
                                            </label>
                                            @error('is_tax_active')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="d-flex align-items-center mb-4 mr-1">
                                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                <input wire:model="tax_on_merchant" type="checkbox"
                                                    name="tax_on_merchant" class="CheckedItem" id="tax_on_merchant">
                                                <span></span>
                                            </label>
                                            <label for="tax_on_merchant" class="mb-0 mr-3">
                                                <span id="tax_on_merchant_related">
                                                    {{__('Tax is Borne by the Customer')}}
                                                </span>
                                            </label>
                                            @error('tax_on_merchant')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tax_number">
                                                <span id="tax_number_related">
                                                    {{__('Tax Number')}}
                                                </span>
                                                <span class="required_star">*</span>
                                            </label>
                                            <div class="input-group input-group-solid">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fi-rr-document-signed"></i>
                                                    </span>
                                                </div>
                                                <input wire:model="tax_number" type="text" class="form-control"
                                                    placeholder="{{__('Tax Number')}}" name="tax_number" id="tax_number"
                                                    aria-required="true" onkeypress="return isNumberKey(this, event);">
                                            </div>
                                            @error('tax_number')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tax">
                                                <span id="tax_related">
                                                    {{__('Tax Rate')}} ( ٪ )
                                                </span>
                                            </label>
                                            <div class="input-group input-group-solid">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="fe-dollar-sign"></i>
                                                    </span>
                                                </div>
                                                <input wire:model="tax" type="text" class="form-control"
                                                    placeholder="{{__('Tax Rate')}}" name="tax" id="tax"
                                                    aria-required="true" inputmode="numeric"
                                                    onkeypress="return isNumberKey(this, event);">
                                            </div>
                                            @error('tax')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                            <span class="form-text text-muted"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='saveTax' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="payment_settings" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Payment Gateway Settings')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mt-4">
                            <div class="d-flex align-items-center mb-4">
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model="is_active_moyasar" type="checkbox" name="is_active_moyasar"
                                        class="CheckedItem" id="is_active_moyasar">
                                    {{__('Enable Moyasar')}}
                                </label>
                                @error('is_active_moyasar')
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
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model="is_active_applepay" type="checkbox" name="is_active_applepay"
                                        class="CheckedItem" id="is_active_applepay">
                                    {{__('Enable Apple Pay')}}
                                </label>
                                @error('is_active_applepay')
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
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model="is_active_tabby" type="checkbox" name="is_active_tabby"
                                        class="CheckedItem" id="is_active_tabby">
                                    {{__('Enable Tabby')}}
                                </label>
                                @error('is_active_tabby')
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
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model="is_active_tamara" type="checkbox" name="is_active_tamara"
                                        class="CheckedItem" id="is_active_tamara">
                                    {{__('Enable Tamara')}}
                                </label>
                                @error('is_active_tamara')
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
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model="is_active_wallet" type="checkbox" name="is_active_wallet"
                                        class="CheckedItem" id="is_active_wallet">
                                    {{__('Enable Wallet')}}
                                </label>
                                @error('is_active_wallet')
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
                                <label class="switchy switchy-sm" wire:ignore>
                                    <input wire:model.live.debounce="is_active_bank_transfer" type="checkbox"
                                        name="is_active_bank_transfer" class="CheckedItem" id="is_active_bank_transfer">
                                    {{__('Enable Bank Transfer')}}
                                </label>
                                @error('is_active_bank_transfer')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                        <div class="w-100"></div>

                        <div class="col-12">
                            <h3 class="mb-4 mt-3 global-title">
                                {{__('Payment Details')}}
                            </h3>
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="accordion app-settings-mode" id="accordionMoyasar">
                                        <div class="card">
                                            <div class="card-header" id="headingOne">
                                                <h3 class="mb-0">
                                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                                        data-target="#collapseMoyasar" aria-expanded="true"
                                                        aria-controls="collapseMoyasar">
                                                        <img src="{{  asset('/dashboard_assets/assets/images/payments/moyasar.png') }}"
                                                            alt="moyasar" width="80" class="ml-2">
                                                        Moyasar
                                                    </button>
                                                </h3>
                                            </div>

                                            <div id="collapseMoyasar" class="collapse show" aria-labelledby="headingOne"
                                                data-parent="#accordionMoyasar">
                                                <div class="card-body">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="moyasar_pk">
                                                                <span id="moyasar_pk_related">
                                                                    Moyasar Public Key
                                                                </span>
                                                                <span class="required_star">*</span>
                                                            </label>
                                                            <div class="input-group input-group-solid">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <img src="{{  asset('/dashboard_assets/assets/images/payments/pay.png') }}"
                                                                            width="100">
                                                                    </span>
                                                                </div>
                                                                <input wire:model="moyasar_pk" type="text"
                                                                    class="form-control"
                                                                    placeholder="Moyasar Public Key" name="moyasar_pk"
                                                                    id="moyasar_pk" aria-required="true">
                                                            </div>
                                                            @error('moyasar_pk')
                                                            <span class="text-danger">
                                                                {{ $message }}
                                                            </span>
                                                            @enderror
                                                            <span class="form-text text-muted"></span>
                                                        </div>
                                                    </div>
                                                    <div class="w-100"></div>
                                                    <div class="col">
                                                        <div class="form-group mb-0">
                                                            <label for="moyasar_sk">
                                                                <span id="moyasar_sk_related">
                                                                    Moyasar Private Key
                                                                </span>
                                                                <span class="required_star">*</span>
                                                            </label>
                                                            <div class="input-group input-group-solid">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <img src="{{  asset('/dashboard_assets/assets/images/payments/pay.png') }}"
                                                                            width="100">
                                                                    </span>
                                                                </div>
                                                                <input wire:model="moyasar_sk" type="text"
                                                                    class="form-control"
                                                                    placeholder="Moyasar Private Key" name="moyasar_sk"
                                                                    id="moyasar_sk" aria-required="true">
                                                            </div>
                                                            @error('moyasar_sk')
                                                            <span class="text-danger">
                                                                {{ $message }}
                                                            </span>
                                                            @enderror
                                                            <span class="form-text text-muted"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="accordion app-settings-mode" id="accordionTabby">
                                        <div class="card">
                                            <div class="card-header" id="headingOne">
                                                <h3 class="mb-0">
                                                    <button class="btn btn-link collapsed" type="button"
                                                        data-toggle="collapse" data-target="#collapseTabby"
                                                        aria-expanded="true" aria-controls="collapseTabby">
                                                        <img src="{{  asset('/dashboard_assets/assets/images/payments/tabby.png') }}"
                                                            alt="Tabby" width="60" class="ml-2">
                                                        Tabby
                                                    </button>
                                                </h3>
                                            </div>

                                            <div id="collapseTabby" class="collapse" aria-labelledby="headingOne"
                                                data-parent="#accordionTabby">
                                                <div class="card-body">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="tabby_pk">
                                                                <span id="tabby_pk_related">
                                                                    Tabby Public Key
                                                                </span>
                                                                <span class="required_star">*</span>
                                                            </label>
                                                            <div class="input-group input-group-solid">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <img src="{{ asset('/dashboard_assets/assets/images/payments/tabby.png') }}"
                                                                            width="40">
                                                                    </span>
                                                                </div>
                                                                <input wire:model="tabby_pk" type="text"
                                                                    class="form-control" placeholder="Tabby Public Key"
                                                                    name="tabby_pk" id="tabby_pk" aria-required="true">
                                                            </div>
                                                            @error('tabby_pk')
                                                            <span class="text-danger">
                                                                {{ $message }}
                                                            </span>
                                                            @enderror
                                                            <span class="form-text text-muted"></span>
                                                        </div>
                                                    </div>
                                                    <div class="w-100"></div>
                                                    <div class="col">
                                                        <div class="form-group mb-0">
                                                            <label for="tabby_sk">
                                                                <span id="tabby_sk_related">
                                                                    Tabby Private Key
                                                                </span>
                                                                <span class="required_star">*</span>
                                                            </label>
                                                            <div class="input-group input-group-solid">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <img src="{{ asset('/dashboard_assets/assets/images/payments/tabby.png') }}"
                                                                            width="40">
                                                                    </span>
                                                                </div>
                                                                <input wire:model="tabby_sk" type="text"
                                                                    class="form-control" placeholder="Tabby Private Key"
                                                                    name="tabby_sk" id="tabby_sk" aria-required="true">
                                                            </div>
                                                            @error('tabby_sk')
                                                            <span class="text-danger">
                                                                {{ $message }}
                                                            </span>
                                                            @enderror
                                                            <span class="form-text text-muted"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="accordion app-settings-mode" id="accordionTamara">
                                        <div class="card">
                                            <div class="card-header" id="headingOne">
                                                <h3 class="mb-0">
                                                    <button class="btn btn-link collapsed" type="button"
                                                        data-toggle="collapse" data-target="#collapseTamara"
                                                        aria-expanded="true" aria-controls="collapseTamara">
                                                        <img src="{{  asset('/dashboard_assets/assets/images/payments/tamara.png') }}"
                                                            alt="Tamara" width="60" class="ml-2">
                                                        Tamara
                                                    </button>
                                                </h3>
                                            </div>

                                            <div id="collapseTamara" class="collapse" aria-labelledby="headingOne"
                                                data-parent="#accordionTamara">
                                                <div class="card-body">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="tamara_token">
                                                                <span id="tamara_token_related">
                                                                    Tamara Token
                                                                </span>
                                                                <span class="required_star">*</span>
                                                            </label>
                                                            <div class="input-group input-group-solid">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <img src="{{ asset('/dashboard_assets/assets/images/payments/tamara.png') }}"
                                                                            width="40">
                                                                    </span>
                                                                </div>
                                                                <textarea wire:model='tamara_token' class="form-control"
                                                                    name="details" id="details" cols="10"
                                                                    placeholder="Tamara Token" name="tamara_token"
                                                                    id="tamara_token" aria-required="true" rows="5">
                                                                </textarea>
                                                            </div>
                                                            @error('tamara_token')
                                                            <span class="text-danger">
                                                                {{ $message }}
                                                            </span>
                                                            @enderror
                                                            <span class="form-text text-muted"></span>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <h3 class="mb-4 mt-3 global-title">
                                {{__('Bank Transfer Details')}}
                            </h3>
                        </div>
                        <div @if(!$is_active_bank_transfer) hidden @endif class="col-12">

                            <div class="accordion app-settings-mode" id="accordionBankTransfer">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <h3 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                                data-target="#collapseBankTransfer" aria-expanded="true"
                                                aria-controls="collapseBankTransfer">
                                                <img src="{{  asset('/dashboard_assets/assets/images/payments/bank-transfer.png') }}"
                                                    alt="Bank" width="20" class="ml-2">

                                                {{__('Bank account')}}
                                            </button>
                                        </h3>
                                    </div>

                                    <div wire:ignore.self id="collapseBankTransfer" class="collapse"
                                        aria-labelledby="headingOne" data-parent="#accordionBankTransfer">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="company_name">
                                                            <span id="company_name_related">
                                                                {{__('Company Name')}}
                                                            </span>
                                                            <span class="required_star">*</span>
                                                        </label>
                                                        <div class="input-group input-group-solid">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="fi-rr-document-signed"></i>
                                                                </span>
                                                            </div>
                                                            <input wire:model="company_name" type="text"
                                                                class="form-control"
                                                                placeholder="{{__('Company Name')}}" name="company_name"
                                                                id="company_name" aria-required="true">
                                                        </div>
                                                        @error('company_name')
                                                        <span class="text-danger">
                                                            {{ $message }}
                                                        </span>
                                                        @enderror
                                                        <span class="form-text text-muted"></span>
                                                    </div>
                                                </div>
                                                <div wire:ignore.self class="col-md-6">
                                                    <label> {{__('Bank Image')}} </label>
                                                    <div class="userImage newUploading file w-100">
                                                        <div class="text">
                                                            <img @if($bankFile)
                                                                style="max-width: 100px !important;object-fit: contain;"
                                                                @endif
                                                                src="{{ (is_string($bankFile) ? $bankFile :  $bankFile?->temporaryUrl()) ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}">
                                                            @if(!$bankFile)
                                                            <p>{{__('Drag and Drop Images Here')}}</p>
                                                            @endif
                                                            @if($bankFile)
                                                            <div wire:click='unsetBankFile' class="remove-icon"><i
                                                                    class="fe-x"></i></div>
                                                            @endif
                                                        </div>
                                                        <div class="upload-btn-wrapper">
                                                            <button class="btn">
                                                                <i class="fi-rr-upload"></i>
                                                            </button>
                                                            <input wire:model='bankFile' type="file" name="value_text"
                                                                class="logo">
                                                        </div>

                                                        <div class="has-spinner-link loading" wire:loading
                                                            wire:target="bankFile"></div>
                                                    </div>
                                                    @error('bankFile')
                                                    <span class="text-danger">
                                                        {{ $message }}
                                                    </span>
                                                    @enderror
                                                </div>
                                                <div class="w-100"></div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="bank_number">
                                                            <span id="bank_number_related">
                                                                {{__('Account Number')}}
                                                            </span>
                                                            <span class="required_star">*</span>
                                                        </label>
                                                        <div class="input-group input-group-solid">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="fi-rr-document-signed"></i>
                                                                </span>
                                                            </div>
                                                            <input wire:model="bank_number" type="text"
                                                                class="form-control"
                                                                placeholder="{{__('Account Number')}}"
                                                                name="bank_number" id="bank_number" aria-required="true"
                                                                onkeypress="return isNumberKey(this, event);">
                                                        </div>
                                                        @error('bank_number')
                                                        <span class="text-danger">
                                                            {{ $message }}
                                                        </span>
                                                        @enderror
                                                        <span class="form-text text-muted"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="iban">
                                                            <span id="iban_related">
                                                                {{__('IBAN')}}
                                                            </span>
                                                            <span class="required_star">*</span>
                                                        </label>
                                                        <div class="input-group input-group-solid">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="fi-rr-document-signed"></i>
                                                                </span>
                                                            </div>
                                                            <input wire:model="iban" type="text" class="form-control"
                                                                placeholder="{{__('IBAN')}}" name="iban" id="iban"
                                                                aria-required="true">
                                                        </div>
                                                        @error('iban')
                                                        <span class="text-danger">
                                                            {{ $message }}
                                                        </span>
                                                        @enderror
                                                        <span class="form-text text-muted"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="w-100"></div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='savePayment' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    $('#SelectAll').on('click', function() {

            if ($(this).is(':checked')) {

                const selectedCountries = [];

                $('.countryItem').each(function(i) {

                    $(this).prop("checked", true);

                    selectedCountries.push(this.value);
                });

                @this.set('selectedCountries', selectedCountries);

            } else {

                $('.countryItem').each(function(i) {

                    $(this).prop("checked", false);

                });

                @this.set('selectedCountries', []);
            }
        });
</script>
@endscript