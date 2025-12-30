<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Spatie\ResponseCache\Facades\ResponseCache;

trait ClearsResponseCache
{
    public static function bootClearsResponseCache()
    {
        static::created(function () {
            ResponseCache::clear(static::getTags());
        });

        static::updated(function () {
            ResponseCache::clear(static::getTags());
        });

        static::deleted(function () {
            ResponseCache::clear(static::getTags());
        });
    }

    public static function getTags()
    {
        if (!property_exists(static::class, 'CACHE_TAGS')) {
            throw ValidationException::withMessages([
                'tags' => __('Class Must Have TAGS Property'),
            ]);
        }

        if (property_exists(static::class , 'LARAVEL_CACHE_KEY')) {
            Cache::forget(static::$LARAVEL_CACHE_KEY);
        }

        return static::$CACHE_TAGS;
    }
}
