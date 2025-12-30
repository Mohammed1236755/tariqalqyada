<div class="modal modalFade" id="pluck_modal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">
            <div class="modal-body">
                <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                <div class="msg">
                    <h3 id="pluck_modal_title">{{__('Are you sure?')}}</h3>
                    <p id="pluck_modal_des">{{__('Are you sure you want to delete all items?')}}</p>
                    {{-- <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                        data-bs-dismiss="modal">{{__('Yes, delete')}}</button> --}}
                    <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                        data-bs-dismiss="modal">
                        {{__('Close')}}
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>



<script src="{{ asset('/dashboard_assets/assets/libraries/jquery/dist/jquery.js') }}"></script>
<script src="{{ asset('/dashboard_assets/assets/libraries/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('/dashboard_assets/assets/libraries/popper.js/dist/umd/popper.js') }}">
</script>

<script src="{{ asset('/dashboard_assets/assets/libraries/bootstrap/dist/js/bootstrap.js') }}">
</script>

<script src="{{ asset('/dashboard_assets/assets/libraries/select2/dist/js/select2.full.js') }}">
</script>
{{-- /<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script> --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar-scheduler@6.1.15/index.global.min.js'></script>

{{-- <script src="{{ asset('admin/assets_new/vendors/custom/fullcalendar/fullcalendar.bundle.js') }}">
</script> --}}



<script>
    let iti;
    document.addEventListener("livewire:init", function() {
        const phoneInputs = document.querySelectorAll(".phone_number");
        phoneInputs.forEach(function(phoneInput) {
            iti = intlTelInput(phoneInput, {
                initialCountry: "{{ isset(countriesIso2()[0]) ? countriesIso2()[0] : '' }}",
                onlyCountries: @json(countriesIso2()),
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                nationalMode: false,
                formatOnDisplay: false,
            });

            // Call the function to set maxlength on initialization
            updateMaxLength(iti, phoneInput);

            // Listen for country change event
            phoneInput.addEventListener('countrychange', function() {
                updateMaxLength(iti, phoneInput);
            });
        });
    });

    function updateOnlyCountries(newCountryCode, phoneInput) {
        let onlyCountriesList = @json(countriesIso2());

        // Add the new country code if it doesn't exist in the list
        if (!onlyCountriesList.includes(newCountryCode)) {
            onlyCountriesList.push(newCountryCode);
        }

        // Destroy the existing instance
        if (iti) {
            iti.destroy();
        }

        // Reinitialize intl-tel-input with the updated onlyCountries list
        iti = intlTelInput(phoneInput, {
            initialCountry: "{{ isset(countriesIso2()[0]) ? countriesIso2()[0] : '' }}",
            onlyCountries: onlyCountriesList,
            excludeCountries: ['us'],
            separateDialCode: true,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            nationalMode: false,
            formatOnDisplay: false,
        });

        // Update maxlength after reinitialization
        updateMaxLength(iti, phoneInput);
    }

    // Function to dynamically update maxlength based on selected country
    function updateMaxLength(iti, phoneInput) {
        const countryData = iti.getSelectedCountryData();

        // Define max lengths for Arabic and other countries
        const maxLengths = {
            dz: 9, // Algeria
            bh: 8, // Bahrain
            eg: 10, // Egypt
            iq: 10, // Iraq
            jo: 9, // Jordan
            kw: 8, // Kuwait
            lb: 8, // Lebanon
            ly: 9, // Libya
            ma: 9, // Morocco
            om: 8, // Oman
            ps: 9, // Palestine
            qa: 8, // Qatar
            sa: 9, // Saudi Arabia
            sd: 9, // Sudan
            sy: 9, // Syria
            tn: 8, // Tunisia
            ae: 9, // United Arab Emirates
            ye: 9 // Yemen
        };

        const maxLength = maxLengths[countryData.iso2] || 15; // Default to 15 if not found

        phoneInput.setAttribute('maxlength', maxLength);
    }
</script>


<script src="{{ asset('/dashboard_assets/assets/libraries/tooltip.js/dist/umd/tooltip.min.js') }}">
</script>


<script src="{{ asset('/dashboard_assets/assets/libraries/colorPicker/spectrum.min.js') }}"></script>

<script
    src="{{ asset('/dashboard_assets/assets/libraries/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}">
</script>

<script
    src="{{ asset('/dashboard_assets/assets/libraries/bootstrap-timepicker/js/bootstrap-timepicker.min.js?version=1') }}">
</script>

<script src="{{ asset('/dashboard_assets/assets/libraries/clipboard/dist/clipboard.min.js') }}">
</script>

<script src="{{ asset('/dashboard_assets/assets/libraries/js-cookie/src/js.cookie.js') }}"></script>


<script src="{{ asset('/dashboard_assets/assets/libraries/dashboard/base/scripts.bundle.js?version=1.1') }}"></script>

<script src="{{ asset('/dashboard_assets/assets/libraries/dashboard/bundle/app.bundle.js') }}">
</script>

<script src="{{ asset('/dashboard_assets/assets/libraries/switchery/switchy.min.js') }}"></script>

<script src="{{ asset('/dashboard_assets/assets/libraries/intlTelInput/intlTelInput.js') }}">
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script src="{{ asset('/dashboard_assets/assets/libraries/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

@include('livewire.dashboard.sheared.editor-lib')


{{-- functions --}}
<script>
    function initSelect2() {


        $('.select2-hidden-accessible').select2('destroy');

        $('.select2').remove();

        // create select2 from scrache
        $('select').select2({
            minimumResultsForSearch: -1,
            language: {
                searching: function() {
                    return "{{__('Searching')}}";
                },
                noResults: function() {
                    return '{{__('No results found')}}';
                },
            },
        });
    }

    function initItemCountSelect2() {
        $('.itemCountSelect').select2({
            minimumResultsForSearch: -1,
            language: {
                noResults: function() {
                    return '{{__('No results found')}}';
                },
            }
        });
    }


    function isNumberKey(txt, evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode == 46) {

            if (evt.target.value.length === 0) {
                evt.preventDefault();
                return false;
            }

            // if there are dots already
            if (evt.target.value.indexOf('.') !== -1) {
                evt.preventDefault();
                return false;
            }

            return true;
        } else {
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
        }
        return true;
    }


    function isFloatKey(txt, evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;

        // Check if the pressed key is a dot (.)
        if (charCode === 46) {
            // Prevent dot if it's the first character or if there's already a dot in the input
            if (evt.target.value.length === 0 || evt.target.value.indexOf('.') !== -1) {
                evt.preventDefault();
                return false;
            }
            return true;
        }

        // Allow only number keys (0-9) and control keys (e.g., backspace)
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            evt.preventDefault();
            return false;
        }

        return true;
    }


    function toEnglishNumber(strNum) {
        var ar = '٠١٢٣٤٥٦٧٨٩'.split('');
        var en = '0123456789'.split('');
        strNum = strNum.replace(/[٠١٢٣٤٥٦٧٨٩]/g, x => en[ar.indexOf(x)]);
        strNum = strNum.replace(/[^\d]/g, '');
        return strNum;
    }

    document.addEventListener("livewire:initialized", function() {
        var val = toEnglishNumber($(this).val())
        $(this).val(val)
    });

    document.addEventListener("livewire:initialized", function() {
        var val = toEnglishNumber($(this).val())
        $(this).val(val)
    });


    function number_format_short(n, precision = 1) {
        let n_format, suffix;
        if (n <= 9999) {
            n_format = n.toFixed(precision);
            suffix = '';
        } else if (n <= 999999) {
            n_format = Math.floor(n / 1000);
            suffix = ' ألف';
        } else if (n <= 999999999) {
            n_format = (n / 1000000).toFixed(precision);
            suffix = ' مليون';
        } else if (n <= 999999999999) {
            n_format = (n / 1000000000).toFixed(precision);
            suffix = ' مليار';
        } else {
            n_format = (n / 1000000000000).toFixed(precision);
            suffix = ' تريليون';
        }
        if (precision > 0) {
            const dotzero = '.' + '0'.repeat(precision);
            n_format = n_format.toString().replace(dotzero, '');
        }
        return n_format + suffix;
    }


    function initPerPageSelect2() {

        $('#per_page').select2({
            minimumResultsForSearch: -1,
            language: {
                searching: function() {
                    return "{{__('Searching')}}";
                },
                noResults: function() {
                    return '{{__('No results found')}}';
                },
            },
        });
    }

