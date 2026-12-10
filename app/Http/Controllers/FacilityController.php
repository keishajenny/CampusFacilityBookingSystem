<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    /**
     * Ensure only administrators can change facility data.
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
     * Validation rules shared by store and update.
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => [
                'required',
                Rule::in([Facility::STATUS_AVAILABLE, Facility::STATUS_UNAVAILABLE]),
            ],
        ];
    }

    /**
     * Display all facilities (administrators and students).
     */
    public function index(Request $request)
    {
        $facilities = Facility::query()
            ->search($request->query('search'))
            ->when(
                $request->query('status'),
                fn ($query, $status) => $query->where('status', $status)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Facility::count(),
            'available' => Facility::available()->count(),
            'unavailable' => Facility::where('status', Facility::STATUS_UNAVAILABLE)->count(),
        ];

        return view('facilities.index', compact('facilities', 'stats'));
    }

    /**
     * Show the form for creating a facility.
     */
    public function create()
    {
        $this->authorizeAdministrator();

        return view('facilities.create');
    }

    /**
     * Store a newly created facility.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        Facility::create($request->validate($this->rules()));

        return redirect()
            ->route('facilities.index')
            ->with('success', 'Facility added successfully.');
    }

    /**
     * Display an individual facility (administrators and students).
     */
    public function show(Facility $facility)
    {
        return view('facilities.show', compact('facility'));
    }

    /**
     * Show the form for editing a facility.
     */
    public function edit(Facility $facility)
    {
        $this->authorizeAdministrator();

        return view('facilities.edit', compact('facility'));
    }

    /**
     * Update an existing facility.
     */
    public function update(Request $request, Facility $facility)
    {
        $this->authorizeAdministrator();

        $facility->update($request->validate($this->rules()));

        return redirect()
            ->route('facilities.show', $facility)
            ->with('success', 'Facility updated successfully.');
    }

    /**
     * Quickly switch a facility between available and unavailable.
     */
    public function toggleStatus(Facility $facility)
    {
        $this->authorizeAdministrator();

        $facility->update([
            'status' => $facility->isAvailable()
                ? Facility::STATUS_UNAVAILABLE
                : Facility::STATUS_AVAILABLE,
        ]);

        return back()->with(
            'success',
            "{$facility->name} is now {$facility->status}."
        );
    }

    /**
     * Delete a facility.
     */
    public function destroy(Facility $facility)
    {
        $this->authorizeAdministrator();

        try {
            $facility->delete();
        } catch (QueryException $e) {
            // The facility is still referenced by bookings (foreign key).
            return back()->with(
                'error',
                'This facility still has bookings and cannot be deleted. Set it to unavailable instead.'
            );
        }

        return redirect()
            ->route('facilities.index')
            ->with('success', 'Facility deleted successfully.');
    }
}
