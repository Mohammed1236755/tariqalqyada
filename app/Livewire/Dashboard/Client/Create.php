<?php

namespace App\Livewire\Dashboard\Client;

use App\Livewire\Attributes\TranslatedTitle;
use App\Models\Country;
use App\Rules\HasTwoWords;
use App\Traits\LivewireCrudTrait;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use LivewireCrudTrait, WithFileUploads;

    public $classModel = \App\Models\Client::class;

    #[Validate]
    public $image;

    #[Validate]
    public $name;

    #[Validate]
    public $email;

    #[Validate]
    public $phone_number;

    #[Validate]
    public $gender;

    #[Validate]
    public $dob;

    public $country_id = Country::KSA;

    public $status = true;

    public $iso2;

    public function rules()
    {
        return [
            'image'         => ['nullable', 'image', 'max:10240'],
            'name'          => ['required', new HasTwoWords],
            'email'         => ['nullable', 'email', Rule::unique('clients')->withoutTrashed()],
            'phone_number'  => ['required',  Rule::unique('clients')->withoutTrashed()],
            'gender'        => ['nullable'],
            'dob'           => ['nullable', 'date'],
            'country_id'    => ['required', Rule::exists('countries', 'id')],
            'status'        => ['required', 'boolean']
        ];
    }

    public function store()
    {
        /** @var \App\Models\Client */
        $client = $this->classModel::create(
            $this->validate(
                $this->rules()
            )
        );

        if ($this->image) {
            $client->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        $this->dispatch('success', message: __('Stored Successfully'), uri: $this->indexRoute);
    }

    public function setDob($dob)
    {
        $this->dob = $dob;
    }

    public function updatedIso2($value)
    {
        if ($value) {
            $this->country_id = \App\Models\Country::where('payload->iso2',  str($value)->upper())->select('id')->first()->id;
        }
    }

    #[TranslatedTitle('Add Client')]
    public function render()
    {
        return view('livewire.dashboard.client.create');
    }
}
