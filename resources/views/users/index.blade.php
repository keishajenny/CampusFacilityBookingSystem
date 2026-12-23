
@extends('layouts.app')

@section('title', 'User Management | Campus Facility Booking System')

@section('content')

<div class="users-page">

    <div class="users-container">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="users-alert users-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="users-alert users-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page Heading --}}
        <div class="users-heading">

            <div>
                <h2>User Management</h2>
                <p>Manage registered administrators and students.</p>
            </div>

            {{-- Page Actions --}}
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">

                <a href="{{ route('dashboard') }}"
                   class="fx-btn fx-btn-light">
                    ← Back
                </a>

                <a href="{{ route('users.create') }}"
                   class="users-button">
                    + Add New User
                </a>

            </div>

        </div>

        {{-- User Table --}}
        <div class="users-card">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($users as $user)

                        <tr>

                            {{-- Number --}}
                            <td>
                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                            </td>

                            {{-- Name --}}
                            <td>{{ $user->name }}</td>

                            {{-- Email --}}
                            <td>{{ $user->email }}</td>

                            {{-- Role --}}
                            <td>
                                <span class="role-badge {{ $user->role === 'administrator' ? 'role-administrator' : 'role-student' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="users-actions">

                                    <a href="{{ route('users.show', $user) }}"
                                       class="users-edit">
                                        View
                                    </a>

                                    <a href="{{ route('users.edit', $user) }}"
                                       class="users-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Are you sure you want to delete this user?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="users-delete"
                                            style="background: none; border: none; padding: 0; font: inherit; cursor: pointer;"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px;">
                                No users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{-- Pagination --}}
            <div class="users-pagination">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
