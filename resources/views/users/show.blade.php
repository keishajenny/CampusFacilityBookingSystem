
@extends('layouts.app')

@section('title', 'User Details | Campus Facility Booking System')

@section('content')

<div class="users-page">

    <nav class="users-navbar">
        <h1>Campus Facility Booking</h1>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <main class="users-container">

        <div class="users-heading">
            <div>
                <h2>User Details</h2>
                <p>View registered account information.</p>
            </div>

            <a href="{{ route('users.index') }}" class="users-button">
                Back to Users
            </a>
        </div>

        <div class="users-card">

            <div class="user-detail-item">
                <strong>Full Name</strong>
                <p>{{ $user->name }}</p>
            </div>

            <div class="user-detail-item">
                <strong>Email Address</strong>
                <p>{{ $user->email }}</p>
            </div>

            <div class="user-detail-item">
                <strong>Account Role</strong>
                <p>
                    <span class="role-badge {{ $user->role === 'administrator' ? 'role-administrator' : 'role-student' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </p>
            </div>

            <div class="user-detail-item">
                <strong>Account Created</strong>
                <p>{{ $user->created_at?->format('d M Y, H:i') ?? 'Not available' }}</p>
            </div>

            <div class="user-detail-item">
                <strong>Last Updated</strong>
                <p>{{ $user->updated_at?->format('d M Y, H:i') ?? 'Not available' }}</p>
            </div>

            <div class="users-actions" style="margin-top: 25px;">

                <a
                    href="{{ route('users.edit', $user) }}"
                    class="users-button"
                >
                    Edit User
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="users-edit"
                >
                    Cancel
                </a>

            </div>

        </div>

    </main>

</div>

@endsection
