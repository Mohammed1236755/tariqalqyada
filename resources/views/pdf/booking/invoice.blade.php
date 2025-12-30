<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>{{ __('Invoice Number :number', ['number' => $booking->number()], 'ar') }} </title>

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
            padding: 8px 10px;
            vertical-align: top;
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
                                <td colspan="2" class="title" style="text-align: center">
                                    <img src="{{config('app.url')}}/dashboard_assets/assets/images/logo/logo-colord.png"
                                        style="width: 100%; max-width: 150px;margin: 0 auto;dispaly:block" />
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: center">
                                    {{ __('Invoice Number' , [] , 'ar') }} : <span dir="ltr">{{ $booking->number()
                                        }}</span>

                                    <br />
                                    {{ __('Invoice date' , [] , 'ar') }} :
                                    {{ \Carbon\Carbon::parse($booking->created_at)
                                    ->inApplicationTimezone()
                                    ->format('Y-m-d g:i A')
                                    }} <br />

                                </td>
                            </tr>
                            <tr>
                                <td>
                                    صادرة من مؤسسة طريق القيادة لتاجير السيارات
                                </td>
                                @if ($generalSettings->is_tax_active)
                                <td>
                                    {{ __('Tax Number' , [] , 'ar') }} : {{ $generalSettings->tax_number }}
                                </td>
                                @endif
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="information">
                    <td colspan="2">
                        <table>
                            <tr>
                                <td style="padding: 0;">
                                    <div style="margin-bottom: 10px">
                                        <strong> {{ __('Name' , [] , 'ar') }} </strong> :
                                        <span>{{ $booking->client?->name }}</span>
                                    </div>
                                    <div style="margin-bottom: 10px">
                                        <strong> {{ __('Phone Number' , [] , 'ar') }} </strong> :
                                        <span dir="ltr">
                                            <span>{{ $booking->client?->phoneNumberWithCountryCode() }}</span>
                                        </span>
                                    </div>
                                    @if ($booking->client?->email)
                                    <div style="margin-bottom: 10px">
                                        <strong> {{ __('Email' , [] , 'ar') }} </strong> :
                                        <span>{{ $booking->client?->email }}</span>
                                    </div>
                                    @endif
                                    {{-- <div style="margin-bottom: 0px">
                                        <strong> {{ __('Invoice membership number' ,[] , 'ar') }} </strong> :
                                        <span>{{ $booking->client?->client_random_id }}</span>
                                    </div> --}}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="heading">
                    <td>{{ __('Booking' , [] , 'ar') }}</td>

                    <td><span style="visibility: hidden">#</span></td>
                </tr>

                {{-- <tr class="details">
                    <td>
                        <span></span>
                        <span></span>
                        <span>{{ $booking->service?->name }}</span>
                    </td>
                    <td>{{ $booking->price }} {{ __('SAR') }}</td>
                </tr> --}}
                <tr class="details">
                    <td>
                        <span> {{ __('Service' , [] , 'ar') }} </span>
                        <span></span>
                        <span>{{ $booking->service?->name }}</span>
                    </td>
                    <td></td>
                </tr>
                @if ($booking->start_date &&
                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') ==
                Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d'))
                <tr class="details">
                    <td>
                        <span> {{ __('Booking date' , [] , 'ar') }} </span>
                        <span></span>
                        <span></span>
                    </td>
                    <td>
                        <span dir="ltr">{{
                            Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d')
                            }}</span>
                    </td>
                </tr>
                @endif
                @if ($booking->start_date &&
                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') ==
                Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d') &&
                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d h:i A') !=
                Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d h:i A'))
                <tr class="details">
                    <td>
                        <span> {{ __('The booking period' , [] , 'ar') }} </span>
                        <span></span>
                        <span></span>
                    </td>
                    <td>
                        <div style="margin-bottom: 10px">
                            <strong> {{ __('from' , [] , 'ar') }} </strong> :
                            <span dir="ltr">{{
                                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('h:i
                                A')}}</span>
                        </div>
                        <div style="margin-bottom: 10px">
                            <strong> {{ __('to' , [] , 'ar') }} </strong> :
                            <span
                                dir="ltr">{{Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('h:i
                                A') }}</span>
                        </div>
                    </td>

                </tr>

                @elseif($booking->start_date &&
                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d') !=
                Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d'))
                <tr class="details">
                    <td>
                        <span> {{ __('Booking date' , [] , 'ar') }} </span>
                        <span></span>
                        <span></span>
                    </td>
                    <td>
                        <div style="margin-bottom: 10px">
                            <strong> {{ __('from' , [] , 'ar') }} </strong> :
                            <span dir="ltr">{{
                                Carbon\Carbon::parse($booking->start_date)->locale('en')->translatedFormat('Y-m-d')}}</span>
                        </div>
                        <div style="margin-bottom: 10px">
                            <strong> {{ __('to' , [] , 'ar') }} </strong> :
                            <span
                                dir="ltr">{{Carbon\Carbon::parse($booking->end_date)->locale('en')->translatedFormat('Y-m-d')
                                }}</span>
                        </div>
                    </td>

                </tr>
                @endif


                <tr class="heading">
                    <td>{{ __('Payment Method' , [] , 'ar') }}</td>

                    <td><span style="visibility: hidden">#</span></td>
                </tr>

                <tr class="details">
                    <td>
                        <img width="35px" src="{{ $booking->paymentMethodImage() }}" alt=""
                            style="vertical-align: middle">
                        <span>
                            {{ __('Electrical Payment Paid' , [] , 'ar') }}
                            <span class="mr-2">
                                @if($booking->payment_method == \App\Models\Booking::DASBOARD)
                                لوحة التحكم
                                @elseif($booking->payment_method == \App\Models\Booking::BANK_TRANSFER)
                                تحويل بنكي
                                @endif
                            </span>
                        </span>

                    </td>

                    <td></td>
                </tr>
                @if ($booking->cardName())

                <tr class="item" style="padding-bottom: 10px">
                    <td style="padding-bottom: 10px">الاسم :</td>
                    <td style="padding-bottom: 10px">{{ $booking->cardName() }}</td>
                </tr>
                @endif

                @if ($booking->cardNumber())

                <tr class="item" style="padding-bottom: 10px">
                    <td style="padding-bottom: 10px">اخر اربع ارقام من البطاقة:</td>
                    <td style="padding-bottom: 10px">{{ $booking->cardNumber() }}</td>
                </tr>
                @endif
                @if ($booking->referenceNumber())

                <tr class="item pb-2">
                    <td style="padding-bottom: 10px;">رقم العملية:</td>
                    <td style="padding-bottom: 10px;">{{ $booking->referenceNumber() }}</td>
                </tr>
                @endif
                <tr class="heading">
                    <td>{{ __('Pricing Detalis' , [] , 'ar') }}</td>
                    <td>{{ __('Price' , [] , 'ar') }}</td>
                </tr>
                <tr class="item">
                    <td>{{ __('Value' , [] , 'ar') }} </td>
                    <td>
                        {{ to_fixed($booking->priceWithOutTax()) }} 
                        <svg class="riyal-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1124.14 1256.39"
                        width="12" height="13">
                        <path fill="#000"
                            d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z">
                        </path>
                        <path fill="#000"
                            d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z">
                        </path>
                    </svg>
                    </td>
                </tr>


                @if ($booking->discountValue())
                <tr class="item">
                    <td>{{ __('Discount Value') }} </td>
                    <td>
                        {{ $booking->discountValue() }} 
                        <svg class="riyal-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1124.14 1256.39"
                        width="12" height="13">
                        <path fill="#000"
                            d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z">
                        </path>
                        <path fill="#000"
                            d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z">
                        </path>
                    </svg>
                    </td>
                </tr>
                @endif



                {{-- <tr class="item">
                    <td>{{ __('Tax' , [] , 'ar') }} </td>

                    <td>{{ to_fixed( $booking->taxValue()) }} {{ __('SAR') }}</td>
                </tr> --}}
                <tr class="item">
                    @if ($generalSettings->is_tax_active)
                    <td>
                        {{ __('Tax' , [] , 'ar') }}
                        ( {{$booking->tax}} % )
                    </td>
                    <td>
                        {{ to_fixed( $booking->taxValue()) }} 
                        <svg class="riyal-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1124.14 1256.39"
                        width="12" height="13">
                        <path fill="#000"
                            d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z">
                        </path>
                        <path fill="#000"
                            d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z">
                        </path>
                    </svg>
                    </td>
                    @endif
                </tr>
                <tr class="total">
                    <td><strong>{{ __('Invoice Total' , [] , 'ar') }} :</strong></td>
                    <td>
                        {{ $booking->totalDemand() }} 
                        <svg class="riyal-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1124.14 1256.39"
                        width="12" height="13">
                        <path fill="#000"
                            d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z">
                        </path>
                        <path fill="#000"
                            d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z">
                        </path>
                    </svg>
                    </td>
                </tr>
                <tr style="background: #f2f4f6; text-align: center;border-radius: 20px;">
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