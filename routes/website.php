<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::prefix('api/website')->group(function () {

    // Initialization
    // Route::get('/initialization', \App\Http\Controllers\API\InitializationController::class);

    // Places
    // Route::get('/places/home', [\App\Http\Controllers\API\PlaceController::class, 'home']);

    // Route::get('/places', [\App\Http\Controllers\API\PlaceController::class, 'index']);

    // Route::get('/places/{place}', [\App\Http\Controllers\API\PlaceController::class, 'show']);

    // Route::post('/places/{place}/ratings', [\App\Http\Controllers\API\PlaceController::class, 'storeRating'])->middleware('auth:sanctum');

    // Route::get('/places/{place}/ratings', [\App\Http\Controllers\API\PlaceController::class, 'getRating']);


    // //
    // Route::get('/clients/{client}/ratings', [\App\Http\Controllers\API\PlaceController::class, 'getRatingByClient']);

    // //
    // Route::get('/place-categories', [\App\Http\Controllers\API\PlaceCategoryController::class, 'index']);

    // Route::get('/place-categories/{category}/subcategories', [\App\Http\Controllers\API\PlaceCategoryController::class, 'subcategories']);

    // Route::get('/place-categories/{category}/sub-subcategories', [\App\Http\Controllers\API\PlaceCategoryController::class, 'subSubcategories']);


    // //
    // Route::get('/ratings', [\App\Http\Controllers\API\RatingController::class, 'index']);

    // Route::post('/ratings/{rating}/toggle-likes', [\App\Http\Controllers\API\RatingController::class, 'toggleLikes'])->middleware('auth:sanctum');

    // Route::match(['put', 'patch'], '/ratings/{rating}/update', [\App\Http\Controllers\API\RatingController::class, 'editRating'])->middleware('auth:sanctum');

    // Route::delete('/ratings/{rating}', [\App\Http\Controllers\API\RatingController::class, 'delete'])->middleware('auth:sanctum');

    // Route::post('/ratings/{rating}/complaints', [\App\Http\Controllers\API\RatingController::class, 'storeComplaint'])->middleware('auth:sanctum');
});
