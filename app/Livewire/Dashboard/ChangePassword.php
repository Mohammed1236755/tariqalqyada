<?php

namespace App\Livewire\Dashboard;

use App\Livewire\Attributes\TranslatedTitle;
use App\Rules\SamePassword;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ChangePassword extends Component
{
    #[Validate]
    public $old_password;

    #[Validate]
    public $password;

    #[Validate]
    public $password_confirmation;

    public function rules()
    {
        return [
            'old_password'  => [
                'required', new SamePassword()
            ],
            'password'      => [
                'required', Password::default()->min(6), 'confirmed'
            ],
        ];
    }

    public function save()
    {
        $this->validate($this->rules());

        user()->update([
            'password'  => $this->password
        ]);

        $this->pull();

        $this->dispatch('success', message: __('Updated Successfully'));
    }

    #[TranslatedTitle('Change Password')]
    public function render()
    {
        return view('livewire.dashboard.change-password');
    }
}
