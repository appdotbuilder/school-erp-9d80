<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Student management routes
    Route::resource('students', StudentController::class);
    
    // Event management routes
    Route::resource('events', EventController::class);
    
    // Event registration routes
    Route::resource('event-registrations', EventRegistrationController::class)->only(['store', 'destroy']);
});

// Public event routes
Route::get('/public-events', [EventController::class, 'index'])->name('public.events');
Route::get('/public-events/{event}', [EventController::class, 'show'])->name('public.events.show');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
