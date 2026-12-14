<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Check whether the logged-in user is an administrator.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'administrator',
            403
        );
    }

    /**
    * Display bookings.
    */
    public function index()
    {
        $user = auth()->user();

        $bookings = Booking::with(['user', 'facility'])
            ->when(
                $user->role !== 'administrator',
                fn ($query) => $query->where('user_id', $user->id)
            )
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
    * Show the form for creating a booking.
    */
    public function create()
    {
        $facilities = Facility::available()
            ->orderBy('name')
            ->get();

        return view('bookings.create', compact('facilities'));
    }

    /**
    * Store a new booking request.
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'facility_id' => [
                'required',
                'exists:facilities,id',
            ],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'purpose' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $facility = Facility::findOrFail($validated['facility_id']);

        if (! $facility->isAvailable()) {
            return back()
                ->withInput()
                ->withErrors([
                    'facility_id' => 'This facility is currently unavailable.',
                ]);
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = Booking::STATUS_PENDING;

        Booking::create($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Your booking request has been submitted successfully.');
    }


    /**
    * Display an individual booking.
    */
    public function show(Booking $booking)
    {
        // Students can only view their own bookings.
        abort_unless(
            auth()->user()->role === 'administrator' ||
            $booking->user_id === auth()->id(),
            403
        );

        $booking->load(['user', 'facility']);

        return view('bookings.show', compact('booking'));
    }


    /**
    * Show the form for editing a booking.
    */
    public function edit(Booking $booking)
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            403
        );

        abort_unless($booking->isPending(), 403);

        $facilities = Facility::available()
            ->orderBy('name')
            ->get();

        return view('bookings.edit', compact('booking', 'facilities'));
    }


    /**
    * Update an existing booking request.
    */
    public function update(Request $request, Booking $booking)
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            403
        );

        abort_unless($booking->isPending(), 403);

        $validated = $request->validate([
            'facility_id' => [
                'required',
                'exists:facilities,id',
            ],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'purpose' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $facility = Facility::findOrFail($validated['facility_id']);

        if (! $facility->isAvailable()) {
            return back()
                ->withInput()
                ->withErrors([
                    'facility_id' => 'This facility is currently unavailable.',
                ]);
        }

        $booking->update($validated);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking updated successfully.');
    }

    /**
    * Cancel the booking.
    */
    public function cancel(Booking $booking)
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            403
        );

        abort_unless($booking->isPending(), 403);

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking cancelled successfully.');
    }

    /**
    * Administrator approve the booking.
    */
    public function approve(Booking $booking)
    {
        $this->authorizeAdministrator();

        abort_unless($booking->isPending(), 403);

        $hasConflict = Booking::where('facility_id', $booking->facility_id)
            ->where('booking_date', $booking->booking_date)
            ->where('status', Booking::STATUS_APPROVED)
            ->where('start_time', '<', $booking->end_time)
            ->where('end_time', '>', $booking->start_time)
            ->exists();

        if ($hasConflict) {
            return back()->with(
                'error',
                'This facility already has an approved booking during that time.'
            );
        }

        $booking->update([
            'status' => Booking::STATUS_APPROVED,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking approved successfully.');
    }

    /**
    * Administrator reject the booking.
    */
    public function reject(Booking $booking)
    {
        $this->authorizeAdministrator();

        abort_unless($booking->isPending(), 403);

        $booking->update([
            'status' => Booking::STATUS_REJECTED,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking rejected successfully.');
    }
}
