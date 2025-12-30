<?php

use App\Http\Middleware\APILocale;
use App\Http\Response\HttpResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use \App\Http\Middleware\DashboardLivewireLayout;
use App\Http\Middleware\SetLocale;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Sentry\Laravel\Integration;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__ . '/../routes/web.php',
            __DIR__ . '/../routes/dashboard.php',
            __DIR__ . '/../routes/vue.php',
            __DIR__ . '/../routes/website.php'
        ],
        api: [
            __DIR__ . '/../routes/api.php'
        ],
        channels: __DIR__ . '/../routes/channels.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withEvents(discover: [
        __DIR__ . '/../app/Listeners',
    ])
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->trustProxies('*');

        $middleware->trustProxies(
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO |
                Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $middleware->api()->append(APILocale::class);
        $middleware->api()->append(\Illuminate\Http\Middleware\HandleCors::class);

        $middleware->web()->alias([
            'dashboard'             => DashboardLivewireLayout::class,
            'dashboard.local'       => SetLocale::class,
            'do.not.cache.response' => \Spatie\ResponseCache\Middlewares\DoNotCacheResponse::class,
            'cache.response'        => \Spatie\ResponseCache\Middlewares\CacheResponse::class,
        ]);

        $middleware->append(\RahulAlam31\LaravelAbuseIp\Middleware\AbuseIp::class);
    })
    ->booting(function () {
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function (User|Client $user, $ability) {
            if ($user instanceof \App\Models\User and $user->isSuperAdmin()) {
                return true;
            }
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {

        Integration::handles($exceptions);

        $exceptions->render(function (ValidationException $e, Request $request) {
            // incase of unit testing use default behaving.
            if (app()->runningUnitTests()) {
                if ($request->is('api/*')) {
                    return response()->json([
                        'message' => $e->getMessage(),
                        'errors'  => $e->errors(),
                    ], $e->status);
                }
            }

            // incase of api production or testing use custom validation.
            if ($request->is('api/*')) {
                $validationErrors = [];

                foreach ($e->errors() as $key => $errors) {
                    $std        = new stdClass;
                    $std->key   = $key;
                    $std->value = $errors[0];
                    array_push($validationErrors, $std);
                }

                return response()->json([
                    'status'  => false,
                    'message' => $validationErrors[0]->value,
                    'errors'  => $validationErrors,
                ], $e->status);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {

                HttpResponse::$message = __('No results');

                return response()->json([
                    'status'  => false,
                    'message' => HttpResponse::$message,
                    'reason'  => $e->getMessage(),
                ], Response::HTTP_NOT_FOUND);
            }
        });

        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status'  => false,
                    'message' => $e->getMessage(),
                ], Response::HTTP_FORBIDDEN);
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status'      => false,
                    'message'     => $e->getMessage(),
                    'status_code' => Response::HTTP_UNAUTHORIZED,
                ], Response::HTTP_UNAUTHORIZED);
            }
        });
    })->create();
