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
            @canany(['delete_notice'])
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
                        @can('delete_notice')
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
                @can('create_notice')
                <a wire__navigate href="{{ $createRoute }}"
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
                            <th>#</th>
                            <th>{{__('Title')}}</th>
                            <th>{{__('Scheduled Send?')}}</th>
                            <th>{{__('Send Date')}}</th>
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
                            <td class="LOOPIDS">
                                {{ $item->id }}
                            </td>

                            <td>{{ $item->title }}</td>
                            <td>
                                @if ($item->scheduled_at)
                                <span class="badge badge-warning-4 mb-2">
                                    {{__('Scheduled')}}
                                </span>
                                <div class="d-block">
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->scheduled_at)
                                        ->inApplicationTimezone()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('l, d M, Y') }}
                                    </p>
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->scheduled_at)
                                        ->inApplicationTimezone()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('g:i:s A') }}
                                    </p>
                                </div>
                                @else
                                <span class="badge badge-info mb-2">
                                   {{__('Unscheduled')}}
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">

                                    @if ($item->sent_at)
                                    <span class="badge badge-success-two mb-2">
                                        <i class="fi-rr-check check-icon"></i>
                                        {{__('Sent')}}
                                    </span>
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->sent_at)
                                        ->inApplicationTimezone()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('l, d M, Y') }}
                                    </p>
                                    <p class="m-0">
                                        {{
                                        \Carbon\Carbon::parse($item->sent_at)
                                        ->inApplicationTimezone()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('g:i:s A') }}
                                    </p>
                                    @else
                                    <span class="badge badge-danger mb-2">
                                       {{__('Not Sent Yet')}}
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <ul class="list-inline action-list">
                                    <li>
                                        <a wire:click='setViewContent({{ $item }})' href="#view-content"
                                            data-toggle="modal" data-target="#view_content"
                                            class="btn m-btn--pill btn-sm m-btn--air btn-outline-info m-btn m-btn--custom"
                                            data-skin="dark" title="عرض">
                                            <i class="icon-eye"></i>
                                            {{__('View')}}
                                        </a>
                                    </li>
                                    @can('delete_notice')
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
                                    @endcan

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
    <div wire:ignore.self class="modal modalFade" id="view_content" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Preview')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="view_content_modal">
                        <div class="item">
                            <h3>
                                {{__('Title')}} :
                                {!! $viewTitle !!}
                            </h3>
                        </div>
                        <div class="item">
                            <h3>
                                {{__('Description')}} :
                                {!! $viewContent !!}
                            </h3>
                        </div>
                        <div class="item">
                            @if ($image)
                            <h3>
                                {{__('Image')}} :
                            </h3>
                            <div>
                                <img src="{{$image}}" alt="" class="preview-notifi-img">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @can('delete_notice')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
</div>
@include('livewire.dashboard.sheared.select_all_scripts')

@assets
<style>
    .view_content_modal .item {
        padding: 0 0 20px 0;
        color: #60626c
    }

    .view_content_modal .item:last-child {
        padding-bottom: 0
    }

    .view_content_modal h3 {
        font-size: 15px;
        margin-bottom: 0
    }

    .preview-notifi-img {
        object-fit: cover;
        /* height: 100px; */
        border-radius: 14px;
        margin-top: 1rem;
        max-width: 200px;
    }
</style>
@endassets

@script
<script>
    initSelect2();
</script>
@endscript
