<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\About\GeneralResource as AboutResource;

/**
 * @tags About
 */
class AboutController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:abouts');
    }

    
    /**
     * All active and ordered About without pagination.
     * 
     * @unauthenticated
     * 
     * @return AboutResource[]
     *     
     */
    public function __invoke()
    {
        return collectionWithAdditional(
            AboutResource::collection(
                \App\Models\About::active()
                    ->orderBy('order')
                    ->get()
            )
        );
    }
}
