@extends('layouts.email')

@section('content')
<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
    <!-- Body content -->
    <tr>
        <td class="content-cell">
            <div class="f-fallback">
                <h1 style="font-weight: 400; text-align: center;margin-bottom: 2rem;">
                    إعادة تعيين كلمة المرور
                </h1>
                <p style="text-align: center;padding-right:5px;">
                    تم إرسال رابط إعادة تعيين كلمة المرور بناءً على طلبكم
                </p>
                <table class="attributes" width="100%" cellpadding="0" cellspacing="0" role="presentation"
                    align="center">
                    <tr>
                        <td class="attributes_content">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="padding: 0 0 8px 0;text-align:center;">
                                        رابط استعادة كلمة المرور :
                                        <a target="_blank" href="{{ $url }}">اضغط
                                            هنا
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
</table>
@endsection