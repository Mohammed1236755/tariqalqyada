<?php

namespace App\Events;

use Carbon\Carbon;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MessageSent  implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public $client_id, public $message) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        if ($this->client_id) {
            return [
                new \Illuminate\Broadcasting\Channel('clients.' . $this->client_id),
            ];
        }

        if (!$this->client_id) {
            return [
                new \Illuminate\Broadcasting\Channel('chat'),
            ];
        }
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {

        $timezone = 'Asia/Riyadh';

        if ($this->client_id) {
            $timezone = \App\Models\Client::find($this->client_id)->timezone ?? 'Asia/Riyadh';
        }

        if (now()->format('Y') == Carbon::parse($this->message->created_at)->format('Y')) {
            $formatedDate = Carbon::parse($this->message->created_at)->timezone($timezone)->locale(app()->getLocale())->translatedFormat('l,d M');
        } else {
            $formatedDate = Carbon::parse($this->message->created_at)->timezone($timezone)->locale(app()->getLocale())->translatedFormat('l,d M ,Y');
        }

        $data = [
            'id'             => $this->message->id,
            'is_for_client'  => (bool) $this->message->client_id,
            'date'           => $formatedDate,
            'time'           => Carbon::parse($this->message->created_at)->timezone($timezone)->locale(app()->getLocale())->translatedFormat('g:i A'),
            'created_at'     => Carbon::parse($this->message->created_at)->timezone($timezone)->format('Y-m-d H:m:i'),
        ];

        if (isset($this->message->content) && $this->message->content) {
            $data['content']   = $this->message->content;
        }

        if (isset($this->message->media) && $this->message->media) {
            $data['media']   = $this->message->mediaUrls();
        }

        return $data;
    }
}
