@extends('layouts.email')

@section('content')
<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
    <!-- Body content -->
    <tr>
        <td class="content-cell">
            <div class="f-fallback">
                <h1 style="font-weight: 400; text-align: center;margin-bottom: 2rem;">
                    @lang('Send Verification Code Mail')
                </h1>
                <p style="text-align: center;padding-right:5px;">
                    كود التحقق الخاص بك هو {{ $verificationCode->code }}
                </p>
            </div>
        </td>
    </tr>
</table>
@endsection