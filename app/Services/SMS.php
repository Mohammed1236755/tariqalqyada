<?php

namespace App\Services;

use App\Settings\GeneralSettings;

class SMS
{
    public static function send($number, $message)
    {
        if (config('app.env') != 'production') {
            return;
        }

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://www.msegat.com/gw/sendsms.php');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);

        curl_setopt($ch, CURLOPT_POST, true);

        $generateSettings = app(GeneralSettings::class);

        $userName   = $generateSettings->sms_user_name;
        $userSender = $generateSettings->sms_user_sender;
        $apiKey     = $generateSettings->sms_api_key;

        $fields = <<<EOT
        {
        "userName": "{$userName}",
        "numbers": "966{$number}",
        "userSender": "{$userSender}",
        "apiKey": "{$apiKey}",
        "msg": "{$message}"
        }
        EOT;
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);

        curl_exec($ch);
        curl_getinfo($ch);
        curl_close($ch);
    }
}
