<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\Section\GeneralResource as SectionResource;

class SectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.response:sections');
    }

    public function index()
    {
        return collectionWithAdditional(
            SectionResource::collection(
                \App\Models\Section::active()
                    ->orderBy('order')
                    ->get()
            )
        );
    }
}
