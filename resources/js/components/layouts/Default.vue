<template>

    <!-- begin:: Header Mobile -->
    <div id="kt_header_mobile" class="kt-header-mobile  kt-header-mobile--fixed ">
        <div class="kt-header-mobile__logo">
            <a href="dashboard">
                <!-- <img alt="Logo" class="kt-header-mobile__logo_img"
                    src="{{ asset('/dashboard_assets/assets/images/logo/icon-logo.png" /> -->
            </a>
        </div>
        <div class="kt-header-mobile__toolbar">
            <div class="kt-header__topbar-item">
                <a href="javascript:void(0)" class="toggle-theme user_item" id="dark-theme-toggle-mobile">
                    <span class="icon">
                        <i class="icon-sun"></i>
                        <i class="icon-moon"></i>
                        <!-- // {{ -- < span > النمط الداكن </span> --}} -->
                    </span>
                </a>
            </div>


            <!-- // @livewire(\App\Livewire\Dashboard\NotificationsSection::class, key('notifications-mobile')) -->
            <div class="kt-header__topbar-item kt-header__topbar-item--user">
                <div class="kt-header__topbar-wrapper  dropdown-toggle" data-toggle="dropdown" data-offset="0px,0px">
                    <div class="kt-header__topbar-user">
                        <span class="kt-header__topbar-welcome kt-hidden-mobile"></span>
                        <!-- // @livewire(\App\Livewire\Dashboard\Avatar::class) -->
                        <span class="kt-header__topbar-username kt-hidden-mobile">
                            <span>
                                مرحبا
                            </span>
                            <span>
                                <!-- // {{ optional(user()) -> name }} -->
                            </span>
                            <i class="fi-rr-angle-down user-text-arrow"></i>
                        </span>
                    </div>
                </div>
                <div class="dropdown-menu profile-dropdown dropdown-menu-fit dropdown-menu-right dropdown-menu-anim">
                    <!--begin: Navigation -->
                    <div class="kt-notification">
                        <a href="/profile" class="kt-notification__item">
                            <div class="kt-notification__item-icon">
                                <i class="icon-user"></i>

                            </div>
                            <div class="kt-notification__item-details">
                                <div class="kt-notification__item-title kt-font-bold">
                                    الحساب الشخصي
                                </div>
                            </div>
                        </a>

                        <a href="/logout" class="kt-notification__item log_out">
                            <div class="kt-notification__item-icon">
                                <i class="icon-logout"></i>

                            </div>
                            <div class="kt-notification__item-details">
                                <div class="kt-notification__item-title kt-font-bold">
                                    تسجيل الخروج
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


            <!-- begin:: Aside -->
            <button class="kt-aside-close" id="kt_aside_close_btn">
                <i class="la la-close"></i>
            </button>
            <div class="kt-aside  kt-aside--fixed  kt-grid__item kt-grid kt-grid--desktop kt-grid--hor-desktop"
                id="kt_aside">
                <!-- begin:: Aside -->
                <div class="kt-aside__brand kt-grid__item " id="kt_aside_brand">
                    <div class="kt-aside__brand-logo">
                        <a href="dashboard" style="display: flex;align-items: center;">
                            <!-- <img alt="Logo" src="{{ asset('/dashboard_assets/assets/images/logo/logo-colord.png"
                                width="100"> -->
                        </a>

                    </div>
                    <div class="kt-aside__brand-tools">
                        <button class="kt-aside__brand-aside-toggler" id="kt_aside_toggler">
                            <span class="block-line"></span>
                            <span class="block-line"></span>
                            <span class="block-line"></span>
                        </button>
                    </div>

                </div>
                <!-- end:: Aside -->
                <!-- begin:: Aside Menu -->
                <div class="kt-aside-menu-wrapper kt-grid__item kt-grid__item--fluid" id="kt_aside_menu_wrapper">
                    <div class="kt-aside-menu " data-ktmenu-vertical="1" data-ktmenu-horizontal="0"
                        data-ktmenu-scroll="1" data-ktmenu-dropdown-timeout="500">
                        <ul class="kt-menu__nav">
                            <!-- Render top-level menu items -->
                            <li v-for="(menu, index) in menus" :key="index"
                                :class="['kt-menu__item', { 'kt-menu__item--submenu': menu.subItems, 'kt-menu__item--active': menu.active,'kt-menu__item--open' : menu.isOpen }]"
                                :aria-haspopup="menu.subItems ? 'true' : 'false'">
                                <!-- Top-level menu link -->
                                <a :href="menu.link || 'javascript:;'" class="kt-menu__link"
                                    @click="menu.subItems ? toggleMenu(index) : null">
                                    <span class="kt-menu__link-icon">
                                        <i :class="menu.icon"></i>
                                    </span>
                                    <span class="kt-menu__link-text">{{ menu.title }}</span>
                                    <i v-if="menu.subItems" class="kt-menu__ver-arrow la la-angle-left"></i>
                                </a>

                                <!-- Submenu -->
                                <div v-if="menu.subItems" class="kt-menu__submenu sideDropMenu">
                                    <span class="kt-menu__arrow"></span>
                                    <ul class="kt-menu__subnav">
                                        <li v-for="(subItem, subIndex) in menu.subItems" :key="subIndex"
                                            class="kt-menu__item">
                                            <a :href="subItem.link" class="kt-menu__link">
                                                <span class="kt-menu__link-icon">
                                                    <i :class="subItem.icon"></i>
                                                </span>
                                                <span class="kt-menu__link-text">{{ subItem.title }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div>
                <!-- end:: Aside Menu -->
            </div>
            <!-- end:: Aside -->
            <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">

                <!-- begin:: Header -->
                <div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed ">

                    <!-- begin:: Header Menu -->
                    <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i
                            class="la la-close"></i></button>
                    <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
                        <div id="kt_header_menu"
                            class="kt-header-menu kt-header-menu-mobile  kt-header-menu--layout-default ">

                            <ul class="kt-menu__nav">
                                <li class="kt-menu__item  kt-menu__item--open  kt-menu__item--here kt-menu__item--submenu kt-menu__item--rel kt-menu__item--open  kt-menu__item--here kt-menu__item--active"
                                    data-ktmenu-submenu-toggle="click" aria-haspopup="true">
                                </li>

                            </ul>
                        </div>
                    </div>
                    <!-- @livewire(\App\Livewire\Dashboard\MainSearch::class) -->
                    <!-- begin:: Header Topbar -->
                    <div class="kt-header__topbar">
                        <div class="kt-header__topbar-item">
                            <a href="javascript:void(0)" class="toggle-theme user_item" id="dark-theme-toggle">
                                <span class="icon">
                                    <i class="icon-sun"></i>
                                    <i class="icon-moon"></i>
                                </span>
                            </a>
                        </div>
                        <div class="kt-header__topbar-item">
                            <div class="">
                                <a href="javascript:;" id="btnGroupDrop1" class="dropdown-toggle app-title-dropdown"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span>
                                        <svg id="maximize_linear" data-name="maximize/linear"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <g id="vuesax_linear_maximize" data-name="vuesax/linear/maximize">
                                                <g id="maximize">
                                                    <path id="Vector"
                                                        d="M0,7.98V7C0,2,2,0,7,0h6c5,0,7,2,7,7v6c0,5-2,7-7,7H12"
                                                        transform="translate(2 2)" fill="none" stroke="currentColor"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" />
                                                    <path id="Vector-2" data-name="Vector" d="M0,5.02,5.01,0H1"
                                                        transform="translate(13 5.98)" fill="none" stroke="currentColor"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" />
                                                    <path id="Vector-3" data-name="Vector" d="M0,0V4.01"
                                                        transform="translate(18.01 5.98)" fill="none"
                                                        stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="1.5" />
                                                    <path id="Vector-4" data-name="Vector"
                                                        d="M9,3.15v2.7C9,8.1,8.1,9,5.85,9H3.15C.9,9,0,8.1,0,5.85V3.15C0,.9.9,0,3.15,0h2.7C8.1,0,9,.9,9,3.15Z"
                                                        transform="translate(2 13)" fill="none" stroke="currentColor"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5" />
                                                    <path id="Vector-5" data-name="Vector" d="M0,0H24V24H0Z" fill="none"
                                                        opacity="0" />
                                                </g>
                                            </g>
                                        </svg>

                                    </span>
                                </a>
                                <div class="dropdown-menu app-content-dropdown" aria-labelledby="btnGroupDrop1"
                                    x-placement="bottom-start"
                                    style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                    <a class="dropdown-item website" target="_blank" href="app.url">
                                        <i class="icon-global"></i>
                                        <span>صفحة الموقع</span>
                                    </a>
                                    <!-- @if (siteSettings()->app_store_link) -->
                                    <a class="dropdown-item" target="_blank" href="">
                                        <i class="icon-apple"></i>
                                        <span>تطبيق الايفون
                                        </span>
                                    </a>
                                    <!-- @endif -->
                                    <!-- @if (siteSettings()->google_play_link) -->
                                    <a class="dropdown-item" target="_blank" href="siteSettingsgoogle_play_link">
                                        <i class="icon-google-play"></i>
                                        <span>
                                            تطبيق الاندرويد
                                        </span>
                                    </a>
                                    <!-- @endif -->
                                </div>
                            </div>
                        </div>

                        <!--begin: Notifications -->
                        <!-- @livewire(\App\Livewire\Dashboard\NotificationsSection::class, key('notifications-window')) -->
                        <div class="kt-header__topbar-item kt-header__topbar-item--user">
                            <div class="kt-header__topbar-wrapper  dropdown-toggle" data-toggle="dropdown"
                                data-offset="0px,0px">
                                <div class="kt-header__topbar-user">
                                    <span class="kt-header__topbar-welcome kt-hidden-mobile"></span>
                                    <!-- @livewire(\App\Livewire\Dashboard\Avatar::class) -->
                                    <span class="kt-header__topbar-username kt-hidden-mobile">
                                        <span>
                                            مرحبا
                                            <!-- {{-- {{ optional(user())->roleCustomName() }} --}} -->
                                        </span>
                                        <span>
                                            <!-- {{ optional(user())->name }} -->
                                        </span>
                                        <i class="fi-rr-angle-down user-text-arrow"></i>
                                    </span>
                                </div>
                            </div>
                            <div
                                class="dropdown-menu profile-dropdown dropdown-menu-fit dropdown-menu-right dropdown-menu-anim">
                                <!--end: Head -->
                                <!--begin: Navigation -->
                                <div wire:ignore class="kt-notification">
                                    <a wire:navigate href="/profile" class="kt-notification__item">
                                        <div class="kt-notification__item-icon">
                                            <i class="icon-user"></i>
                                        </div>
                                        <div class="kt-notification__item-details">
                                            <div class="kt-notification__item-title kt-font-bold">
                                                الحساب الشخصي
                                            </div>
                                        </div>
                                    </a>


                                    <a href="/logout" class="kt-notification__item log_out">
                                        <div class="kt-notification__item-icon">
                                            <i class="icon-logout"></i>
                                        </div>
                                        <div class="kt-notification__item-details">
                                            <div class="kt-notification__item-title kt-font-bold">
                                                تسجيل الخروج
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
                <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
                    <router-view />
                </div>

                <!-- begin:: Footer -->
                <div class="kt-footer kt-grid__item kt-grid kt-grid--desktop kt-grid--ver-desktop">
                    <div class="kt-footer__copyright">
                        <!-- {{ date('Y') }}&nbsp;&copy;&nbsp; -->

                        جميع الحقوق محفوظة لدى طريق القيادة

                        <span>
                            <a href="https://ibtikarat.sa" target="_blank" style="margin: 0 5px;color:#560dc4;"> تطوير
                                ابتكارات </a>

                            |

                            V 1.3.1
                        </span>
                    </div>
                </div>

                <!-- end:: Footer -->

                <!-- @include('components.layouts.parts.footer') -->
            </div>
        </div>
    </div>

</template>


<script>

import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// import "@/laibary/dashboard/base/scripts.bundle.js"; // استيراد الملف
// import "@/laibary/dashboard/bundle/app.bundle.js"; // استيراد الملف


export default {
    name: "default-layout",
    data() {
        return {
            menus: [
                {
                    title: "الرئيسية",
                    link: "dashboard",
                    icon: "icon-home",
                    active: false,
                },
                {
                    title: "العملاء",
                    link: "clients.index",
                    icon: "icon-profile-2user",
                    active: false,
                },
                {
                    title: "العضويات",
                    icon: "icon-personalcard",
                    subItems: [
                        { title: "جميع العضويات", link: "memberships.index", icon: "icon-copy-success" },
                        { title: "الباقات", link: "packages.index", icon: "icon-crown-2" },
                        { title: "الاشتراكات", link: "subscriptions.index", icon: "icon-card" },
                        { title: "المراسلة", link: "correspondences.index", icon: "icon-message-text" },
                    ],
                    isOpen: false,
                },
                {
                    title: "المتجر",
                    icon: "icon-shop",
                    subItems: [
                        { title: "الطلبات", link: "orders.index", icon: "icon-box" },
                        { title: "المنتجات", link: "products.index", icon: "icon-product" },
                        { title: "التصنيفات", link: "categories.index", icon: "icon-layer" },
                        { title: "كوبونات الخصم", link: "coupons.index", icon: "icon-ticket-discount" },
                        { title: "طرق الشحن", link: "shippings.index", icon: "icon-truck" },
                    ],
                    isOpen: false,
                },
                {
                    title: "الحجوزات والخدمات",
                    icon: "icon-note-favorite",
                    subItems: [
                        { title: "الخدمات", link: "services.index", icon: "icon-note-favorite" },
                        { title: "الحجوزات", link: "bookings.index", icon: "icon-calendar-tick" },
                        { title: "التصنيفات", link: "servicecategories.index", icon: "icon-layer" },
                        { title: "كوبونات الخصم", link: "coupons.index", icon: "icon-ticket-discount" },
                    ],
                    isOpen: false,
                },
                {
                    title: "التقارير",
                    link: "reports",
                    icon: "icon-graph",
                    active: false,
                },
                {
                    title: "الإعدادات",
                    link: "settings",
                    icon: "icon-setting-2",
                    active: false,
                },
            ],
        }
    },
    mounted() {

        if (typeof window !== "undefined" && typeof Element !== "undefined") {
        // تشغيل الكود هنا
        console.log('Element',Element);

        // KTUtil.init();
        // KTLayout.init();

        // KTDemoPanel.init();
        // KTOffcanvasPanel.init();
        // KTQuickPanel.init();
        }

    },
    methods: {
        toggleMenu(index) {
            this.menus[index].isOpen = !this.menus[index].isOpen;
        },
    }
}
</script>
