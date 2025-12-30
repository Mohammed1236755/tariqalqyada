<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="{{ route('dashboard') }}" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire__navigate href="{{ $indexRoute }}" class="kt-subheader__breadcrumbs-link ">
                    {{ $pageTitle }}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ __('Show Details') }}
                </a>
            </div>
        </div>
    </div>
    <!-- end:: Content Head -->
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
        <!--begin::Portlet-->
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">

                        <div class="back_wrapper">
                            <a wire__navigate href="{{ route('clients.index') }}" class="backIcon">
                                <i class="fi-rr-angle-right"></i>
                            </a>
                            <span wire:ignore>
                                {{ __('Show Details') }}
                            </span>
                        </div>
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    @canany(['cancel_subscription_client', 'change_status_client',
                    'upgrade_package_client','add_to_wallet_client','add_days_client','change_shipping_status_client'])

                    <div class="btn-group" role="group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="icon-setting-2"></i>
                                {{__('Operations')}}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                @can('set_verification_client')
                                <a href="#toggle_verified" data-toggle="modal" data-target="#toggle_verified"
                                    class="dropdown-item DoAction">
                                    {{-- <i class="fi-rr-calendar"></i> --}}
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        style="margin-right: -3px;margin-left: 0.5rem;">
                                        <path
                                            d="M14.0488 5.53954C14.464 5.44421 14.8939 5.62231 15.1201 5.98327L16.114 7.56981C16.1942 7.69788 16.3025 7.80609 16.4305 7.88633L18.0171 8.88028C18.378 9.10642 18.5561 9.53639 18.4608 9.95153L18.0418 11.7762C18.008 11.9235 18.008 12.0765 18.0418 12.2238L18.4608 14.0485C18.5561 14.4637 18.378 14.8936 18.0171 15.1198L16.4305 16.1137C16.3025 16.194 16.1942 16.3022 16.114 16.4302L15.1201 18.0168C14.8939 18.3777 14.464 18.5558 14.0488 18.4605L12.2241 18.0415C12.0768 18.0077 11.9238 18.0077 11.7765 18.0415L9.95181 18.4605C9.53667 18.5558 9.1067 18.3777 8.88057 18.0168L7.88661 16.4302C7.80638 16.3022 7.69816 16.194 7.57009 16.1137L5.98355 15.1198C5.62259 14.8936 5.44449 14.4637 5.53983 14.0485L5.95885 12.2238C5.99267 12.0766 5.99267 11.9235 5.95885 11.7762L5.53983 9.95153C5.44449 9.53639 5.62259 9.10642 5.98355 8.88028L7.57009 7.88633C7.69816 7.80609 7.80638 7.69788 7.88661 7.56981L8.88057 5.98327C9.1067 5.62231 9.53667 5.44421 9.95181 5.53954L11.7765 5.95856C11.9238 5.99239 12.0768 5.99239 12.2241 5.95856L14.0488 5.53954Z"
                                            stroke="currentColor" />
                                        <path d="M9.51538 12.5362L11.55 14.4846L14.4846 9.51538" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    @if ($is_verified)
                                    <span>الفاء توثيق العميل</span>
                                    @else
                                    <span>توثيق العميل</span>
                                    @endif
                                </a>
                                @endcan

                                @can('add_to_wallet_client')
                                <a href="#add_to_wallet" data-toggle="modal" data-target="#add_to_wallet"
                                    class="dropdown-item DoAction">
                                    <i class="icon-wallet"></i>
                                    <span>شحن المحفظة</span>
                                </a>
                                @endcan

                                @can('change_status_client')
                                <a href="#change_status" data-toggle="modal" data-target="#change_status"
                                    class="dropdown-item DoAction">
                                    <i class="fi-rr-user"></i>
                                    <span>
                                        ايقاف / تفعيل العميل
                                    </span>
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcanany
                </div>
            </div>
            <div class="kt-portlet__body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h3 class="sub_title mb-4">المعلومات الشخصية</h3>
                        <div class="custom-card-box first">
                            <div class="card-body">
                                <p>
                                    <img alt="user"
                                        src="{{ $client->thumbnail() ?? $client->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}"
                                        class="user-image-circle mini" />
                                </p>
                                <p>
                                    <span>
                                        {{__('Name')}} :
                                    </span>
                                    <span>
                                        @if ($client->isVerified())

                                        <img alt="user"
                                            src="{{ asset('/dashboard_assets/assets/images/user/verify.png') }}"
                                            width="20" data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="مستخدم موثوق">

                                        @endif
                                        {{ $client->name ?? '-' }}
                                    </span>
                                </p>
                                <p>
                                    <span>
                                        {{__('Phone Number')}} :
                                    </span>
                                    <span dir="ltr">
                                        @if ($client->phone_number)
                                        <a href="tel:{{ $client->phoneNumberWithCountryCode()}}">
                                            {{ $client->phoneNumberWithCountryCode() }}
                                        </a>
                                        @else
                                        -
                                        @endif
                                    </span>
                                </p>

                                <p>
                                    <span>
                                        {{__('Country')}} :
                                    </span>
                                    <span class="flag-image start">
                                        @if ($client?->country)
                                        <img width="20" src="{{ $client?->country?->flagImage() }}">
                                        <span>{{ $client?->country?->name }}</span>
                                        @else
                                        <span>-</span>
                                        @endif
                                    </span>
                                </p>
                                <p class="IdNumWrapper">
                                    <span> البريد الكتروني :</span>

                                    <a href="javascript:void(0)" class="copyBtn link copyToClipboardBtn"
                                        data-clipboard-action="copy" data-clipboard-target="#emailWrap"><i
                                            class="icon-copy"></i></a>
                                    <span id="emailWrap"> {{ $client->email ?? '-' }}</span>
                                </p>
                                <p>
                                    <span>
                                        {{__('Gender')}} :
                                    </span>
                                    <span>
                                        {{ $client->genderName() ?? '-' }}
                                    </span>
                                </p>

                                <p>
                                    <span>{{__('Date of Birth')}} :</span>
                                    @if ($client->dob)
                                    <span>
                                        {{
                                        \Carbon\Carbon::parse($client->dob)
                                        ->locale(app()->getLocale())
                                        ->inApplicationTimezone()
                                        ->translatedFormat('l,d M ,Y')
                                        }}
                                    </span>
                                    @else
                                    -
                                    @endif
                                </p>

                                <p>
                                    <span> تاريخ التسجيل :</span>
                                    {{
                                    \Carbon\Carbon::parse($client->created_at)
                                    ->locale(app()->getLocale())
                                    ->inApplicationTimezone()
                                    ->translatedFormat('l,d M ,Y g:i:s A')
                                    }}
                                </p>

                                <p>
                                    <span> حالة العميل :</span>
                                    @if ($client->status)
                                    <span class="badge badge-success"> مفعل</span>
                                    @else
                                    <span class="badge badge-danger">غير مفعل</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <br>
                        <h3 class="sub_title mb-4">{{__('Wallet Balance')}}</h3>

                        <div class="custom-card-box first">
                            <div class="card-body">
                                <p>
                                    <span>الرصيد الكلي : </span>
                                    <span>{{ to_fixed( $totalBalance) }} <i class="icon-currency-sar"></i></span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <h3 class="sub_title mb-4 mt-4">
                            حركات المحفظة
                        </h3>
                        @if (count($transations))
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            رقم العملية
                                        </th>
                                        <th>
                                            المبلغ
                                        </th>
                                        <th>
                                            {{__('Type')}}
                                        </th>

                                        <th>
                                            {{__('Date & Time')}}
                                        </th>
                                        <th>الملاحظة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transations as $item)
                                    <tr id="TR_{{ $item->id }}">
                                        <td class="LOOPIDS">
                                            <span dir="ltr">
                                                {{ $item->id }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ to_fixed($item->amountFloat) }}
                                            <i class="icon-currency-sar"></i>
                                        </td>
                                        <td>

                                            {{ transactiontypeText( $item->type) }}
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <p class="m-0">
                                                    {{
                                                    \Carbon\Carbon::parse($item->created_at)
                                                    ->locale(app()->getLocale())
                                                    ->inApplicationTimezone()
                                                    ->translatedFormat('l, d M, Y')
                                                    }}
                                                </p>
                                                <p class="m-0">
                                                    {{
                                                    \Carbon\Carbon::parse($item->created_at)
                                                    ->locale(app()->getLocale())
                                                    ->inApplicationTimezone()
                                                    ->translatedFormat('g:i:s A')
                                                    }}
                                                </p>
                                            </div>
                                        </td>
                                        <td>
                                            {{ isset($item->meta['note']) ? $item->meta['note'] : '-' }}

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination_wrap d-flex justify-content-end align-items-center m-0 w-100">
                            <div class="form-group mt-2 mb-4 ml-2 page-view-items">
                                <div wire:ignore class="form-group  mb-0">
                                    <select onchange="@this.set('per_page_select', this.value)" name="per_page_select"
                                        class="form-control itemCountSelect width-auto" id="per_page">
                                        @foreach ($per_page_selects as $item)
                                        <option @selected($item==$per_page_select) value="{{$item}}">
                                            {{$item}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {!! $transations->links() !!}
                        </div>
                        @else
                        <div class="alert-danger custom">
                            <span class="fi-rr-info ml-2"></span>
                            {{__('No Information Available')}}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!--End::Section-->
    </div>
    <!-- end:: Content -->

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="change_status" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">حالة العميل</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div wire:ignore class="form-group">
                                <label for="status">حالة العميل </label>
                                <select onchange="@this.set('status', this.value)" name="status" id="status">
                                    <option @selected($client->status == \App\Enums\Status::ACTIVE) value="{{
                                        \App\Enums\Status::ACTIVE }}">مفعل
                                    </option>
                                    <option @selected($client->status == \App\Enums\Status::INACTIVE) value="{{
                                        \App\Enums\Status::INACTIVE }}">
                                        غير مفعل</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='changeStatus' type="button" class="btn btn-main has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal modalFade default_modal_wrapper" id="toggle_verified" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>

                        @if ($is_verified)
                        <p>هل تريد بالتأكيد الغاء توثيق هذا العميل</p>
                        @else
                        <p>هل تريد بالتأكيد توثيق هذا العميل</p>
                        @endif

                        <button type="button" class="swal2-styled swal2-confirm " data-dismiss="modal"
                            data-bs-dismiss="modal" wire:click='toggleVerified'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel " data-dismiss="modal"
                            data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="add_to_wallet" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة / حذف رصيد من المحفظة</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="amount">
                                    <span>
                                        المبلغ
                                        <span class="required_star">*</span>
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model="amount" type="text" class="form-control "
                                        placeholder="أدخل المبلغ المراد إضافته او حذفه" name="amount" id="amount"
                                        onkeypress="return isNumberKeyWithPlush(this, event);">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" style="border-right: 0">
                                            <i class="icon-currency-sar"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('amount')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="note">
                                    <span id="note_related">
                                        ملاحظة
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model="note" class="form-control" name="note" id="note" cols="30"
                                        rows="5" placeholder="{{__('Write here')}}"></textarea>
                                </div>
                                @error('note')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='addWallet' type="button" class="btn btn-xs btn-main mr-2 has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@script
<script>
    initSelect2();
    initItemCountSelect2();
</script>
@endscript