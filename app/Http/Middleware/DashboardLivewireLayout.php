<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class DashboardLivewireLayout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Config::set('livewire.layout', 'components.layouts.dashboard');

        if (auth()->check() and !(bool)user()->status) {
            auth()->logout();
            return to_route('login');
        }

        return $next($request);
    }
}
