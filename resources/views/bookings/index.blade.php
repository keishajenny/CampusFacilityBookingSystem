@extends('layouts.app')

@section('title', 'Bookings | Campus Facility Booking System')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'administrator';
@endphp

<div class="fx-page">

    <nav class="fx-nav">
        <h1>Campus Facility Booking</h1>

        <div class="fx-nav-links">
            <a href="{{ route('facilities.index') }}">Facilities</a>

            @if ($isAdmin)
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <main class="fx-container">

        @if (session('success'))
            <div class="fx-alert fx-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="fx-alert fx-alert-error">
                {{ session('error') }}
            </div>
        @endif

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">📅</div>
                <h2>Booking Management</h2>
                <p>
                    {{ $isAdmin
                        ? 'Review and manage campus facility booking requests.'
                        : 'View your booking requests and track their status.' }}
                </p>

                @unless ($isAdmin)
                    <div style="margin-top: 16px;">
                        <a href="{{ route('bookings.create') }}" class="fx-btn fx-btn-white">
                            + Make a Booking
                        </a>
                    </div>
                @endunless
            </div>
        </section>

        @if ($bookings->count())

            <div class="fx-grid">

                @foreach ($bookings as $booking)
                    <article class="fx-card">

                        <div class="fx-card-top">

                            <span class="fx-pill
                                @if ($booking->status === 'approved')
                                    fx-pill-available
                                @elseif ($booking->status === 'pending')
                                    fx-pill-unavailable
                                @else
                                    fx-pill-unavailable
                                @endif
                            ">
                                {{ ucfirst($booking->status) }}
                            </span>

                            <div class="fx-card-icon">📋</div>

                            <h3>{{ $booking->facility->name }}</h3>
                        </div>

                        <div class="fx-card-body">

                            @if ($isAdmin)
                                <p><strong>Student:</strong> {{ $booking->user->name }}</p>
                            @endif

                            <div class="fx-meta">
                                <span class="fx-chip">
                                    📅 {{ $booking->booking_date->format('d M Y') }}
                                </span>

                                <span class="fx-chip">
                                    🕒 {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                </span>
                            </div>

                            <p class="fx-desc">
                                <strong>Purpose:</strong> {{ $booking->purpose }}
                            </p>

                            <div class="fx-card-actions">

                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="fx-btn fx-btn-sm">
                                    View Details
                                </a>

                                @if (! $isAdmin && $booking->status === 'pending')

                                    <a href="{{ route('bookings.edit', $booking) }}"
                                       class="fx-btn fx-btn-sm fx-btn-light">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('bookings.cancel', $booking) }}"
                                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="fx-btn fx-btn-sm fx-btn-light">
                                            Cancel
                                        </button>
                                    </form>

                                @endif

                                @if ($isAdmin && $booking->status === 'pending')

                                    <form method="POST"
                                          action="{{ route('bookings.approve', $booking) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="fx-btn fx-btn-sm">
                                            Approve
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('bookings.reject', $booking) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="fx-btn fx-btn-sm fx-btn-light">
                                            Reject
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </div>
                    </article>
                @endforeach

            </div>

            <div style="margin-top: 28px;">
                {{ $bookings->links() }}
            </div>

        @else

            <div class="fx-empty">
                <strong>No bookings found</strong>
                <p>
                    {{ $isAdmin
                        ? 'There are currently no booking requests.'
                        : 'You have not made any bookings yet.' }}
                </p>

                @unless ($isAdmin)
                    <a href="{{ route('bookings.create') }}" class="fx-btn">
                        Make Your First Booking
                    </a>
                @endunless
            </div>

        @endif

    </main>
</div>

@endsection
