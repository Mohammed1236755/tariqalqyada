<div x-data="{ activeTab: 'ar' }" style="position: relative;">
    <div class="tab_header">
        <label for="content" class="contentLabel">
            {{ $title ?? trans('form.' . $name) }}
            @if ($isRequire)
            <span class="required_star">*</span>
            @endif
        </label>
        @if ($is_active_eng)
        {{-- <ul class="nav nav-tabs custom-nav-tabs">
            @foreach($languages as $lang)
            <li class="nav-item">
                <a x-on:click="activeTab = '{{ $lang }}'; $wire.activeTab = '{{ $lang }}'" class="nav-link"
                    x-bind:class="activeTab == '{{ $lang }}' ? 'active' : ''" href="javascript:void(0)">
                    {{ $lang == 'ar' ? 'عربي' : 'انجليزي' }}
                </a>
            </li>
            @endforeach
        </ul> --}}
        <div class="btn-group lang-button-select" role="group">
            <button id="btnGroupDrop1" type="button" class="btn dropdown-toggle border-0"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" x-text="activeTab  == 'ar' ? 'AR' : 'EN' ">
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1"
                x-placement="bottom-start"
                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                @foreach($languages as $lang)

                    <a x-on:click="activeTab = '{{ $lang }}'; $wire.activeTab = '{{ $lang }}'" class="dropdown-item"
                    x-bind:class="activeTab == '{{ $lang }}' ? 'actives' : ''" href="javascript:void(0)">
                    <img src="{{ $lang == 'ar' ? 'https://flagpedia.net/data/flags/h120/sa.webp' : 'https://flagpedia.net/data/flags/h120/gb.webp' }}" 
                    alt="{{ $lang == 'ar' ? 'Saudi Arabia' : 'United Kingdom' }}" 
                    width="20">
                    
                    {{ $lang == 'ar' ? 'العربية' : 'English' }}
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
    <div class="tab-content @if ($is_active_eng) both_lang @endif">
        @foreach($languages as $lang)
        <div class="tab-pane fade" x-bind:class="activeTab == '{{ $lang }}' ? 'show active' : ''" id="{{ $lang }}"
            role="tabpanel">
            <div class="form-group mb-0">
                @if ($type == 'textarea')
                    <textarea @input="updateCharCount($refs.content_{{ $name }}_{{ $lang }}.value,'char_counter_{{ $name }}_{{ $lang }}')"
                        class="form-control input-change-{{ $name }} @if ($is_active_eng) both_lang @endif"
                        x-ref="content_{{ $name }}_{{ $lang }}"
                        placeholder="{{ __('Enter') }} {{ $title ?? trans('form.' . $name) }} {{ $lang == 'ar' ? __('In Arabic') : __('In English') }}"
                        name="{{ $name }}" aria-required="true" rows="5" maxlength="{{$maxlength ?? '255'}}">{{ $this->old_value[$lang] ?? '' }}</textarea>
                        <div class="char_counter" wire:ignore>
                            <span id="char_counter_{{ $name }}_{{ $lang }}">0</span>/{{$maxlength ?? '255'}}
                        </div>

                    @else
                    <input @input="$wire.newInputVal($refs.content_{{ $name }}_{{ $lang }}.value)"
                        x-ref="content_{{ $name }}_{{ $lang }}" type="text" name="{{ $name }}"
                        class="form-control input-change-{{ $name }} @if ($is_active_eng) both_lang @endif"
                        value="{{ $this->old_value[$lang] ?? '' }}"
                        placeholder="{{ __('Enter') }} {{ $title ?? trans('form.' . $name) }} {{ $lang == 'ar' ? __('In Arabic') : __('In English') }}">
                    @endif
                <span class="form-text text-muted"></span>
            </div>
        </div>
        @endforeach
    </div>
    @if ($firstError)
    <div class="text-danger tabs-error">
        {{ $firstError }}
    </div>
    @endif


</div>
@push('js')
<script>
    function updateCharCount(inputValue , id) {
        let charCount = 0;

        // Loop through each character in the input
        for (const char of inputValue) {
            // Check if the character is Arabic
            if (char >= '\u0600' && char <= '\u06FF') {
                charCount += 1; // Count Arabic characters as 2
            } else {
                charCount += 1; // Count other characters as 1
            }
        }

        // Update the counter display in the DOM
        document.getElementById(id).textContent = charCount;
        console.log('newInputVal',inputValue);

        // Update Livewire with the new value
        @this.newInputVal(inputValue); // Pass the original input value to Livewire
    }
    </script>
@endpush
@push('css')
<style>
    .tab_header {
        display: flex;
        align-items: center;
        justify-content: space-between
    }

    .tab-content {
        /* margin-bottom: 0; */
        min-height: 60px;
    }

    .tab-content.both_lang {
        min-height: 60px;
    }

    .custom-nav-tabs {
        /* float: left; */
        margin-bottom: 0
    }

    .nav-tabs .nav-item .nav-link {
        padding: 0.8rem 1.8rem;
        border: 0;
        background: #f5f7f9;
        border-top-right-radius: 8px;
        border-top-left-radius: 8px;
    }

    .nav-tabs .nav-item .nav-link.active,
    .nav-tabs .nav-item .nav-link:active {
        color: #ffffff;
        background: #111;
        border-color: #111;
    }

    .char_counter {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 21;
    }


    .lang-button-select {
        position: absolute;
        top: 30px;
        left: 0;
        /* z-index: 22; */
    }

    .lang-button-select > button {
        height: 44px;
    }

    .form-control.both_lang {
        border-top-left-radius: 10px;
        padding: 0.65rem 1rem 0.65rem 5rem;
    }

    .lang-button-select .dropdown-menu {
        min-width: 120px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .1);
    }

    .lang-button-select .dropdown-menu .dropdown-item {
        padding: 1rem;
    }

    .lang-button-select .dropdown-menu .dropdown-item > img {
        object-fit: contain;
    max-width: 22px;
    margin-left: 10px;
    vertical-align: middle;
    }
</style>
@endpush
