<?php

namespace App\Livewire\Dashboard\Assistance;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\File;
use App\Livewire\Attributes\TranslatedTitle;
use App\Services\FCMService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class Chat extends Component
{
    use WithFileUploads;

    public \App\Models\Client $client;

    public $messageContent;

    public $search;

    public $clientSearch;

    public array $media = [];

    public $numberOfMessages = 30;

    public $numberofClients = 15;

    public $showMessageBox = false;

    public $client_id;

    public function setChat($client_id)
    {
        $this->client = \App\Models\Client::withTrashed()->find($client_id);

        $this->client_id = $client_id;

        if (!$this->client) {
            return;
        }

        $chat = $this->client->assistanceChat;

        if ($chat) {
            $chat->update([
                'messages_count_dashboard'  => 0,
            ]);
        }

        if (!$chat) {
            $this->client
                ->assistanceChat()
                ->create([
                    'messages_count_dashboard'  => 0,
                    'last_message_sent_at'  => now()
                ]);
        }

        $this->showMessageBox = true;

        $this->numberOfMessages = 30;

        $this->dispatch('chat-opened');

        $this->dispatch('close-modals');

        $this->dispatch('scrolldown');

        $this->pull([
            'media',
            'messageContent'
        ]);
    }

    public function mount()
    {

        $this->checkPermission();
        $this->client = new \App\Models\Client;
    }

    public function increaseNumberOfMessages()
    {
        $this->numberOfMessages = $this->numberOfMessages + 30;
    }


    public function increaseNumberOfClients()
    {
        $this->numberofClients = $this->numberofClients + 15;
    }



    public function checkPermission()
    {
        $permissionName = 'view_chat';

        if (!$this->hasPermission($permissionName)) {
            $this->dispatchFailRole($permissionName);
        }
    }

    private function determinePermissionName($modelName)
    {
        if (request()->is('*/create')) {
            return 'create_' . $modelName;
        }

        if (request()->is('*/edit')) {
            return 'edit_' . $modelName;
        }
        return $this->permission_name . '_' . $modelName ?? 'view_' . $modelName;
    }

    private function hasPermission($permissionName)
    {
        return checkPermission($permissionName);
    }

    private function dispatchFailRole($permissionName, $modelName = null)
    {

        $message = $modelName
            ? permissiondeniedMessage(__('roles_tr.permissions.' . implode('_', array_slice(explode('_', $permissionName), 0, -1))) . ' ' . __('roles_tr.' . $modelName))
            : permissiondeniedMessage();

        $this->dispatch('fail-role', message: $message);
    }

    protected function messages()
    {
        if (!$this->client->id) {
            return [];
        }

        return $this->client
            ->assistanceChat()
            ->firstOrCreate()
            ->messages()
            ->orderByDesc('created_at')
            ->take($this->numberOfMessages)
            ->get()
            ->reverse()
            ->values();
    }

    public function updatedMedia($value)
    {
        $validator = Validator::make([
            'media'             => $this->media
        ], [
            'media'          => [
                'required',
            ],
            'media.*' => [
                File::types(['png', 'jpg', 'jpeg', 'doc', 'docx', 'txt', 'pdf', 'mp4'])->max(5 * 1024)
            ]
        ]);

        if ($validator->fails()) {

            $this->media = [];

            $this->dispatch('fail', message: $validator->errors()->all()[0]);
        }
    }

    public function storeMessage()
    {
        $validator = Validator::make([
            'messageContent'    => $this->messageContent,
            'media'             => $this->media
        ], [
            'messageContent' => Rule::requiredIf(function () {
                return !count($this->media);
            }),
            'media'          => [
                Rule::requiredIf(function () {
                    return !$this->messageContent;
                }),
            ],
            'media.*' => [
                File::types(['png', 'jpg', 'doc', 'docx', 'txt', 'pdf', 'mp4'])->max(5 * 1024)
            ]
        ]);

        if ($validator->fails()) {
            return;
        }

        $chat = $this->client->assistanceChat()->firstOrCreate();

        $data = [
            'content'   => $this->messageContent,
            'chat_id'   => $chat->id,
        ];

        if (count($this->media)) {

            foreach ($this->media as $medium) {

                $date =  now()->format('Y-m-d');

                $data['media'][] = [
                    'url'           => $medium->store("assistance-chats/{$this->client?->id}/{$date}", 'public'),
                    'file_name'     => $medium->getClientOriginalName(),
                    'extension'     => $medium->extension(),
                    'mime_type'     => $medium->getMimeType(),
                    'size'          => $medium->getSize()
                ];
            }
        }

        $message = \App\Models\Mongodb\Message::create($data);

        $chat->update([
            'message_id'                => $message->id,
            'last_message_sent_at'      => now(),
            'messages_count_dashboard'  => 0,
            'messages_count_client'     => ($chat->messages_count_client ?? 0) + 1
        ]);

        once(
            fn() =>
            broadcast(new \App\Events\MessageSent($this->client->id, $message))
        );

        app(FCMService::class)->sendNotification(
            tokens: $this->client?->routeNotificationForFcm() ?? [],
            title: __('New Message'),
            body: $this->messageContent ?? __('Attachment'),
            data: [
                'model'    => 'assistance_chat',
            ]
        );

        $this->pull([
            'messageContent',
            'media'
        ]);
    }

    #[On('echo:chat,MessageSent')]
    public function notify(mixed $notify)
    {
        $this->render();

        $this->dispatch('sound');
    }

    public function deleteMedia($index)
    {
        unset($this->media[$index]);
    }

    public function clients()
    {
        return \App\Models\Client::with('country')
            ->when($this->clientSearch, function ($query) {
                $q = $this->clientSearch;
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('name', 'like', "%$q%")
                             ->orWhere('client_random_id', 'like', "%$q%");
                });

            })
            ->whereNotIn('id',   \App\Models\Mongodb\Chat::pluck('client_id'))
            ->when($this->clientSearch, function ($query) {
                $search = $this->clientSearch;


                $query->orderByRaw("
                CASE
                    WHEN name LIKE ? THEN 1
                    WHEN name LIKE ? THEN 2
                    WHEN name LIKE ? THEN 3
                    WHEN name LIKE ? THEN 4
                    ELSE 5
                END, INSTR(name, ?) ASC
            ", ["{$search}","{$search}%", "% {$search} %", "%{$search}%", $search]);
            })
            ->take($this->numberofClients)
            ->get();
    }

    public function downloadUrl($mediumUrl)
    {
        return Storage::disk('public')->download($mediumUrl);
    }

    #[TranslatedTitle('Chats')]
    public function render()
    {
        return view('livewire.dashboard.assistance.chat', [
            'chats' => \App\Models\Mongodb\Chat::with('client', 'latestMessage')
                ->when($this->search, function ($query) {
                    $query->whereIn(
                        'client_id',
                        DB::connection('mysql')
                            ->table('clients')
                            ->select('id')
                            ->whereAny(['name', 'client_random_id'], 'like',  '%' . $this->search . '%')
                            ->take(30)
                            ->pluck('id')
                            ->toArray()
                    );
                })
                ->orderByDesc('last_message_sent_at')
                ->whereNotNull('client_id')
                ->take(50)
                ->get(),

            'messages'  =>  $this->messages(),
            'clients'   => $this->clients()
        ]);
    }
}
