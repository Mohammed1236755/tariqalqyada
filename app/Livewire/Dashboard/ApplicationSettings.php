<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use App\Settings\ApplicationSettings as AppSettings;
use Livewire\Attributes\Validate;
use Spatie\LivewireFilepond\WithFilePond;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Validation\Rule;

class ApplicationSettings extends Component
{
    use WithFilePond {
        remove as protected WithFilePondRemove;
    }

    // light mode
    #[Validate]
    public string $app_name;

    public $app_icon;

    #[Validate]
    public $app_icon_image;

    #[Validate]
    public string $primary_background_color;

    #[Validate]
    public string $secondary_background_color;

    #[Validate]
    public string $buttons_background_color;

    #[Validate]
    public string $buttons_text_color;

    #[Validate]
    public string $home_section_header_background_color;

    #[Validate]
    public string $secondary_section_color;

    #[Validate]
    public string $dusky_section_color;

    #[Validate]
    public string $loader_color;

    // dark mode
    #[Validate]
    public string $dark_background_color;

    #[Validate]
    public string $dark_section_color;

    #[Validate]
    public string $dark_buttons_background_color;

    #[Validate]
    public string $dark_buttons_text_color;

    #[Validate]
    public string $services_style;

    #[Validate]
    public string $dark_loader_color;

    // splash
    public $splash;

    #[Validate]
    public $splash_file;

    public function mount(AppSettings $applicationSettings)
    {
        $this->app_name                             = $applicationSettings->app_name;

        $this->app_icon                             = $applicationSettings->app_icon;

        $this->primary_background_color             = $applicationSettings->primary_background_color;

        $this->secondary_background_color           = $applicationSettings->secondary_background_color;

        $this->buttons_background_color             = $applicationSettings->buttons_background_color;

        $this->buttons_text_color                   = $applicationSettings->buttons_text_color;

        $this->home_section_header_background_color = $applicationSettings->home_section_header_background_color;

        $this->secondary_section_color              = $applicationSettings->secondary_section_color;

        $this->dusky_section_color                  = $applicationSettings->dusky_section_color;

        $this->loader_color                         = $applicationSettings->loader_color;

        $this->dark_background_color                = $applicationSettings->dark_background_color;

        $this->dark_section_color                   = $applicationSettings->dark_section_color;

        $this->dark_buttons_background_color        = $applicationSettings->dark_buttons_background_color;

        $this->dark_buttons_text_color              = $applicationSettings->dark_buttons_text_color;

        $this->services_style                       = $applicationSettings->services_style;

        $this->dark_loader_color                    = $applicationSettings->dark_loader_color;


        if ($applicationSettings->splash and Storage::disk('public')->exists($applicationSettings->splash)) {
            $this->splash_file                       =  Storage::url($applicationSettings->splash);
        }
    }


    public function rules()
    {
        return [
            'app_name'                              => ['required'],
            'app_icon_image'                        => ['nullable',  Rule::when(!is_string($this->splash_file), ['image', 'max:5120'])],
            'primary_background_color'              => ['required'],
            'secondary_background_color'            => ['required'],
            'buttons_background_color'              => ['required'],
            'buttons_text_color'                    => ['required'],
            'home_section_header_background_color'  => ['required'],
            'secondary_section_color'               => ['required'],
            'dusky_section_color'                   => ['required'],
            'loader_color'                          => ['required'],
            'dark_background_color'                 => ['required'],
            'dark_section_color'                    => ['required'],
            'dark_buttons_background_color'         => ['required'],
            'dark_buttons_text_color'               => ['required'],
            'services_style'                        => ['required'],
            'dark_loader_color'                     => ['required'],
            'splash_file'                           => ['nullable', Rule::when(!is_string($this->splash_file), ['file', 'mimes:mp4,png,gif,svg,jpg,jpeg,webp', 'max:10240'])],
        ];
    }


    public function save(AppSettings $applicationSettings)
    {
        $this->validate($this->rules());

        if ($this->app_icon_image instanceof TemporaryUploadedFile) {
            if ($this->app_icon and Storage::disk('public')->exists($this->app_icon)) {
                Storage::disk('public')->delete($this->app_icon);
            }

            $this->app_icon = $this->app_icon_image->store('upload', 'public');

            $applicationSettings->app_icon = $this->app_icon;
        }


        if ($this->splash_file instanceof TemporaryUploadedFile) {
            if ($this->splash and Storage::disk('public')->exists($this->splash)) {
                Storage::disk('public')->delete($this->splash);
            }

            $this->splash = $this->splash_file->store('upload', 'public');

            $applicationSettings->splash    = $this->splash;
        }

        $applicationSettings->app_name                             = $this->app_name;
        $applicationSettings->primary_background_color             = $this->primary_background_color;
        $applicationSettings->secondary_background_color           = $this->secondary_background_color;
        $applicationSettings->buttons_background_color             = $this->buttons_background_color;
        $applicationSettings->buttons_text_color                   = $this->buttons_text_color;
        $applicationSettings->home_section_header_background_color = $this->home_section_header_background_color;
        $applicationSettings->secondary_section_color              = $this->secondary_section_color;
        $applicationSettings->dusky_section_color                  = $this->dusky_section_color;
        $applicationSettings->loader_color                         = $this->loader_color;
        $applicationSettings->dark_background_color                = $this->dark_background_color;
        $applicationSettings->dark_section_color                   = $this->dark_section_color;
        $applicationSettings->dark_buttons_background_color        = $this->dark_buttons_background_color;
        $applicationSettings->dark_buttons_text_color              = $this->dark_buttons_text_color;
        $applicationSettings->services_style                       = $this->services_style;
        $applicationSettings->dark_loader_color                    = $this->dark_loader_color;

        $applicationSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['application-settings']);

        \Illuminate\Support\Facades\Cache::forget('application-settings');

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function remove($property, $filename)
    {
        $this->reset($property);
        $this->dispatch("filepond-reset-$property");
    }

    #[TranslatedTitle('Application Settings')]
    public function render()
    {
        return view('livewire.dashboard.application-settings');
    }
}
