<?php

namespace App\Livewire\Dashboard\About;

use App\Livewire\Attributes\TranslatedTitle;
use App\Settings\GeneralSettings;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Edit extends Component
{
    use LivewireCrudTrait, WithPagination, WithTranslate, WithFileUploads;

    public $classModel = \App\Models\About::class;

    public \App\Models\About $about;

    #[Validate]
    public $name;

    #[Validate]
    public $content_ar;

    #[Validate]
    public $content_en;

    #[Validate]
    public $image;

    public $visible;

    public bool $is_english_active;

    public function mount()
    {
        $this->name = $this->about->getTranslations('name');

        $this->content_ar      = $this->about->getTranslation('content', 'ar');
        $this->content_en      = $this->about->getTranslation('content', 'en');

        $this->is_english_active = (bool) app(GeneralSettings::class)->is_english_active;

        $this->visible = (bool) $this->about->visible;
    }

    public function rules()
    {
        return [
            'name.ar' => ['required', 'max:255'],
            'name.en' => [requiredIfEnglishEnabled(), 'max:255'],

            'image'   => ['nullable', 'image', 'max:10240'],

            'content_ar' => ['required'],
            'content_en' => [requiredIfEnglishEnabled()],

            'visible' => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->validate($this->rules());
        
        $this->about->update([
            'name'      => $this->name,
            'content'   => [
                'ar' => $this->content_ar,
                'en' => $this->content_en,
            ],
            'visible'   => $this->visible
        ]);

        if ($this->image) {
            $this->about->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }


        $this->pull('name');

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit About')]
    public function render()
    {
        $this->sendErrors();
        
        return view('livewire.dashboard.about.edit');
    }
}
