<nav class="nav" aria-label="Main Navigation">
    {{-- LINK UMUM (HOME) --}}
    <a href="{{ route('home') }}" class="@if(request()->routeIs('home')) active @endif">Home</a>

    {{-- GRUP PENGGUNA TERAUTENTIKASI (@auth) --}}
    @auth
        <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) active @endif">Dashboard</a>
        
        <div class="right">
            {{-- Nama Pengguna --}}
            <span class="muted">Hi, {{ auth()->user()->name }}</span>
            
            {{-- FORM LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    @endauth

    {{-- GRUP TAMU (GUEST) --}}
    @guest
        <div class="right">
            <a href="{{ route('login') }}" class="@if(request()->routeIs('login')) active @endif">Login</a>
            <a href="{{ route('register') }}" class="@if(request()->routeIs('register')) active @endif">Register</a>
        </div>
    @endguest
</nav>