<?php

namespace App\Http\Controllers;

class ImageController extends Controller
{
    public function store()
    {
        $image = \App\Models\Image::create();

        $image->addMediaFromRequest('upload')->toMediaCollection('main');

        return response()->json([
            'url' => $image->image(),
        ]);
    }
}
