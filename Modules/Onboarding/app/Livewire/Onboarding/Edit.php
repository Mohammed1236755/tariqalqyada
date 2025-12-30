<?php

namespace Modules\Onboarding\Livewire\Onboarding;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Onboarding\Models\Onboarding;

class Edit extends Component
{
    use LivewireCrudTrait, WithFileUploads, WithTranslate;

    public $classModel = Onboarding::class;

    public \Modules\Onboarding\Models\Onboarding $onboarding;

    #[Validate]
    public $image;

    #[Validate]
    public $description;

    public $visible;

    public function mount()
    {
        $this->description = $this->onboarding->getTranslations('description');

        $this->visible = (bool) $this->onboarding->visible;
    }

    public function rules()
    {
        return [
            'description.ar' => ['required'],

            'description.en' => [requiredIfEnglishEnabled()],

            'image'   => ['nullable', 'image', 'max:10240'],

            'visible' => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->onboarding->update(
            $this->validate(
                $this->rules()
            )
        );

        if ($this->image) {
            $this->onboarding->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        $this->pull([
            'description'
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit Onboarding')]
    public function render()
    {
        $this->sendErrors();
        
        return view('onboarding::livewire.onboarding.edit');
    }
}
