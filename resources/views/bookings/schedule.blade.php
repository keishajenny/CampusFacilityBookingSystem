
@extends('layouts.app')

@section('title', 'Facility Schedule | Campus Facility Booking System')

@section('content')

<div class="fx-page">
    <main class="fx-container">

        {{-- Page Header --}}
        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">🗓️</div>
                <h2>Facility Schedule</h2>
                <p>View upcoming bookings across all campus facilities.</p>
            </div>
        </section>

        {{-- Schedule Table --}}
        <section class="fx-module fx-theme-teal" style="margin-top: 24px;">

            <h3>Upcoming Bookings</h3>

            <div style="overflow-x: auto; margin-top: 20px;">

                <table style="width: 100%; border-collapse: collapse; min-width: 650px;">

                    <thead>
                        <tr style="background: #162B4D; color: white;">
                            <th style="padding: 14px; text-align: left;">No.</th>
                            <th style="padding: 14px; text-align: left;">Facility</th>
                            <th style="padding: 14px; text-align: left;">Booked By</th>
                            <th style="padding: 14px; text-align: left;">Date</th>
                            <th style="padding: 14px; text-align: left;">Time</th>
                            <th style="padding: 14px; text-align: left;">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr style="border-bottom: 1px solid #e2e8f0;">

                                <td style="padding: 14px;">
                                    {{ $schedules->firstItem() + $loop->index }}
                                </td>

                                <td style="padding: 14px;">
                                    {{ $schedule->facility->name ?? 'N/A' }}
                                </td>

                                <td style="padding: 14px;">
                                    {{ $schedule->user->name ?? 'N/A' }}
                                </td>

                                <td style="padding: 14px;">
                                    {{ $schedule->booking_date->format('d M Y') }}
                                </td>

                                <td style="padding: 14px;">
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                <td style="padding: 14px;">
                                    <span class="fx-dashboard-status {{ $schedule->status === \App\Models\Booking::STATUS_APPROVED ? 'is-approved' : 'is-pending' }}">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" style="padding: 25px; text-align: center; color: #64748b;">
                                    No upcoming bookings available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div style="margin-top: 20px;">
                {{ $schedules->links() }}
            </div>

            {{-- Back Button --}}
            <div style="margin-top: 20px;">
                <a href="{{ route('dashboard') }}" class="fx-btn">
                    ← Back to Dashboard
                </a>
            </div>

        </section>

    </main>
</div>

@endsection
