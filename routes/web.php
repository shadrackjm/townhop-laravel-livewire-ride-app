<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Fortify sends everyone to /dashboard after login: riders book rides, drivers drive
    Route::get('dashboard', fn () => redirect()->route(auth()->user()->isDriver() ? 'drive' : 'ride'))->name('dashboard');

    Route::livewire('ride', 'pages::ride')->name('ride');
    Route::livewire('trips/{trip}', 'pages::trips.show')->name('trips.show');

    Route::livewire('drive', 'pages::drive')->middleware('can:drive')->name('drive');
});

require __DIR__.'/settings.php';
