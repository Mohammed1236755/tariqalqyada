<!-- Main Section -->
<div id="content">
    <div class="container">
        <div class="main-section">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="section-info">
                        <h1 class="animated fadeInUp">
                            {{ siteSettings()->application_title }}
                        </h1>
                        <p class="animated fadeInUp">
                            {{ siteSettings()->application_description }}
                        </p>

                        <div class="download-app">
                            <p>حمل التطبيق</p>
                            @if (siteSettings()->app_store_link)
                            <a href="{{siteSettings()->app_store_link}}" class="animated fadeInUp" target="_blank">
                                <img src="/site/assets/img/appstoreBadge.svg" alt="">
                            </a>
                            @endif
                            @if (siteSettings()->google_play_link)
                            <a href="{{siteSettings()->google_play_link}}" class="animated fadeInUp" target="_blank">
                                <img src="/site/assets/img/googleplayBadge.svg">
                            </a>
                            @endif
                        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-vector animated fadeInUp">
                        @if (siteSettings()->app_image)
                        <img src="{{ Storage::url(siteSettings()->app_image) }}" alt="">
                        @endif
                    </div>
                </div>
            </div>

            <div class="shapes">
                <img src="/site/assets/img/Dots-Shapes.svg" alt="">
            </div>
        </div>

        <div class="about-wrapper">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="about-info">
                        <h2 class="animated fadeInUp">
                            {{siteSettings()->about_us_title}}
                        </h2>
                        <p class="animated fadeInUp">
                            {{siteSettings()->about_us_description}}
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="about-vector animated fadeInUp">
                        @if (siteSettings()->about_us_image)
                        <img src="{{ Storage::url(siteSettings()->about_us_image) }}" style="border-radius: 14px;">
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="our-features" id="features">
            <div class="title">
                <h2>{{ siteSettings()->trait_title }}</h2>
                <img src="/site/assets/img/line.svg" alt="">
            </div>
            <div class="row">
                @foreach ( siteSettings()->traits as $item)
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="icon bg-3">
                            <img width="50px" height="50px" src="{{ \App\Models\Icon::find($item['icon'])->path }}">
                        </div>
                        <h3>{{ $item['title'] }}</h3>
                        <p>
                            {{ $item['description'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="explore-app" id="downloadApp">
            <div class="explore-info">
                <h2>
                    {{ siteSettings()->download_app_title }}
                </h2>
                <p>
                    {{ siteSettings()->download_app_description }}
                </p>
                <div class="download-app">
                    @if (siteSettings()->app_store_link)
                    <a href="{{siteSettings()->app_store_link}}" class="animated fadeInUp" target="_blank">
                        <img src="/site/assets/img/appstoreBadge.svg" alt="">
                    </a>
                    @endif
                    @if (siteSettings()->google_play_link)
                    <a href="{{siteSettings()->google_play_link}}" class="animated fadeInUp" target="_blank">
                        <img src="/site/assets/img/googleplayBadge.svg">
                    </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="contact-us" id="contactUs">
            <h2 class="title">
                تواصل معنا
            </h2>
            <div wire:ignore hidden id="alert" hidden class="alert alert-success custom-alert" role="alert">
                تم الإرسال بنجاح
            </div>
            <form id="contact-form" wire:submit='saveContact'>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <input wire:model.live.debounce.250ms='name' type="text" name="name" class="form-control"
                            placeholder="الاسم" id="name">
                        @error('name')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <input wire:model.live.debounce.250ms='email' type="email" class="form-control" name="email"
                            placeholder="البريد الإلكتروني" id="email">
                        @error('email')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <div wire:ignore class="input-group input-group-solid">
                            <!-- Input Field -->
                            <input wire:model.live.debounce.250ms="phone_number" id="phone_number" type="tel"
                                class="form-control" placeholder="{{__('Phone Number')}}" name="phone_number" minlength="9"
                                maxlength="15" onkeypress="return isFloatKey(this, event);">
                        </div>
                        <!-- Error Message -->
                        @error('phone_number')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <div wire:ignore>
                            <select onchange="@this.set('section_id', this.value)" name="section_id"
                                id="categories_select" class="form-control">
                                <option value="">الأقسام</option>
                                @foreach ($sections as $item)
                                <option value="{{ $item->id }}">
                                    {{$item->name}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('section_id')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    @if (count($countries))
                    <div class="col-md-12 form-group">
                        <div wire:ignore>
                            <select onchange="@this.set('country_id', this.value)" name="country_id"
                                id="countries_select" class="form-control">
                                <option value="">الدول</option>
                                @foreach ($countries as $item)
                                <option value="{{ $item->id }}">
                                    {{$item->name}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @error('country_id')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    @endif
                    <div class="col-md-12 form-group">
                        <textarea wire:model.live.debounce.250ms='message' class="form-control" name="message"
                            id="message" placeholder="الرسالة" cols="30" rows="8">
                        </textarea>
                        @error('message')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <input type="submit" class="btn d-block w-100 SendButton" value="إرسال">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
    $('select').select2({
       minimumResultsForSearch: 1,
       language: {
           noResults: function() {
               return '{{__('No Results Found')}}';
           },
       }
   });

   $('select').one('select2:open', function(e) {
       $('input.select2-search__field').prop('placeholder', '{{__('Search')}}');
   });
</script>
<script>
    Livewire.on('sent-successfully', function() {

        $('select').val(null).select2();

        $('#alert').removeAttr('hidden');

        setTimeout(() => {
        $('#alert').prop('hidden' , 'hidden');
        }, 2000);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const phoneInput = document.querySelector("#phone_number");

        const iti = intlTelInput(phoneInput, {
            initialCountry: "sa",  // Set the default country to Saudi Arabia
            preferredCountries: ["sa", "ae", "us"],  // Customize preferred countries if needed
            separateDialCode: true,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", 
        });
    });
</script>

<script>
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
</script>

@endpush