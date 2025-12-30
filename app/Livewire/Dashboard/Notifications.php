<?php

namespace App\Livewire\Dashboard;

use App\Livewire\Attributes\TranslatedTitle;
use App\Traits\LivewireCrudTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Notifications extends Component
{
    use WithPagination, LivewireCrudTrait;

    public $classModel  = \Illuminate\Notifications\DatabaseNotification::class;


    public function mount()
    {
        $this->is_permission = false ;
    }



    public function pluckMarkAsRead()
    {
        $this->classModel::whereIn('id', $this->models)->update([
            'read_at'   => now()
        ]);

        $this->dispatch('close-modals', message: __('Updated Successfully'));

        $this->reset('models');

        $this->selectAll = false;
    }

    #[TranslatedTitle('Notifications')]
    public function render()
    {
        return view('livewire.dashboard.notifications', [
            'items' => user()->notifications()->paginate($this->per_page_select),
        ]);
    }
}
