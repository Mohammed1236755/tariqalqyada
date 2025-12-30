<?php

namespace App\Livewire\Dashboard\Page;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireVisibleToggle;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination, LivewireVisibleToggle;

    public $classModel = \App\Models\Page::class;

    #[TranslatedTitle('Pages')]
    public function render()
    {
        return view('livewire.dashboard.page.index',  [
            'items' => $this->classModel::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('name->ar', 'LIKE', $this->getKeyWord())
                        ->orWhere('name->en', 'LIKE', $this->getKeyWord());
                });
            })
                ->latest('id')
                ->paginate($this->per_page_select)
        ]);
    }
}
