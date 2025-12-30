<?php

namespace App\Livewire\Dashboard\ServiceCategory;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    use LivewireCrudTrait, WithTranslate;

    public $classModel = \App\Models\ServiceCategory::class;

    public \App\Models\ServiceCategory $category;

    #[Validate]
    public $name;

    public $visible;

    public $is_english_active;

    public function mount()
    {
        $this->is_english_active   = (bool) generalSettings()->is_english_active;

        $this->name                = $this->category->getTranslations('name');

        $this->visible             = (bool) $this->category->visible;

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
        $this->category->update(
            $this->validate($this->rules())
        );

        $this->pull('name');

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit ServiceCategory')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.service_category.edit');
    }
}
