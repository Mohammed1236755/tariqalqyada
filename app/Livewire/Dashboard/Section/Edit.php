<?php

namespace App\Livewire\Dashboard\Section;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    use LivewireCrudTrait, WithTranslate;

    public $classModel = \App\Models\Section::class;

    public \App\Models\Section $section;

    #[Validate]
    public $name;

    public $visible;

    public function mount()
    {
        $this->name     = $this->section->getTranslations('name');

        $this->visible  = (bool) $this->section->visible;
    }

    public function rules()
    {
        return [
            'name.ar' => ['required', 'max:255'],
            'name.en' => [requiredIfEnglishEnabled(), 'max:255'],

            'visible' => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->section->update(
            $this->validate($this->rules())
        );

        $this->pull('name');

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit Section')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.section.edit');
    }
}
