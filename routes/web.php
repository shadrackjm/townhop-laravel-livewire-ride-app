<?php

use App\Http\Controllers\DriverDocumentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Fortify sends everyone to /dashboard after login: riders book rides, drivers drive
    Route::get('dashboard', fn () => redirect()->route(auth()->user()->isDriver() ? 'drive' : 'ride'))->name('dashboard');

    Route::livewire('ride', 'pages::ride')->name('ride');
    Route::livewire('trips', 'pages::trips.index')->name('trips.index');
    Route::livewire('trips/{trip}', 'pages::trips.show')->name('trips.show');

    Route::middleware('can:drive')->group(function () {
        Route::livewire('drive', 'pages::drive')->name('drive');
        Route::livewire('driver/documents', 'pages::driver.documents')->name('driver.documents');
        Route::get('driver/documents/{document}', DriverDocumentController::class)->name('driver.documents.show');
    });
});

require __DIR__.'/settings.php';
