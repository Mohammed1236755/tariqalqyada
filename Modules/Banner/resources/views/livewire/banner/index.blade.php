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
        <div class="row">
            <div class="col-lg-12">
                <!--begin::Portlet-->
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                {{ $pageTitle }}
                                <span id="total_items_tr">
                                    ( {{$items->total()}} )
                                </span>
                            </h3>
                        </div>
                        <div wire:ignore class="kt-portlet__head-toolbar">
                            @canany(['change_visible_banner', 'delete_banner'])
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
                                        @can('change_visible_banner')
                                        <li class="dropdown-submenu custom-dropdown-filter">
                                            <a tabindex="-1" href="javascript:void(0)" class="dropdown-item"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icon-eye m-icon"></i>
                                                <span>{{__('Change Display Status')}}</span>
                                            </a>
                                            <ul wire:ignore.self class="dropdown-menu" role="menu"
                                                aria-labelledby="dropdown">
                                                <li wire:click='setVisible({{ true }})' href="#pluck_confirm_action"
                                                    data-toggle="modal" data-target="#pluck_confirm_action"
                                                    class="dropdown-item status-change-all" style="cursor: pointer"
                                                    data-status="new" data-status-ar="معروضة">
                                                    <label>
                                                        <span>{{__('Active')}}</span>
                                                    </label>
                                                </li>
                                                <li wire:click='setVisible({{ false }})' href="#pluck_confirm_action"
                                                    data-toggle="modal" data-target="#pluck_confirm_action"
                                                    class="dropdown-item status-change-all" style="cursor: pointer"
                                                    data-status="processing" data-status-ar="مخفية">
                                                    <label>
                                                        <span>{{__('Inactive')}}</span>
                                                    </label>
                                                </li>
                                            </ul>
                                        </li>
                                        @endcan
                                        @can('delete_banner')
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

                            <div class="kt-portlet__head-actions">
                                @can('create_banner')
                                <a data-toggle="modal" data-target="#modal" href="javascript:;"
                                    class="btn btn-xs btn-main mr-2 has-spinner-link">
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
                        <div class="height_div">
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
                                            <th>
                                                {{__('Image')}}
                                            </th>
                                            <th>
                                                {{__('Display Status')}}
                                            </th>
                                            <th>
                                                {{__('Date Added')}}
                                            </th>
                                            @canany(['edit_banner', 'delete_banner'])
                                            <th class="text-center">{{__('Actions')}} </th>
                                            @endcanany

                                        </tr>
                                    </thead>
                                    <tbody id="sortable-tbody" wire:sortable="updateOrder">
                                        @foreach ($items as $item)
                                        <tr wire:sortable.item="{{ $item->id }}" wire:key="item-{{ $item->id }}"
                                            id="TR_{{$item->id}}">
                                            <td style="text-align: center;vertical-align: middle;">
                                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                    <input wire:model='models' type="checkbox" value="{{ $item->id }}"
                                                        name="Item[]" class="CheckedItem" id="che_{{ $item->id }}">
                                                    <span></span>
                                                </label>
                                            </td>
                                            <td>
                                                <div class="cursor-move-wrapper">
                                                    <a wire:sortable.handle href="javascript:void(0)"
                                                        class="moveCursor">
                                                        <img src="{{ asset('/dashboard_assets/assets/images/icons/move-cursor.svg') }}"
                                                            alt="icon">
                                                        <span class="customTooltip">{{__('Swipe Up or Down')}}</span>
                                                    </a>
                                                    <span>
                                                        <img src="{{ $item->thumbnail() ?? $item->image() ??  asset('/dashboard_assets/assets/images/default-featured-image.jpg') }}"
                                                            class="user-image-rounded">
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                @if ($item->visible)
                                                <span class="badge badge-success">
                                                    {{__('Active')}}
                                                </span>
                                                @else
                                                <span class="badge badge-danger">
                                                    {{__('Inactive')}}
                                                </span>
                                                @endif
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
                                            @canany(['edit_banner', 'delete_banner'])
                                            <td class="text-center">
                                                <div class="itemOptinos">
                                                    <div class="dropdown">
                                                        <a href="#" class="dropdown-toggle arrow-none"
                                                            data-toggle="dropdown" aria-expanded="false">
                                                            <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            @can('edit_banner')
                                                            <button data-toggle="modal" data-target="#modal-edit"
                                                                wire:click='edit({{ $item }})'
                                                                class="dropdown-item action-icon" data-skin="dark"
                                                                title="تعديل البيانات">
                                                                <i class="icon-edit"></i>
                                                                {{__('Edit')}}
                                                            </button>
                                                            @endcan
                                                            @can('delete_banner')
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
                </div>
            </div>
        </div>
        <!--End::Section-->
    </div>
    @include('livewire.dashboard.sheared.delete_modal')
    <div wire:ignore.self class="modal modalFade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Banner ')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="userImage">
                            <img src="{{ $image?->temporaryUrl() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}"
                                class="icon-upload">
                            <div class="upload-btn-wrapper">
                                <button class="btn">
                                    <i class="fi-rr-upload"></i>
                                </button>
                                <input wire:model='image' type="file" name="value_text" class="logo">
                            </div>
                            <div wire:loading wire:target="image" class="has-spinner-link loading"></div>
                        </div>
                        @error('image')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex mb-4">
                            <div class="input-group input-group-solid">
                                <input wire:model="url" type="text" class="form-control" placeholder="{{__('Enter the link')}}"
                                    name="url" id="url" aria-required="true">
                            </div>
                            @error('url')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span class="form-text text-muted"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex mb-4">
                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                <input wire:model="visible" type="checkbox" name="visible" class="CheckedItem"
                                    id="visible">
                                <span></span>
                            </label>
                            <label for="visible" class="mb-0 mr-1">
                                <span>
                                    {{__('Display Status')}}
                                </span>
                            </label>
                            @error('visible')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span class="form-text text-muted"></span>
                        </div>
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

    <div wire:ignore.self class="modal modalFade" id="modal-edit" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Banner ')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="userImage">
                            <img src="{{$image?->temporaryUrl() ?? $banner?->image() ?? asset('/dashboard_assets/assets/images/icons/uploadIcon.svg') }}"
                                class="icon-upload">
                            <div class="upload-btn-wrapper">
                                <button class="btn">
                                    <i class="fi-rr-upload"></i>
                                </button>
                                <input wire:model='image' type="file" name="value_text" class="logo">
                            </div>
                            <div wire:loading wire:target="image" class="has-spinner-link loading"></div>
                        </div>
                        @error('image')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex mb-4">
                            <div class="input-group input-group-solid">
                                <input wire:model="url" type="text" class="form-control" placeholder="{{__('Enter the link')}}"
                                    name="url" id="url" aria-required="true">
                            </div>
                            @error('url')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span class="form-text text-muted"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex mb-4">
                            <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                <input wire:model="visible" type="checkbox" name="visible" class="CheckedItem"
                                    id="visible">
                                <span></span>
                            </label>
                            <label for="visible" class="mb-0 mr-1">
                                <span>
                                    {{__('Display Status')}}
                                </span>
                            </label>
                            @error('visible')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                            @enderror
                            <span class="form-text text-muted"></span>
                        </div>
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
    @can('delete_banner')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
    @include('livewire.dashboard.sheared.pluck_confirm_action')
</div>
@include('livewire.dashboard.sheared.select_all_scripts')

@script
<script>
    initSelect2();
</script>
@endscript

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
