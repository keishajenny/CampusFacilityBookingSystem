
{{--
    FILE: resources/views/users/edit.blade.php
    MODULE: User Management
    PURPOSE: Allows administrators to update existing user accounts.
--}}

@extends('layouts.app')

@section('title', 'Edit User | Campus Facility Booking System')

{{-- Additional styling for password visibility buttons --}}
@push('styles')
<style>
    /* Positions the eye icon inside the password input */
    .password-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Creates space for the eye icon */
    .password-wrapper input {
        width: 100%;
        padding-right: 48px;
    }

    /* Styles the show/hide password button */
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        cursor: pointer;
        color: #334e75;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }

    .password-toggle:hover {
        color: #1e40af;
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
    }
</style>
@endpush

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

                {{-- Optional new password with visibility toggle --}}
                <div class="form-group">
                    <label for="password">New Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Leave blank to keep current password"
                            minlength="8"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="editPasswordToggle"
                            aria-label="Show password"
                        >
                            {{-- Eye icon: password is hidden --}}
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Confirm new password with visibility toggle --}}
                <div class="form-group">
                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter new password"
                            minlength="8"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="editConfirmPasswordToggle"
                            aria-label="Show confirm password"
                        >
                            {{-- Eye icon: password is hidden --}}
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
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

{{-- JavaScript for password visibility --}}
@push('scripts')
<script>
    // FILE: resources/views/users/edit.blade.php
    // PURPOSE: Handles show/hide password functionality.

    document.addEventListener('DOMContentLoaded', function () {

        // Reusable function for both password fields.
        function setupPasswordToggle(inputId, buttonId) {

            const passwordInput = document.getElementById(inputId);
            const toggleButton = document.getElementById(buttonId);

            if (!passwordInput || !toggleButton) {
                return;
            }

            // Normal eye icon (password hidden).
            const eyeIcon = `
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            `;

            // Crossed-out eye icon (password visible).
            const eyeOffIcon = `
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-4 4.5"/>
                    <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7a10 10 0 0 0 3-.5"/>
                </svg>
            `;

            // Listen for clicks on the eye button.
            toggleButton.addEventListener('click', function () {

                const isHidden = passwordInput.type === 'password';

                // Change password visibility.
                passwordInput.type = isHidden ? 'text' : 'password';

                // Change the eye icon.
                toggleButton.innerHTML = isHidden ? eyeOffIcon : eyeIcon;

                // Update accessibility description.
                toggleButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Hide password' : 'Show password'
                );
            });
        }

        // New Password toggle.
        setupPasswordToggle('password', 'editPasswordToggle');

        // Confirm New Password toggle.
        setupPasswordToggle(
            'password_confirmation',
            'editConfirmPasswordToggle'
        );

    });
</script>
@endpush
