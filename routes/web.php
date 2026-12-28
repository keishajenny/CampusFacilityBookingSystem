<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\BookingController;
use App\Models\Booking;

// Homepage: redirect users according to their role.
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'administrator'
        ? redirect()->route('dashboard')
        : redirect()->route('facilities.index');
});

// Guest authentication routes.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Authenticated routes.
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Administrator dashboard.
    Route::get('/dashboard', function () {
        abort_unless(
            auth()->user()->role === 'administrator',
            403
        );

        $upcomingBookings = Booking::query()
            ->join('facilities', 'bookings.facility_id', '=', 'facilities.id')
            ->whereDate('bookings.booking_date', '>=', now()->toDateString())
            ->whereIn('bookings.status', [
                Booking::STATUS_PENDING,
                Booking::STATUS_APPROVED,
            ])
            ->orderBy('bookings.booking_date')
            ->orderBy('bookings.start_time')
            ->select(
                'bookings.*',
                'facilities.name as facility_name'
            )
            ->limit(4)
            ->get();

        return view('dashboard');
    })->name('dashboard');

    // User Management.
    Route::resource('users', UserController::class);

    // Facility Management.
    Route::patch(
        'facilities/{facility}/toggle-status',
        [FacilityController::class, 'toggleStatus']
    )->name('facilities.toggle-status');

    Route::resource('facilities', FacilityController::class);

    // Booking Management.
    // User booking actions.
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');

    // Administrator booking actions.
    Route::patch('bookings/{booking}/approve', [BookingController::class, 'approve'])
        ->name('bookings.approve');

    Route::patch('bookings/{booking}/reject', [BookingController::class, 'reject'])
        ->name('bookings.reject');

    // Administrator delete booking.
    Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])
        ->name('bookings.destroy');

    // Administrator schedule.
    Route::get('/schedule', [BookingController::class, 'schedule'])
        ->name('schedule.index');

    Route::resource('bookings', BookingController::class)
        ->except(['destroy']);
        });
