<?php

use Illuminate\Support\Facades\Route;

use Modules\Onboarding\Livewire\Onboarding\{
    Index as OnboardingIndex,
    Create as OnboardingCreate,
    Edit as OnboardingEdit
};

Route::middleware(['auth', 'dashboard', 'dashboard.local'])
    ->group(function () {
        Route::get('/onboardings', OnboardingIndex::class)->name('onboardings.index');

        Route::get('/onboardings/create', OnboardingCreate::class)->name('onboardings.create');

        Route::get('/onboardings/{onboarding}/edit', OnboardingEdit::class)->name('onboardings.edit');
    });
