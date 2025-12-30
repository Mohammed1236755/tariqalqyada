<?php

namespace App\Livewire\Dashboard\Contact;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireCrudTrait, WithPagination;

    public $classModel = \App\Models\Contact::class;

    public \App\Models\Contact $contact;

    public function setContact(\App\Models\Contact $contact)
    {
        $this->contact = $contact;

        $this->contact->update([
            'seen' => true
        ]);
    }

    #[TranslatedTitle('Contacts')]
    public function render()
    {
        return view('livewire.dashboard.contact.index', [
            'items' => $this->classModel::with(['section', 'country'])
                ->where(function ($query) {
                    return $query->Where('name', 'LIKE', $this->getKeyWord())
                        ->orWhere('email', 'LIKE', $this->getKeyWord())
                        ->orWhere('phone_number', 'LIKE', $this->getKeyWord());
                })
                ->latest()
                ->paginate($this->per_page_select)
        ]);
    }
}
