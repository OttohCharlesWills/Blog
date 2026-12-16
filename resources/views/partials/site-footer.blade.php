<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <div class="logo"><span class="logo-mark"></span>Equipment</div>
                <p class="footer-blurb">Practical maintenance, servicing and repair knowledge, shared by the people who do the work.</p>
            </div>

            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('welcome') }}#featured">Blog</a></li>
                    <li><a href="{{ route('welcome') }}#topics">Topics</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>

            <div>
                <h4>Account</h4>
                <ul>
                    @auth
                        <li><a href="{{ url('/home') }}">Dashboard</a></li>
                    @else
                        @if (Route::has('login'))
                            <li><a href="{{ route('login') }}">Log in</a></li>
                        @endif
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>

        <div class="footer-bottom">&copy; {{ date('Y') }} Equipment. All rights reserved.</div>
    </div>
</footer>