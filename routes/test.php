<?php

use Illuminate\Support\Facades\Route;

// Component Demo Routes for Testing
Route::prefix('test/components')->name('test.components.')->group(function () {
    Route::get('/layout', function () {
        return view('test.components.layout');
    })->name('layout');

    Route::get('/forms', function () {
        return view('test.components.forms');
    })->name('forms');

    Route::get('/tables', function () {
        return view('test.components.tables');
    })->name('tables');

    Route::get('/widgets', function () {
        return view('test.components.widgets');
    })->name('widgets');

    Route::get('/interactive', function () {
        return view('test.components.interactive');
    })->name('interactive');

    Route::get('/ui', function () {
        return view('test.components.ui');
    })->name('ui');
});
