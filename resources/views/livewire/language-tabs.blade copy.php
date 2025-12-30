<div x-data="{ activeTab: 'ar' }">
    <div class="tab_header">
        <label for="content" class="contentLabel">
            {{ $title ?? trans('form.' . $name) }}
            @if ($isRequire)
            <span class="required_star">*</span>
            @endif
        </label>
        @if ($is_active_eng)
        <ul class="nav nav-tabs custom-nav-tabs">
            @foreach($languages as $lang)
            <li class="nav-item">
                <a x-on:click="activeTab = '{{ $lang }}'; $wire.activeTab = '{{ $lang }}'" class="nav-link"
                    x-bind:class="activeTab == '{{ $lang }}' ? 'active' : ''" href="javascript:void(0)">
                    {{ $lang == 'ar' ? 'عربي' : 'انجليزي' }}
                </a>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
    <div class="tab-content @if ($is_active_eng) both_lang @endif">
        @foreach($languages as $lang)
        <div class="tab-pane fade" x-bind:class="activeTab == '{{ $lang }}' ? 'show active' : ''" id="{{ $lang }}"
            role="tabpanel">
            <div class="form-group mb-0">
                <div class="input-group input-group-solid">
                    @if ($type == 'textarea')
                    <textarea @input="updateCharCount($refs.content_{{ $name }}_{{ $lang }}.value,'char_counter_{{ $name }}_{{ $lang }}')"
                        class="form-control input-change-{{ $name }} @if ($is_active_eng) both_lang @endif"
                        x-ref="content_{{ $name }}_{{ $lang }}"
                        placeholder="أدخل {{ $title ?? trans('form.' . $name) }} {{ $lang == 'ar' ? 'بالعربي' : 'بالانجليزي' }}"
                        name="{{ $name }}" aria-required="true" rows="5" maxlength="{{$maxlength ?? '255'}}">{{ $this->old_value[$lang] ?? '' }}</textarea>
                        <div class="char_counter" wire:ignore>
                            <span id="char_counter_{{ $name }}_{{ $lang }}">0</span>/{{$maxlength ?? '255'}}
                        </div>

                    @else
                    <input @input="$wire.newInputVal($refs.content_{{ $name }}_{{ $lang }}.value)"
                        x-ref="content_{{ $name }}_{{ $lang }}" type="text" name="{{ $name }}"
                        class="form-control input-change-{{ $name }} @if ($is_active_eng) both_lang @endif"
                        value="{{ $this->old_value[$lang] ?? '' }}"
                        placeholder="أدخل {{ $title ?? trans('form.' . $name) }} {{ $lang == 'ar' ? 'بالعربي' : 'بالانجليزي' }}">
                    @endif
                </div>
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
        z-index: 22;
    }
</style>
@endpush
