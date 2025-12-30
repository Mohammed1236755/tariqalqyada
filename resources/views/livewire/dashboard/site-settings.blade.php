<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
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
                <a href="#" class="kt-subheader__breadcrumbs-link ">
                    {{__('Site Settings')}}
                </a>
            </div>
        </div>
    </div>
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
                    <a wire__navigate href="{{ route('settings') }}" class="backIcon">
                        <i class="fi-rr-angle-right"></i>
                    </a>
                    <span>
                        {{__('Site Settings')}}
                    </span>
                </div>
            </h3>
        </div>
    </div>
    <div class="kt-portlet__body">
        <form wire:submit='save'>
            <div class="row">
                <div class="col-md-12">
                    <h3 class="mb-3 mt-0 global-title">
                        @lang('Logo')
                    </h3>
                    <div class="custom-card-box">
                        <div class="card-body">
                            <div class="form-group">
                                <div wire:ignore>
                                    <x-filepond::upload acceptedFileTypes="image/*"
                                        wire:model="logo_image" />
                                </div>
                                @error('logo_image')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <h3 class="mb-3 mt-2 global-title">
                        @lang('App Info')
                    </h3>
                    <div class="custom-card-box">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="application_title">
                                    <span id="application_title_related">
                                        @lang('Application Title')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="application_title"
                                        placeholder="أدخل @lang('Application Title')" class="form-control"
                                        type="application_title" name="application_title"
                                        id="application_title">
                                </div>
                                @error('application_title')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>

                            <div class="form-group">
                                <label for="application_description">
                                    <span id="application_description_related">
                                        @lang('Application Description')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model.live.debounce.500ms="application_description" class="form-control" name="application_description"
                                        id="application_description" cols="30" rows="10"></textarea>
                                </div>
                                @error('application_description')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>


                            <div class="form-group">
                                <label class="mb-3">
                                    @lang('App Image')
                                </label>
                                <div wire:ignore>
                                    <x-filepond::upload acceptedFileTypes="image/*"
                                        wire:model="app_image_file" />
                                </div>
                                @error('app_image_file')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <h3 class="mb-3 mt-0 global-title">
                        @lang('About Us')
                    </h3>
                    <div class="custom-card-box">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="about_us_title">
                                    <span id="about_us_title_related">
                                        @lang('About Us Title')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="about_us_title"
                                        placeholder="أدخل @lang('About Us Title')" class="form-control"
                                        type="about_us_title" name="about_us_title" id="about_us_title">
                                </div>
                                @error('about_us_title')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                            <div class="form-group">
                                <label for="about_us_description">
                                    <span id="about_us_description_related">
                                        @lang('About Us Description')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model.live.debounce.500ms="about_us_description" class="form-control" name="about_us_description"
                                        id="about_us_description" cols="30" rows="10"></textarea>
                                </div>
                                @error('about_us_description')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>

                            <div class="form-group">
                                <label for=""> @lang('About Us Image')</label>
                                <div wire:ignore>
                                    <x-filepond::upload acceptedFileTypes="image/*"
                                        wire:model="about_us_image_file" />
                                </div>
                                @error('about_us_image_file')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <h3 class="mb-3 mt-0 global-title">
                        @lang('App Features')
                    </h3>
                    <div class="custom-card-box">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="trait_title">
                                    <span id="trait_title_related">
                                        @lang('Feature Title')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="trait_title"
                                        placeholder="أدخل @lang('Feature Title')" class="form-control"
                                        type="trait_title" name="trait_title" id="trait_title">
                                </div>
                                @error('trait_title')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>

                            <div class="card mini-chart-item">
                                <div class="card-body">

                                    <div class="d-flex align-items-center">
                                        <h3 class="mb-0">
                                            @lang('Features')
                                        </h3>
                                        <button type="button"
                                            class="btn btn-xs btn-main has-spinner-link mr-3"
                                            wire:click='addTrait' wire:loading.class="loading"
                                            wire:loading.attr="disabled">
                                            <div class="button_text">
                                                <i class="fe-plus"></i>
                                                <span>{{__('Add')}}</span>
                                            </div>
                                        </button>
                                    </div>
                                    <div class="mt-4">
                                        <form wire:submit.prevent='update'>
                                            <div class="row align-items-center">
                                                @foreach ($traits as $index => $item)
                                                    <div class="col-md-3">
                                                        <div class="form-group svg-select-wrapper">
                                                            <label for="icon">
                                                                <span>
                                                                    {{__('Icon')}}
                                                                </span>
                                                            </label>
                                                            <div wire:ignore
                                                                class="input-group input-group-solid">
                                                                <select id="icon-{{ $index }}"
                                                                    onchange="@this.set('traits.{{ $index }}.icon', this.value)"
                                                                    class="form-control icon-select"
                                                                    name="icon">
                                                                </select>
                                                            </div>
                                                            @error("traits.$index.icon")
                                                                <span class="text-danger">
                                                                    {{ $message }}
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <label for="icon">
                                                                <span>
                                                                    {{__('Enter Title')}}
                                                                </span>
                                                            </label>
                                                            <input
                                                                wire:model="traits.{{ $index }}.title"
                                                                type="text"
                                                                class="form-control ml-3 radius-7"
                                                                placeholder="{{__('Enter Title')}}" name="name"
                                                                aria-required="true">
                                                            <span class="form-text text-muted"></span>
                                                            @error("traits.$index.title")
                                                                <span class="text-danger">
                                                                    {{ $message }}
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group mt-4">
                                                            <button type="button"
                                                                class="btn m-btn--pill btn-sm m-btn--air btn-outline-danger m-btn m-btn--custom mr-3"
                                                                wire:click='deleteTrait({{ $index }})'>
                                                                <i class="icon-trash ml-1"></i>
                                                                {{__('Delete')}}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-10">
                                                        <div class="form-group">
                                                            <textarea wire:model="traits.{{ $index }}.description" class="form-control" cols="30" rows="5"></textarea>
                                                            <span class="form-text text-muted"></span>
                                                            @error("traits.$index.description")
                                                                <span class="text-danger">
                                                                    {{ $message }}
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="w-100"></div>
                                                @endforeach
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <h3 class="mb-3 mt-0 global-title">
                        @lang('Download App')
                    </h3>
                    <div class="custom-card-box">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="download_app_title">
                                    <span id="download_app_title_related">
                                        @lang('Download App Title')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="download_app_title"
                                        placeholder="أدخل @lang('Download App Title')" class="form-control"
                                        type="download_app_title" name="download_app_title"
                                        id="download_app_title">
                                </div>
                                @error('download_app_title')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                            <div class="form-group">
                                <label for="download_app_description">
                                    <span id="download_app_description_related">
                                        @lang('Download App Description')
                                    </span>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <textarea wire:model.live.debounce.500ms="download_app_description" class="form-control"
                                        name="download_app_description" id="download_app_description" cols="30" rows="10"></textarea>
                                </div>
                                @error('download_app_description')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>

                            <div class="form-group">
                                <label for="app_store_link">
                                    <span id="app_store_link_related">
                                        @lang('App Store Link')
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="app_store_link"
                                        placeholder="أدخل @lang('App Store Link')" class="form-control"
                                        type="app_store_link" name="app_store_link"
                                        id="app_store_link">
                                </div>
                                @error('app_store_link')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                            <div class="w-100"></div>
                            <div class="form-group">
                                <label for="google_play_link">
                                    <span id="google_play_link_related">
                                        @lang('Google Play Link')
                                    </span>
                                </label>
                                <div class="input-group input-group-solid">
                                    <input wire:model.live.debounce.500ms="google_play_link"
                                        placeholder="أدخل @lang('Google Play Link')" class="form-control"
                                        type="google_play_link" name="google_play_link"
                                        id="google_play_link">
                                </div>
                                @error('google_play_link')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="form-text text-muted"></span>
                            </div>
                        </div>
                    </div>
                </div>
               <div class="col-12">
                <div class="save-wrapper mt-0">
                    <button type="submit" class="btn btn-main has-spinner-link"
                        wire:loading.class="loading" wire:loading.attr="disabled">
                        <div class="button_text">
                            <i class="fe-check"></i>
                            <span>{{__('Save')}}</span>
                        </div>
                    </button>
                </div>
               </div>

            </div>
        </form>
    </div>
