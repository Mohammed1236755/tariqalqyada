<?php

namespace App\Models\Mongodb;

use App\Models\Client;
use Carbon\Carbon;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use MongoDB\Laravel\Relations\BelongsTo as RelationsBelongsTo;

class Message extends Model
{
    protected $guarded = [];

    protected $connection = 'mongodb';

    /** Methods */

    public function mediaUrls()
    {
        $media = [];

        if (is_array($this->media)) {
            foreach ($this->media as $medium) {
                $media[] = [
                    'url'               => Storage::disk('public')->url($medium['url']),
                    'file_name'         => $medium['file_name'],
                    'extension'         => $medium['extension'],
                    'mime_type'         => $medium['mime_type'],
                    'size'              => to_fixed($medium['size'] / 1024 / 1024),
                ];
            }
        }
        return $media;
    }

    public function hasMedia()
    {
        return (bool) count($this->media ?? []);
    }

    public function formatedDateForChat($timezone = 'Asia/Riyadh')
    {
        try {

            if (auth()->check() and user()->timezone) {
                $timezone = user()->timezone;
            } elseif (auth('client')->check() and client()->timezone) {
                $timezone = client()->timezone;
            }
        } catch (\Throwable $th) {
            Log::warning($th->getMessage());
        }

        $timestamp = Carbon::parse($this->created_at)->setTimezone($timezone);

        if ($timestamp->isToday()) {
            // Show time for today's messages
            return $timestamp->locale(app()->getLocale())->translatedFormat('h:i A'); // e.g., 02:15 PM
        } elseif ($timestamp->isYesterday()) {
            // Show "Yesterday" for messages from yesterday
            return __('Yesterday at') . ' ' . $timestamp->locale(app()->getLocale())->translatedFormat('h:i A');
        } elseif ($timestamp->isCurrentYear()) {
            // Show date and time for messages from this year
            return $timestamp->locale(app()->getLocale())->translatedFormat('d M h:i A'); // e.g., Oct 25 at 02:15 PM
        } else {
            // Show full date and time for older messages
            return $timestamp->locale(app()->getLocale())->translatedFormat('d M, Y h:i A'); // e.g., Oct 25, 2022 at 02:15 PM
        }
    }

    /** Relations */

    public function client(): BelongsTo
    {
        return $this->setConnection('mysql')->belongsTo(Client::class);
    }

    public function chat(): RelationsBelongsTo
    {
        return $this->belongsTo(Chat::class);
    }
}
