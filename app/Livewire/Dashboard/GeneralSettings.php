<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Livewire\Attributes\TranslatedTitle;
use App\Settings\GeneralSettings as SettingsGeneralSettings;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Validate;

class GeneralSettings extends Component
{
    #[Validate]
    public $about_us_ar;

    #[Validate]
    public $about_us_en;

    #[Validate]
    public $youtube;

    #[Validate]
    public $snapchat;

    #[Validate]
    public $x;

    #[Validate]
    public $instagram;

    #[Validate]
    public $tiktok;

    public $is_english_active;

    public function save(SettingsGeneralSettings $generalSettings)
    {
        $this->validate($this->rules());

        $generalSettings->about_us_ar   = $this->about_us_ar;
        $generalSettings->about_us_en   = $this->about_us_en;
        $generalSettings->youtube       = $this->youtube;
        $generalSettings->snapchat      = $this->snapchat;
        $generalSettings->x             = $this->x;
        $generalSettings->instagram     = $this->instagram;
        $generalSettings->tiktok        = $this->tiktok;

        $generalSettings->save();

        \Spatie\ResponseCache\Facades\ResponseCache::clear(['general-settings']);

        \Illuminate\Support\Facades\Cache::forget('general-settings');

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    public function mount(SettingsGeneralSettings $generalSettings)
    {
        $this->about_us_ar                   = $generalSettings->about_us_ar;
        $this->about_us_en                   = $generalSettings->about_us_en;
        $this->youtube                       = $generalSettings->youtube;
        $this->snapchat                      = $generalSettings->snapchat;
        $this->x                             = $generalSettings->x;
        $this->instagram                     = $generalSettings->instagram;
        $this->tiktok                        = $generalSettings->tiktok;
        $this->is_english_active             = $generalSettings->is_english_active;
    }

    public function rules()
    {
        return [
            'about_us_ar'            => [
                'nullable'
            ],
            'about_us_en'            => [
                'nullable'
            ],
            'youtube'                 => [
                'nullable'
            ],
            'snapchat'                => [
                'nullable'
            ],
            'x'                       => [
                'nullable'
            ],
            'instagram'               => [
                'nullable'
            ],
            'tiktok'                  => [
                'nullable'
            ],
        ];
    }

    #[TranslatedTitle('General Settings')]
    public function render()
    {
        return view('livewire.dashboard.general-settings');
    }
}
