{{--
| FILE: resources/views/facilities/index.blade.php
| MODULE: Facility Management
| PURPOSE: Facility cards with search and filter (admin and student).
--}}

@extends('layouts.app')

@section('title', 'Facilities | Campus Facility Booking System')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->role === 'administrator';
    @endphp

    <div class="fx-page">
        <div class="fx-container">
            @if (session('success'))
                <div class="fx-alert fx-alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="fx-alert fx-alert-error">{{ session('error') }}</div>
            @endif

            {{-- Hero banner with live numbers --}}
            <section class="fx-hero">
                <div>
                    <h2>Campus Facilities</h2>
                    <p>
                        {{ $isAdmin
                            ? 'Manage rooms, labs and halls and control their availability.'
                            : 'Find a room, lab or hall for your next activity.' }}
                    </p>

                    @if ($isAdmin)
                        <div style="margin-top: 16px;">
                            <a href="{{ route('facilities.create') }}" class="fx-btn fx-btn-white">+ Add New Facility</a>
                        </div>
                    @endif
                </div>

                <div class="fx-stats">
                    <div class="fx-stat">
                        <strong>{{ $stats['total'] }}</strong>
                        <span>Total</span>
                    </div>
                    <div class="fx-stat">
                        <strong>{{ $stats['available'] }}</strong>
                        <span>Available</span>
                    </div>
                    <div class="fx-stat">
                        <strong>{{ $stats['unavailable'] }}</strong>
                        <span>Unavailable</span>
                    </div>
                </div>
            </section>

            {{-- Search and filter --}}
            <form
                method="GET"
                action="{{ route('facilities.index') }}"
                class="fx-filter"
                id="facilitySearchForm"
            >
                <input
                    type="text"
                    id="facilitySearch"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or location"
                >

                <select name="status">
                    <option value="">All statuses</option>
                    <option value="available" @selected(request('status') === 'available')>Available</option>
                    <option value="unavailable" @selected(request('status') === 'unavailable')>Unavailable</option>
                </select>

                <button type="submit" class="fx-btn">Filter</button>
                <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-light">Reset</a>
            </form>

            {{-- Facility cards --}}
            @if ($facilities->count())
                <div class="fx-grid">
                    @foreach ($facilities as $facility)
                        @php
                            $isAvailable = $facility->isAvailable();
                            $facilityImage = $facility->image;
                        @endphp

                        <article class="fx-card fx-theme-{{ $facility->theme }}">
                            @if ($facilityImage)
                                <div class="fx-card-image">
                                    <img
                                        src="{{ asset('images/facilities/' . $facilityImage) }}"
                                        alt="{{ $facility->name }}"
                                        loading="lazy"
                                    >
                                </div>
                            @endif

                            <div class="fx-card-top">
                                <span class="fx-pill {{ $isAvailable ? 'fx-pill-available' : 'fx-pill-unavailable' }}">
                                    {{ ucfirst($facility->status) }}
                                </span>

                                <h3>{{ $facility->name }}</h3>
                            </div>

                            <div class="fx-card-body">
                                <div class="fx-meta">
                                    <span class="fx-chip">📍 {{ $facility->location }}</span>
                                    <span class="fx-chip">👥 {{ $facility->capacity }} people</span>
                                </div>

                                <p class="fx-desc">{{ $facility->description ?: 'No description yet.' }}</p>

                                <div class="fx-card-actions">
                                    <a href="{{ route('facilities.show', $facility) }}" class="fx-btn fx-btn-sm">
                                        View Details
                                    </a>

                                    @if ($isAvailable)
                                        <a href="{{ route('bookings.create', ['facility_id' => $facility->id]) }}" class="fx-btn fx-btn-sm fx-btn-book">
                                            Book Now
                                        </a>
                                    @endif

                                    @if ($isAdmin)
                                        <a href="{{ route('facilities.edit', $facility) }}" class="fx-btn fx-btn-sm fx-btn-light">
                                            Edit
                                        </a>

                                        @include('facilities._delete', [
                                            'facility' => $facility,
                                            'small' => true,
                                        ])
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div style="margin-top: 28px;">
                    {{ $facilities->links() }}
                </div>
            @else
                <div class="fx-empty">
                    <strong>No facilities found</strong>
                    Try a different search or filter.

                    @if ($isAdmin)
                        <div style="margin-top: 16px;">
                            <a href="{{ route('facilities.create') }}" class="fx-btn">Add a facility</a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('facilitySearch');
            const searchForm = document.getElementById('facilitySearchForm');

            if (!searchInput || !searchForm) {
                return;
            }

            let searchTimer;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    searchForm.requestSubmit();
                }, 400);
            });
        });
    </script>
@endpush