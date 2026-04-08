<?php
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('gen')
    ->name('general.')
    ->group(function () {

        // مسارات العالم (World Data)
        Route::prefix('wrd')->name('world.')->group(function () {
            Route::get('/cnt', \Modules\General\Livewire\World\Countries::class)->name('countries');
        });

    });