</script>

@vite('resources/js/app.js')

@livewireScripts

<script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js">
</script>

@stack('js')

<script>
    $(function() {
        $('#PageLoader').fadeOut(800);
    });
</script>
<script>
    document.addEventListener("livewire:initialized", function() {
        // Toggle the class 'kt-menu__item--open' when clicking on sideDropToggle elements
        $('.sideDropToggle').on('click', function() {
            $(this).toggleClass('kt-menu__item--open');
        });

        // Add click event listener to all submenu items
        const submenuItems = document.querySelectorAll(".kt-menu__subnav .kt-menu__item");
        submenuItems.forEach(function(submenuItem) {
            submenuItem.addEventListener("click", function(event) {
                event.stopPropagation();
                // Add any specific behavior you want for submenu items here
            });
        });
    });
</script>

<script>
    let spinnerButtonLinks = document.querySelectorAll('.has-spinner-link');
    for (let i = 0; i < spinnerButtonLinks.length; i++) {
        spinnerButtonLinks[i].addEventListener('click', function(event) {
            let href = this.getAttribute("href");
            if (href) {
                event.preventDefault();
                this.classList.add('loading');
                setTimeout(() => {
                    window.location.href = href;
                    this.classList.remove('loading');
                }, 500);
            }
        });
    }
