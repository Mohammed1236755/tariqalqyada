<?php

namespace App\Livewire\Dashboard\Role;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Permission;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination;

    protected $classModel = \App\Models\Role::class;

    public $permissionsGrouped = [] ;


    #[TranslatedTitle('Roles')]
    public function render()
    {
        if (isset($this->model['id']) && $this->classModel::find($this->model['id'])) {

            $this->permissionsGrouped = $this->classModel::find($this->model['id'])->permissions->groupBy('group_name')->toArray();
        }
        return view('livewire.dashboard.role.index', [
            'items' => $this->classModel::when($this->keyWord, function ($query) {
                return $query->where(function ($query) {
                    return $query->where('custom_name->ar', 'LIKE', $this->getKeyWord())
                        ->orWhere('custom_name->en', 'LIKE', $this->getKeyWord());
                });
            })
                ->latest()
                ->paginate($this->per_page_select)
        ]);
    }
}
