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

    <title>{{ __('Login') }} | طريق القيادة </title>
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/bootstrap/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/secondary-login.css?version=1.1') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/login-dark.css?version=1.1') }}" rel="stylesheet" type="text/css" />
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
            <a href="{{ route('login') }}" class="back_btn">
                <i class="fi-rr-angle-right"></i>
            </a>
            <div class="m-title">
                <h3>تعيين كلمة المرور</h3>
                <p>
                    قم بإدخال كلمة المرور الجديدة و من ثم قم بتأكيدها مرة أخر
                </p>
            </div>
            <form method="POST" action="{{ route('password.request') }}" class="splitdiv" id="leftdiv">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div id="leftdivcard">
                    <div class="form-group">
                        <input style="-webkit-appearance: none;appearance: none;" type="text"
                            placeholder="أدخل الرمز  المرسل" id="forgotPasswordEmail" name="email"
                            value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus />
                    </div>
                    @error('email')
                    <span class="text-danger">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                    <div class="form-group">
                        <input style="-webkit-appearance: none;appearance: none;" type="password"
                            placeholder="كلمة المرور الجديدة" id="forgotPasswordEmail" name="password" required
                            autocomplete="new-password" />
                    </div>
                    @error('password')
                    <span class="text-danger">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror

                    <div class="form-group">
                        <input style="-webkit-appearance: none;appearance: none;" type="password" required
                            placeholder="تاكيد كلمة المرور الجديدة" id="forgotPasswordEmail"
                            name="password_confirmation" required autocomplete="new-password" />
                    </div>
                   
                    <div class="form-group">
                        <input type="submit" class="for-control" value="حفظ" id="forgotPasswordButton">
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