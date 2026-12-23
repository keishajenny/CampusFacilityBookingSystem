
{{--
|--------------------------------------------------------------------------
| FILE: resources/views/users/create.blade.php
| MODULE: User Management
| PURPOSE: Create administrator and student accounts.
| FEATURES: Registration, password visibility and validation.
|--------------------------------------------------------------------------
--}}

@extends('layouts.app')

@section('title', 'Add User | Campus Facility Booking System')

@section('content')

<div class="users-page">

    {{-- Navigation bar --}}
    <nav class="users-navbar">
        <h1>Campus Facility Booking</h1>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <main class="users-container">

        {{-- Page heading --}}
        <div class="users-heading">
            <div>
                <h2>Add New User</h2>
                <p>Register a new administrator or student account.</p>
            </div>

            <a href="{{ route('users.index') }}" class="users-button">
                Back to Users
            </a>
        </div>

        {{-- Display Laravel validation errors --}}
        @if ($errors->any())
            <div class="users-alert users-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="users-card">

            {{-- User registration form --}}
            <form action="{{ route('users.store') }}" method="POST" id="createUserForm">
                @csrf

                {{-- Full name --}}
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter full name"
                        required
                    >
                </div>

                {{-- Email address --}}
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter email address"
                        required
                    >
                </div>

                {{-- Account role --}}
                <div class="form-group">
                    <label for="role">Account Role</label>

                    <select id="role" name="role" required>
                        <option value="">Select account role</option>

                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="administrator" {{ old('role') === 'administrator' ? 'selected' : '' }}>
                            Administrator
                        </option>
                    </select>
                </div>

                {{-- Password field --}}
                <div class="form-group">
                    <label for="password">Password</label>

                    <div style="position: relative; width: 100%;">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 characters"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            style="width: 100%; padding-right: 45px;"
                        >

                        {{-- Password visibility button --}}
                        <button
                            type="button"
                            id="togglePassword"
                            onclick="togglePasswordVisibility('password', 'eyeOpen', 'eyeClosed', this)"
                            aria-label="Show password"
                            aria-pressed="false"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); width: auto; padding: 4px; border: none; background: transparent; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                        >
                            {{-- Normal eye icon --}}
                            <svg id="eyeOpen"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            {{-- Slashed eye icon --}}
                            <svg id="eyeClosed"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                style="display: none;">
                                <path d="M3 3l18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                            </svg>
                        </button>

                    </div>
                </div>

                {{-- Confirm password field --}}
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>

                    <div style="position: relative; width: 100%;">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            style="width: 100%; padding-right: 45px;"
                        >

                        {{-- Confirmation password visibility button --}}
                        <button
                            type="button"
                            id="toggleConfirmation"
                            onclick="togglePasswordVisibility('password_confirmation', 'confirmEyeOpen', 'confirmEyeClosed', this)"
                            aria-label="Show confirmation password"
                            aria-pressed="false"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); width: auto; padding: 4px; border: none; background: transparent; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center;"
                        >
                            {{-- Normal eye icon --}}
                            <svg id="confirmEyeOpen"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            {{-- Slashed eye icon --}}
                            <svg id="confirmEyeClosed"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                style="display: none;">
                                <path d="M3 3l18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                            </svg>
                        </button>

                    </div>

                    {{-- Password mismatch feedback --}}
                    <p
                        id="passwordError"
                        class="error"
                        role="alert"
                        aria-live="polite"
                        style="display: none;"
                    >
                        Passwords do not match. Please check your confirmation.
                    </p>
                </div>

                {{-- Submit registration form --}}
                <button type="submit" class="users-button">
                    Create User
                </button>

            </form>

        </div>

    </main>

</div>

{{-- JavaScript: Independent password visibility controls --}}

<script>

// Show or hide password fields independently
window.togglePasswordVisibility = function(inputId, openId, closedId, button) {

    const input = document.getElementById(inputId);
    const openIcon = document.getElementById(openId);
    const closedIcon = document.getElementById(closedId);

    const isHidden = input.type === 'password';

    input.type = isHidden ? 'text' : 'password';

    openIcon.style.display = isHidden ? 'none' : 'block';
    closedIcon.style.display = isHidden ? 'block' : 'none';

    button.setAttribute(
        'aria-label',
        isHidden ? 'Hide password' : 'Show password'
    );

    button.setAttribute('aria-pressed', String(isHidden));
};


// Password confirmation validation
const form = document.getElementById('createUserForm');

const password = document.getElementById('password');
const confirmation = document.getElementById('password_confirmation');

const passwordError = document.getElementById('passwordError');

form.addEventListener('submit', function(event) {

    passwordError.style.display = 'none';

    if (password.value !== confirmation.value) {

        event.preventDefault();

        passwordError.style.display = 'block';

        confirmation.focus();
    }
});


// Clear mismatch message when passwords are edited
password.addEventListener('input', function() {
    passwordError.style.display = 'none';
});

confirmation.addEventListener('input', function() {
    passwordError.style.display = 'none';
});

</script>

@endsection
