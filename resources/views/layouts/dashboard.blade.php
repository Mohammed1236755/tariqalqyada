<!DOCTYPE html>
<html @if (app()->getLocale() == 'ar') dir="rtl" lang="ar" @else dir="ltr" lang="en" @endif>

@include('components.layouts.parts.head')

<!-- begin::Body -->

<body
    class="kt-header--fixed kt-header-mobile--fixed kt-subheader--fixed kt-subheader--enabled kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading  @if (session()->has('dark_mode_enabled_flag')) dark-theme @endif">
    {{-- <h1>dashboard</h1>
    <div id="vue-app">
        <router-view></router-view>
    </div> --}}

    <!-- begin::Global Config(global config for global JS sciprts) -->
    <script>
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


    <script src="{{ asset('/dashboard_assets/assets/libraries/jquery/dist/jquery.js') }}"></script>
    <script src="{{ asset('/dashboard_assets/assets/libraries/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('/dashboard_assets/assets/libraries/popper.js/dist/umd/popper.js') }}"></script>

    <script src="{{ asset('/dashboard_assets/assets/libraries/bootstrap/dist/js/bootstrap.js') }}"></script>
    <script>
        console.log('test1');

    </script>

    <!-- end::Global Config -->
    <script>
        UrlForScripts = '{{ url('/') }}';
        UrlForAssets = '{{ url('/') }}';
    </script>

    {{-- @include('components.layouts.parts.scripts') --}}
</body>
<!-- end::Body -->

</html>