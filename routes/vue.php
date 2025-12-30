<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::prefix('api')->group(function () {



    Route::get('/translations', function () {
        return response()->json([
            'translations' => File::get(base_path('lang/ar.json'))
        ]);
    });

    Route::prefix('report')->group(function () {

        Route::get('subscriptionsDailyTrendAmount', [\App\Http\Controllers\API\Vue\ReportsController::class, 'subscriptionsDailyTrendAmount']);

        Route::get('ordersDailyTrendCount', [\App\Http\Controllers\API\Vue\ReportsController::class, 'ordersDailyTrendCount']);

        Route::get('bookingTrendTotalPrices', [\App\Http\Controllers\API\Vue\ReportsController::class, 'bookingTrendTotalPrices']);

        Route::get('bookingTrendCount', [\App\Http\Controllers\API\Vue\ReportsController::class, 'bookingTrendCount']);

        Route::get('clients', [\App\Http\Controllers\API\Vue\ReportsController::class, 'clients']);

        Route::get('bookings', [\App\Http\Controllers\API\Vue\ReportsController::class, 'bookings']);

        Route::get('bookings', [\App\Http\Controllers\API\Vue\ReportsController::class, 'bookings']);

        Route::get('orders', [\App\Http\Controllers\API\Vue\ReportsController::class, 'orders']);

        Route::get('advertisements', [\App\Http\Controllers\API\Vue\ReportsController::class, 'advertisements']);

        Route::get('places', [\App\Http\Controllers\API\Vue\ReportsController::class, 'places']);

        Route::get('points', [\App\Http\Controllers\API\Vue\ReportsController::class, 'points']);

        Route::get('subscriptions', [\App\Http\Controllers\API\Vue\ReportsController::class, 'subscriptions']);

        Route::get('get_subscriptions', [\App\Http\Controllers\API\Vue\ReportsController::class, 'getSubscriptions']);

        Route::get('get_advertisements', [\App\Http\Controllers\API\Vue\ReportsController::class, 'getAdvertisements']);

        Route::get('print', [\App\Http\Controllers\API\Vue\ReportsController::class, 'print']);

        Route::get('status', [\App\Http\Controllers\API\Vue\ReportsController::class, 'status']);

        Route::get('get_places', [\App\Http\Controllers\API\Vue\ReportsController::class, 'getPlaces']);

        Route::get('clients_must_rating', [\App\Http\Controllers\API\Vue\ReportsController::class, 'clientsMustRating']);

        Route::get('clients_must_pointing', [\App\Http\Controllers\API\Vue\ReportsController::class, 'clientsMustPointing']);

        Route::get('get_orders', [\App\Http\Controllers\API\Vue\ReportsController::class, 'getOrders']);

        Route::get('latest_subscriptions_expire', [\App\Http\Controllers\API\Vue\ReportsController::class, 'latestSubscriptionsExpire']);

        Route::get('latest_subscriptions_expired', [\App\Http\Controllers\API\Vue\ReportsController::class, 'latestSubscriptionsExpired']);
    });
});
