<!--begin:: Global Mandatory Vendors -->
<link 
    href="{{ asset('/dashboard_assets/assets/libraries/perfect-scrollbar/css/perfect-scrollbar.css') }}"
    rel="stylesheet" type="text/css" />

<!--end:: Global Mandatory Vendors -->

<!--begin:: Global Optional Vendors -->

<link 
    href="{{ asset('/dashboard_assets/assets/libraries/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}"
    rel="stylesheet" type="text/css" />

<link 
    href="{{ asset('/dashboard_assets/assets/libraries/bootstrap-datetime-picker/css/bootstrap-datetimepicker.css') }}"
    rel="stylesheet" type="text/css" />

<link 
    href="{{ asset('/dashboard_assets/assets/libraries/bootstrap-timepicker/css/bootstrap-timepicker.css') }}"
    rel="stylesheet" type="text/css" />

<link 
    href="{{ asset('/dashboard_assets/assets/libraries/bootstrap-daterangepicker/daterangepicker.css') }}"
    rel="stylesheet" type="text/css" />

<link 
    href="{{ asset('/dashboard_assets/assets/libraries/bootstrap-select/dist/css/bootstrap-select.css') }}"
    rel="stylesheet" type="text/css" />


<link href="{{ asset('/dashboard_assets/assets/libraries/select2/dist/css/select2.css') }}" rel="stylesheet"
    type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/sweetalert2/dist/sweetalert2.css') }}"
    rel="stylesheet" type="text/css" />


<link  href="{{ asset('/dashboard_assets/assets/libraries/socicon/css/socicon.css') }}"
    rel="stylesheet" type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/line-awesome/css/line-awesome.css') }}"
    rel="stylesheet" type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/flaticon/flaticon.css') }}" rel="stylesheet"
    type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/flaticon2/flaticon.css') }}"
    rel="stylesheet" type="text/css" />


<link  href="{{ asset('/dashboard_assets/assets/libraries/icons/icons.min.css') }}" rel="stylesheet"
    type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/icons/uicons-regular-rounded.css') }}"
    rel="stylesheet" type="text/css" />


<link  href="{{ asset('/dashboard_assets/assets/libraries/icons/ibtikarat-icons.css') }}"
    rel="stylesheet" type="text/css" />

<link  href="{{ asset('/dashboard_assets/assets/libraries/colorPicker/spectrum.min.css') }}"
    rel="stylesheet" type="text/css" />


<link href="{{ asset('/dashboard_assets/assets/libraries/switchery/switchy.min.css') }}" rel="stylesheet">

<!--end:: Global Optional Vendors -->

<!--begin::Global Theme Styles(used by all pages) -->
@if (app()->getLocale() == 'ar')
<link 
    href="{{ asset('dashboard_assets/assets/libraries/dashboard/base/style.bundle.rtl.css?version=' . config('app.version')) }}"
    rel="stylesheet" type="text/css" />
@else
<link 
    href="{{ asset('dashboard_assets/assets/libraries/dashboard/base/style.bundle.css?version=' . config('app.version')) }}"
    rel="stylesheet" type="text/css" />
@endif

<!--end::Global Theme Styles -->

<!--begin::Layout Skins(used by all pages) -->
@if (app()->getLocale() == 'ar')
<link 
    href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/header/base/light.rtl.css') }}" rel="stylesheet"
    type="text/css" />
@else
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/header/base/light.css') }}"
    rel="stylesheet" type="text/css" />
@endif

@if (app()->getLocale() == 'ar')
<link 
    href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/header/menu/light.rtl.css') }}" rel="stylesheet"
    type="text/css" />
@else
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/header/menu/light.css') }}"
    rel="stylesheet" type="text/css" />
@endif

@if (app()->getLocale() == 'ar')
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/brand/dark.rtl.css') }}"
    rel="stylesheet" type="text/css" />
@else
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/brand/dark.css') }}"
    rel="stylesheet" type="text/css" />
@endif

@if (app()->getLocale() == 'ar')
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/aside/dark.rtl.css') }}"
    rel="stylesheet" type="text/css" />
@else
<link  href="{{ asset('dashboard_assets/assets/libraries/dashboard/skins/aside/dark.css') }}"
    rel="stylesheet" type="text/css" />
@endif

<link  href="{{ asset('dashboard_assets/assets/css/admin.css') }}" rel="stylesheet" type="text/css" />

<link  data-navigate-track
    href="{{ asset('/dashboard_assets/assets/libraries/intlTelInput/intlTelInput.css?version=' . config('app.version')) }}"
    rel="stylesheet" />


<link  data-navigate-track
    href="{{ asset('/dashboard_assets/assets/css/custom-admin-edits.css?version=' . config('app.version')) }}"
    rel="stylesheet" type="text/css" />

@if (app()->getLocale() == 'en')
<link  data-navigate-track
    href="{{ asset('/dashboard_assets/assets/css/custom-admin-en-edits.css?version=' . config('app.version')) }}"
    rel="stylesheet" type="text/css" />
@endif


<link  data-navigate-track
    href="{{ asset('/dashboard_assets/assets/css/dark-mode.css?version=' . config('app.version')) }}" rel="stylesheet"
    type="text/css" />
<!-- END THEME LAYOUT STYLES -->

{{--
<link rel="shortcut icon" type="image/png" href="{{ asset('/dashboard_assets/assets/images/logo-main.png') }}" /> --}}
<!--end::Global Theme Styles -->

<link href="{{ asset('/dashboard_assets/assets/css/daterangepicker.css') }}" rel="stylesheet" type="text/css" />

<link href="{{ asset('/dashboard_assets/assets/css/summary-style.css?version=' . \Illuminate\Support\Str::random()) }}"
    rel="stylesheet" />
    
@if(app()->getLocale() == "en")
<link
    href="{{ asset('/dashboard_assets/assets/css/summary-style-en.css?version='. \Illuminate\Support\Str::random() ) }}"
    rel="stylesheet">
@endif


<link  href="{{ asset('/dashboard_assets/assets/libraries/toastr/build/toastr.css?version=1.3') }}"
    rel="stylesheet" type="text/css" />

<link  rel="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">

<style>
    .draggable-source--is-dragging.draggable--over {
        cursor: pointer;
    }

    .width-70 {
        width: 70px
    }
</style>