</script>

{{-- copy buttons and toolbars --}}
<script>
    document.addEventListener('livewire:initialized', function() {
        var clipboard = new ClipboardJS('.copyBtn');

        clipboard.on('success', function(e) {
            e.trigger.classList.add('copied');

            setTimeout(function() {
                e.trigger.classList.remove('copied');
            }, 2000);


            e.clearSelection();
        });
        clipboard.on('error', function(e) {});

        $('[data-toggle="tooltip"]').tooltip();


        // tippy('[data-toggle="tooltip"]', {
        //     content(reference) {
        //         // Retrieve the 'data-original-title' attribute
        //         return reference.getAttribute('data-original-title') || 'Default tooltip content';
        //     },
        //     placement: 'top', // Tooltip position (e.g., top, bottom, left, right)
        // });


        let moveTimeout;

        $('.colorpicker').spectrum({
            type: "text",
            showInput: true,
            showInitial: true,
            preferredFormat: 'hex',
            clickoutFiresChange: true,
            showInitial: true,
            cancelText: '{{__('Cancel')}}',
            showAlpha: false,
            chooseText: '{{__('Select')}}',
            showButtons: false,
            move: function(color) {
                clearTimeout(moveTimeout);
                moveTimeout = setTimeout(() => {
                    const onChangeValue = this.getAttribute("onchange");
                    const executeOnChange = new Function("event", onChangeValue);
                    executeOnChange.call(this, new Event('change'))
                }, 300);
            },
        });
    });
</script>

<script>
    document.addEventListener("livewire:initialized", function() {
        // document.addEventListener('DOMContentLoaded', () => {
        const shortcutElement = document.querySelector('.search-item-main .shortcut');
        if (navigator.userAgent.includes('Mac')) {
            shortcutElement.textContent = 'cmd + k';
        } else {
            shortcutElement.textContent = 'ctrl + k';
        }
    });
</script>

{{-- toastr options --}}
<script>
    @if (app()->getLocale() == 'en')
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-top-right", // Left for English
            "preventDuplicates": true,
            "showDuration": "2000",
            "hideDuration": "2000",
            "timeOut": "2000",
            "extendedTimeOut": "2000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        @else
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-top-left", // Right for other languages
            "preventDuplicates": true,
            "showDuration": "2000",
            "hideDuration": "2000",
            "timeOut": "2000",
            "extendedTimeOut": "2000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        @endif

