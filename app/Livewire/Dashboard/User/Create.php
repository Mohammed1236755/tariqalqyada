<?php

namespace App\Livewire\Dashboard\User;

use App\Enums\Gender;
use App\Livewire\Attributes\TranslatedTitle;
use App\Mail\SendInviteMail;
use App\Models\Role;
use App\Traits\LivewireCrudTrait;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Create extends Component
{
    use LivewireCrudTrait;

    protected $classModel = \App\Models\User::class;

    #[Validate]
    public $name;

    #[Validate]
    public $email;


    #[Validate]
    public $role_id;

    public $gender = Gender::MALE;

    #[Validate]
    public $password;

    #[Validate]
    public $password_confirmation;

    #[Validate]
    public $status = true;


    #[Validate]
    public $send_to_email = false;

    public function rules()
    {

        $roles = [
            'name'          => ['required', 'min:3', 'max:255'],
            'role_id'       => ['required'],
            'gender'       => ['required'],
            'email'         => ['required', 'min:3', 'max:255', 'email', Rule::unique('users')->withoutTrashed()],
            'status'        => ['required', 'boolean'],
            'password'        => ['nullable'],
            'send_to_email'        => ['required', 'boolean'],
        ];
        if (!$this->send_to_email || !empty($this->password)) {
            $roles['password'] = ['required_if:send_to_email,1', Password::default()->min(6), 'confirmed'];
        }
        return $roles;
    }

    public function store()
    {
        if ($this->send_to_email && empty($this->password)) {
            $this->password = Str::password(
                length: 12,      // Length of the password
                letters: true,   // Include letters
                numbers: true,   // Include numbers
                symbols: true,   // Include symbols
            );
        }

        $user = $this->classModel::create(
            $this->validate($this->rules())
        );

        $user->syncRoles([Role::find($this->role_id)]);

        if ($this->send_to_email == true) {
            Mail::to($this->email)->send(new SendInviteMail($this->email,$this->password));
        }
        $this->pull([
            'name',
            'email',
            'password',
            'send_to_email',
            'password_confirmation'
        ]);

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    #[TranslatedTitle('Create User')]
    public function render()
    {

        return view('livewire.dashboard.user.create', [
            'roles'   => \App\Models\Role::orderBy('id')
                ->get(),

        ]);
    }
}
