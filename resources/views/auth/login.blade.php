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
    <title>{{ __('Login') }} | طريق القيادة </title>
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/bootstrap/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/secondary-login.css?version=1.1') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/login-dark.css?version=1.1') }}" rel="stylesheet" type="text/css" />
    @vite('resources/js/app.js')
</head>

<body class="@if(session()->has('dark_mode_enabled_flag')) dark-theme @endif">
    <div class="login_wrapper">
        <div class="lang_wrapper">
            <div class="m-logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('/dashboard_assets/assets/images/logo/logo-colord.png?v=1.1') }}" alt="تطبيق طريق القيادة " width="150">
                </a>
            </div>
        </div>
        <div class="login_wrapper_inner">
            <div class="m-title">
                <h3>تسجيل الدخول</h3>
            </div>
            <form method="POST" action="/admin/system/login">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="form-group ">
                            <input autofocus class="form-control cc-cvc" required autocomplete="off" type="text"
                                id="email" name="email" value="{{ old('email') }}" placeholder="البريد الالكتروني">
                            @error('email')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group ">
                            <input class="form-control cc-cvc" required autocomplete="off" type="password" id="password"
                                name="password" placeholder=" كلمة المرور">
                            @error('password')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span toggle="#password" class="fi-rr-eye-crossed field-icon toggle-password"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="m-forget-password">
                            <a href="{{ route('password.request') }}" class="m-link"> نسيت كلمة
                                المرور
                                ؟ </a>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="m-submit-btn">
                            <button id="payment-button" class="has-spinner-link">

                                <div class="button_text">
                                    دخول
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <footer class="footer_links">
            <ul>

                <li><a href="javascript:void(0)" id="darkModeToggle"><i class="fi-rr-moon"></i></a></li>
            </ul>
        </footer>
    </div>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $(".toggle-password").click(function() {

            $(this).removeClass('fi-rr-eye-crossed field-icon toggle-password').toggleClass(
                "fi-rr-eye fi-rr-eye-crossed field-icon toggle-password");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    })
</script>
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

@include('auth.dark-mode-swicher')

</html>
