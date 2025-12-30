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
                <a href="{{ route('settings') }}" class="kt-subheader__breadcrumbs-link ">
                    {{__('Settings')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire__navigate href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{ $pageTitle }}
                </a>
            </div>
        </div>
    </div>
    <!-- end:: Content Head -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
<!--begin::Portlet-->
<div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">


                <div class="back_wrapper">
                    <a wire__navigate href="{{ route('settings') }}" class="backIcon">
                        <i class="fi-rr-angle-right"></i>
                    </a>
                    <span>
                        {{ $pageTitle }}
                        <span id="total_items_tr">
                            ( {{$items->total()}} )
                        </span>
                    </span>
                </div>
            </h3>
        </div>
        <div class="kt-portlet__head-toolbar">
            <div class="kt-portlet__head-actions">
                @can('create_api_version')

                <a href="#api-v-modal" class="btn btn-xs btn-main ml-2 has-spinner-link"
                    data-toggle="modal" data-target="#api-v-modal">
                    <div class="button_text">
                        <i class="fe-plus"></i>
                        <span>{{__('Add')}}</span>
                    </div>
                </a>
                @endcan
            </div>
        </div>
    </div>
    <div class="kt-portlet__body">
        @if ($items->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{{__('Version')}}</th>
                        <th>
                           {{__('Enable Update')}}
                        </th>
                        <th>
                            {{__('Enable Mandatory Update')}}
                        </th>
                        <th>
                           {{__('Enable Update (iPhone)')}}
                        </th>
                        <th>
                            {{__('Enable Update (Android)')}}
                        </th>
                        <th>
                           {{__('Release Date & Time')}}
                        </th>
                        @canany(['edit_api_version','delete_api_version'])
                        <th class="text-center">{{__('Actions')}} </th>
                        @endcanany

                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                    <tr id="TR_{{ $item->id }}">
                        <td>
                            {{ $item->id }}
                        </td>
                        <td>
                            {{ $item->name }}
                        </td>
                        <td>
                            @if ($item->is_need_update)
                            <i class="fe-check"></i>
                            @else
                            <i class="fe-x"> </i>
                            @endif
                        </td>
                        <td>
                            @if ($item->must_update)
                            <i class="fe-check"></i>
                            @else
                            <i class="fe-x"> </i>
                            @endif
                        </td>
                        <td>
                            @if ($item->must_update_ios)
                            <i class="fe-check"></i>
                            @else
                            <i class="fe-x"> </i>
                            @endif
                        </td>
                        <td>
                            @if ($item->must_update_android)
                            <i class="fe-check"></i>
                            @else
                            <i class="fe-x"> </i>
                            @endif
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
                        @canany(['edit_api_version','delete_api_version'])
                        <td class="text-center">

                            <div class="itemOptinos">
                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle arrow-none"
                                        data-toggle="dropdown" aria-expanded="false">
                                        <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        @can('edit_api_version')
                                        <button data-toggle="modal" data-target="#api-v-modal-edit"
                                            wire:click='edit({{ $item }})'
                                            class="dropdown-item action-icon" data-skin="dark"
                                            title="تعديل البيانات">

                                            <i class="icon-edit"></i>

                                            {{__('Edit')}}
                                        </button>
                                        @endcan
                                        @can('delete_api_version')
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
                        @endcanany
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
        <!--End::Section-->
    </div>
    @include('livewire.dashboard.sheared.delete_modal')

    <div wire:ignore.self class="modal modalFade" id="api-v-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('App Versions')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{__('Version')}} : </label>
                        <input wire:model='name' type="text" class="form-control" placeholder="{{__('Version Example: ver3')}}"
                            name="name">
                        @error('name')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='is_need_update' type="checkbox" name="is_need_update"
                                class="CheckedItem">
                            <span></span>
                            {{__('Enable Update')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update' type="checkbox" name="must_update" class="CheckedItem">
                            <span></span>
                            {{__('Enable Mandatory Update')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update_ios' type="checkbox" name="must_update_ios"
                                class="CheckedItem">
                            <span></span>
                            {{__('Enable Update (iPhone)')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update_android' type="checkbox" name="must_update_android"
                                class="CheckedItem">
                            <span></span>
                           {{__('Enable Update (Android)')}}
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='store' type="button" class="btn btn-main has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade" id="api-v-modal-edit" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('App Versions')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{__('Version')}} : </label>
                        <input wire:model='name' type="text" class="form-control" placeholder="{{__('Version Example: ver3')}}"
                            name="name">
                        @error('name')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='is_need_update' type="checkbox" name="is_need_update"
                                class="CheckedItem">
                            <span></span>
                           {{__('Enable Update')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update' type="checkbox" name="must_update" class="CheckedItem">
                            <span></span>
                           {{__('Enable Mandatory Update')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update_ios' type="checkbox" name="must_update_ios"
                                class="CheckedItem">
                            <span></span>
                            {{__('Enable Update (iPhone)')}}
                        </label>
                    </div>
                    <div class="form-group mb-3">
                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                            <input wire:model='must_update_android' type="checkbox" name="must_update_android"
                                class="CheckedItem">
                            <span></span>
                            {{__('Enable Update (Android)')}}
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click='update' type="button" class="btn btn-main has-spinner-link"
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
@include('livewire.dashboard.sheared.select_all_scripts')
@assets
@if(app()->getLocale() == "ar")
<style>

    .kt-checkbox {
        padding-right: 30px;
    }

    .kt-checkbox>span {
        top: 2px;
    }
</style>
@else
<style>

    .kt-checkbox {
        padding-left: 30px;
    }

    .kt-checkbox>span {
        top: 2px;
    }
</style>
@endif
@endassets

@script
<script>
    initSelect2();
</script>
@endscript
