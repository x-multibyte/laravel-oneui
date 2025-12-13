<?php

use Illuminate\Support\Facades\Route;
use XMultibyte\OneUI\Http\Controllers\PageController;
use XMultibyte\OneUI\Http\Controllers\DashbordController;

// Page Examples (Original)
Route::prefix('pages')->group(function () {
    Route::get('login', [ PageController::class, 'login' ])->name('pages.login');
    Route::get('register', [ PageController::class, 'register' ])->name('pages.register');
    Route::get('elements', [ PageController::class, 'elements' ])->name('pages.elements');
    Route::get('dashboard', [ DashbordController::class, 'index' ])->name('pages.dashboard');
});

// Component Examples (New)
Route::prefix('examples')->name('examples.')->group(function () {
    Route::get('kitchen-sink', fn() => view('oneui::examples.kitchen-sink'))->name('kitchen-sink');
    Route::get('dashboard', fn() => view('oneui::examples.dashboard'))->name('dashboard');
    Route::get('user-profile', fn() => view('oneui::examples.user-profile'))->name('user-profile');
    Route::get('auth-forms', fn() => view('oneui::examples.auth-forms'))->name('auth-forms');
});
