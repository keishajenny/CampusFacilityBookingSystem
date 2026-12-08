@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="users-page">

    <!-- Top navigation bar for the User Management page -->
    <div class="users-navbar">
        <h1>Campus Facility Booking System</h1>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </div>

    <!-- Main content section -->
    <div class="users-container">

        <!-- Success message after create, update, or delete -->
        @if (session('success'))
            <div class="users-alert users-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error message -->
        @if (session('error'))
            <div class="users-alert users-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page heading and Add User button -->
        <div class="users-heading">
            <div>
                <h2>User Management</h2>
                <p>Manage registered administrators and students.</p>
            </div>

            <a href="{{ route('users.create') }}" class="users-button">
                + Add New User
            </a>
        </div>

        <!-- User table card -->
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
                            <!-- Row number with pagination support -->
                            <td>
                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                            </td>

                            <!-- User name -->
                            <td>{{ $user->name }}</td>

                            <!-- User email -->
                            <td>{{ $user->email }}</td>

                            <!-- User role badge -->
                            <td>
                                <span class="role-badge {{ $user->role === 'administrator' ? 'role-administrator' : 'role-student' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <!-- Action links -->
                            <td>
                                <div class="users-actions">
                                    <a href="{{ route('users.show', $user) }}" class="users-edit">View</a>

                                    <a href="{{ route('users.edit', $user) }}" class="users-edit">Edit</a>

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
                        <!-- Message if no users exist -->
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px;">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination section -->
            <div class="users-pagination">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection