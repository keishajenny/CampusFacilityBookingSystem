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
@endphp

<div class="fx-page">

    @include('facilities._nav')

    <main class="fx-container">

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">👋</div>
                <h2>Welcome, {{ auth()->user()->name }}!</h2>
                <p>You are logged in as an Administrator.</p>
            </div>

            <div class="fx-stats">
                <div class="fx-stat"><strong>{{ $totalUsers }}</strong><span>Users</span></div>
                <div class="fx-stat"><strong>{{ $totalFacilities }}</strong><span>Facilities</span></div>
                <div class="fx-stat"><strong>{{ $availableFacilities }}</strong><span>Available now</span></div>
            </div>
        </section>

        <div class="fx-modules">

            <section class="fx-module fx-theme-violet">
                <div class="fx-module-icon">👥</div>
                <h3>User Management</h3>
                <p>Create, view, update, and manage student and administrator accounts.</p>
                <a href="{{ route('users.index') }}" class="fx-btn">Manage Users</a>
            </section>

            <section class="fx-module fx-theme-teal">
                <div class="fx-module-icon">🏫</div>
                <h3>Facility Management</h3>
                <p>Add, view, update, and manage campus facilities and their availability.</p>
                <a href="{{ route('facilities.index') }}" class="fx-btn">Manage Facilities</a>
            </section>

            {{-- Booking card: becomes a real link once the Booking module adds bookings.index --}}
            @if (Route::has('bookings.index'))
                <section class="fx-module fx-theme-amber">
                    <div class="fx-module-icon">📅</div>
                    <h3>Booking Management</h3>
                    <p>Review reservation requests, approve or reject them, and track booking history.</p>
                    <a href="{{ route('bookings.index') }}" class="fx-btn">Manage Bookings</a>
                </section>
            @else
                <section class="fx-module fx-module-soon fx-theme-amber">
                    <div class="fx-module-icon">📅</div>
                    <h3>Booking Management</h3>
                    <p>Review reservation requests, approve or reject them, and track booking history.</p>
                    <span class="fx-soon-tag">Coming soon</span>
                </section>
            @endif

        </div>

    </main>
</div>

@endsection
