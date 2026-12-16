<header class="navbar">
    <div class="wrap navbar-inner">
        <div class="logo">
            <a href="{{ route('welcome') }}">
                <span class="logo-mark"></span>Equipment
            </a>
        </div>

        <nav class="nav-links">
            <a href="{{ route('welcome') }}#featured">Blog</a>
            <a href="{{ route('welcome') }}#topics">Topics</a>
            <a href="{{ route('about') }}">About</a>
        </nav>

        @if (Route::has('login'))
            <div class="auth-links">
                @auth
                    <a href="{{ url('/home') }}">Home</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="subscribe-btn">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</header>