
{{--
| FILE: resources/views/facilities/show.blade.php
| MODULE: Facility Management
| PURPOSE: Facility details (admin and student).
--}}

@extends('layouts.app')

@section('title', $facility->name . ' | Campus Facility Booking System')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'administrator';
@endphp

<div class="fx-page fx-theme-{{ $facility->theme }}">

    <main class="fx-container">

        {{-- SUCCESS AND ERROR MESSAGES --}}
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

        {{-- FACILITY HEADER --}}
        <section class="fx-hero fx-detail-hero">

            <div class="fx-detail-heading">
                <h2>{{ $facility->name }}</h2>

                <p>
                    <span class="fx-pill {{ $facility->isAvailable() ? 'fx-pill-available' : 'fx-pill-unavailable' }}">
                        {{ ucfirst($facility->status) }}
                    </span>
                </p>
            </div>

            <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-white">
                Back to facilities
            </a>

        </section>

        {{-- FACILITY INFORMATION --}}
        <div class="fx-panel fx-detail-panel">

            {{-- THREE INFORMATION CARDS --}}
            <div class="fx-tiles">

                <div class="fx-tile">
                    <small>Location</small>
                    <strong>{{ $facility->location }}</strong>
                </div>

                <div class="fx-tile">
                    <small>Capacity</small>
                    <strong>{{ $facility->capacity }} people</strong>
                </div>

                <div class="fx-tile">
                    <small>Last updated</small>
                    <strong>
                        {{ $facility->updated_at?->format('d M Y, H:i') ?? 'Not available' }}
                    </strong>
                </div>

            </div>

            {{-- FACILITY AVAILABILITY --}}
            <section class="fx-detail-schedule">

                <div class="fx-schedule-heading">

                    <div>
                        <h3>Facility Availability</h3>
                        <p>Check the facility's hourly availability.</p>
                    </div>

                    <form
                        method="GET"
                        action="{{ route('facilities.show', $facility) }}"
                        class="fx-schedule-filter"
                    >
                        <label for="schedule_date">Select date</label>

                        <input
                            type="date"
                            id="schedule_date"
                            name="schedule_date"
                            value="{{ $selectedDate }}"
                            onchange="this.form.submit()"
                        >
                    </form>

                </div>

                {{-- SCHEDULE LEGEND --}}
                <div class="fx-schedule-legend">
                    <span><i class="is-open"></i> Open</span>
                    <span><i class="is-pending"></i> Pending</span>
                    <span><i class="is-approved"></i> Occupied</span>
                </div>

                {{-- SCHEDULE TABLE --}}
                <div class="fx-schedule-scroll">

                    <table class="fx-schedule-table">

                        <thead>
                            <tr>
                                <th>Facility</th>

                                @for ($hour = 8; $hour < 19; $hour++)
                                    <th>{{ sprintf('%02d:00', $hour) }}</th>
                                @endfor
                            </tr>
                        </thead>

                        <tbody>
                            <tr>

                                <th>
                                    {{ $facility->name }}
                                    <small>{{ $facility->capacity }} people</small>
                                </th>

                                @for ($hour = 8; $hour < 19; $hour++)

                                    @php
                                        $slotStart = sprintf('%02d:00', $hour);
                                        $slotEnd = sprintf('%02d:00', $hour + 1);

                                        $slotBookings = $scheduleBookings->filter(
                                            function ($booking) use ($slotStart, $slotEnd) {
                                                $bookingStart = substr($booking->start_time, 0, 5);
                                                $bookingEnd = substr($booking->end_time, 0, 5);

                                                return $bookingStart < $slotEnd
                                                    && $bookingEnd > $slotStart;
                                            }
                                        );

                                        $slotStatus = $slotBookings->contains(
                                            'status',
                                            \App\Models\Booking::STATUS_APPROVED
                                        )
                                            ? 'approved'
                                            : (
                                                $slotBookings->contains(
                                                    'status',
                                                    \App\Models\Booking::STATUS_PENDING
                                                )
                                                    ? 'pending'
                                                    : 'open'
                                            );
                                    @endphp

                                    <td>
                                        <span
                                            class="fx-schedule-slot is-{{ $slotStatus }}"
                                            title="{{ ucfirst($slotStatus) }}: {{ $slotStart }} - {{ $slotEnd }}"
                                            aria-label="{{ ucfirst($slotStatus) }} from {{ $slotStart }} to {{ $slotEnd }}"
                                        ></span>
                                    </td>

                                @endfor

                            </tr>
                        </tbody>

                    </table>

                </div>

                <p class="fx-schedule-note">
                    Each box represents one hour. A booking that overlaps any part
                    of an hour will mark that time slot accordingly.
                </p>

            </section>

            {{-- FACILITY DESCRIPTION --}}
            <div class="fx-detail-description">

                <h4>About this facility</h4>

                <p>
                    {{ $facility->description ?: 'No description yet.' }}
                </p>

            </div>

            {{-- ACTION BUTTONS --}}
            <div class="fx-actions">

                @if (! $isAdmin && $facility->isAvailable() && Route::has('bookings.create'))
                    <a
                        href="{{ route('bookings.create', ['facility_id' => $facility->id]) }}"
                        class="fx-btn"
                    >
                        Book this facility
                    </a>
                @endif

                @if ($isAdmin)

                    <a href="{{ route('facilities.edit', $facility) }}" class="fx-btn">
                        Edit facility
                    </a>

                    <form action="{{ route('facilities.toggle-status', $facility) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="fx-btn fx-btn-warn">
                            {{ $facility->isAvailable() ? 'Mark as unavailable' : 'Mark as available' }}
                        </button>
                    </form>

                    @include('facilities._delete', [
                        'facility' => $facility,
                        'small' => false
                    ])

                @endif

            </div>

        </div>

    </main>

</div>

@endsection
