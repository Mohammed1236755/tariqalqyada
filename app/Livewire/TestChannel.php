<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class TestChannel extends Component
{


    // public function getListeners()
    // {
    //     return [
    //         "echo:clients.11,.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated"  => 'notify',
    //     ];
    // }

    // #[On('echo:clients.11,MessageSent')]
    public function notify(mixed $notify)
    {
        $this->dispatch('sound');
        dd('helelo');
    }


    public function getListeners()
    {
        $client_id = \App\Models\Client::find(1)->id;

        return [
            "echo:clients.{$client_id},MessageSent" => 'notify',
        ];
    }


    public function render()
    {
        return view('livewire.test-channel');
    }
}