</div>
        <!--End::Section-->
    </div>
</div>

@push('css')
    <style>
       

        .custom-user-select img {
            width: 30px;
            height: 30px;
        }
    </style>
@endpush

@push('js')
    <script>
        initSelect2();

        function initIconsSelect2() {
            $(".icon-select").select2({
                placeholder: '{{__('Search')}}',
                dropdownParent: $('.svg-select-wrapper'),
                language: {
                    noResults: function() {
                        return '{{__('No Results Found')}}';
                    },
                    errorLoading: function() {
                        return '{{__('No Results Found')}}';
                    },
                    loadingMore: function() {
                        return $('<div>', {
                            class: 'loader-dots center',
                            text: '',
                        }).prop('outerHTML'); // Return as an HTML string
                    }
                },
                templateResult: formatImage,
                ajax: {
                    url: "{{ route('icons.search') }}",
                    dataType: 'json',
                    type: "GET",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    cache: true,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1 // Pagination
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.filename,
                                    id: item.id,
                                    image: item.path
                                }
                            }),
                            pagination: {
                                more: data.next_page_url !== null
                            }
                        };
                    }
                }
            });

        }

        function formatImage(item) {
            return $(
                `<span class="custom-user-select"><img height="50px" width="50px" src="${item.image}" class="img-flag"></span>`
            );
        }

        Livewire.hook('request', ({
            uri,
            options,
            payload,
            respond,
            succeed,
            fail
        }) => {
            succeed(({
                snapshot,
                effect
            }) => {
                queueMicrotask(() => {
                    setTimeout(() => {
                        initIconsSelect2();
                    }, 300);
                })
            })
        });

        initIconsSelect2();

        var icons = [];

        var icons = @json($icons);

        for (let index = 0; index < icons.length; index++) {

            var iconSelect = $(`#icon-${index}`);

            var option = new Option(icons[index].filename, icons[index].id, true, true);

            $(iconSelect).append(option);
        }
    </script>
@endpush
