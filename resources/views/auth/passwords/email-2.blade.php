<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicons -->
    <link rel="icon" type="image/png" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('/dashboard_assets/assets/images/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/dashboard_assets/assets/images/favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('/dashboard_assets/assets/images/favicon/site.webmanifest') }}" />

    <link href="{{ asset('/dashboard_assets/assets/libraries/icons/uicons-regular-rounded.css') }}"
    rel="stylesheet" type="text/css" />

        <link href="{{ asset('/dashboard_assets/assets/libraries/toastr/build/toastr.css?version=1.2') }}"
        rel="stylesheet" type="text/css" />
    <title>{{ __('Login') }} | طريق القيادة </title>
    <link rel="stylesheet" href="/css/bootstrap/bootstrap.min.css">


    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/primary-login.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/login-dark.css') }}" rel="stylesheet" type="text/css" />    <style>
        .toast-success {
            background-color: #00886a !important;
            box-shadow: none !important;
            opacity: 1 !important;
        }

        #toast-container > div {
            width: max-content;
        }

        #toast-container>div {
            border-radius: 8px;
        }
        #toast-container > .toast-success {
            background-position: 95%;
        }

        .toast .toast-message {
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
        }


        #toast-container > .toast-info {
            background-color: #4081ff;
            box-shadow: none;
            opacity: 1;
        }

        #toast-container > .toast-info:hover {
            box-shadow: none;
        }


        #toast-container>.toast-error {
            background-image: url("data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGlkPSJPdXRsaW5lIiB2aWV3Qm94PSIwIDAgMjQgMjQiIHdpZHRoPSI1MTIiIGhlaWdodD0iNTEyIiBmaWxsPSIjZmZmIj48cGF0aCBkPSJNMTIsMEExMiwxMiwwLDEsMCwyNCwxMiwxMi4wMTMsMTIuMDEzLDAsMCwwLDEyLDBabTAsMjJBMTAsMTAsMCwxLDEsMjIsMTIsMTAuMDExLDEwLjAxMSwwLDAsMSwxMiwyMloiLz48cGF0aCBkPSJNMTIsMTBIMTFhMSwxLDAsMCwwLDAsMmgxdjZhMSwxLDAsMCwwLDIsMFYxMkEyLDIsMCwwLDAsMTIsMTBaIi8+PGNpcmNsZSBjeD0iMTIiIGN5PSI2LjUiIHI9IjEuNSIvPjwvc3ZnPgo=") !important;
        }

    </style>
</head>

<body class="@if(session()->has('dark_mode_enabled_flag')) dark-theme @endif">
    
    <div class="logWrap">
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div id="leftdivcard">

                <h1 class="text-center mt-4 mb-4" style="font-size: 25px;    margin: 5px 0 35px;
                ">
                    اعادة تعيين كلمة المرور
                </h1>

                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input name="email" type="email" placeholder="البريد الإلكتروني" />
                    @error('email')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                </div>


                @if (isset($failed_text) && $failed_text != '')
                    <div style="color: red;padding: 5px;font-size: 1.1rem;">{{ $failed_text }}</div>
                @endif
                @if (isset($success_text) && $success_text != '')
                    <div style="color: #004344;padding: 5px;font-size: 1.1rem;">تم ارسال رابط لإعادة تعيين كلمة المرور
                        الخاصة بك الى البريد الالكتروني المدخل.</div>
                @endif

                <div class="log-bottom">

                    <button id="leftbutton" class="ripple2">إرسال</button>
                </div>
            </div>
        </form>

        <div class="splitdiv" id="rightdiv">
            <div id="rightdivcard">
              
                <div class="logo">
                    <img src="{{ asset('/dashboard_assets/assets/images/logo/logo-colord.png?v=1.1') }}" alt="">
                </div>
            </div>
            <div class="overlay"></div>
        </div>
    </div>

</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="{{ asset('/dashboard_assets/assets/libraries/toastr/build/toastr.min.js') }}"></script>


<script>
    $("#payment-button").click(function(e) {

        // Fetch form to apply Bootstrap validation
        var form = $(this).parents('form');

        if (form[0].checkValidity() === false) {
            e.preventDefault();
            e.stopPropagation();

        } else {
            // Perform ajax submit here
            $(this).addClass('loading');
            setTimeout(function() {
                form.submit();
            }, 500); // 500ms delay, adjust as needed
        }

        form.addClass('was-validated');
    });
</script>
<script>
    let spinnerButtons = document.querySelectorAll('.has-spinner-link');
    for (let i = 0; i < spinnerButtons.length; i++) {
        spinnerButtons[i].addEventListener('click', function(event) {
            // Prevent default button behavior if necessary
            event.preventDefault();
            
            // Add the loading class to show the spinner
            this.classList.add('loading');
            
            // Perform an action here if needed
            setTimeout(() => {
                // Remove the loading class after the delay
                this.classList.remove('loading');
            }, 500);
        });
    }
</script>

<script>
     toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-left",
        "preventDuplicates": true,
        "showDuration": "2000",
        "hideDuration": "4000",
        "timeOut": "4000",
        "extendedTimeOut": "4000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }
</script>
   
@if (session('status'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            toastr.success("{{ session('status') }}");
        });
    </script>
@endif

@include('auth.dark-mode-swicher')

</html>