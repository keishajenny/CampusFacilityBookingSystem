<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Ensure only administrators can manage users.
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
     * Display all registered users.
     */
    public function index()
    {
        $this->authorizeAdministrator();

        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a user.
     */
    public function create()
    {
        $this->authorizeAdministrator();

        return view('users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['administrator', 'student'])],
        ]);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display an individual user.
     */
    public function show(User $user)
    {
        $this->authorizeAdministrator();

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(User $user)
    {
        $this->authorizeAdministrator();

        return view('users.edit', compact('user'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['administrator', 'student'])],
        ]);

        // Prevent an administrator from removing their own privileges.
        if (
            $user->id === auth()->id() &&
            $validated['role'] !== 'administrator'
        ) {
            return back()->with('error', 'You cannot change your own administrator role.');
        }

        // Prevent removing the last administrator.
        if (
            $user->role === 'administrator' &&
            $validated['role'] !== 'administrator' &&
            User::where('role', 'administrator')->count() <= 1
        ) {
            return back()->with('error', 'The system must have at least one administrator.');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete an existing user.
     */
    public function destroy(User $user)
    {
        $this->authorizeAdministrator();

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if (
            $user->role === 'administrator' &&
            User::where('role', 'administrator')->count() <= 1
        ) {
            return back()->with('error', 'You cannot delete the last administrator.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
