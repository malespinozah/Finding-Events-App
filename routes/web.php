<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\EventsController; // public list of all events (grouped by month)
use App\Http\Controllers\EventController; // CRUD for single events


// Home
Route::get('/', fn () => view('home'));
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile (only for authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cities (public)
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/cities/{city}', [CityController::class, 'show'])->name('cities.show');

// All Events (public list via EventsController)
Route::get('/events', [EventsController::class, 'index'])->name('events.index');

// Event CRUD (authenticated users only, via EventController)
Route::middleware('auth')->group(function () {
Route::resource('events', EventController::class)->except(['index', 'show']);
});

Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show');



require __DIR__.'/auth.php';
