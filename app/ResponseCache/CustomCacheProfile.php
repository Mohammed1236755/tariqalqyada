<?php

namespace App\ResponseCache;

use Illuminate\Support\Facades\Auth;
use Spatie\ResponseCache\CacheProfiles\CacheAllSuccessfulGetRequests;
use Symfony\Component\HttpFoundation\Request;

class CustomCacheProfile extends CacheAllSuccessfulGetRequests
{
    public function useCacheNameSuffix(Request $request): string
    {
        return Auth::check()
            ? (string) Auth::id() . '_' . app()->getLocale()
            : app()->getLocale();
    }
}
