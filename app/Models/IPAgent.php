<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class IPAgent extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /** Methods */

    public function getTimezone($ip = null): string
    {
        $timezone =  'Asia/Riyadh';

        if (App::runningInConsole()) {
            return $timezone;
        }

        if (authUser()?->timezone) {
            return authUser()?->timezone;
        }

        if (!$ip) {
            $ip = get_client_ip();
        }

        if ($ip == '127.0.0.1') {
            return $timezone;
        }

        // if (filter_var($ip, FILTER_VALIDATE_IP)) {
        //     $payload = json_encode(\Stevebauman\Location\Facades\Location::get($ip));

        //     $httpTimezone = optional(json_decode($payload))->timezone;

        //     if ($httpTimezone) {
        //         $timezone  = $httpTimezone;
        //     }
        // }

        if (authUser() and !authUser()?->timezone and isset($timezone)) {
            Model::withoutEvents(function () use ($timezone) {
                authUser()->update([
                    'timezone'  => $timezone
                ]);
            });
        }

        try {
            static::firstOrCreate(
                ['ip_address'    => $ip,],
                ['payload'       => $payload ?? json_encode([])]
            );
        } catch (\Throwable $th) {
            logger()->error($th->getMessage());
        }

        return $timezone;
    }
}
