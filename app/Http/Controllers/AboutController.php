<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    public function webview(\App\Models\About $about)
    {
        return view('abouts.webview', compact('about'));
    }
}
