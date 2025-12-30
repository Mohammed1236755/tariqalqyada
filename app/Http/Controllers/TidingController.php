<?php

namespace App\Http\Controllers;

class TidingController extends Controller
{
    public function webview(\App\Models\Tiding $tiding)
    {
        return view('tidings.webview', compact('tiding'));
    }
}
