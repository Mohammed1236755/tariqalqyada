<?php

namespace App\Livewire\Dashboard\Section;

use App\Models\Section;
use Livewire\Component;
use App\Traits\WithTranslate;
use App\Traits\LivewireCrudTrait;
use Livewire\Attributes\Validate;
use App\Livewire\Attributes\TranslatedTitle;

class Create extends Component
{
    use LivewireCrudTrait, WithTranslate;

    public $classModel = \App\Models\Section::class;

    #[Validate]
    public $name;

    public $visible = true;

    public function rules()
    {
        return [
            'name.ar' => ['required', 'max:255'],
            'name.en' => [requiredIfEnglishEnabled(), 'max:255'],

            'visible' => ['required', 'boolean']
        ];
    }

    public function store()
    {
        $this->classModel::create(
            $this->validate($this->rules())
        );

        $this->pull('name');

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }


    #[TranslatedTitle('Create Section')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.section.create');
    }
}
