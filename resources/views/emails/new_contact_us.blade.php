@extends('layouts.email')

@section('content')
<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
    <!-- Body content -->
    <tr>
        <td class="content-cell">
            <div class="f-fallback">
                <h1 style="font-weight: 400; text-align: center;margin-bottom: 2rem;">
                    @lang('New Message')
                </h1>
                <p>
                    {{__('Name')}} : {{ $model->name }}
                </p>
                <p>
                    {{__('Email')}} : {{ $model->email }}
                </p>
                <p>
                    {{__('Message')}} : {{ $model->message }}
                </p>
            </div>
        </td>
    </tr>
</table>
@endsection