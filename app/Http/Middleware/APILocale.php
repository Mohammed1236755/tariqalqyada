<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class APILocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasHeader('Accept-Language') and in_array($request->header('Accept-Language'), ['ar', 'en'])) {

            app()->setlocale(
                $request->header('Accept-Language')
            );

            if (client() and (client()->locale != $request->header('Accept-Language'))) {
                \App\Models\Client::withoutEvents(function () use ($request) {
                    client()->update([
                        'locale'    => $request->header('Accept-Language')
                    ]);
                });
            }
        }

        return $next($request);
    }
}
