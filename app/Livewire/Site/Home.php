<?php

namespace App\Livewire\Site;

use Livewire\Component;
use App\Models\Contact;
use App\Rules\HasTwoWords;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;

class Home extends Component
{
    #[Validate]
    public $name;

    #[Validate]
    public $email;

    #[Validate]
    public $phone_number;

    #[Validate]
    public $message;

    #[Validate]
    public $section_id;

    #[Validate]
    public $country_id;

    public $sections = [];

    public $countries = [];

    public function mount()
    {
        $this->sections = getSections();
        
        $this->countries = getCountries();

        if (!count($this->countries)) {
            $this->country_id = \App\Models\Country::KSA;
        }
    }

    public function rules()
    {
        return [
            'name'              => ['required', new HasTwoWords, 'max:255'],
            'email'             => ['required', 'email', 'max:255'],
            'phone_number'      => ['required'],
            'message'           => ['required'],
            'section_id'        => ['required', Rule::exists('sections', 'id')->withoutTrashed()],
            'country_id'        => ['required', Rule::exists('countries', 'id')->withoutTrashed()],
        ];
    }

    public function saveContact()
    {
        Contact::create($this->validate($this->rules()));

        $this->pull([
            'name',
            'email',
            'phone_number',
            'message',
            'section_id',
            'country_id'
        ]);

        $this->dispatch('sent-successfully');
    }
    public function render()
    {
        return view('livewire.site.home');
    }
}
