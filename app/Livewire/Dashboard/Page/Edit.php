<?php

namespace App\Livewire\Dashboard\Page;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Page;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    use LivewireCrudTrait, WithTranslate;

    public $classModel = \App\Models\Page::class;

    public Page $page;

    #[Validate]
    public $name;

    #[Validate]
    public $content_ar;

    #[Validate]
    public $content_en;

    public $visible;

    public function mount()
    {
        $this->name       = $this->page->getTranslations('name');

        $this->content_ar = $this->page->getTranslation('content', 'ar');

        $this->content_en = $this->page->getTranslation('content', 'en');

        $this->visible  = (bool) $this->page->visible;
    }

    public function rules()
    {
        return [
            'name.ar' => ['required', 'max:255'],
            'name.en' => [requiredIfEnglishEnabled(), 'max:255'],

            'content_ar' => ['required'],
            'content_en' => [requiredIfEnglishEnabled()],

            'visible' => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->validate($this->rules());

        $this->page->update([
            'name'      => $this->name,
            'content'   => ['ar' => $this->content_ar, 'en' => $this->content_en],
            'visible'   => $this->visible,
        ]);

        $this->pull([
            'name',
            'content_ar',
            'content_en',
        ]);

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit Page')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.page.edit');
    }
}
