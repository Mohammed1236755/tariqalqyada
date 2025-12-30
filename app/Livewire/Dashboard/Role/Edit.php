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

class Edit extends Component
{
    use LivewireCrudTrait, WithTranslate;

    protected $classModel = \App\Models\Role::class;

    public \App\Models\Role $role;

    #[Validate]
    public $custom_name = [];

    #[Validate]
    public $status = true;

    public $permissionsGrouped = [];

    public $selectedPermissions = [];

    public function mount($selectedPermissions = [])
    {
        $this->custom_name = $this->role->getTranslations('custom_name');

        $this->status    = (bool) $this->role->status;

        $this->permissionsGrouped = Permission::all()->groupBy('group_name')->toArray();

        $this->selectedPermissions = $this->role->permissions->pluck('id')->toArray();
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
            'custom_name.ar'  => ['required', 'max:255', Rule::unique('roles','custom_name')->using(function ($q) { $q->where('custom_name->ar', $this->custom_name['ar']); })->ignore($this->role->id)],
            'custom_name.en'  => [requiredIfEnglishEnabled(), 'max:255', Rule::unique('roles','custom_name')->using(function ($q) { $q->where('custom_name->en', isset($this->custom_name['en']) ? $this->custom_name['en'] : $this->custom_name['ar']); })->ignore($this->role->id)],
            'selectedPermissions'   => ['required', 'array', 'min:1'],
        ];
    }

    public function update()
    {

        $this->validate($this->rules(), [
            'selectedPermissions.required' => 'يجب اختيار صلاحية واحدة علي الاقل',
            'selectedPermissions.*.required' => 'يجب اختيار صلاحية واحدة علي الاقل'
        ]);

        $this->role->update([
            'custom_name'  => $this->custom_name,
            'name'         => $this->custom_name['ar'],
        ]);


        $this->role->syncPermissions(Permission::find(collect($this->selectedPermissions)->unique()->toArray()));

        $this->pull([
            'custom_name',
            'selectedPermissions',
        ]);

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit Role')]
    public function render()
    {
        $this->sendErrors();

        return view('livewire.dashboard.role.edit');
    }
}
