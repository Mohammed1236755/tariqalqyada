<?php

namespace App\Livewire\Dashboard\About;

use Livewire\Component;
use App\Traits\WithTranslate;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Settings\GeneralSettings;
use App\Traits\LivewireCrudTrait;
use Livewire\Attributes\Validate;
use App\Livewire\Attributes\TranslatedTitle;

class Create extends Component
{
    use LivewireCrudTrait, WithPagination, WithTranslate, WithFileUploads;

    public $classModel = \App\Models\About::class;

    #[Validate]
    public $name;

    #[Validate]
    public $content_ar;

    #[Validate]
    public $content_en;

    #[Validate]
    public $image;

    public $visible = true;

    public bool $is_english_active;

    public function mount()
    {
        $this->is_english_active = (bool) app(GeneralSettings::class)->is_english_active;
    }

    public function rules()
    {
        return [
            'name.ar' => ['required', 'max:255'],
            'name.en' => [requiredIfEnglishEnabled(), 'max:255'],

            'image'   => ['required', 'image', 'max:10240'],

            'content_ar' => ['required'],
            'content_en' => [requiredIfEnglishEnabled()],

            'visible' => ['required', 'boolean']
        ];
    }

    public function store()
    {
        $this->validate($this->rules());

        $model = $this->classModel::create([
            'name'      => $this->name,
            'content'   => [
                'ar' => $this->content_ar,
                'en' => $this->content_en,
            ],
            'visible'   => $this->visible
        ]);

        $model->addMediaFromString($this->image->get())
            ->usingFileName($this->image->getFilename())
            ->toMediaCollection('main');


        $this->pull('name');

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Create About')]
    public function render()
    {
        $this->sendErrors();
        return view('livewire.dashboard.about.create');
    }
}
