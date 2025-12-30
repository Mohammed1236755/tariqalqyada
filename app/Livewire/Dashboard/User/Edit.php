<?php

namespace App\Livewire\Dashboard\User;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Role;
use App\Traits\LivewireCrudTrait;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    use LivewireCrudTrait;

    protected $classModel = \App\Models\User::class;

    public \App\Models\User $user;

    #[Validate]
    public $name;

    #[Validate]
    public $email;

    #[Validate]
    public $password;



    #[Validate]
    public $role_id;

    #[Validate]
    public $password_confirmation;

    #[Validate]
    public $status;

    public function mount()
    {
        $this->name   = $this->user->name;
        $this->role_id   = $this->user->getFirstRole() ?  $this->user->getFirstRole()->id  : null;
        $this->email  = $this->user->email;
        $this->status = (bool) $this->user->status;
    }

    public function rules()
    {
        return [
            'name'          => ['required', 'min:3', 'max:255'],
            'role_id'       => ['required'],
            'email'         => ['required', 'min:3', 'max:255', 'email', Rule::unique('users')->withoutTrashed()->ignore($this->user->id)],
            'password'      => ['nullable', Password::default()->min(6), 'confirmed'],
            'status'        => ['required', 'boolean'],
        ];
    }

    public function update()
    {
        $data = $this->validate($this->rules());

        if (!$data['password']) {
            unset($data['password']);
        }

        $this->user->update(
            $data
        );

        $this->user->syncRoles([Role::find($this->role_id)]);

        $this->pull([
            'name',
            'email',
            'password',
            'password_confirmation'
        ]);

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Edit User')]
    public function render()
    {
        return view('livewire.dashboard.user.edit', [
            'roles'   => \App\Models\Role::orderBy('id')
                ->get(),

        ]);
    }
}
