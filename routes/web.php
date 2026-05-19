<?php

use App\Http\Controllers\SetupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Installation Routes
// In production, protect these with a middleware checking for 'storage/installed' file
Route::middleware(['web'])->group(function () {
    Route::get('/install', [SetupController::class, 'index'])->name('setup.index');
    Route::get('/install/database', [SetupController::class, 'stepDatabase'])->name('setup.database');
    Route::post('/install/database', [SetupController::class, 'saveDatabase'])->name('setup.save-database');
    Route::get('/install/migrate', [SetupController::class, 'migrate'])->name('setup.migrate');
    Route::get('/install/finish', [SetupController::class, 'finish'])->name('setup.finish');
});

Route::get('/book', \App\Livewire\BookingWizard::class);

