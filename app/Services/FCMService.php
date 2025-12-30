<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\FcmOptions;

class FCMService
{
    protected $messaging;

    public function __construct()
    {
        $firebase = (new Factory)
            ->withServiceAccount(config_path('firebase-adminsdk.json'));

        $this->messaging = $firebase->createMessaging();
    }

    public function sendNotification(array $tokens, string $title, string $body, array $data = [])
    {
        $notification = [
            'title' => $title,
            'body' => $body,
        ];

        $message = CloudMessage::new()
            ->withNotification($notification)
            ->withDefaultSounds()
            ->withData($data);

        if (isset($data['badge'])) {
            $message = $message
                ->withApnsConfig(
                    ApnsConfig::new()
                        ->withBadge($data['badge'])
                        ->withDefaultSound()
                );
        }

        foreach ($tokens as $token) {
            try {
                $this->messaging->send($message->withChangedTarget('token', $token));
                Log::info('send fcm to token: ' . $token);
            } catch (\Throwable $th) {
                Log::error('failed to send fcm to this token: ' . $token);
            }
        }
    }

    public function sendToTopic(string $topic, string $title, string $body, array $data = [],  null|string $imageUrl = null)
    {
        $notification = [
            'title' => $title,
            'body' => $body,
        ];
        FcmOptions::create();
        $message = CloudMessage::new()
            ->withNotification($notification)
            ->withData($data)
            ->withChangedTarget('topic', $topic)
            ->withDefaultSounds();

        if ($imageUrl) {
            $message = $message
                ->withAndroidConfig([
                    'notification' => [
                        'image' => $imageUrl,
                    ],
                ])
                ->withApnsConfig([
                    'payload' => [
                        'aps' => [
                            'mutable-content' => 1,
                        ],
                    ],
                    'fcm_options' => [
                        'image' => $imageUrl,
                    ],
                ]);
        }

        return $this->messaging->send($message);
    }
}
