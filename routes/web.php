<?php

use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    // الحل السحري: تحويل المستكشف لـ Fallback عشان مياكلش الراوتس الصريحة
    Route::fallback(\App\Livewire\ModuleExplorer::class)->name('dynamic.nav');
});
