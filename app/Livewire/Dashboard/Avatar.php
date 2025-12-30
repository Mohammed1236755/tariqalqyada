<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\On;
use Livewire\Component;

class Avatar extends Component
{
    public $image;

    #[On('reload-avatar')]
    public function refreshImage()
    {
        $this->image = user()->getAvatar();
    }

    public function mount()
    {
        $this->refreshImage();
    }

    public function render()
    {
        return view('livewire.dashboard.avatar');
    }
}
