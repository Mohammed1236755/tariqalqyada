<?php

namespace App\Livewire\Dashboard\About;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireSortableTrait;
use App\Traits\LivewireVisibleToggle;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination, LivewireSortableTrait, LivewireVisibleToggle;

    public $classModel = \App\Models\About::class;

    #[TranslatedTitle('Abouts')]
    public function render()
    {
        return view('livewire.dashboard.about.index', [
            'items' => $this->classModel::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('name->ar', 'LIKE', $this->getKeyWord())
                        ->orWhere('name->en', 'LIKE', $this->getKeyWord());
                });
            })
                ->orderBy('order')
                ->paginate($this->per_page_select)
        ]);
    }
}
