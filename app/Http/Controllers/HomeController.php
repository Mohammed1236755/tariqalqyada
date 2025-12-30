<?php

namespace App\Http\Controllers;

use App\Models\Icon;
use Illuminate\Http\Request;
use App\Services\ClientSearchService;

class HomeController extends Controller
{
    public function toggleMode(Request $request)
    {
        return \response()->json(['dark_mode_enabled_flag' => toggleMode($request)]);
    }

    public function logout(Request $request)
    {
        auth()->logout();

        return to_route('login');
    }

    public function swichLanguage($locale)
    {
        if (!in_array($locale, ['en', 'ar'])) {
            $locale = 'ar';
        }

        app()->setLocale($locale);

        session(['locale' => $locale]);

        return back();
    }

    public function clientSearch(Request $request)
    {
        return app(ClientSearchService::class)->searchClients($request->search);
    }

    public function iconSearch(Request $request)
    {
        return Icon::when($request->search, fn($builder) => $builder->whereAny(['filename', 'path'], 'LIKE', "%{$request->search}%"))
            ->select(['id', 'filename', 'path'])
            ->paginate(50);
    }
}
