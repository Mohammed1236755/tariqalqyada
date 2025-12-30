<?php

use App\Livewire\Site\Home;
use App\Livewire\Site\PrivacyPolicy;
use Illuminate\Support\Facades\Route;


Route::get('/webviews/services/{service}', [\App\Http\Controllers\ServiceController::class, 'webview'])->name('services.webview');

Route::get('/webviews/abouts/{about}', [\App\Http\Controllers\AboutController::class, 'webview'])->name('abouts.webview');

// Generate invoice for booking.
Route::get('/pdf/bookings/{booking:uuid}', [\App\Http\Controllers\BookingController::class, 'exportInvoice'])->name('bookings.invoice');

// Login to dashboard.
Route::get('/admin/system/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');

Route::post('/admin/system/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);

Route::get('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Reset Password.
Route::get('/password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class,  'showLinkRequestForm'])->name('password.request');

Route::post('/password/email', [\App\Http\Controllers\Auth\ForgotPasswordController::class,  'sendResetLinkEmail'])->name('password.email');

Route::get('/password/reset/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class,  'showResetForm'])->name('password.reset');

Route::post('/password/reset', [\App\Http\Controllers\Auth\ResetPasswordController::class,  'reset'])->name('password.update');

// Confirm Password.
Route::get('/password/confirm', [\App\Http\Controllers\Auth\ConfirmPasswordController::class,  'showConfirmForm'])->name('password.confirm');

Route::post('/password/confirm', [\App\Http\Controllers\Auth\ConfirmPasswordController::class,  'confirm']);

// toggle mode to dark and light mode.
Route::post('/toggle-mode', [App\Http\Controllers\HomeController::class, 'toggleMode'])->name('app.toggle-mode');

// Privacy Policy.
Route::get('/privacy-policy', PrivacyPolicy::class)->middleware('cache.response:pages')->name('privacy-policy');

// Dummy image for text editor.
Route::post('/images', [\App\Http\Controllers\ImageController::class, 'store'])->name('images.store');

Route::get('/', Home::class)->middleware('cache.response:sections,application-settings,site-settings,general-settings');
