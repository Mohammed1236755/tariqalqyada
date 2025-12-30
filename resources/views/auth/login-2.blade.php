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
    
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/primary-login.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/login-dark.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="@if(session()->has('dark_mode_enabled_flag')) dark-theme @endif">


    <div class="logWrap">
        <form method="POST" action="/admin/system/login">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div id="leftdivcard">
                
                <h1 class="text-center mt-4 mb-4" style="font-size: 25px;    margin: 5px 0 35px;
                ">تسجيل
                    الدخول</h1>

                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input name="email" type="email" placeholder="البريد الإلكتروني" />
                    @error('email')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
               

                <div class="form-group">
                    <label>كلمة المرور</label>
                    <div  class="password-wrap">
                    <input name="password" type="password" placeholder="كلمة المرور" id="password" />
                    @error('password')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                    <span toggle="#password" class="toggle-password">
                        <i class="fi-rr-eye-crossed field-icon"></i>
                       
                    </span>
                   
                    </div>

                </div>
                <div class="log-bottom">
                    <div class="forgetPassword">
                       

                        <a href="{{ route('password.request') }}" style="color: #004344;">نسيت كلمة المرور ؟</a>
                    </div>
                    <button id="leftbutton" class="ripple2">تسجيل الدخول</button>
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