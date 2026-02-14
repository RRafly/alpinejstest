<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

Route::name('dashboard.')->prefix('dashboard')->middleware([])->group(function () {
    Route::get('/', function () {
        return view('dashboard.index');
    })->name('index'); // Menjadi dashboard.index
});

