
@extends('layouts.app')

@section('title', 'Bookings | Campus Facility Booking System')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'administrator';
@endphp

<div class="fx-page">
    <main class="fx-container">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="fx-alert fx-alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="fx-alert fx-alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page Header --}}
        <section class="fx-hero">
            <div>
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

        {{-- Booking Cards --}}
        @if ($bookings->count())

            <div class="fx-grid">

                @foreach ($bookings as $booking)

                    <article class="fx-card fx-booking-card">

                        {{-- Facility Image --}}
                        <div class="fx-card-image">

                            @if ($booking->facility && $booking->facility->image)
                                <img
                                    src="{{ asset('images/facilities/' . $booking->facility->image) }}"
                                    alt="{{ $booking->facility->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="fx-card-image-placeholder">
                                    Image not available
                                </div>
                            @endif

                        </div>

                        {{-- Facility Header --}}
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

                            <h3>
                                {{ $booking->facility->name ?? 'Facility unavailable' }}
                            </h3>

                        </div>

                        {{-- Booking Information --}}
                        <div class="fx-card-body">

                            @if ($isAdmin)
                                <p>
                                    <strong>Student:</strong>
                                    {{ $booking->user->name ?? 'Unknown Student' }}
                                </p>
                            @endif

                            <div class="fx-meta">

                                <span class="fx-chip">
                                    📅
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                </span>

                                <span class="fx-chip">
                                    🕒
                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                </span>

                            </div>

                            <p class="fx-desc">
                                <strong>Purpose:</strong>
                                {{ $booking->purpose }}
                            </p>

                            {{-- Booking Actions --}}
                            <div class="fx-card-actions">

                                {{-- View Details --}}
                                <a
                                    href="{{ route('bookings.show', $booking) }}"
                                    class="fx-btn fx-btn-sm"
                                >
                                    View Details
                                </a>

                                {{-- Student Actions --}}
                                @if (! $isAdmin && $booking->status === 'pending')

                                    <a
                                        href="{{ route('bookings.edit', $booking) }}"
                                        class="fx-btn fx-btn-sm fx-btn-light"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('bookings.cancel', $booking) }}"
                                        onsubmit="return confirm('Are you sure you want to cancel this booking?');"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="fx-btn fx-btn-sm fx-btn-light"
                                        >
                                            Cancel
                                        </button>
                                    </form>

                                @endif

                                {{-- Administrator Approve and Reject --}}
                                @if ($isAdmin && $booking->status === 'pending')

                                    <form
                                        method="POST"
                                        action="{{ route('bookings.approve', $booking) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="fx-btn fx-btn-sm">
                                            Approve
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('bookings.reject', $booking) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="fx-btn fx-btn-sm fx-btn-light"
                                        >
                                            Reject
                                        </button>
                                    </form>

                                @endif

                                {{-- Administrator Delete Booking --}}
                                @if ($isAdmin)

                                    <form
                                        method="POST"
                                        action="{{ route('bookings.destroy', $booking) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this booking? This action cannot be undone.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="fx-btn fx-btn-sm fx-btn-light"
                                        >
                                            Delete Booking
                                        </button>
                                    </form>

                                @endif

                                {{-- Student Delete Booking --}}
                                @if (! $isAdmin)

                                    @php
                                        $status = strtolower($booking->status);

                                        $isCancelled = $status === 'cancelled';
                                        $isRejected = $status === 'rejected';
                                        $isCompleted = $status === 'completed';

                                        // Combine date and time safely.
                                        $bookingEnd = \Carbon\Carbon::parse($booking->booking_date)
                                            ->setTimeFromTimeString($booking->end_time);

                                        $isFinished = $status === 'approved'
                                            && $bookingEnd->isPast();

                                        $canStudentDelete = $isCancelled
                                            || $isRejected
                                            || $isCompleted
                                            || $isFinished;
                                    @endphp

                                    @if ($canStudentDelete)

                                        <form
                                            method="POST"
                                            action="{{ route('bookings.destroy', $booking) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this booking? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="fx-btn fx-btn-sm fx-btn-light"
                                            >
                                                Delete Booking
                                            </button>
                                        </form>

                                    @endif

                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div style="margin-top: 28px;">
                {{ $bookings->links() }}
            </div>

        @else

            {{-- Empty State --}}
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
