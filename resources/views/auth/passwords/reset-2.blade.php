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

    <meta name="theme-color" content="#ffffff">

    <title>نسيت كلمة المرور | طريق القيادة </title>
    <link rel="stylesheet" href="{{ asset('/dashboard_assets/assets/css/login/primary-login.css') }}" rel="stylesheet" type="text/css" />

</head>

<body class="@if(session()->has('dark_mode_enabled_flag')) dark-theme @endif">
    <div class="logWrap">
        <form method="POST" action="{{ route('password.request') }}" class="splitdiv" id="leftdiv">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div id="leftdivcard">

                <h2 class="text-center">تعيين كلمة المرور
                    <p style="font-size: 14px; text-align: center;">
                        قم بإدخال كلمة المرور الجديدة و من ثم قم بتأكيدها مرة أخرى
                    </p>
                </h2>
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
                        placeholder="تاكيد كلمة المرور الجديدة" id="forgotPasswordEmail" name="password_confirmation"
                        required autocomplete="new-password" />
                </div>


                <div class="form-group">
                    <input type="submit" class="for-control" value="حفظ" id="forgotPasswordButton">
                </div>
            </div>
        </form>

        <div class="splitdiv" id="rightdiv">
            <div id="rightdivcard">
                <div class="logo">
                    <img src="{{ asset('/dashboard_assets/assets/images/logo/logo.png') }}" alt="">
                </div>
            </div>
            <div class="overlay"></div>
        </div>
    </div>
</body>

@include('auth.dark-mode-swicher')

</html>