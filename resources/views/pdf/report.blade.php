<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>طباعة تقرير </title>

    <style>
        body {
            font-family: 'ibm' !important;
        }

        .page-break {
            page-break-after: always;
        }

        .page_break {
            page-break-after: always;
        }

        .invoice-box {
            max-width: 100%;
            margin: auto;
            padding: 0px;
            font-size: 15px;
            line-height: 24px;
            color: #555;
        }

        .wezara-box {
            max-width: 100%;
            margin: auto;
            padding: 20px;
            font-size: 16px;
            line-height: 24px;
            color: #555;
            height: 100%;
            border: 5px double #c5e0b3;
        }

        .wezara-box table {
            width: 100%;
            line-height: inherit;
            text-align: right;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            /* padding: 13px 10px; */
            padding: 14px 10px;
            vertical-align: middle;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 0px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 10px;
        }

        .invoice-box table tr.heading td {
            background: #f2f4f6;
            padding-bottom: 1px solid #ddd;
            font-weight: bold;
            padding-bottom: 13px;
        }

        .invoice-box table tr.heading td:first-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .invoice-box table tr.heading td:last-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .invoice-box table tr.details td {
            padding-bottom: 10px;
        }

        .invoice-box table tr.item td {
            padding-bottom: 1px solid #f2f4f6;
            border: 1px solid color(srgb 0.94 0.94 0.94);
        }

        .invoice-box table tr.item.last td {
            padding-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            /* bauction-top: 2px solid #f2f4f6; */
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }


        .up-percent,
        .down-percent,
        .total-percent {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-direction: row-reverse;
            font-weight: 500
        }

        .up-percent-main {
            color: #000;
        }

        .up-percent.percent {

            color: #28a745;
        }

        .up-percent.percent,
        .down-percent.percent {
            font-size: 12px;
        }

        .up-percent.percent svg,
        .down-percent.percent svg {
            width: 15px;
            height: 15px;
        }

        .down-percent {
            color: #f1556c;
        }

        .up-percent {
            color: #28a745;
        }

        .down-percent.percent {
            font-size: 12px;
            color: #f1556c;
        }

        .down-percent.percent svg {
            transform: rotate(180deg) !important;
        }


        /** RTL **/
        .invoice-box.rtl {
            direction: rtl;
        }

        .invoice-box.rtl table {
            text-align: right;
        }

        .invoice-box.rtl table tr td:nth-child(2) {
            text-align: left;
        }

        table.data,
        .data th,
        .data td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        table.data,
        .data th th,
        .data td td {
            border: none;
            border-collapse: collapse;
        }

        .data td {
            padding: 5px 10px;
        }

        table th,
        table td {
            border: 1px solid transparent;
        }

        .percent-txt {
            font-size: 14px
        }

        .percent-txt svg {
            vertical-align: middle
        }

        /* General print styles */
        @media print {
            * {
                font-size: 13px;
            }

            .top {
                background-color: #f2f4f6;
            }

            .bottom {
                background: #f2f4f6;
            }
        }
    </style>
</head>

<body dir="rtl">
    <div class="invoice-box rtl">
        <table cellpadding="0" cellspacing="0">
            <tbody>
                <tr class="top" style="background-color: #f2f4f6;border-radius: 20px;">
                    <td colspan="2" style="border-radius: 20px">
                        <table>
                            <tr>
                                <td colspan="4" class="title" style="text-align: center">
                                    <img src="{{ config('app.url') }}/dashboard_assets/assets/images/logo/logo-colord.png"
                                        style="width: 100%; max-width: 150px;margin: 0 auto;dispaly:block" />
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 33.33%; text-align:right;padding: 20px 0 12px;font-size:13px;">
                                 صادرة من مؤسسة طريق القيادة لتاجير السيارات
                                </td>
                                <td style="text-align: center;width: 33.33%;padding: 20px 0 12px;font-size:13px;">
                                    <b> تقرير من فترة 1/1/2025 الى 6/1/2025</b>
                                </td>
                                <td style="text-align: left;width: 33.33%;padding: 20px 0 12px;font-size:13px;">
                                    التاريخ :
                                    {{ now()->format('F d, g:i A') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>


                <tr class="information">
                    <td colspan="2">
                    </td>
                </tr>

                <tr class="heading">
                    <td colspan="2" style="border-bottom-right-radius: 0;
border-bottom-left-radius: 0;">
                        تقرير العملاء
                    </td>

                </tr>


                @foreach ($cards as $card)
                @php
                $percentChangeFormatted = $card['percentChange'];
                $isUp = $card['percentChange'] > 0;
                $percentClass = $isUp ? 'text-success' : 'text-danger';
                @endphp

                <tr class="item">
                    <td>{{ $card['title'] }}

                        <span class="{{ $percentClass }} percent-txt"
                            style="color: {{ $isUp ? '#28a745' : '#f1556c' }} !important;">

                            <span class="">
                                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    style="{{ $isUp ? 'transform: rotate(0);' : 'transform: rotate(180deg);' }} !important;">
                                    <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none"
                                        fill-rule="evenodd">
                                        <g id="ic_fluent_arrow_trending_24_regular" fill="currentColor"
                                            fill-rule="nonzero">
                                            <path
                                                d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z"
                                                id="🎨-Color">
                                            </path>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                            {{ $percentChangeFormatted }}%
                        </span>
                    </td>
                    <td>{{ $card['count'] }} @isset($card['amount'])
                        @if ($card['amount'] == true)
                        <i class="icon-currency-sar"></i>
                        @endif
                        @endisset
                    </td>
                </tr>
                @endforeach

                <tr class="information">
                    <td colspan="2">
                    </td>
                </tr>
                @if ($statistics)
                @foreach ($statistics as $item)
                <tr class="item">
                    <td>{{ $item['title'] }}
                    </td>
                    <td>

                        @if (isset($item['type']))
                        <span
                            class="@if ($item['type'] == 'minus') down-percent @elseif ($item['type'] == 'plus') up-percent @endif total-percent">
                            <span class="@if ($item['type'] == 'plus') up-percent-main @endif">
                                {{ $item['value'] }}
                                @isset($item['type'])
                                @if ($item['type'] == 'minus')
                                -
                                @endif
                                @endisset
                                 <i class="icon-currency-sar"></i>
                            </span>
                            @if (isset($item['percent']) && $item['percent'])
                            <span class="@if ($item['percent'] <= 0) down-percent @else up-percent @endif percent">

                                <span>
                                    {{ $item['percent'] }}
                                    %
                                </span>
                                <span>
                                    <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        style="    rotate(180deg) !important">

                                        <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none"
                                            fill-rule="evenodd">
                                            <g id="ic_fluent_arrow_trending_24_regular" fill="currentColor"
                                                fill-rule="nonzero">
                                                <path
                                                    d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z"
                                                    id="🎨-Color">

                                                </path>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </span>
                            @endif

                        </span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @endif
                <tr style="background: #f2f4f6; text-align: center;border-radius: 20px;" class="bottom">
                    <td colspan="2" style="padding: 50px 0; text-align: center;border-radius: 20px;">
                        <strong>
                            العنوان :
                            المملكة العربية السعودية - مدينة الرياض
                        </strong>
                        <br>
                        <strong>
                            للتواصل tareqalqeyada.com
                        </strong>
                        <br>

                        <p style="margin-top:10px;color:#74787e;font-size:12px;line-height:1.5em;margin-bottom: 0">
                            © جميع الحقوق محفوظة لـ شركة طريق القيادة
                            {{ now()->format('Y') }}
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>