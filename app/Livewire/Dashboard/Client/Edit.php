<?php

namespace App\Livewire\Dashboard\Client;

use Carbon\Carbon;
use Livewire\Component;
use App\Rules\HasTwoWords;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Traits\LivewireCrudTrait;
use Livewire\Attributes\Validate;
use App\Livewire\Attributes\TranslatedTitle;

class Edit extends Component
{
    use LivewireCrudTrait, WithFileUploads;

    public $classModel = \App\Models\Client::class;

    public \App\Models\Client $client;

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

    #[Validate]
    public $country_id;

    public $status;

    public $iso2;

    public function mount()
    {
        $this->name         = $this->client->name;
        $this->email        = $this->client->email;
        $this->phone_number = $this->client->phone_number;
        $this->gender       = $this->client->gender;
        $this->dob          = Carbon::parse($this->client->dob)->format('Y-m-d');
        $this->status       = (bool) $this->client->status;

        $this->country_id   = $this->client->country_id;
        $this->iso2         = str(\App\Models\Country::find($this->country_id)?->iso2() ?? 'sa')->lower();
    }

    public function rules()
    {
        return [
            'image'         => ['nullable', 'image', 'max:10240'],
            'name'          => ['required', new HasTwoWords],
            'email'         => ['nullable', 'email', Rule::unique('clients')->withoutTrashed()->ignore($this->client->id)],
            'phone_number'  => ['required',  Rule::unique('clients')->withoutTrashed()->ignore($this->client->id)],
            'gender'        => ['nullable'],
            'dob'           => ['nullable', 'date'],
            'country_id'    => ['required', Rule::exists('countries', 'id')],
            'status'        => ['required', 'boolean']
        ];
    }

    public function update()
    {
        $this->client->update(
            $this->validate(
                $this->rules()
            )
        );

        if ($this->image) {
            $this->client->addMediaFromString($this->image->get())
                ->usingFileName($this->image->getFilename())
                ->toMediaCollection('main');
        }

        $this->dispatch('success', message: __('Updated Successfully'), uri: $this->indexRoute);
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

    #[TranslatedTitle('Edit Client')]
    public function render()
    {
        return view('livewire.dashboard.client.edit');
    }
}
