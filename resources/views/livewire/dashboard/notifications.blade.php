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
                    {{__('Notifications')}}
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
                            {{__('Notifications')}}
                        </span>
                        <span id="total_items_tr">
                            ( {{ $items->total() }} )
                        </span>
                    </h3>
                </div>
                <div wire:ignore class="kt-portlet__head-toolbar">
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
                                <a wire:click='isModelsSelected' class="dropdown-item DoAction"
                                    data-toggle="modal" data-target="#pluck_mark_as_read" href="javascript:;"
                                    data-desc="تحديد كمقروء">
                                    <i class=" fi-rr-eye"></i>
                                    <span class="">{{__('Mark as Read')}}</span>
                                </a>
                                <a wire:click='isModelsSelected' class="dropdown-item DoAction"
                                    data-toggle="modal" data-target="#pluck_delete_modal" href="javascript:;"
                                    data-url="/" data-desc="حذف">
                                    <i class="icon-trash"></i>
                                    <span>{{__('Delete')}}</span>
                                </a>
                            </div>
                        </div>
                    </div>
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
                                    <th>{{__('Notification Title')}}</th>
                                    <th>{{__('Send Date')}}</th>
                                    <th>{{__('Status')}}</th>
                                    <th class="text-center">{{__('Actions')}} </th>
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
                                        <a wire__navigate href="{{notificationRoute($item)}}">
                                            {{ $item->data['text'] }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="m-0">
                                                {{
                                                \Carbon\Carbon::parse($item->created_at)
                                                ->inApplicationTimezone()
                                                ->locale(app()->getLocale())
                                                ->translatedFormat('l, d M, Y') }}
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
                                    <td>
                                        @if ($item->read_at)
                                        <span class="badge badge-success">
                                            مقروءة
                                        </span>
                                        @else
                                        <span class="badge badge-danger">
                                            {{__('Unread')}}
                                        </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <ul class="list-inline action-list">
                                            <li>
                                                <button type="button" data-toggle="modal"
                                                    data-target="#delete_modal"
                                                    wire:click='setModel({{ $item }})' data-skin="dark"
                                                     title="حذف"
                                                    class="btn m-btn--pill btn-sm m-btn--air btn-outline-danger m-btn m-btn--custom btn-del">
                                                    <i class="icon-trash"></i>
                                                    {{__('Delete')}}
                                                </button>
                                            </li>
                                        </ul>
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

    <div class="modal modalFade" id="pluck_mark_as_read" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
        <div class="modal-dialog modal-dialog-centered" role="document">

            <div class="modal-content">
                <div class="modal-body">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>
                        <p>
                            {{__('Are you sure you want to perform the action on the selected items?')}} {{__('Mark as Read')}}
                        </p>
                        <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal" data-bs-dismiss="modal"
                            wire:click='pluckMarkAsRead'>{{__('Yes')}}</button>
                        <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal" data-bs-dismiss="modal">{{__('No')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
</div>
@include('livewire.dashboard.sheared.select_all_scripts')


@script
<script>
    initSelect2();
</script>
@endscript
