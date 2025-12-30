<?php

use Illuminate\Support\Facades\Route;
use Modules\Banner\Livewire\Banner\Index as BannerIndex;

Route::middleware(['auth', 'dashboard', 'dashboard.local'])
    ->group(function () {
        Route::get('banners', BannerIndex::class)->name('banners.index');
    });
