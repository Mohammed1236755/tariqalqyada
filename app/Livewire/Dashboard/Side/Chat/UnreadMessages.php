<?php

namespace App\Livewire\Dashboard\Side\Chat;

use Livewire\Attributes\On;
use Livewire\Component;

class UnreadMessages extends Component
{
    #[On('echo:chat,MessageSent')]
    public function notify(mixed $notify)
    {
        $this->render();
    }

    #[On('chat-opened')] 
    public function chatOpened()
    {
        $this->render();
    }

    public function render()
    {
        return view('livewire.dashboard.side.chat.unread-messages');
    }
}
