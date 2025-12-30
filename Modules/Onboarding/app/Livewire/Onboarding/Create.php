<?php

namespace Modules\Onboarding\Livewire\Onboarding;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use LivewireCrudTrait, WithFileUploads, WithTranslate;

    public $classModel = \Modules\Onboarding\Models\Onboarding::class;

    #[Validate]
    public $image;

    #[Validate]
    public $description;

    public $visible = true;

    public function rules()
    {
        return [
            'description.ar' => ['required'],

            'description.en' => [requiredIfEnglishEnabled()],

            'image'   => ['required', 'image', 'max:10240'],

            'visible' => ['required', 'boolean']
        ];
    }

    public function store()
    {
        $onboarding = $this->classModel::create(
            $this->validate(
                $this->rules()
            )
        );

        $onboarding->addMediaFromString($this->image->get())
            ->usingFileName($this->image->getFilename())
            ->toMediaCollection('main');

        $this->pull([
            'description'
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Create Onboarding')]
    public function render()
    {
        $this->sendErrors();

        return view('onboarding::livewire.onboarding.create');
    }
}
