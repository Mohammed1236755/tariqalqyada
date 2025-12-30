<?php

namespace App\Livewire\Dashboard\Section;

use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireSortableTrait;
use App\Traits\LivewireVisibleToggle;
use App\Livewire\Attributes\TranslatedTitle;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait, LivewireSortableTrait, LivewireVisibleToggle;

    public $classModel = \App\Models\Section::class;

    #[TranslatedTitle('Sections')]
    public function render()
    {
        return view('livewire.dashboard.section.index', [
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
