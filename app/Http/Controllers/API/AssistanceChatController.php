<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rules\File;
use App\Http\Resources\AssistanceChat\MessageResource;

class AssistanceChatController extends Controller
{
    public function index()
    {
        return collectionWithAdditional(
            MessageResource::collection(
                client()
                    ->assistanceChat()
                    ->firstOrCreate()
                    ->messages()
                    ->orderByDesc('created_at')
                    ->paginate()
            )
        );
    }

    public function store(Request $request)
    {
        $data =  $request->validate([
            'content'   => [Rule::requiredIf(fn() => !$request->has('media'))],
            'media'     => [Rule::requiredIf(fn() => !$request->has('content')), 'array', 'min:1', 'max:5'],
            'media.*'   => [Rule::requiredIf(fn() => !$request->has('content')), 'file', File::types(['png', 'jpg', 'doc', 'docx', 'txt', 'pdf'])->max(1024 * 5)]
        ]);

        $client_id = client()->id;

        $data['client_id'] = $client_id;

        unset($data['media']);

        if ($request->has('media')) {
            foreach ($request->media as $medium) {
                $data['media'][] = $medium->store("assistance-chats/{$client_id}", 'public');
            }
        }

        $chat = client()
            ->assistanceChat()
            ->firstOrCreate();

        return resourceWithAdditional(
            MessageResource::make(
                tap(
                    $chat->messages()
                        ->create($data),

                    function ($message) use ($chat) {

                        once(
                            fn() =>
                            broadcast(new \App\Events\MessageSent(null, $message))
                        );

                        $chat->update([
                            'message_id'                    => $message->id,
                            'last_message_sent_at'          => now(),
                            'messages_count_dashboard'      => ($chat->messages_count_dashboard ?? 0) + 1
                        ]);
                    }
                )
            )
        );
    }
}
