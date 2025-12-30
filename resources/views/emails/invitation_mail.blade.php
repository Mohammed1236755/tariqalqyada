@extends('layouts.email')

@section('content')
<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
    <!-- Body content -->
    <tr>
        <td class="content-cell">
            <div class="f-fallback">
                <h1 style="font-weight: 400; text-align: center;margin-bottom: 2rem;">
                    @lang('A New Account Has Been Created In :website', ['website' => applicationSettings()->app_name])
                </h1>
                <p style="text-align: center;padding-right:5px;">
                    البريد الالكتروني :  {{ $useremail }}
                </p>

                <p style="text-align: center;padding-right:5px;">
                    كلمة المرور :  {{ $password }}
                </p>
            </div>
        </td>
    </tr>
</table>
@endsection
