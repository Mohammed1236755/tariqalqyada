<?php

namespace App\Livewire\Dashboard\Service;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use App\Traits\LivewireSortableTrait;
use App\Traits\LivewireVisibleToggle;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireCrudTrait, LivewireSortableTrait, LivewireVisibleToggle;

    public $classModel = \App\Models\Service::class;

    #[TranslatedTitle('Services')]
    public function render()
    {
        return view('livewire.dashboard.service.index', [
            'items' => $this->classModel::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('name->ar', 'LIKE', $this->getKeyWord())
                        ->orWhere('name->en', 'LIKE', $this->getKeyWord());
                });
            })
                ->select(['id', 'has_time_options', 'schedule_type', 'created_at', 'visible', 'name'])
                ->orderBy('order')
                ->paginate($this->per_page_select)
        ]);
    }
}