</script>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('success', (event) => {
            toastr.success(event.message)
            setTimeout(() => {
                if (event.uri) {
                    location.href = event.uri;
                }
            }, 300);
        });


        Livewire.on('openModal', (event) => {
            $('#pluck_modal_title').text(event.title)
            $('#pluck_modal_des').html(event.message)

            $('#pluck_modal').modal('show')
            // pluck_modal_title
            // pluck_modal_des
            setTimeout(() => {
                $('#pluck_modal').modal('hide')
            }, 10000);
        });

        Alpine.data('loadingIndicator', () => ({
            loading: false,
            init() {
                // Listen for custom events to control the loading state
                Livewire.on('loading', () => {
                    this.loading = true;
                });

                Livewire.on('unloading', () => {
                    this.loading = false;
                });

                // Automatically turn off loading after any request
                Livewire.hook('request', ({
                    respond,
                    succeed,
                    fail
                }) => {
                    respond(() => {
                        this.loading = false;
                    });

                    succeed(() => {
                        this.loading = false;
                    });

                    fail(({
                        preventDefault
                    }) => {

                        this.loading = false;
                        preventDefault
                            (); // Optional: Prevent default error handling
                    });
                });
            },
        }));

        Livewire.on('fail', (event) => {
            toastr.error(event.message)
        });


        // Check if the URL contains an 'error-message' parameter
        const params = new URLSearchParams(window.location.search);
        const errorMessage = params.get('error-message');

        if (errorMessage) {
            // Display the error message from the URL
            toastr.error(decodeURIComponent(errorMessage));
        }


        Livewire.on('fail-role', (event) => {
            setTimeout(() => {
                // Check if the referrer is within the same site
                const referrer = document.referrer;
                const currentSite = window.location.origin;

                if (referrer && referrer.startsWith(currentSite)) {
                    // Redirect back if the referrer is within the same site
                    location.href = "{{ route('dashboard') }}?error-message=" +
                        encodeURIComponent(event.message);
                } else {
                    // Redirect to a specific route with the error-message parameter
                    location.href = "{{ route('dashboard') }}?error-message=" +
                        encodeURIComponent(event.message);
                }
            }, 500);
        });




        Livewire.on('close-modals', (event) => {
            // modal hide method dosn't work
            $('.modal').modal('hide');

            if (event.message) {
                toastr.success(event.message)
            }
        });

        Livewire.on('open-modals', (event) => {
            $('#' + event.id).modal('show');
        });

        Livewire.on('rest-search-form', function() {
            $('#keyWord').val(null).trigger('change');
            $('select:not(#per_page)').val(null).trigger('change');
        });
    });
</script>

<script>
    // document.addEventListener('livewire:init', function() {
    //         const darkBtn = document.querySelector("#dark-theme-toggle");
    //         darkBtn.addEventListener("click", function(event) {
    //             event.preventDefault(); // Prevent the link from navigating
    //             darkModeToggle();
    //         });
    //         const darkBtnMobile = document.querySelector("#dark-theme-toggle-mobile");
    //         darkBtnMobile.addEventListener("click", function(event) {
    //             event.preventDefault(); // Prevent the link from navigating
    //             darkModeToggle();
    //         });
    //     });

    //     function darkModeToggle() {
    //         window.axios.post('{{ route('app.toggle-mode') }}', {
    //                 _token: $('meta[name="csrf-token"]').attr('content')
    //             }).then(response => {
    //                 if (response.data.dark_mode_enabled_flag) {
    //                     $('body').addClass('dark-theme');
    //                 } else {
    //                     $('body').removeClass('dark-theme');
    //                 }
    //             })
    //             .catch(error => {
    //                 console.log(error);
    //             });
    //     }
    document.addEventListener('livewire:initialized', function() {
        const darkToggleInput = document.querySelector("#dark-theme-toggle");
        const darkToggleInputMobile = document.querySelector("#dark-theme-toggle-mobile");
        // const darkToggleButton = document.querySelector("#darkModeToggle");

        darkToggleInput.addEventListener("change", function() {
            darkModeToggle(this.checked);
        });

        darkToggleInputMobile.addEventListener("change", function() {
            darkModeToggle(this.checked);
        });

        // Handle third button click event
        // darkToggleButton.addEventListener("click", function() {
        //     // Toggle the checkbox state programmatically
        //     darkToggleInput.checked = !darkToggleInput.checked;
        //     // Trigger the dark mode toggle logic
        //     darkModeToggle(darkToggleInput.checked);
        // });

        function darkModeToggle(isDarkMode) {

            $('body').toggleClass('dark-theme');

            window.axios
                .post('{{ route('app.toggle-mode') }}', {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                })
                .then((response) => {
                    if (response.data.dark_mode_enabled_flag) {
                        $('body').addClass('dark-theme');
                    } else {
                        $('body').removeClass('dark-theme');
                    }
                })
                .catch((error) => {
                    $('body').toggleClass('dark-theme');

                    console.error(error);
                    // Revert the toggle state in case of an error
                    darkToggleInput.checked = !isDarkMode;
                });
        }
    });

    function isNumberKeyWithPlush(txt, evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;

        // Allow minus sign at the beginning of the input
        if (charCode === 45) { // 45 is the char code for '-'
            // Prevent '-' if it's not the first character or if it's already present
            if (evt.target.value.length > 0 || evt.target.value.indexOf('-') !== -1) {
                evt.preventDefault();
                return false;
            }
            return true;
        }

        // Allow decimal point
        if (charCode === 46) { // 46 is the char code for '.'
            // Prevent '.' if the first character or already present
            if (evt.target.value.length === 0 || evt.target.value.indexOf('.') !== -1) {
                evt.preventDefault();
                return false;
            }
            return true;
        }

        // Ensure charCode is a digit (0-9)
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            evt.preventDefault();
            return false;
        }

        return true;
    }

    document.addEventListener('livewire:initialized', function() {
        const searchInput = document.querySelector('.search_bar');
        const label = document.querySelector('.search-item-main .label');
        const itemSearchResults = document.querySelector('.item-search-results');
        const typingPlaceholder = document.querySelector('.typing-placeholder');
        const toggleClass = 'active';

        // Function to show search results
        function showSearchResults() {
            label.classList.add(toggleClass);
            updatePlaceholderVisibility();
        }

        // Function to hide search results with a slight delay
        function hideSearchResults() {
            setTimeout(() => {
                if (!itemSearchResults.matches(':hover')) {
                    label.classList.remove(toggleClass);
                    updatePlaceholderVisibility();
                }
            }, 200); // Delay to allow moving cursor
        }

        // Function to update placeholder visibility
        function updatePlaceholderVisibility() {
            if (searchInput.value.trim() || label.classList.contains(toggleClass)) {
                typingPlaceholder.style.display = 'none';
            } else {
                typingPlaceholder.style.display = '';
            }
        }

        // Shortcut: Cmd + K on macOS or Ctrl + K on other systems
        document.addEventListener('keydown', function(event) {
            if ((event.metaKey || event.ctrlKey) && event.key === 'k') {
                event.preventDefault();
                showSearchResults();
                searchInput.focus(); // Focus the input field
            }
        });

        // Show results when input is focused
        searchInput.addEventListener('focus', showSearchResults);

        // Hide results on blur with delay
        searchInput.addEventListener('blur', hideSearchResults);

        // Update placeholder visibility when typing
        searchInput.addEventListener('input', updatePlaceholderVisibility);

        // Keep results visible when hovering over the search results
        itemSearchResults.addEventListener('mouseover', showSearchResults);

        // Allow hiding results when mouse leaves the search results
        // itemSearchResults.addEventListener('mouseleave', hideSearchResults);

        // Initial placeholder visibility
        updatePlaceholderVisibility();
    });
