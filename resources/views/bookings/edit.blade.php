@extends('layouts.app')

@section('title', 'Edit Booking | Campus Facility Booking System')

@section('content')

<div class="fx-page">

    <nav class="fx-nav">
        <h1>Campus Facility Booking</h1>

        <div class="fx-nav-links">
            <a href="{{ route('bookings.index') }}">My Bookings</a>
            <a href="{{ route('facilities.index') }}">Facilities</a>
        </div>
    </nav>

    <main class="fx-container">

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">✏️</div>
                <h2>Edit Booking</h2>
                <p>Update your pending booking request below.</p>
            </div>
        </section>

        <div class="fx-card" style="max-width: 700px; margin: 24px auto;">
            <div class="fx-card-body">

                @if ($errors->any())
                    <div class="fx-alert fx-alert-error">
                        <strong>Please correct the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.update', $booking) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="facility_id" class="form-label">Select Facility</label>

                        <select name="facility_id" id="facility_id" class="form-select" required>
                            <option value="">Choose a facility</option>

                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}"
                                    @selected(old('facility_id', $booking->facility_id) == $facility->id)>
                                    {{ $facility->name }} — {{ $facility->location }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Booking Date</label>

                        <input type="date"
                               name="booking_date"
                               id="booking_date"
                               class="form-control"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time</label>

                            <input type="time"
                                   name="start_time"
                                   id="start_time"
                                   class="form-control"
                                   value="{{ old('start_time', \Carbon\Carbon::parse($booking->start_time)->format('H:i')) }}"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Time</label>

                            <input type="time"
                                   name="end_time"
                                   id="end_time"
                                   class="form-control"
                                   value="{{ old('end_time', \Carbon\Carbon::parse($booking->end_time)->format('H:i')) }}"
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="purpose" class="form-label">Purpose of Booking</label>

                        <textarea name="purpose"
                                  id="purpose"
                                  class="form-control"
                                  rows="4"
                                  maxlength="1000"
                                  required>{{ old('purpose', $booking->purpose) }}</textarea>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="fx-btn">
                            Save Changes
                        </button>

                        <a href="{{ route('bookings.show', $booking) }}"
                           class="fx-btn fx-btn-light">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </main>
</div>

@endsection
