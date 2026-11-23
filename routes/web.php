<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Fortify sends everyone to /dashboard after login
    Route::redirect('dashboard', 'ride')->name('dashboard');

    Route::livewire('ride', 'pages::ride')->name('ride');
    Route::livewire('trips/{trip}', 'pages::trips.show')->name('trips.show');
});

require __DIR__.'/settings.php';
