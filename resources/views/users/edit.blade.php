
{{--
    FILE: resources/views/users/edit.blade.php
    MODULE: User Management
    PURPOSE: Allows administrators to update existing user accounts.
--}}

@extends('layouts.app')

@section('title', 'Edit User | Campus Facility Booking System')

@section('content')

<div class="users-page">

    {{-- Navigation bar --}}
    <nav class="users-navbar">
        <h1>Campus Facility Booking System</h1>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <main class="users-container">

        {{-- Page heading --}}
        <div class="users-heading">
            <div>
                <h2>Edit User</h2>
                <p>Update the information of an existing account.</p>
            </div>

            <a href="{{ route('users.index') }}" class="users-button">
                Back to Users
            </a>
        </div>

        {{-- Display validation errors --}}
        @if ($errors->any())
            <div class="users-alert users-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Display application error messages --}}
        @if (session('error'))
            <div class="users-alert users-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Edit user form --}}
        <div class="users-card">

            <form action="{{ route('users.update', $user) }}" method="POST">

                @csrf
                @method('PUT')

                {{-- Full name field --}}
                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                </div>

                {{-- Email address field --}}
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                </div>

                {{-- Account role selection --}}
                <div class="form-group">
                    <label for="role">Account Role</label>

                    <select id="role" name="role" required>

                        <option value="student"
                            {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="administrator"
                            {{ old('role', $user->role) === 'administrator' ? 'selected' : '' }}>
                            Administrator
                        </option>

                    </select>
                </div>

                {{-- Optional new password --}}
                <div class="form-group">
                    <label for="password">New Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Leave blank to keep current password"
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                {{-- Confirm new password --}}
                <div class="form-group">
                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Re-enter new password"
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                {{-- Submit updated information --}}
                <button type="submit" class="users-button">
                    Save Changes
                </button>

            </form>

        </div>

    </main>

</div>

@endsection
