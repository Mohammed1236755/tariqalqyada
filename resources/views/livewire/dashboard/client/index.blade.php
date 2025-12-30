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
                            {{$pageTitle ?? 'Default' }}
                        </span>
                        <span id="total_items_tr">
                            ( {{$items->total()}} )
                        </span>
                    </h3>
                </div>
                <div wire:ignore class="kt-portlet__head-toolbar">
                    @canany(['view_client', 'change_shipping_status_client', 'delete_client'])
                    <div class="btn-group" role="group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="icon-task-square"></i>
                                {{__('Operations')}}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start"
                                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                @can('view_client')
                                <a wire:click='exportCsv' class="dropdown-item DoAction" href="javascript:;"
                                    data-url="/" data-desc="تصدير اكسل">
                                    <i class="icon-document-text"></i>
                                    <span>{{__('Export Customer Data')}}</span>
                                </a>
                                @endcan
                                @can('create_client')
                                <a data-toggle="modal" data-target="#import-excel" class="dropdown-item DoAction"
                                    href="javascript:;" data-url="/" data-desc="استيراد اكسل">
                                    <i class="icon-document-text"></i>
                                    <span>{{__('Import Customer Data')}}</span>
                                </a>
                                @endcan
                                @can('delete_client')
                                <a wire:click='isModelsSelected' class="dropdown-item DoAction" data-toggle="modal"
                                    data-target="#pluck_delete_modal" href="javascript:;" data-url="/" data-desc="حذف">
                                    <i class="icon-trash"></i>
                                    <span>{{__('Delete')}}</span>
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    @endcanany
                    <div class="kt-portlet__head-actions">
                        @can('create_client')
                        <a wire__navigate href="{{ $createRoute }}" class="btn btn-xs btn-main mr-2 has-spinner-link">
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
                <div class="row">
                    @livewire(\App\Livewire\Dashboard\RangeFilter::class , key('date-ranger-client'))
                    <div class="col-lg-8">
                        <div class="d-flex justify-content-end align-items-center flex-wrap-mb">
                            <form wire:submit class="form-inline">
                                <div class="form-group m-form__group search-group mb-3">
                                    <div class="input-group w-100 mb-0">
                                        <input wire:ignore wire:model.live='keyWord' type="text" name="name"
                                            class="form-control m-input m-input--pill" placeholder="{{__('Search')}}">
                                        <div class="input-group-append">
                                            <button wire:click='resetPage'
                                                class="btn m-btn--pill btn-outline-info m-btn" type="button">
                                                <i class="icon-search-normal"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <button id="filterBtnGroup" type="button"
                                class="btn btn-secondary dropdown-toggle mb-3 mr-3" data-toggle="collapse"
                                href="#customFilterMenu" role="button" aria-expanded="false"
                                aria-controls="collapseExample">
                                <i class="icon-filter"></i>
                                {{__('Filter')}}
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <div wire:ignore.self class="collapse" id="customFilterMenu">
                            <div class="card card-body main-card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="filter-column">
                                            <label>{{__('Status')}}</label>
                                            <div class="form-group mb-2">
                                                <div wire:ignore class="input-group">
                                                    <select onchange="@this.set('status', this.value)" id="status"
                                                        name="type" class="form-control">
                                                        <option value=""> {{__('Status')}}</option>
                                                        <option value="1">{{__('Active')}}</option>
                                                        <option value="0">{{__('Disabled')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="filter-column">
                                            <label>{{__('Gender')}}</label>
                                            <div class="form-group mb-2">
                                                <div wire:ignore class="input-group">
                                                    <select onchange="@this.set('gender', this.value)" id="gender"
                                                        name="type" class="form-control">
                                                        <option value=""> {{__('Gender')}}</option>
                                                        <option value="1">{{__('Male')}}</option>
                                                        <option value="2">{{__('Female')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label></label>
                                        <button wire:click='restSearchWithRestPage'
                                            class="btn m-btn--pill btn-outline-info m-btn resetFilterBtn" type="reset">
                                            <i class="fe-x p-0"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="height_div">
                    @if ($items->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover clientsTable">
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
                                    <th @if (app()->getLocale() == 'ar') class="text-right" @else class="text-left"
                                        @endif>{{__('Name')}}</th>
                                    <th>{{__('Country')}}</th>
                                    <th>{{__('Phone Number')}}</th>
                                    <th>{{__('Status')}}</th>
                                    <th>{{__('Wallet Balance')}}</th>
                                    @canany(['view_client', 'edit_client', 'delete_client'])
                                    <th class="text-center">{{__('Actions')}} </th>
                                    @endcanany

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
                                        <div class="IdNumWrapper">
                                            <span id="membershipNumber{{ $item->id }}">
                                                {{ $item->id }}
                                            </span>
                                            <span href="javascript:void(0)" class="copyBtn copyToClipboardBtn"
                                                data-clipboard-action="copy"
                                                data-clipboard-target="#membershipNumber{{ $item->id }}"><i
                                                    class="icon-copy"></i>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <a wire__navigate href="{{ route('clients.show' , $item) }}"
                                            class="user-wrapper">
                                            <img alt="user"
                                                src="{{ $item->thumbnail() ?? $item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}"
                                                class="user-image-circle mini-30" />
                                            <span>
                                                @if ($item->isVerified())

                                                <img alt="user"
                                                    src="{{ asset('/dashboard_assets/assets/images/user/verify.png') }}"
                                                    width="20" data-toggle="tooltip" data-placement="top" title=""
                                                    data-original-title="مستخدم موثوق">

                                                @endif
                                                {{ $item->name ?? '-'}}
                                            </span>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="flag-image">
                                            @if ($item->country)
                                            <img width="20" src="{{ flagImage($item->country?->iso2) }}">
                                            <span>{{ $item->country->name }}</span>
                                            @else
                                            <span>-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span dir="ltr">
                                            {{
                                            $item->phone_number ? $item->phoneNumberWithCountryCode() : '-'
                                            }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($item->status)
                                        <span class="badge badge-success">
                                            {{__('Active')}}
                                        </span>
                                        @else
                                        <span class="badge badge-danger">
                                            {{__('Disabled')}}
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ to_fixed( $item->totalBalance() ) }} <i class="icon-currency-sar"></i>
                                    </td>
                                    @canany(['view_client', 'edit_client', 'delete_client'])
                                    <td class="text-center">
                                        <div class="itemOptinos">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle arrow-none" data-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @can('view_client')
                                                    <a wire__navigate
                                                        href="{{ route($pluralClassName.'.show', $item) }}"
                                                        class="dropdown-item action-icon" data-skin="dark" title="عرض">
                                                        <i class="icon-eye"></i>
                                                        {{__('View')}}
                                                    </a>
                                                    @endcan
                                                    @can('edit_client')
                                                    <a wire__navigate
                                                        href="{{ route($pluralClassName.'.edit', $item) }}"
                                                        class="dropdown-item action-icon" data-skin="dark"
                                                        title="تعديل البيانات">
                                                        <i class="icon-edit"></i>
                                                        {{__('Edit')}}
                                                    </a>
                                                    @endcan
                                                    @can('delete_client')
                                                    <button type="button" data-toggle="modal"
                                                        data-target="#delete_modal" wire:click='setModel({{ $item }})'
                                                        data-skin="dark" title="حذف"
                                                        class="dropdown-item action-icon btn-del">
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
                    </div>
                    <div class="pagination_wrap d-flex justify-content-end align-items-center m-0 w-100">
                        <div class="form-group mt-2 mb-4 ml-2 page-view-items">
                            <div wire:ignore class="form-group  mb-0">
                                <select onchange="@this.set('per_page_select', this.value)" name="per_page_select"
                                    class="form-control itemCountSelect width-auto" id="per_page">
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

        <div class="modal modalFade default_modal_wrapper" id="import-excel" data-backdrop="static" tabindex="-1"
            role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Import Clients')</h5>
                        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 gap-05">
                            <p class="mb-2">
                                1 - @lang('Customer data must be entered using the customer data template file')
                            </p>
                            <a class="btn btn-gray d-inline-block" target="_blank"
                                href="{{ asset('dashboard_assets/excel/Clients Template.xlsx') }}">
                                <i class="icon-document-text"></i>
                                @lang('Download the template')
                            </a>
                        </div>

                        <p class="mb-4">
                            2 - @lang('Select the customer data file on your device to start importing')
                        </p>
                        <div class="userImage newUploading w-100" wire:target="importFile, import"
                            wire:loading.class="loading">
                            <div class="text">
                                @if ($importFile)
                                <div>
                                    <img src="/dashboard_assets/assets/images/files-type/excel.png" width="50">
                                    <p>{{ $importFile->getClientOriginalName() }}</p>
                                </div>
                                @else
                                <img src="{{asset('/dashboard_assets/assets/images/files-type/excel.png')}}" width="50">
                                @endif

                                @if(!$importFile)
                                <p>{{__('Drag and Drop Files Here')}}</p>
                                @endif
                                @if($importFile)
                                <div wire:click='unsetImportFile' class="remove-icon"><i class="fe-x"></i></div>
                                @endif
                            </div>
                            <div class="upload-btn-wrapper">
                                <button class="btn">
                                    <i class="fi-rr-upload"></i>
                                </button>
                                <input wire:model='importFile' accept=".xlsx" type="file" name="value_text"
                                    class="logo">
                            </div>
                            <div class="has-spinner-link loading" wire:loading wire:loading.class="loading"
                                wire:target="importFile, import"></div>
                        </div>
                        <div class="text">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <div class="d-flex align-items-center mb-4">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input wire:model="updateData" type="checkbox" name="updateData"
                                                class="CheckedItem" id="updateData">
                                            <span></span>
                                        </label>
                                        <label for="updateData" class="mb-0 mr-3">
                                            {{__('Update Clients Informations')}}
                                        </label>
                                        <span class="form-text text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="save-wrapper mt-4">
                            <button wire:click='import' wire:target="importFile, import" type="button"
                                class="btn btn-main has-spinner-link" wire:loading.class="loading"
                                wire:loading.attr="disabled">
                                <div class="button_text">
                                    <span>@lang('Save')</span>
                                </div>
                            </button>

                            <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                data-bs-dismiss="modal">@lang('Cancel')</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!--End::Section-->
    </div>
    <!-- end:: Content -->
    @can('delete_client')
    @include('livewire.dashboard.sheared.delete_modal')
    @include('livewire.dashboard.sheared.pluck_delete_modal')
    @endcan
</div>

@include('livewire.dashboard.sheared.select_all_scripts')


@assets
<script>
    function initSearchSelect2(){
        $('#city_id').select2({
            minimumResultsForSearch: 1,
            language: {
                noResults: function() {
                    return '{{__('No Results Found')}}';
                },
            }
        });

        $('#city_id').one('select2:open', function(e) {
            $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
        });

        $('#country_id').select2({
            minimumResultsForSearch: 1,
            language: {
                noResults: function() {
                    return '{{__('No Results Found')}}';
                },
            }
        });

        $('#country_id').one('select2:open', function(e) {
            $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
        });
    }
</script>
@endassets

@script
<script>
    initSelect2();

    Livewire.on('export_on_process', (event) => {
        document.querySelector('#export_on_process').style.display = 'inline-block';
    });

    $wire.on('download-file' , function(event){
        window.open( event.url , '_blank');
    });

    initSearchSelect2();
</script>
@endscript