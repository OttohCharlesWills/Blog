@extends('layouts.admin')

@section('admincontent')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-semi-condensed:600,700" rel="stylesheet">
<style>
    .adm {
        --ink: #14232b;
        --muted: #5b6b73;
        --line: #dfe5e8;
        --paper: #f4f6f7;
        --amber: #f0a30a;
        --amber-dark: #d98f00;
        font-family: 'Barlow', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        max-width: 1100px;
        margin: 0 auto;
        padding: 2rem 1.25rem 3rem;
    }
    .adm *, .adm *::before, .adm *::after { box-sizing: border-box; }

    .adm-head { margin-bottom: 1.75rem; }
    .adm-head .bar { width: 44px; height: 4px; background: var(--amber); border-radius: 2px; margin-bottom: .9rem; }
    .adm-head h1 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.1rem;
        line-height: 1.1;
        margin: 0 0 .35rem;
    }
    .adm-head p { margin: 0; color: var(--muted); font-size: 1.02rem; }

    /* Stat strip */
    .adm-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .adm-stat { background: #fff; padding: 1.2rem 1.3rem 1.3rem; }
    .adm-stat .tile {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        font-size: 1.2rem;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 13%, #fff);
        margin-bottom: .9rem;
    }
    .adm-stat .num {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.4rem;
        line-height: 1;
        margin-bottom: .3rem;
    }
    .adm-stat .lbl { color: var(--muted); font-size: .97rem; font-weight: 500; }
    .c-users { --c: #1d3440; }
    .c-total { --c: #2b7a8c; }
    .c-pending { --c: #d98f00; }
    .c-published { --c: #2f7d57; }

    /* Activity panel */
    .adm-panel { background: #fff; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
    .adm-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--line);
    }
    .adm-panel-head h2 {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin: 0;
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.25rem;
    }
    .adm-panel-head h2 i { color: var(--amber-dark); }

    .live { display: inline-flex; align-items: center; gap: .45rem; font-size: .88rem; font-weight: 600; color: var(--muted); }
    .live::before {
        content: '';
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #2f7d57;
        animation: pulse 2s ease-in-out infinite;
    }
    .live.is-error::before { background: #b42318; animation: none; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }

    .feed { list-style: none; margin: 0; padding: 0; }
    .feed li {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: .9rem 1.25rem;
        border-bottom: 1px solid var(--line);
    }
    .feed li:last-child { border-bottom: 0; }
    .feed li:hover { background: #fafbfb; }
    .feed .f-icon {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #eaf0f3;
        color: #1d3440;
        font-size: .95rem;
    }
    .feed .f-text { flex: 1 1 auto; min-width: 0; }
    .feed .f-title { font-weight: 600; }
    .feed .f-desc { color: var(--muted); }
    .feed .f-time { flex: 0 0 auto; color: var(--muted); font-size: .9rem; white-space: nowrap; }
    .feed .f-empty { justify-content: center; color: var(--muted); padding: 2.25rem 1rem; }

    @media (max-width: 900px) { .adm-stats { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 520px) {
        .adm { padding: 1.5rem .9rem 2.5rem; }
        .adm-head h1 { font-size: 1.7rem; }
        .feed li { flex-wrap: wrap; }
        .feed .f-time { margin-left: 49px; }
    }
    @media (prefers-reduced-motion: reduce) { .live::before { animation: none; } }
</style>

<div class="adm">

    <div class="adm-head">
        <div class="bar"></div>
        <h1>Welcome back, {{ Auth::user()->name }}</h1>
        <p>Here's what's happening across the site.</p>
    </div>

    {{-- Stats --}}
    <div class="adm-stats">
        <div class="adm-stat c-users">
            <span class="tile"><i class="bi bi-people"></i></span>
            <div class="num">{{ $totalUsers }}</div>
            <div class="lbl">Users</div>
        </div>
        <div class="adm-stat c-total">
            <span class="tile"><i class="bi bi-journal-text"></i></span>
            <div class="num">{{ $totalBlogs }}</div>
            <div class="lbl">Total blogs</div>
        </div>
        <div class="adm-stat c-pending">
            <span class="tile"><i class="bi bi-hourglass-split"></i></span>
            <div class="num">{{ $pendingBlogs }}</div>
            <div class="lbl">Pending review</div>
        </div>
        <div class="adm-stat c-published">
            <span class="tile"><i class="bi bi-check-circle"></i></span>
            <div class="num">{{ $publishedBlogs }}</div>
            <div class="lbl">Published</div>
        </div>
    </div>

    {{-- Activity --}}
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h2><i class="bi bi-activity"></i> Recent activity</h2>
            <span class="live" id="live-status">Live</span>
        </div>
        <ul class="feed" id="activity-feed">
            <li class="f-empty">Loading activity…</li>
        </ul>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const feed = document.getElementById('activity-feed');
    const status = document.getElementById('live-status');

    function timeAgo(value) {
        const date = new Date(value);
        if (isNaN(date)) return '';
        const secs = Math.floor((Date.now() - date.getTime()) / 1000);
        if (secs < 45) return 'Just now';
        if (secs < 3600) return Math.round(secs / 60) + ' min ago';
        if (secs < 86400) return Math.round(secs / 3600) + ' hr ago';
        return date.toLocaleDateString(undefined, { day: 'numeric', month: 'short' }) + ', ' +
               date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function makeEl(tag, className, text) {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (text !== undefined) el.textContent = text;   // textContent keeps user-supplied text safe
        return el;
    }

    function render(items) {
        const frag = document.createDocumentFragment();

        if (!items.length) {
            frag.appendChild(makeEl('li', 'f-empty', 'No activity yet.'));
        }

        items.forEach(function (item) {
            const li = makeEl('li');

            const icon = makeEl('span', 'f-icon');
            icon.appendChild(makeEl('i', 'bi bi-lightning-charge'));

            const text = makeEl('div', 'f-text');
            text.appendChild(makeEl('span', 'f-title', item.title || ''));
            if (item.description) {
                text.appendChild(makeEl('span', 'f-desc', ' \u2014 ' + item.description));
            }

            const time = makeEl('span', 'f-time', timeAgo(item.created_at));
            const full = new Date(item.created_at);
            if (!isNaN(full)) time.title = full.toLocaleString();

            li.append(icon, text, time);
            frag.appendChild(li);
        });

        feed.replaceChildren(frag);
    }

    function fetchActivities() {
        if (document.hidden) return;   // skip while the tab is in the background

        fetch("{{ route('admin.activities.latest') }}", {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function (data) {
            render(Array.isArray(data) ? data : (data.data || []));
            status.textContent = 'Live';
            status.classList.remove('is-error');
        })
        .catch(function (err) {
            console.error('Activity fetch error:', err);
            status.textContent = 'Reconnecting…';
            status.classList.add('is-error');
        });
    }

    fetchActivities();
    setInterval(fetchActivities, 5000);
});
</script>
@endsection