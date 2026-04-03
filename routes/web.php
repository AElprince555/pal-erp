<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});
require __DIR__.'/auth.php';
Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')
        ->name('dashboard');
    Route::get('/{path}',\App\Livewire\ModuleExplorer::class)
        ->where('path', '.*')
        ->name('dynamic.nav');
    Route::view('profile', 'profile')
        ->name('profile');
});


