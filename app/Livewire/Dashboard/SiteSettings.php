<?php

namespace App\Livewire\Dashboard;

use App\Models\Icon;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Spatie\LivewireFilepond\WithFilePond;
use App\Livewire\Attributes\TranslatedTitle;
use App\Settings\SiteSettings as SettingsSiteSettings;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SiteSettings extends Component
{
    use WithFilePond {
        remove as protected WithFilePondRemove;
    }

    #[Validate]
    public $application_title;

    #[Validate]
    public $application_description;

    #[Validate]
    public $about_us_title;

    #[Validate]
    public $about_us_description;

    #[Validate]
    public $download_app_title;

    #[Validate]
    public $download_app_description;

    #[Validate]
    public $trait_title;

    #[Validate]
    public $app_store_link;

    #[Validate]
    public $google_play_link;

    public $icons = [];

    // images

    public $logo, $logo_image;

    public $app_image, $app_image_file;

    public $about_us_image, $about_us_image_file;

    public array $traits = [];

    public function mount(SettingsSiteSettings $siteSettings)
    {
        $this->application_title         = $siteSettings->application_title;
        $this->application_description   = $siteSettings->application_description;
        $this->about_us_title            = $siteSettings->about_us_title;
        $this->about_us_description      = $siteSettings->about_us_description;
        $this->download_app_description  = $siteSettings->download_app_description;
        $this->trait_title               = $siteSettings->trait_title;
        $this->app_store_link            = $siteSettings->app_store_link;
        $this->google_play_link          = $siteSettings->google_play_link;

        $this->download_app_title        = $siteSettings->download_app_title;

        $this->traits                    = $siteSettings->traits;

        $iconsIds = [];

        foreach ($this->traits as $trait) {
            $iconsIds[]  = $trait['icon'];
        }

        foreach ($iconsIds as $iconId) {
            $this->icons[] = Icon::find($iconId);
        }

        if ($siteSettings->logo and Storage::disk('public')->exists($siteSettings->logo)) {
            $this->logo_image   =  Storage::url($siteSettings->logo);
        }

        if ($siteSettings->app_image and Storage::disk('public')->exists($siteSettings->app_image)) {
            $this->app_image_file   =  Storage::url($siteSettings->app_image);
        }

        if ($siteSettings->about_us_image and Storage::disk('public')->exists($siteSettings->about_us_image)) {
            $this->about_us_image_file   =  Storage::url($siteSettings->about_us_image);
        }
    }

    public function addTrait()
    {
        $this->traits[] = [];
    }


    public function deleteTrait($index)
    {
        unset($this->traits[$index]);
    }

    public function save(SettingsSiteSettings $siteSettings)
    {
        $this->validate($this->rules());

        if ($this->logo_image instanceof TemporaryUploadedFile) {
            if ($this->logo and Storage::disk('public')->exists($this->logo)) {
                Storage::disk('public')->delete($this->logo);
            }

            $this->logo = $this->logo_image->store('upload', 'public');
            $siteSettings->logo   = $this->logo;
        }

        if ($this->app_image_file instanceof TemporaryUploadedFile) {
            if ($this->app_image and Storage::disk('public')->exists($this->app_image)) {
                Storage::disk('public')->delete($this->app_image);
            }

            $this->app_image = $this->app_image_file->store('upload', 'public');
            $siteSettings->app_image   = $this->app_image;
        }

        if ($this->about_us_image_file instanceof TemporaryUploadedFile) {
            if ($this->about_us_image and Storage::disk('public')->exists($this->about_us_image)) {
                Storage::disk('public')->delete($this->about_us_image);
            }

            $this->about_us_image = $this->about_us_image_file->store('upload', 'public');
            $siteSettings->about_us_image   = $this->about_us_image;
        }

        $siteSettings->application_title       = $this->application_title;
        $siteSettings->application_description = $this->application_description;

        $siteSettings->about_us_title           = $this->about_us_title;
        $siteSettings->about_us_description     = $this->about_us_description;

        $siteSettings->download_app_description = $this->download_app_description;
        $siteSettings->download_app_title       = $this->download_app_title;

        $siteSettings->trait_title              = $this->trait_title;

        $siteSettings->app_store_link           = $this->app_store_link;
        $siteSettings->google_play_link         = $this->google_play_link;

        $siteSettings->traits                   = $this->traits;

        $siteSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['site-settings']);

        Cache::forget('site-settings');

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function rules()
    {
        return [
            'application_title'       => ['required', 'max:255'],
            'application_description' => ['required'],

            // 'traits'

            'about_us_title'       => ['required', 'max:255'],
            'about_us_description' => ['required'],

            'download_app_description'       => ['required'],
            'trait_title'                    => ['required', 'max:255'],

            'app_store_link'                 => ['nullable', 'url'],
            'google_play_link'               => ['nullable', 'url'],

            'logo_image'                     => ['nullable', Rule::when(!is_string($this->logo_image), ['image', 'max:5120'])],

            'app_image_file'                     => ['nullable', Rule::when(!is_string($this->app_image_file), ['image', 'max:5120'])],
            'about_us_image_file'                => ['nullable', Rule::when(!is_string($this->about_us_image_file), ['image', 'max:5120'])],
        ];
    }

    public function remove($property, $filename)
    {
        $this->reset($property);
        $this->dispatch("filepond-reset-$property");
    }

    #[TranslatedTitle('Site Settings')]
    public function render()
    {
        return view('livewire.dashboard.site-settings');
    }
}
