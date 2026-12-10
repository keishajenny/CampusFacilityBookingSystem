{{--
| FILE: resources/views/facilities/show.blade.php
| MODULE: Facility Management
| PURPOSE: Facility details (admin and student).
--}}

@extends('layouts.app')

@section('title', $facility->name . ' | Campus Facility Booking System')

@section('content')

@php $isAdmin = auth()->user()->role === 'administrator'; @endphp

<div class="fx-page fx-theme-{{ $facility->theme }}">

    @include('facilities._nav')

    <main class="fx-container">

        @if (session('success'))
            <div class="fx-alert fx-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="fx-alert fx-alert-error">{{ session('error') }}</div>
        @endif

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">{{ $facility->icon }}</div>
                <h2>{{ $facility->name }}</h2>
                <p>
                    <span class="fx-pill {{ $facility->isAvailable() ? 'fx-pill-available' : 'fx-pill-unavailable' }}">
                        {{ ucfirst($facility->status) }}
                    </span>
                </p>
            </div>

            <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-white">Back to facilities</a>
        </section>

        <div class="fx-panel">

            <div class="fx-tiles">
                <div class="fx-tile">
                    <small>Location</small>
                    <strong>📍 {{ $facility->location }}</strong>
                </div>
                <div class="fx-tile">
                    <small>Capacity</small>
                    <strong>👥 {{ $facility->capacity }} people</strong>
                </div>
                <div class="fx-tile">
                    <small>Last updated</small>
                    <strong>{{ $facility->updated_at?->format('d M Y, H:i') ?? 'Not available' }}</strong>
                </div>
            </div>

            <h4>About this facility</h4>
            <p>{{ $facility->description ?: 'No description yet.' }}</p>

            <div class="fx-actions">

                {{-- Booking button: appears once the Booking module defines the bookings.create route --}}
                @if (! $isAdmin && $facility->isAvailable() && Route::has('bookings.create'))
                    <a href="{{ route('bookings.create', ['facility_id' => $facility->id]) }}" class="fx-btn">
                        Book this facility
                    </a>
                @endif

                @if ($isAdmin)
                    <a href="{{ route('facilities.edit', $facility) }}" class="fx-btn">Edit facility</a>

                    <form action="{{ route('facilities.toggle-status', $facility) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="fx-btn fx-btn-warn">
                            {{ $facility->isAvailable() ? 'Mark as unavailable' : 'Mark as available' }}
                        </button>
                    </form>

                    @include('facilities._delete', ['facility' => $facility, 'small' => false])
                @endif
            </div>
        </div>

    </main>
</div>

@endsection
