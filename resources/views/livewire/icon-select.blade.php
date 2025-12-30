<div class="form-group">
    <label for="type">
        <span>{{ $title ?? trans('form.' . $name) }}</span>
        @if ($isRequire)
            <span class="required_star">*</span>
        @endif
    </label>

    @php
        $filePath = $this->old_value; // Assuming this is your SVG path
        $fileName = basename($filePath); // Get the filename with extension
        $fileNameWithoutExt = str_replace('.svg', '', $fileName); // Remove the extension
    @endphp

    <div wire:ignore class="input-group input-group-solid">
        <div class="icon-select-container">
            <div class="icon-input" id="icon-input">
                <input id="icon-display"
                    x-ref="content_{{ $name }}" type="text" name="{{ $name }}"
                    class="form-control input-change-{{ $name }}" value="{{ $this->old_value ? $fileNameWithoutExt : '' }}"
                    placeholder="اختار {{ $title ?? trans('form.' . $name) }}" readonly>
                <img id="selected-icon" src="{{$this->old_value ? asset($this->old_value): ''}}" alt="" class="icon-preview " style="display:{{$this->old_value ? 'block' :'none' }};">
                <span class="arrow"><i class="fi-rr-angle-down"></i></span>
            </div>
            <input type="text" id="icon-search" placeholder="{{__('Search')}} ..." class="icon-search"
                style="display: none;">
            <div class="icon-dropdown" id="icon-list" style="display: none;">
                <!-- Icons will be dynamically rendered here -->
                <div id="icons_wrapper"></div>
            </div>
        </div>
    </div>

    @if ($firstError)
        <span class="text-danger">{{ $firstError }}</span>
    @endif
</div>



@push('css')
    <style>
        .icon-select-container {
            position: relative;
            width: 250px;
        }



        .icon-input input {
            border: none;
            outline: none;
            flex-grow: 1;
            margin-right: 0;
            cursor: pointer;
        }

        .icon-preview {
            position: absolute;
            width: 24px;
            height: 24px;
            display: none;
            margin-right: 10px;
        }

        .icon-input .arrow {
            font-size: 12px;
            position: absolute;
            top: 27px;
            left: 20px;
        }

        .icon-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: #fff;
            border: 1px solid #e9edf3;
            border-top: none;
            max-height: 300px;
            overflow-y: auto;
            z-index: 100;
            display: grid;
            /* Change to grid */
            grid-template-columns: repeat(10, 1fr);
            /* 4 icons per row */
            gap: 10px;
            /* Space between icons */
        }

        .icon-search {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ebedf3;
            border-radius: 0;
            margin-top: -8px;
            font-family: 'IBM Plex Sans Arabic', sans-serif !important;
            outline: none;
            box-shadow: none;
        }

        .icon-option {
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
            width: 45px;
            height: 40px;
            padding: 4px;
            background-color: #fcfcfc;
            border: 1px solid #ededed;
            border-radius: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-option img {
            width: 24px;
            height: 24px;
            margin: 0 auto;
            /* Center the image */
        }

        .icon-input {
            display: flex;
        align-items: center;
            justify-content: space-between;
            background-color: #fff;
            border: 1px solid #ebedf2;
            cursor: pointer;
            border-radius: 10px;
            font-family: "IBM Plex Sans Arabic", sans-serif !important;
        }

        .icon-option:hover {
            background-color: #f0f0f0;
        }

        .icon-input.active .arrow {
            transform: rotate(180deg);
        }

        .icon-dropdown.show {
            display: block;
        }

        #icons_wrapper {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
    </style>
@endpush

@push('js')
    <script>
        // Initialize variables for icons and the list
        let dbIcons = [];
        const iconDropdown = document.getElementById('icon-list');
        //icons_wrapper
        const iconDropdownContent = document.getElementById('icons_wrapper');
        const searchInput = document.getElementById('icon-search');
        const selectedIcon = document.getElementById('selected-icon');
        const iconDisplayInput = document.getElementById('icon-display');
        const iconInput = document.getElementById('icon-input'); // Reference to the icon input

        // Check if Livewire is loaded and listen for the emitted event
        if (window.Livewire) {
            Livewire.on('iconsLoaded', function(iconData) {
                dbIcons = iconData[0]; // Assign dbIcons data from Livewire
                renderIcons(dbIcons); // Render the dbIcons in the dropdown
            });
        } else {
            console.error('Livewire not loaded');
        }

        // Function to render icons
        function renderIcons(filteredIcons) {
            iconDropdownContent.innerHTML = ''; // Clear previous dbIcons

            filteredIcons.forEach(icon => {
                const option = document.createElement('div');
                option.classList.add('icon-option');
                option.dataset.ficon = icon.path;
                option.innerHTML = `<img src="${icon.path}"  alt="${icon.filename}">`;
                iconDropdownContent.appendChild(option);

                // Add click listener to each option
                option.addEventListener('click', function() {
                    // iconDisplayInput.value = icon.filename;
                    iconDisplayInput.value = ' ';
                    selectedIcon.src = icon.path;
                    selectedIcon.style.display = 'block';
                    iconDropdown.style.display = 'none'; // Hide dropdown
                    searchInput.style.display = 'none'; // Hide search input

                    @this.newInputVal(icon.filename)
                });
            });
        }

        // Debounce function for search
        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // Search functionality with debounce
        const handleSearch = debounce(function() {
            const filter = searchInput.value.toLowerCase();
            const filteredIcons = dbIcons.filter(icon => icon.filename.toLowerCase().includes(filter));
            renderIcons(filteredIcons); // Render filtered icons
        }, 300);

        // Attach event listener to the search input
        searchInput.addEventListener('input', handleSearch);

        // Click event to toggle search and dropdown visibility
        iconInput.addEventListener('click', function() {
            const isDropdownVisible = iconDropdown.style.display === 'block';
            iconDropdown.style.display = isDropdownVisible ? 'none' : 'block';
            searchInput.style.display = isDropdownVisible ? 'none' : 'block';
        });
    </script>
@endpush
