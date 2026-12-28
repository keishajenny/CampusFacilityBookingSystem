<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'administrator'
        ? redirect()->route('dashboard')
        : redirect()->route('facilities.index');
});

// Redirect homepage to login page.
Route::redirect('/', '/login');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', function () {
        abort_unless(
            auth()->user()->role === 'administrator',
            403
        );

        return view('dashboard');
    })->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);

    // Facility Management
    Route::patch('facilities/{facility}/toggle-status', [FacilityController::class, 'toggleStatus'])
        ->name('facilities.toggle-status');
    Route::resource('facilities', FacilityController::class);

    // Booking Management
    // User booking actions
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');
    // Administrator booking actions
    Route::patch('bookings/{booking}/approve', [BookingController::class, 'approve'])
        ->name('bookings.approve');
    Route::patch('bookings/{booking}/reject', [BookingController::class, 'reject'])
        ->name('bookings.reject');
    Route::resource('bookings', BookingController::class)
        ->except(['destroy']);
        });
