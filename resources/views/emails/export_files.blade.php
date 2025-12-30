@extends('layouts.email')

@section('content')
<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
    <!-- Body content -->
    <tr>
        <td class="content-cell">
            <div class="f-fallback">
                <h1 style="font-weight: 400; text-align: center;margin-bottom: 2rem;">
                    تم ارفاق ملف الاكسل الخاص بـ
                    {{ $model_name }}
                </h1>
                <p style="text-align: center;padding-right:5px;">
                    تم إرسال تصدير بيانات {{ $model_name }} بناءً على طلبكم
                </p>
                <table class="attributes" width="100%" cellpadding="0" cellspacing="0" role="presentation"
                    align="center">
                    <tr>
                        <td class="attributes_content">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="padding: 0 0 8px 0;text-align:center;">
                                        رابط ملف الاكسل :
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