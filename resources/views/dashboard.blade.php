
{{--
| FILE: resources/views/dashboard.blade.php
| PURPOSE: Administrator dashboard with shortcuts to each module.
| Styling: facilities.css (fx-*) and theme.css.
--}}

@extends('layouts.app')

@section('title', 'Dashboard | Campus Facility Booking System')

@section('content')

@php
    $totalUsers = \App\Models\User::count();
    $totalFacilities = \App\Models\Facility::count();
    $availableFacilities = \App\Models\Facility::available()->count();

    $upcomingBookings = $upcomingBookings ?? collect();
@endphp

<div class="fx-page">
    <main class="fx-container">

        {{-- Dashboard Welcome Section --}}
        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">👋</div>
                <h2>Welcome, {{ auth()->user()->name }}!</h2>
                <p>You are logged in as an Administrator.</p>
            </div>

            <div class="fx-stats">
                <div class="fx-stat">
                    <strong>{{ $totalUsers }}</strong>
                    <span>Users</span>
                </div>

                <div class="fx-stat">
                    <strong>{{ $totalFacilities }}</strong>
                    <span>Facilities</span>
                </div>

                <div class="fx-stat">
                    <strong>{{ $availableFacilities }}</strong>
                    <span>Available now</span>
                </div>
            </div>
        </section>

        {{-- Dashboard Management Cards --}}
        <div class="fx-modules">

            {{-- User Management --}}
            <section class="fx-module fx-theme-violet">
                <div class="fx-module-icon">👥</div>

                <h3>User Management</h3>

                <p>
                    Create, view, update, and manage student
                    and administrator accounts.
                </p>

                <a href="{{ route('users.index') }}" class="fx-btn">
                    Manage Users
                </a>
            </section>

            {{-- Facility Management --}}
            <section class="fx-module fx-theme-teal">
                <div class="fx-module-icon">🏫</div>

                <h3>Facility Management</h3>

                <p>
                    Add, view, update, and manage campus
                    facilities and their availability.
                </p>

                <a href="{{ route('facilities.index') }}" class="fx-btn">
                    Manage Facilities
                </a>
            </section>

            {{-- Booking Management --}}
            @if (Route::has('bookings.index'))
                <section class="fx-module fx-theme-amber">
                    <div class="fx-module-icon">📅</div>

                    <h3>Booking Management</h3>

                    <p>
                        Review reservation requests, approve
                        or reject them, and track booking history.
                    </p>

                    <a href="{{ route('bookings.index') }}" class="fx-btn">
                        Manage Bookings
                    </a>
                </section>
            @else
                <section class="fx-module fx-module-soon fx-theme-amber">
                    <div class="fx-module-icon">📅</div>

                    <h3>Booking Management</h3>

                    <p>
                        Review reservation requests, approve
                        or reject them, and track booking history.
                    </p>

                    <span class="fx-soon-tag">Coming soon</span>
                </section>
            @endif

            {{-- See Schedule --}}
            <section class="fx-module fx-theme-teal">
                <div class="fx-module-icon">🗓️</div>

                <h3>See Schedule</h3>

                <p>
                    View upcoming facility bookings and their schedules.
                </p>

                <div class="fx-dashboard-schedule">

                    @forelse ($upcomingBookings as $booking)
                        <div class="fx-dashboard-schedule-item">

                            <strong>{{ $booking->facility_name }}</strong>

                            <small>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                            </small>

                            <small>
                                {{ substr($booking->start_time, 0, 5) }}
                                -
                                {{ substr($booking->end_time, 0, 5) }}
                            </small>

                            <span class="fx-dashboard-status {{ $booking->status === \App\Models\Booking::STATUS_APPROVED ? 'is-approved' : 'is-pending' }}">
                                {{ ucfirst($booking->status) }}
                            </span>

                        </div>
                    @empty
                        <p class="fx-dashboard-empty">
                            No upcoming bookings available.
                        </p>
                    @endforelse

                </div>

                <a href="{{ route('schedule.index') }}" class="fx-btn">
    See Full Schedule
</a>
            </section>

        </div>

    </main>
</div>

@endsection
