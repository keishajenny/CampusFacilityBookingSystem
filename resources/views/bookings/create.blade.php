@extends('layouts.app')

@section('title', 'Make a Booking | Campus Facility Booking System')

@section('content')
<div class="fx-page">
    <main class="fx-container">

        @if (session('success'))
            <div class="fx-alert fx-alert-success">{{ session('success') }}</div>
        @endif

        <section class="fx-hero fx-booking-hero">
            <div>
                <span class="fx-booking-eyebrow">CAMPUS FACILITY RESERVATION</span>
                <h2>Make a Booking</h2>
                <p>Reserve your preferred campus facility for your next activity.</p>
            </div>
        </section>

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

        <section class="fx-panel fx-booking-form-panel">
            <div class="fx-booking-section-heading">
                <div>
                    <h3>Booking Information</h3>
                    <p>Please complete all the required information below.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('bookings.store') }}">
                @csrf

                @if ($selectedFacility)
                    <input type="hidden" name="facility_id" value="{{ $selectedFacility->id }}">

                    <div class="fx-booking-selected">
                        @if ($selectedFacility->image)
                            <img
                                src="{{ asset('images/facilities/' . $selectedFacility->image) }}"
                                alt="{{ $selectedFacility->name }}"
                            >
                        @endif
                        <div class="fx-booking-selected-info">
                            <span class="fx-booking-eyebrow">SELECTED FACILITY</span>
                            <h4>{{ $selectedFacility->name }}</h4>
                            <p>📍 {{ $selectedFacility->location }}</p>
                            <p>👥 {{ $selectedFacility->capacity }} people</p>
                        </div>
                        <span class="fx-pill fx-pill-available">{{ ucfirst($selectedFacility->status) }}</span>
                    </div>
                @else
                    <div class="fx-field">
                        <label for="facility_id">Select Facility</label>
                        <select name="facility_id" id="facility_id" required>
                            <option value="">Choose a facility</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>
                                    {{ $facility->name }} — {{ $facility->location }}
                                </option>
                            @endforeach
                        </select>
                        @error('facility_id') <span class="fx-error">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="fx-field">
                    <label for="booking_date">Booking Date</label>
                    <input
                        type="date"
                        name="booking_date"
                        id="booking_date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('booking_date', $selectedDate) }}"
                        required
                    >
                    @error('booking_date') <span class="fx-error">{{ $message }}</span> @enderror
                </div>

                

<div class="fx-booking-time-grid">

    {{-- Start Time --}}
    <div class="fx-field">
        <label for="start_time">Start Time</label>

        <select name="start_time" id="start_time" required>
            <option value="">Select start time</option>

            @for ($hour = 8; $hour <= 17; $hour++)
                @php
                    $time = sprintf('%02d:00', $hour);
                @endphp

                <option value="{{ $time }}"
                    @selected(old('start_time') === $time)>
                    {{ $time }}
                </option>
            @endfor
        </select>

        @error('start_time')
            <span class="fx-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- End Time --}}
    <div class="fx-field">
        <label for="end_time">End Time</label>

        <select name="end_time" id="end_time" required>
            <option value="">Select end time</option>

            @for ($hour = 9; $hour <= 18; $hour++)
                @php
                    $time = sprintf('%02d:00', $hour);
                @endphp

                <option value="{{ $time }}"
                    @selected(old('end_time') === $time)>
                    {{ $time }}
                </option>
            @endfor
        </select>

        @error('end_time')
            <span class="fx-error">{{ $message }}</span>
        @enderror
    </div>

</div>



                <div class="fx-field">
                    <label for="purpose">Purpose of Booking</label>
                    <textarea
                        name="purpose"
                        id="purpose"
                        rows="5"
                        maxlength="1000"
                        placeholder="Explain why you need this facility..."
                        required
                    >{{ old('purpose') }}</textarea>
                    @error('purpose') <span class="fx-error">{{ $message }}</span> @enderror
                </div>

                <div class="fx-actions fx-booking-actions">
                    <button type="submit" class="fx-btn fx-btn-book">Submit Booking</button>
                    <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-light">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</div>
@endsection
