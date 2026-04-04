<?php

use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
require __DIR__.'/auth.php';
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)
        ->name('dashboard');
    Route::get('/{path}',\App\Livewire\ModuleExplorer::class)
        ->where('path', '.*')
        ->name('dynamic.nav');
    Route::view('profile', 'profile')
        ->name('profile');
});


