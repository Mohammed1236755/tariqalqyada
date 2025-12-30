<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="/dashboard" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire:ignore href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ $pageTitle ?? 'Default' }}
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
                <span wire:ignore>
                    {{ $pageTitle ?? 'Default' }}
                </span>
                <span id="total_items_tr">
                    ( {{ $items->total() }} )
                </span>
            </h3>
        </div>
        <div wire:ignore class="kt-portlet__head-toolbar">
            @canany(['delete_contact'])
            <div class="btn-group" role="group">
                <div class="btn-group" role="group">
                    <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon-task-square"></i>
                        {{__('Operations')}}
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1"
                        x-placement="bottom-start"
                        style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                        @can('delete_contact')
                        <a wire:click='isModelsSelected' class="dropdown-item DoAction"
                            data-toggle="modal" data-target="#pluck_delete_modal" href="javascript:;"
                            data-url="/" data-desc="حذف">
                            <i class="icon-trash"></i>
                            <span>{{__('Delete')}}</span>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @endcanany


        </div>
    </div>
    <div class="kt-portlet__body">
        <div class="row m-0">

            @if ($items->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="5%" style="text-align: center;vertical-align: middle;">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input onchange="selectAll(window.Livewire)" wire:model='selectAll'
                                        type="checkbox" id="SelectAll">
                                    <span></span>
                                </label>
                            </th>
                            <td>{{__('Name')}}</td>
                            <td>{{__('Country')}}</td>
                            <td>{{__('Phone Number')}}</td>
                            <td>{{__('Section')}}</td>
                            <th>{{__('Status')}}</th>
                            <td> {{__('Date & Time')}} </td>
                            <td>
                                {{__('Actions')}}
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                        <tr id="TR_{{ $item->id }}">
                            <td style="text-align: center;vertical-align: middle;">
                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                    <input wire:model='models' type="checkbox" value="{{ $item->id }}"
                                        name="Item[]" class="CheckedItem" id="che_{{ $item->id }}">
                                    <span></span>
                                </label>
                            </td>
                            <td>
                                {{ $item->name ?? '-' }}
                            </td>
                            <td>
                               <div class="flag-image">
                                @if ($item->country)
                                <img width="20" src="{{ $item->country?->flagImage() }}">
                                <span>{{ $item->country?->name }}</span>
                                @else
                                <span>-</span>
                                @endif
                               </div>
                            </td>
                            <td dir="ltr" style="white-space: nowrap;color:#2739c1;">
                                @if ($item->phone_number)
                                <a href="https://wa.me/{{ $item->phoneNumberWithCountryKey() }}"
                                    target="_blank">
                                    {{ $item->phoneNumberWithCountryKey()}}
                                </a>
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                {{ optional($item->section)->name ?? '-' }}
                            </td>
                            <td>
                                @if ($item->seen)
                                <span class="badge badge-success">{{__('Read')}}</span>
                                @else
                                <span class="badge badge-danger">{{__('Unread')}}</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center time_wrap">
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->created_at)
                                        ->locale(app()->getLocale())
                                        ->inApplicationTimezone()
                                        ->translatedFormat('l,d M, Y') }}
                                    </p>
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->created_at)
                                        ->inApplicationTimezone()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('g:i:s A') }}
                                    </p>
                                </div>
                            </td>
                            <td class="text-center">

                                <div class="itemOptinos">
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle arrow-none"
                                            data-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a href="javascript:void(0)"
                                                wire:click='setContact({{$item}})'
                                                class="dropdown-item action-icon" data-toggle="modal"
                                                data-target="#showContactMsg">
                                                <i class="icon-eye"></i>
                                                {{__('View')}}
                                            </a>
                                            @can('delete_contact')
                                            <button type="button" data-toggle="modal"
                                                data-target="#delete_modal"
                                                wire:click='setModel({{ $item }})' data-skin="dark"
                                                title="حذف" class="dropdown-item action-icon btn-del">
                                                <i class="icon-trash"></i>
                                                {{__('Delete')}}
                                            </button>
                                            @endcan
                                        </div>
                                    </div>
                                </div>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination_wrap d-flex justify-content-end align-items-center m-0 w-100">
                <div class="form-group mt-2 mb-4 ml-2 page-view-items">
                    <div wire:ignore class="form-group  mb-0">
                        <select onchange="@this.set('per_page_select', this.value)"
                            name="per_page_select" class="form-control itemCountSelect width-auto"
                            id="per_page">
                            @foreach ($per_page_selects as $item)
                            <option value="{{$item}}">
                                {{$item}}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                {!! $items->links() !!}
            </div>
            @else
            <div class="col-md-12 note note-info">
                <div class="alert-danger custom">
                    <span class="fi-rr-info ml-2"></span>
                    {{__('No Information Available')}}
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
        <!--End::Section-->
    </div>
    <!-- end:: Content -->
    <div wire:ignore.self class="modal modalFade showContactMsg" id="showContactMsg" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Preview')}}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <h3>
                        {{__('Name')}} :
                        <span>{{ $contact?->name }}</span>
                    </h3>
                    <br>
                    <h3 class="IdNumWrapper">
                        {{__('Phone Number')}} :
                        <a href="https://wa.me/{{ $contact?->phoneNumberWithCountryKey() }}" target="_blank">
                            <span dir="ltr">{{ $contact?->phoneNumberWithCountryKey() }}</span>
                            <span id="phoneNum" class="hide-txt">
                                {{ $contact?->phoneNumberWithCountryKey() }}
                            </span>
                        </a>
                        <a href="javascript:void(0)" class="copyBtn link copyToClipboardBtn mr-1"
                            data-clipboard-action="copy" data-clipboard-target="#phoneNum"><i class="icon-copy"></i></a>
                    </h3>
                    <br>
                    <h3 class="IdNumWrapper">
                        {{__('Email')}} :
                        <a href="javascript:void(0)" class="copyBtn link copyToClipboardBtn"
                            data-clipboard-action="copy" data-clipboard-target="#emailWrap"><i
                                class="icon-copy"></i></a>
                        <a href="mailto:{{ $contact?->email }}" id="emailWrap">{{ $contact?->email }}</a>
                    </h3>
                    <br>
                    <h3>
                        {{__('Send Date')}} :
                        <span>
                            {{
                            \Carbon\Carbon::parse($contact?->created_at)
                            ->locale(app()->getLocale())
                            ->inApplicationTimezone()
                            ->translatedFormat('l,d M, Y')
                            }}

                            {{
                            \Carbon\Carbon::parse($contact?->created_at)
                            ->locale(app()->getLocale())
                            ->inApplicationTimezone()
                            ->translatedFormat('g:i:s A')
                            }}
                        </span>
                    </h3>
                    <br>
                    <h3>
                        {{__('Section')}} : <span> {{ $contact?->section?->name ?? '-' }}</span>
                    </h3>
                    <br>
                    <h3>
                        {{__('Message')}} : <span> {{ $contact?->message }} </span>
                    </h3>
                </div>
            </div>
        </div>
    </div>
    @can('delete_contact')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
</div>
@include('livewire.dashboard.sheared.select_all_scripts')
@script
<script>
    initSelect2();
</script>
@endscript
