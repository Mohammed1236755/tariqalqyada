<?php

namespace App\Livewire\Dashboard\ServiceCategory;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    use LivewireCrudTrait, WithTranslate;

    public $classModel = \App\Models\ServiceCategory::class;

    #[Validate]
    public $name;

    public $visible = true;

    public $is_english_active;

    public function mount()
    {
        $this->is_english_active = (bool) generalSettings()->is_english_active;
    }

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
        $category = $this->classModel::create(
            $this->validate($this->rules())
        );


        $this->pull('name');

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }


    #[TranslatedTitle('Create ServiceCategory')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.service_category.create');
    }
}
