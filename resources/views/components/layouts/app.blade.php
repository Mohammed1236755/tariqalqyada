<!DOCTYPE html>

<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ applicationSettings()->app_name }}</title>
    <meta name="description" content="{{ applicationSettings()->app_name }}">
    <meta name="keywords" content="{{ applicationSettings()->app_name }}" />
    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/dashboard_assets/assets/images/favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('/dashboard_assets/assets/images/favicon/site.webmanifest') }}" />


    <!--All Css files-->

    <!--Bootstrap Css-->
    <link rel="stylesheet" href="{{ asset('/site/assets/css/vendor/bootstrap4/bootstrap.css') }}">

    <!--Bootstrap RTL-->
    <link rel="stylesheet" href="{{ asset('/site/assets/css/vendor/bootstrap4/bootstrap-rtl.css') }}">

    <!--Font-Awesome Css-->
    <link rel="stylesheet" href="{{ asset('/site/assets/css/vendor/font-awesome.min.css') }}">

    <!-- Select2 -->
    <link href="{{ asset('/site/assets/js/vendor/select2/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/site/assets/js/vendor/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/site/assets/css/vendor/intlTelInput/intlTelInput.css') }}" />

    <!-- Animation Css -->
    <link rel="stylesheet" href="{{ asset('/site/assets/css/vendor/animate.css') }}">

    <!--Style Css-->
    <link rel="stylesheet" href="{{ asset('/site/assets/css/style.css?version=2.6') }}">
    @livewireStyles
    @stack('css')
    <!--[if lt IE 9]>
        <script src="//oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="//oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <!--Start:: Mobile Menu Modal-->
    <div class="animated" id="m-menu">
        <ul class="nav-items">
            <li class="active">
                <a href="/">الرئيسية</a>
            </li>
            <li>
                <a href="#features">مميزات التطبيق</a>
            </li>

            <li>
                <a href="#contactUs">تواصل معنا</a>
            </li>
            <li>
                <a href="#downloadApp" class="btn-custom primary">حمل التطبيق</a>
            </li>
        </ul>
        <div class="toggle-nav active">
            <span></span><span></span><span></span>
        </div>
    </div>
    <!--End:: Mobile Menu Modal-->

    <!--Start Preloader-->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="cssload-content">
                    <img src="{{ siteSettings()->logo ? Storage::url(siteSettings()->logo) : '' }}?v=1" alt="loading">
                </div>
            </div>
        </div>
    </div>
    <!--End Preloader-->

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="inner-header">
                <div class="logo">
                    <a href="/">
                        <img src="{{ siteSettings()->logo ? Storage::url(siteSettings()->logo) : '' }}?v=1" alt="logo" draggable="false">
                    </a>
                </div>
                <div class="nav-links">
                    <nav>
                        <ul class="nav-items">
                            <li class="active">
                                <a href="/">الرئيسية</a>
                            </li>
                            <li>
                                <a href="#features">مميزات التطبيق</a>
                            </li>

                            <li>
                                <a href="#contactUs">تواصل معنا</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="sign">
                    <ul>
                        <li class="call">
                            <a href="#downloadApp" class="btn-custom primary">حمل التطبيق</a>
                        </li>
                    </ul>
                    <div class="toggle-nav">
                        <button class="toggle-btn">
                            <!-- <span></span><span></span><span></span> -->
                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" width="30"
                                height="30" fill="#282828">
                                <path
                                    d="M24,11.247A12.012,12.012,0,1,0,12.017,24H19a5.005,5.005,0,0,0,5-5V11.247ZM22,19a3,3,0,0,1-3,3H12.017a10.041,10.041,0,0,1-7.476-3.343,9.917,9.917,0,0,1-2.476-7.814,10.043,10.043,0,0,1,8.656-8.761A10.564,10.564,0,0,1,12.021,2,9.921,9.921,0,0,1,18.4,4.3,10.041,10.041,0,0,1,22,11.342Z" />
                                <path d="M8,9h4a1,1,0,0,0,0-2H8A1,1,0,0,0,8,9Z" />
                                <path d="M16,11H8a1,1,0,0,0,0,2h8a1,1,0,0,0,0-2Z" />
                                <path d="M16,15H8a1,1,0,0,0,0,2h8a1,1,0,0,0,0-2Z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- /Header -->
    {{ $slot }}

    <footer class="main-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="logo">
                        <img src="{{  siteSettings()->logo ? Storage::url(siteSettings()->logo) : '' }}?v=1" alt="" width="100">
                    </div>
                </div>
                <div class="col-md-6">
                    <ul class="links text-center">
                        <li>
                            <a href="/">الرئيسية</a>
                        </li>
                        <li>
                            <a href="#features">المميزات</a>
                        </li>
                        <li>
                            <a href="#downloadApp">حمل التطبيق</a>
                        </li>
                        <li>
                            <a href="#contactUs">تواصل معنا</a>
                        </li>
                        <li>
                            <a wire__navigate href="{{ route('privacy-policy') }}">سياسة الخصوصية</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-3">

                    <ul class="payment">
                        <li>
                            <img src="/site/assets/img/MADA.png" alt="MADA">
                        </li>
                        <li>
                            <img src="/site/assets/img/applePay.png" alt="apple Pay">
                        </li>
                        <li>
                            <img src="/site/assets/img/visa.png" alt="visa">
                        </li>
                        <li>
                            <img src="/site/assets/img/mastercard.png" alt="mastercard">
                        </li>

                        <li>
                            <img src="/site/assets/img/tabby-icon.png" alt="tabby">
                        </li>
                        <li>
                            <img src="/site/assets/img/tamara.png" alt="tamara">
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="copyrights">
                        <p>
                            ®{{ date('Y') }}
                            جميع الحقوق محفوظة لتطبيق {{ applicationSettings()->app_name }}
                            <a href="https://ibtikarat.sa" target="_blank"> تطوير وتنفيذ ابتكارات </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('/site/assets/js/vendor/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('/site/assets/js/vendor/popper.min.js') }}"></script>
    <script src="{{ asset('/site/assets/js/vendor/select2/js/select2.min.js') }}"></script>
    <!-- Bootstrap Js -->
    <script src="{{ asset('/site/assets/js/vendor/bootstrap4.min.js') }}"></script>
    <script src="{{ asset('/site/assets/js/vendor/intlTelInput.js') }}"></script>
    <script src="{{ asset('/site/assets/js/main.js') }}"></script>
    <script>
        $(document).ready(function() {
        $("#loading").delay(0).fadeOut(500)
    });
    </script>
    @livewireScripts
    @stack('js')
</body>

</html>
