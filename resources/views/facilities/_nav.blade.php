{{-- Top navigation shared by all facility pages --}}
<nav class="fx-nav">
    <h1>Campus Facility Booking</h1>

    <div class="fx-nav-links">
        @if (auth()->user()->role === 'administrator')
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @endif

        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
