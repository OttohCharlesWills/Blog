@extends('layouts.blogger')

@section('blogcontent')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-semi-condensed:600,700" rel="stylesheet">
<style>
    .settings {
        --ink: #14232b;
        --muted: #5b6b73;
        --line: #dfe5e8;
        --paper: #f4f6f7;
        --amber: #f0a30a;
        --amber-dark: #d98f00;
        font-family: 'Barlow', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        max-width: 620px;
        margin: 0 auto;
        padding: 2.5rem 1.25rem 3.5rem;
    }
    .settings *, .settings *::before, .settings *::after { box-sizing: border-box; }

    .settings-head { margin-bottom: 1.5rem; }
    .settings-head .bar { width: 44px; height: 4px; background: var(--amber); border-radius: 2px; margin-bottom: .9rem; }
    .settings-head h1 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.1rem;
        line-height: 1.1;
        margin: 0 0 .35rem;
    }
    .settings-head p { margin: 0; color: var(--muted); font-size: 1.02rem; }

    .s-list {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
    }
    .s-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        color: var(--ink);
        text-decoration: none;
        border-bottom: 1px solid var(--line);
        transition: background .15s;
    }
    .s-item:last-child { border-bottom: 0; }
    .s-item:hover { background: #fafbfb; color: var(--ink); }
    .s-item:focus-visible { outline: 3px solid var(--ink); outline-offset: -3px; }

    .s-icon {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 9px;
        font-size: 1.2rem;
        color: var(--panel-c, #1d3440);
        background: #eaf0f3;
        transition: background .15s, color .15s;
    }
    .s-item:hover .s-icon { background: var(--amber); color: var(--ink); }

    .s-label { flex: 1 1 auto; font-weight: 600; font-size: 1.05rem; }
    .s-chevron { flex: 0 0 auto; color: #9aa8af; font-size: 1rem; transition: transform .15s, color .15s; }
    .s-item:hover .s-chevron { color: var(--ink); transform: translateX(3px); }

    .s-soon {
        flex: 0 0 auto;
        font-size: .82rem;
        font-weight: 600;
        color: var(--muted);
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 999px;
        padding: .15rem .6rem;
    }

    @media (max-width: 520px) {
        .settings { padding: 1.75rem .9rem 2.5rem; }
        .settings-head h1 { font-size: 1.7rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .settings * { transition: none !important; }
    }
</style>

<div class="settings">

    <div class="settings-head">
        <div class="bar"></div>
        <h1>Settings</h1>
        <p>Manage your account and preferences.</p>
    </div>

    <div class="s-list">
        <a href="{{ route('bloggers.profile.account') }}" class="s-item">
            <span class="s-icon"><i class="bi bi-person-circle"></i></span>
            <span class="s-label">Profile</span>
            <i class="bi bi-chevron-right s-chevron"></i>
        </a>

        <a href="{{ route('bloggers.changeofpassword.dob') }}" class="s-item">
            <span class="s-icon"><i class="bi bi-key-fill"></i></span>
            <span class="s-label">Name</span>
            <i class="bi bi-chevron-right s-chevron"></i>
        </a>

        {{-- Placeholders for future links: replace href="#" when the pages exist --}}
        <a href="#" class="s-item" aria-disabled="true">
            <span class="s-icon"><i class="bi bi-bell-fill"></i></span>
            <span class="s-label">Notifications</span>
            <span class="s-soon">Coming soon</span>
        </a>

        <a href="#" class="s-item" aria-disabled="true">
            <span class="s-icon"><i class="bi bi-gear-fill"></i></span>
            <span class="s-label">Other settings</span>
            <span class="s-soon">Coming soon</span>
        </a>
    </div>

</div>
@endsection