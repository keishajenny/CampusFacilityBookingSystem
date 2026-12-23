@extends('layouts.app')

@section('title', 'Booking Details | Campus Facility Booking System')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'administrator';
@endphp

<div class="fx-page">

    <nav class="fx-nav">
        <h1>Campus Facility Booking</h1>

        <div class="fx-nav-links">
            <a href="{{ route('bookings.index') }}">All Bookings</a>
            <a href="{{ route('facilities.index') }}">Facilities</a>
        </div>
    </nav>

    <main class="fx-container">

        @if (session('success'))
            <div class="fx-alert fx-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">📋</div>
                <h2>Booking Details</h2>
                <p>View the information and current status of this booking.</p>
            </div>
        </section>

        <div class="fx-card" style="max-width: 750px; margin: 24px auto;">
            <div class="fx-card-body">

                <div class="fx-card-top">
                    <span class="fx-pill
                        @if ($booking->status === 'approved')
                            fx-pill-available
                        @else
                            fx-pill-unavailable
                        @endif
                    ">
                        {{ ucfirst($booking->status) }}
                    </span>

                    <div class="fx-card-icon">🏫</div>
                    <h3>{{ $booking->facility->name }}</h3>
                </div>

                <hr>

                @if ($isAdmin)
                    <p><strong>Student:</strong> {{ $booking->user->name }}</p>
                    <p><strong>Student Email:</strong> {{ $booking->user->email }}</p>
                @endif

                <p>
                    <strong>Facility Location:</strong>
                    {{ $booking->facility->location }}
                </p>

                <p>
                    <strong>Booking Date:</strong>
                    {{ $booking->booking_date->format('d F Y') }}
                </p>

                <p>
                    <strong>Start Time:</strong>
                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                </p>

                <p>
                    <strong>End Time:</strong>
                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                </p>

                <p>
                    <strong>Purpose:</strong>
                    {{ $booking->purpose }}
                </p>

                <p>
                    <strong>Submitted:</strong>
                    {{ $booking->created_at->format('d F Y, H:i') }}
                </p>

                <hr>

                <div class="fx-card-actions">

                    <a href="{{ route('bookings.index') }}" class="fx-btn fx-btn-light">
                        Back to Bookings
                    </a>

                    @if (! $isAdmin && $booking->status === 'pending')

                        <a href="{{ route('bookings.edit', $booking) }}" class="fx-btn">
                            Edit Booking
                        </a>

                        <form method="POST"
                              action="{{ route('bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="fx-btn fx-btn-light">
                                Cancel Booking
                            </button>
                        </form>

                    @endif

                    @if ($isAdmin && $booking->status === 'pending')

                        <form method="POST"
                              action="{{ route('bookings.approve', $booking) }}">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="fx-btn">
                                Approve
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('bookings.reject', $booking) }}">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="fx-btn fx-btn-light">
                                Reject
                            </button>
                        </form>

                    @endif

                </div>

            </div>
        </div>

    </main>
</div>

@endsection
