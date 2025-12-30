<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Illuminate\Notifications\DatabaseNotification;

class NotificationsSection extends Component
{
    protected $listeners = ['refreshComponent' => '$refresh'];

    public $showCount = 15;

    public $showLoader = false;

    public function markAsRead(DatabaseNotification $notification)
    {
        $notification->markAsRead();
    }

    public function markAsReadAndDownloadFile(DatabaseNotification $notification)
    {
        $notification->markAsRead();

        try {
            return response()->download(public_path('storage/csv_exports/' . $notification->data['file_path']))->deleteFileAfterSend();
        } catch (\Throwable $th) {
            $this->dispatch('fail', message: __('The File has been downloaded.'));
        }
    }

    public function loadMore()
    {
        $this->showCount = $this->showCount + 15;

        $this->showLoader = false;
    }

    public function getListeners()
    {
        $user = user();

        return [
            "echo-private:users.{$user->id},.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated"  => 'notify',
        ];
    }

    public function notify(mixed $notify)
    {
        $this->render();

        $this->dispatch('sound');
    }

    public function render()
    {
        return view('livewire.dashboard.notifications-section', [
            'notifications' => getNotifications($this->showCount),
        ]);
    }
}
