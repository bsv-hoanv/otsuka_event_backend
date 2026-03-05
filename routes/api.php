<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Event Routes
 */
Route::prefix('events')->name('events.')->group(function () {
    // Get active events
    Route::get('/active', [EventController::class, 'active'])->name('active');
    
    // Get upcoming events
    Route::get('/upcoming', [EventController::class, 'upcoming'])->name('upcoming');
    
    // Search events
    Route::get('/search', [EventController::class, 'search'])->name('search');
    
    // Resource routes (index, create, store, show, edit, update, destroy)
    Route::apiResource('', EventController::class);
});