</script>

<script>
    document.addEventListener('livewire:initialized', function() {
        // Find all elements with the downloadLink class
        var downloadLinks = document.querySelectorAll('.downloadLink');

        // Attach a click event listener to each download link
        downloadLinks.forEach(function(downloadLink) {
            downloadLink.addEventListener('click', function(event) {
                // Prevent the default link behavior (navigating to the href)
                event.preventDefault();

                // Get the image URL from the href attribute of the clicked link
                var imageUrl = downloadLink.getAttribute('href');

                if (!imageUrl) {
                    return toastr.error("{{ __('No Image To Download') }}");
                }

                // Fetch the image as a blob
                fetch(imageUrl)
                    .then(response => response.blob())
                    .then(blob => {
                        // Create a temporary anchor element
                        var tempLink = document.createElement('a');

                        // Create a URL for the blob and set it as the href attribute
                        var blobUrl = URL.createObjectURL(blob);
                        tempLink.href = blobUrl;

                        // Specify the download attribute to suggest the filename for the downloaded file
                        tempLink.setAttribute('download', 'image');

                        // Append the anchor element to the document body
                        document.body.appendChild(tempLink);

                        // Trigger a click event on the temporary anchor element
                        tempLink.click();

                        // Remove the temporary anchor element from the document
                        document.body.removeChild(tempLink);

                        // Revoke the blob URL to free up resources
                        URL.revokeObjectURL(blobUrl);
                    })
                    .catch(error => {
                        console.error('Error fetching the image:', error);
                    });
            });
        });
    });
</script>

<script src="{{ asset('vendor/livewire-filepond/filepond-plugin-media-preview.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        Fancybox.bind("[data-fancybox]", {
            Hash: false,
            Panzoom: {
                // Disable zoom functionality
                zoom: false
            },
            Thumbs: {
                autoStart: true,
            }

        });
    });
</script>

@filepondScripts