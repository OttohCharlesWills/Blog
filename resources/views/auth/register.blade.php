@extends('layouts.app')

@section('content')
<link href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-semi-condensed:600,700" rel="stylesheet">
<style>
    .auth {
        --ink: #14232b;
        --panel: #1d3440;
        --muted: #5b6b73;
        --line: #d3dade;
        --amber: #f0a30a;
        --amber-dark: #d98f00;
        --error: #b42318;
        font-family: 'Barlow', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        display: flex;
        justify-content: center;
        padding: 2.5rem 1rem 3.5rem;
    }
    .auth *, .auth *::before, .auth *::after { box-sizing: border-box; }

    .auth-card {
        display: grid;
        grid-template-columns: 5fr 7fr;
        width: 100%;
        max-width: 880px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 18px 40px -24px rgba(20, 35, 43, .35);
    }

    /* Left panel: the "service tag" */
    .auth-side {
        position: relative;
        background: var(--panel);
        color: #e8eef1;
        padding: 3.5rem 2rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        min-height: 100%;
    }
    .auth-side::before {            /* punched tag hole */
        content: '';
        position: absolute;
        top: 1.5rem;
        left: 2rem;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        box-shadow: inset 0 0 0 4px var(--amber);
    }
    .auth-side h2 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2rem;
        line-height: 1.1;
        letter-spacing: .01em;
        margin: 0 0 .9rem;
        color: #fff;
    }
    .auth-side p {
        margin: 0;
        font-size: 1rem;
        line-height: 1.55;
        color: #b9c7ce;
        max-width: 30ch;
    }
    .auth-side .bar {
        width: 48px;
        height: 4px;
        background: var(--amber);
        border-radius: 2px;
        margin-bottom: 1.1rem;
    }

    /* Right panel: the form, separated by a perforated edge */
    .auth-main {
        padding: 2.5rem 2.5rem 2.25rem;
        border-left: 2px dashed var(--line);
    }
    .auth-main h1 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.9rem;
        margin: 0 0 .35rem;
    }
    .auth-main .sub {
        margin: 0 0 1.75rem;
        color: var(--muted);
        font-size: 1rem;
    }

    .field { margin-bottom: 1.15rem; }
    .field label {
        display: block;
        font-weight: 600;
        font-size: .95rem;
        margin-bottom: .4rem;
    }
    .input-wrap { position: relative; }
    .auth input[type="email"],
    .auth input[type="password"],
    .auth input[type="text"] {
        width: 100%;
        height: 46px;
        padding: 0 .9rem;
        font: inherit;
        color: var(--ink);
        background: #f7f9fa;
        border: 1.5px solid var(--line);
        border-radius: 6px;
        transition: border-color .15s, box-shadow .15s, background .15s;
    }
    .auth input.has-toggle { padding-right: 4.2rem; }
    .auth input:hover { border-color: #b5c0c6; }
    .auth input:focus {
        outline: none;
        background: #fff;
        border-color: var(--ink);
        box-shadow: 0 0 0 3px rgba(240, 163, 10, .4);
    }
    .auth input.is-invalid { border-color: var(--error); }
    .auth .invalid-feedback {
        display: block;
        margin-top: .4rem;
        font-size: .9rem;
        color: var(--error);
    }
    .toggle-pw {
        position: absolute;
        top: 50%;
        right: .5rem;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--muted);
        font: inherit;
        font-size: .88rem;
        font-weight: 600;
        padding: .35rem .5rem;
        border-radius: 4px;
        cursor: pointer;
    }
    .toggle-pw:hover { color: var(--ink); }
    .toggle-pw:focus-visible { outline: 2px solid var(--ink); outline-offset: 1px; }

    .row-between {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.4rem;
        flex-wrap: wrap;
    }
    .check { display: flex; align-items: center; gap: .55rem; font-size: .95rem; }
    .check input { width: 18px; height: 18px; accent-color: var(--amber-dark); margin: 0; }
    .auth a.text-link {
        color: var(--ink);
        font-weight: 600;
        text-decoration: underline;
        text-decoration-color: var(--amber);
        text-decoration-thickness: 2px;
        text-underline-offset: 3px;
    }
    .auth a.text-link:hover { color: var(--amber-dark); }

    .btn-main {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 6px;
        background: var(--amber);
        color: var(--ink);
        font: inherit;
        font-weight: 700;
        font-size: 1.02rem;
        cursor: pointer;
        transition: background .15s, transform .05s;
    }
    .btn-main:hover { background: var(--amber-dark); }
    .btn-main:active { transform: translateY(1px); }
    .btn-main:focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }

    .divider {
        display: flex;
        align-items: center;
        gap: .9rem;
        margin: 1.5rem 0;
        color: var(--muted);
        font-size: .92rem;
    }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--line); }

    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .7rem;
        width: 100%;
        height: 48px;
        background: #fff;
        color: var(--ink);
        border: 1.5px solid var(--line);
        border-radius: 6px;
        font-weight: 600;
        text-decoration: none;
        transition: border-color .15s, background .15s;
    }
    .btn-google:hover { border-color: var(--ink); background: #f7f9fa; color: var(--ink); }
    .btn-google:focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }
    .btn-google svg { width: 20px; height: 20px; }

    .switch { margin: 1.6rem 0 0; text-align: center; color: var(--muted); }

    @media (max-width: 720px) {
        .auth-card { grid-template-columns: 1fr; }
        .auth-side { padding: 3.25rem 1.5rem 1.5rem; }
        .auth-side h2 { font-size: 1.6rem; }
        .auth-side p { max-width: none; }
        .auth-main { border-left: 0; border-top: 2px dashed var(--line); padding: 2rem 1.5rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .auth * { transition: none !important; }
    }
</style>

<div class="auth">
    <div class="auth-card">
        <aside class="auth-side">
            <div class="bar"></div>
            <h2>Join the maintenance community.</h2>
            <p>Create an account to read, save and discuss equipment care and repair guides.</p>
        </aside>

        <div class="auth-main">
            <h1>Create your account</h1>
            <p class="sub">It only takes a minute.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" type="text"
                           class="@error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}"
                           required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email"
                           class="@error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}"
                           required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input id="password" type="password"
                               class="has-toggle @error('password') is-invalid @enderror"
                               name="password" required autocomplete="new-password">
                        <button type="button" class="toggle-pw" data-target="password" aria-label="Show password">Show</button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field" style="margin-bottom:1.5rem">
                    <label for="password-confirm">Confirm password</label>
                    <div class="input-wrap">
                        <input id="password-confirm" type="password" class="has-toggle"
                               name="password_confirmation" required autocomplete="new-password">
                        <button type="button" class="toggle-pw" data-target="password-confirm" aria-label="Show password">Show</button>
                    </div>
                </div>

                <button type="submit" class="btn-main">Create account</button>
            </form>

            <div class="divider">or</div>

            <a href="{{ route('login.google') }}" class="btn-google">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.5 17.7 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.5-4.1 7-10.2 7-17.6z"/>
                    <path fill="#FBBC05" d="M10.5 28.7c-.5-1.4-.8-3-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.100 0 24s.9 7.600 2.600 10.800l7.900-6.100z"/>
                    <path fill="#34A853" d="M24 48c6.500 0 11.900-2.100 15.900-5.800l-7.600-5.900c-2.100 1.400-4.900 2.300-8.300 2.300-6.300 0-11.600-4-13.500-9.800l-7.900 6.100C6.500 42.600 14.600 48 24 48z"/>
                </svg>
                Sign up with Google
            </a>

            <p class="switch">Already have an account? <a class="text-link" href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.toggle-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
</script>
@endsection