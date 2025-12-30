<?php

use Illuminate\Support\Facades\Route;

// Auth.
Route::post('/login-face-id', [\App\Http\Controllers\API\AuthController::class, 'loginFaceId']);

Route::post('/socialite', [\App\Http\Controllers\API\AuthController::class, 'socialite']);

Route::post('/login', [\App\Http\Controllers\API\AuthController::class, 'login']);

Route::post('/verify', [\App\Http\Controllers\API\AuthController::class, 'verify']);

Route::post('/login/global',  [\App\Http\Controllers\API\AuthController::class, 'LoginEmail']);

Route::post('/resend', [\App\Http\Controllers\API\AuthController::class, 'resend']);

// Abouts.
Route::get('/abouts', \App\Http\Controllers\API\AboutController::class);

// Fcm.
Route::post('/fcms', [\App\Http\Controllers\API\FCMController::class, 'store']);

// Countries.
Route::get('/countries', [\App\Http\Controllers\API\CountryController::class, 'index']);

Route::get('/countries/{country}/cities', [\App\Http\Controllers\API\CountryController::class, 'cities']);

// Cities (only ksa cities).
Route::get('/cities', [\App\Http\Controllers\API\CityController::class, 'index']);

// Sections.
Route::get('/sections', [\App\Http\Controllers\API\SectionController::class, 'index']);

// Contact us.
Route::post('/contacts', [\App\Http\Controllers\API\ContactController::class, 'store']);

// Home.
Route::get('/home', \App\Http\Controllers\API\HomeController::class);

// Initialization
Route::get('/initialization', \App\Http\Controllers\API\InitializationController::class);

// Service Categories.
Route::get('/service-categories', [\App\Http\Controllers\API\ServiceCategoryController::class, 'index']);

Route::get('/service-categories/{serviceCategory}/services', [\App\Http\Controllers\API\ServiceCategoryController::class, 'services']);

Route::middleware('auth:sanctum')->group(function () {

    Route::delete('/logout', [\App\Http\Controllers\API\AuthController::class, 'logout']);

    Route::match(['put', 'patch'], '/enter-name',  [\App\Http\Controllers\API\AuthController::class, 'enterName']);

    Route::match(['put', 'patch'], '/enter-name-phone-number',  [\App\Http\Controllers\API\AuthController::class, 'enterNameAndPhoneNumber']);

    // Profile.
    Route::controller(\App\Http\Controllers\API\ProfileController::class)
        ->group(function () {

            Route::get('/profile', 'showProfile');

            Route::delete('/delete-account', 'deleteAccount');

            Route::get('/could-delete-account', 'couldDeleteAcount');

            Route::post('/profile', 'updateProfile');

            Route::match(['patch', 'put'], '/profile-confirmation ', 'profileConfirmation');

            /** @deprecated */
            Route::match(['patch', 'put'], '/phone-number', 'changePhoneNumber');

            Route::match(['patch', 'put'], '/change-password', 'changePassword');
        });

    Route::controller(\App\Http\Controllers\API\ServiceController::class)
        ->group(function () {

            Route::get('/services', 'index')->withoutMiddleware(['auth:sanctum']);

            Route::get('/services/get-available-times/{service}', 'getAvailableTimes')->withoutMiddleware(['auth:sanctum']);

            Route::get('/services/{service}', 'show')->withoutMiddleware(['auth:sanctum']);
        });

    Route::controller(\App\Http\Controllers\API\BookingController::class)
        ->group(function () {

            Route::get('/bookings/coupons/{code}', 'checkCoupon');

            Route::get('/bookings', 'index');

            Route::get('/bookings/{booking}', 'show');

            Route::post('/bookings/store-data',  'storeData');

            Route::post('/bookings/last-step', 'store');

            Route::match(['get', 'post'], '/bookings/moyasar/{payment_id}',  'moyasarVerify');

            Route::match(['get', 'post'], '/bookings/tabby/{payment_id}',  'tabbyVerify');

            Route::match(['get', 'post'], '/bookings/tamara/{booking}/checkout',  'handleTamaraCheckout');

            Route::match(['get', 'post'], '/bookings/tamara/{booking}',  'tamaraVerify');

            Route::match(['get', 'post'], '/bookings/wallet/{booking}',  'walletVerify');

            Route::match(['get', 'post'], '/bookings/bank_transfer/{booking}',  'bankTransferVerify');
        });

    // Wallet.
    Route::controller(\App\Http\Controllers\API\WalletController::class)
        ->group(function () {

            Route::get('/wallet', 'wallet');

            Route::get('/wallet/packages', 'packages')->withoutMiddleware('auth:sanctum');

            Route::post('/wallet/charge', 'charge');

            Route::match(['get', 'post'], '/wallet/moyasar/{payment_id}', 'moyasarVerify');

            Route::get('/wallet/transactions', 'transactions');
        });

    // Alerts
    Route::get('/alerts', [\App\Http\Controllers\API\AlertController::class, 'index']);

    Route::match(['put', 'patch'], '/alerts/{alert}/markAsRead', [\App\Http\Controllers\API\AlertController::class, 'markAsRead']);


    // Assistance Chat
    Route::get('/assistance/messages', [\App\Http\Controllers\API\AssistanceChatController::class, 'index']);

    Route::post('/assistance/messages', [\App\Http\Controllers\API\AssistanceChatController::class, 'store']);
});
