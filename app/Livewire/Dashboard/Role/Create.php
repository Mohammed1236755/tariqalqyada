<?php

namespace App\Livewire\Dashboard\Role;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Permission;
use App\Traits\LivewireCrudTrait;
use App\Traits\WithTranslate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    use LivewireCrudTrait, WithTranslate;

    protected $classModel = \App\Models\Role::class;

    #[Validate]
    public $custom_name;

    #[Validate]
    public $status = true;

    public $permissionsGrouped = [];

    public $selectedPermissions = [];

    public function mount($selectedPermissions = [])
    {
        $this->permissionsGrouped = Permission::all()->groupBy('group_name')->toArray();

        $this->selectedPermissions = $selectedPermissions;
    }

    public function toggleSelectAll()
    {
        $this->selectedPermissions = collect($this->permissionsGrouped)->collapse()->pluck('id')->toArray();
    }

    public function toggleDeselectAll()
    {
        $this->selectedPermissions = [];
    }

    public function toggleGroupSelection($group)
    {
        $groupPermissions = collect($this->permissionsGrouped[$group])->pluck('id')->toArray();
        if (array_intersect($this->selectedPermissions, $groupPermissions) == $groupPermissions) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, $groupPermissions);
        } else {
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $groupPermissions));
        }
    }

    public function rules()
    {

        return [
            'custom_name.ar'  => ['required', 'max:255', Rule::unique('roles','custom_name')->using(function ($q) { $q->where('custom_name->ar', $this->custom_name['ar']); })],
            'custom_name.en'  => [requiredIfEnglishEnabled(), 'max:255', Rule::unique('roles','custom_name')->using(function ($q) { $q->where('custom_name->en', $this->custom_name['en']); })],

            'selectedPermissions'     => ['required', 'array'],
            'selectedPermissions.*'   => ['required', Rule::exists('permissions', 'id')],
        ];
    }

    public function store()
    {
        $this->validate($this->rules());
        $Role = $this->classModel::create([
            'custom_name'  => $this->custom_name,
            'name'  => $this->custom_name['ar'],
        ]);

        $Role->syncPermissions(Permission::find(collect($this->selectedPermissions)->unique()->toArray()));

        $this->pull([
            'custom_name',
            'selectedPermissions',
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Create Role')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.role.create');
    }
}
