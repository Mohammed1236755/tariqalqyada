<?php

namespace App\Http\Controllers;

class ServiceController extends Controller
{
    public function webview(\App\Models\Service $service)
    {
        return view('services.webview', compact('service'));
    }
}
