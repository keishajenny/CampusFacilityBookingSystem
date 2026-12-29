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
     * Display the upcoming schedule for all campus facilities.
     */
    public function schedule()
    {
        $this->authorizeAdministrator();

        $schedules = Booking::with(['user', 'facility'])
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->whereIn('status', [
                Booking::STATUS_PENDING,
                Booking::STATUS_APPROVED,
            ])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->paginate(15);

        return view('bookings.schedule', compact('schedules'));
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
     * Check whether an approved booking already occupies the requested time.
     */
    private function hasApprovedConflict(
        int $facilityId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null
    ): bool {
        return Booking::query()
            ->where('facility_id', $facilityId)
            ->whereDate('booking_date', $date)
            ->where('status', Booking::STATUS_APPROVED)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->when($ignoreBookingId, fn ($query) => $query->where('id', '!=', $ignoreBookingId))
            ->exists();
    }

    /**
    * Show the form for creating a booking.
    */
    public function create(Request $request)
    {
        $request->validate([
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
            'schedule_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $facilities = Facility::available()
            ->orderBy('name')
            ->get();

        $selectedFacility = $facilities->firstWhere(
            'id',
            $request->query('facility_id')
        );

        $selectedDate = $request->query('schedule_date', now()->toDateString());

        $scheduleBookings = collect();

        if ($selectedFacility) {
            $scheduleBookings = Booking::query()
                ->where('facility_id', $selectedFacility->id)
                ->whereDate('booking_date', $selectedDate)
                ->whereIn('status', [
                    Booking::STATUS_PENDING,
                    Booking::STATUS_APPROVED,
                ])
                ->orderBy('start_time')
                ->get(['start_time', 'end_time', 'status']);
        }

        return view('bookings.create', compact(
            'facilities',
            'selectedFacility',
            'selectedDate',
            'scheduleBookings'
        ));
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
    'in:08:00,09:00,10:00,11:00,12:00,13:00,14:00,15:00,16:00,17:00',
],

'end_time' => [
    'required',
    'date_format:H:i',
    'in:09:00,10:00,11:00,12:00,13:00,14:00,15:00,16:00,17:00,18:00',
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

        if ($this->hasApprovedConflict(
            $facility->id,
            $validated['booking_date'],
            $validated['start_time'],
            $validated['end_time']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'This time overlaps an approved booking. Please choose another time.',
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

        if ($this->hasApprovedConflict(
            $facility->id,
            $validated['booking_date'],
            $validated['start_time'],
            $validated['end_time'],
            $booking->id
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'This time overlaps an approved booking. Please choose another time.',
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

        $hasConflict = $this->hasApprovedConflict(
            $booking->facility_id,
            $booking->booking_date->format('Y-m-d'),
            $booking->start_time,
            $booking->end_time,
            $booking->id
        );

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

    /**
     * Administrator delete a booking.
     */
    
/**
 * Delete a booking.
 * Administrator can delete any booking.
 * Student can only delete their own completed,
 * cancelled, or rejected bookings.
 */
public function destroy(Booking $booking)
{
    $user = auth()->user();

    // Administrator can delete any booking.
    if ($user->role === 'administrator') {

        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    // Student can only delete their own booking.
    if ($booking->user_id !== $user->id) {
        abort(403, 'You are not authorized to delete this booking.');
    }

    $status = strtolower($booking->status);

    // Check whether the booking is eligible for deletion.
    $isCancelled = $status === 'cancelled';
    $isRejected = $status === 'rejected';
    $isCompleted = $status === 'completed';

    // Approved booking can be deleted after its end time.
    $bookingEnd = \Carbon\Carbon::parse($booking->booking_date)
    ->setTimeFromTimeString($booking->end_time);

    $isFinished = $status === 'approved' && $bookingEnd->isPast();

    if (! ($isCancelled || $isRejected || $isCompleted || $isFinished)) {
        return redirect()
            ->route('bookings.index')
            ->with('error', 'Only completed, cancelled, or rejected bookings can be deleted.');
    }

    $booking->delete();

    return redirect()
        ->route('bookings.index')
        ->with('success', 'Booking deleted successfully.');
}


}
