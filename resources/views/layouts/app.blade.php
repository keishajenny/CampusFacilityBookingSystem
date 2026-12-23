<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Campus Facility Booking System')</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/university-logo.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <!-- Navigation -->
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white shadow-sm">
       <nav class="mx-auto flex w-full max-w-none flex-wrap items-center justify-between gap-6 px-8 py-4 lg:px-12">
            <!-- Brand -->
            
<a href="{{ auth()->check() ? route('facilities.index') : route('login') }}"
   class="flex items-center gap-3">

    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white border border-slate-200 p-1 shadow-sm">
        <img
            src="{{ asset('images/university-logo.png') }}"
            alt="University of Surakarta Logo"
            class="h-full w-full object-contain"
        >
    </div>

    <div>
        <h1 class="text-lg font-bold tracking-tight text-[#162B4D]">
            University Of Surakarta
        </h1>
        <p class="text-xs text-slate-500">
            Campus Facility Booking System
        </p>
    </div>
</a>


            <!-- Navigation Links -->
            


@auth
    <div class="university-navigation">

        {{-- Admin Navigation --}}
        @if (auth()->user()->role === 'administrator')
            <a href="{{ route('dashboard') }}"
               class="university-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        @else
            {{-- Student Navigation --}}
            <a href="{{ route('facilities.index') }}"
               class="university-nav-link {{ request()->routeIs('facilities.*') ? 'active' : '' }}">
                Facilities
            </a>

            <a href="{{ route('bookings.index') }}"
               class="university-nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                My Bookings
            </a>
        @endif

        {{-- User Profile --}}
        <div class="university-profile">
            <div class="university-profile-info">
                <span class="university-user-name">
                    {{ auth()->user()->name }}
                </span>

                <span class="university-user-role">
                    {{ auth()->user()->role }}
                </span>
            </div>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="university-logout">
                Logout
            </button>
        </form>

    </div>
@endauth



        </nav>
    </header>

    <!-- Main Content -->
    <main class="w-full min-h-[calc(100vh-150px)] px-5 py-8 sm:px-8 lg:px-10">

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white">
        <div class="w-full px-6 py-5 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} Campus Facility Booking System.
            All rights reserved.
        </div>
    </footer>

    @stack('scripts')

</body>
</html>
