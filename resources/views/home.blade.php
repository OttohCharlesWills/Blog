@extends('layouts.blogger')

@section('blogcontent')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-semi-condensed:600,700" rel="stylesheet">
<style>
    .dash {
        --ink: #14232b;
        --panel: #1d3440;
        --muted: #5b6b73;
        --line: #dfe5e8;
        --paper: #f4f6f7;
        --amber: #f0a30a;
        --amber-dark: #d98f00;
        font-family: 'Barlow', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1.25rem 3rem;
    }
    .dash *, .dash *::before, .dash *::after { box-sizing: border-box; }

    /* Header */
    .dash-head { margin-bottom: 1.75rem; }
    .dash-head .bar { width: 44px; height: 4px; background: var(--amber); border-radius: 2px; margin-bottom: .9rem; }
    .dash-head h1 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.1rem;
        line-height: 1.1;
        margin: 0 0 .35rem;
    }
    .dash-head p { margin: 0; color: var(--muted); font-size: 1.02rem; }

    /* Stat strip: one panel, divided cells */
    .stats {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .stat { background: #fff; padding: 1.15rem 1.2rem 1.2rem; }
    .stat .tile {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 8px;
        font-size: 1.15rem;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 13%, #fff);
        margin-bottom: .9rem;
    }
    .stat .num {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.2rem;
        line-height: 1;
        margin-bottom: .3rem;
    }
    .stat .lbl { color: var(--muted); font-size: .95rem; font-weight: 500; }
    .s-total { --c: #1d3440; }
    .s-pending { --c: #d98f00; }
    .s-published { --c: #2f7d57; }
    .s-drafts { --c: #6b7a82; }
    .s-views { --c: #2b7a8c; }
    .s-comments { --c: #a8452f; }

    /* Panels */
    .grid-2 { display: grid; grid-template-columns: 1.45fr 1fr; gap: 1.5rem; align-items: start; }
    .panel { background: #fff; border: 1px solid var(--line); border-radius: 10px; overflow: hidden; }
    .panel-head {
        display: flex;
        align-items: center;
        gap: .6rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--line);
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.2rem;
    }
    .panel-head i { color: var(--amber-dark); font-size: 1.1rem; }
    .panel-body { padding: 1.25rem; }

    /* Table */
    .tbl-wrap { overflow-x: auto; }
    .tbl { width: 100%; border-collapse: collapse; min-width: 520px; }
    .tbl th {
        text-align: left;
        font-weight: 600;
        font-size: .9rem;
        color: var(--muted);
        padding: .75rem 1.25rem;
        background: var(--paper);
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }
    .tbl td {
        padding: .9rem 1.25rem;
        border-bottom: 1px solid var(--line);
        font-size: .98rem;
        vertical-align: middle;
    }
    .tbl tbody tr:last-child td { border-bottom: 0; }
    .tbl tbody tr:hover td { background: #fafbfb; }
    .tbl .t-title { max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 600; }
    .tbl .t-num { font-variant-numeric: tabular-nums; }
    .tbl .t-date { color: var(--muted); white-space: nowrap; }

    .status { display: inline-flex; align-items: center; gap: .45rem; font-weight: 600; font-size: .92rem; }
    .status::before { content: ''; width: 9px; height: 9px; border-radius: 50%; background: var(--c); }
    .st-published { --c: #2f7d57; }
    .st-pending { --c: #d98f00; }
    .st-draft { --c: #6b7a82; }
    .st-revoked { --c: #b42318; }
    .st-other { --c: #14232b; }

    .empty { text-align: center; color: var(--muted); padding: 2.25rem 1rem !important; }

    /* Chart */
    .chart-box { position: relative; height: 270px; }

    /* Focus modal */
    .dash .modal-content {
        border: 1px solid var(--line);
        border-radius: 10px;
        font-family: inherit;
        box-shadow: 0 24px 60px -24px rgba(20, 35, 43, .55);
    }
    .dash .modal-header { border-bottom: 1px solid var(--line); padding: 1.1rem 1.4rem; }
    .dash .modal-title {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.35rem;
        display: flex;
        align-items: center;
        gap: .55rem;
    }
    .dash .modal-title i { color: var(--amber-dark); }
    .dash .modal-body { padding: 1.4rem; }
    .dash .modal-body p { color: var(--muted); margin: 0 0 1rem; }
    .dash .modal-footer { border-top: 1px solid var(--line); padding: 1rem 1.4rem; }
    .dash .form-select {
        height: 46px;
        font: inherit;
        background-color: #f7f9fa;
        border: 1.5px solid #d3dade;
        border-radius: 6px;
        color: var(--ink);
    }
    .dash .form-select:focus {
        background-color: #fff;
        border-color: var(--ink);
        box-shadow: 0 0 0 3px rgba(240, 163, 10, .4);
    }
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
        transition: background .15s;
    }
    .btn-main:hover { background: var(--amber-dark); }
    .btn-main:focus-visible { outline: 3px solid var(--ink); outline-offset: 2px; }

    @media (max-width: 1100px) {
        .stats { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 900px) {
        .grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 520px) {
        .stats { grid-template-columns: repeat(2, 1fr); }
        .dash-head h1 { font-size: 1.7rem; }
        .dash { padding: 1.5rem .9rem 2.5rem; }
    }
</style>

<div class="dash">

    <div class="dash-head">
        <div class="bar"></div>
        <h1>Welcome back, {{ Auth::user()->name }}</h1>
        <p>Here's how your blogs are doing today.</p>
    </div>

    {{-- Stats --}}
    <div class="stats">
        <div class="stat s-total">
            <span class="tile"><i class="bi bi-journal-text"></i></span>
            <div class="num">{{ $totalBlogs }}</div>
            <div class="lbl">Total blogs</div>
        </div>
        <div class="stat s-pending">
            <span class="tile"><i class="bi bi-hourglass-split"></i></span>
            <div class="num">{{ $pendingBlogs }}</div>
            <div class="lbl">Pending</div>
        </div>
        <div class="stat s-published">
            <span class="tile"><i class="bi bi-check-circle"></i></span>
            <div class="num">{{ $publishedBlogs }}</div>
            <div class="lbl">Published</div>
        </div>
        <div class="stat s-drafts">
            <span class="tile"><i class="bi bi-pencil-square"></i></span>
            <div class="num">{{ $draftBlogs ?? 0 }}</div>
            <div class="lbl">Drafts</div>
        </div>
        <div class="stat s-views">
            <span class="tile"><i class="bi bi-eye"></i></span>
            <div class="num">{{ $totalViews ?? 0 }}</div>
            <div class="lbl">Views</div>
        </div>
        <div class="stat s-comments">
            <span class="tile"><i class="bi bi-chat-dots"></i></span>
            <div class="num">{{ $totalComments ?? 0 }}</div>
            <div class="lbl">Comments</div>
        </div>
    </div>

    <div class="grid-2">
        {{-- Recent blogs --}}
        <div class="panel">
            <div class="panel-head"><i class="bi bi-clock-history"></i> Recent blogs</div>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBlogs ?? [] as $blog)
                            @php
                                $statusClass = match($blog->status) {
                                    'published' => 'st-published',
                                    'pending'   => 'st-pending',
                                    'draft'     => 'st-draft',
                                    'revoked'   => 'st-revoked',
                                    default     => 'st-other',
                                };
                            @endphp
                            <tr>
                                <td class="t-title" title="{{ $blog->title }}">{{ $blog->title }}</td>
                                <td><span class="status {{ $statusClass }}">{{ ucfirst($blog->status) }}</span></td>
                                <td class="t-num">{{ $blog->views_count ?? $blog->views ?? 0 }}</td>
                                <td class="t-date">{{ $blog->created_at->format('d M Y') }}</td>
                                {{-- <td>
                                    <a href="{{ route('blogger.blog.edit', $blog->id) }}">Edit</a>
                                </td> --}}
                            </tr>
                        @endforeach
                        @if(empty($recentBlogs) || count($recentBlogs) === 0)
                            <tr>
                                <td colspan="4" class="empty">No blogs yet. Your latest posts will show up here.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Chart --}}
        <div class="panel">
            <div class="panel-head"><i class="bi bi-bar-chart-line"></i> Blogs published, last 7 days</div>
            <div class="panel-body">
                <div class="chart-box">
                    <canvas id="blogStatsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- FORCE FOCUS SELECTION --}}
    @if(auth()->user()->focus === null)
        <div class="modal fade show" id="focusModal" tabindex="-1" style="display:block;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('blogger.profile.focus') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-stars"></i> Choose your focus</h5>
                        </div>
                        <div class="modal-body">
                            <p>Pick the topic you write about most. We'll tailor your blogging experience to it.</p>
                            <select name="focus" id="focusSelect" class="form-select" required>
                                <option value="">Search and select a focus</option>
                                @foreach(config('focus.options') as $focus)
                                    <option value="{{ $focus }}">
                                        {{ ucwords(str_replace('-', ' ', $focus)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn-main">Continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
        <script>
            $(document).ready(function () {
                $('#focusSelect').select2({
                    dropdownParent: $('#focusModal'),
                    placeholder: 'Search and select a focus',
                    allowClear: false,
                    width: '100%'
                });
            });
        </script>
    @endif
</div>

{{-- ChartJS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Barlow', system-ui, sans-serif";
    Chart.defaults.font.size = 13;
    Chart.defaults.color = '#5b6b73';

    const ctx = document.getElementById('blogStatsChart').getContext('2d');
    const blogStatsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($last7DaysLabels ?? []) !!},
            datasets: [{
                label: 'Blogs published',
                data: {!! json_encode($last7DaysCounts ?? []) !!},
                backgroundColor: '#f0a30a',
                hoverBackgroundColor: '#d98f00',
                borderRadius: 4,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#14232b',
                    padding: 10,
                    displayColors: false
                }
            },
            scales: {
                x: { grid: { display: false }, border: { color: '#dfe5e8' } },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#edf0f2' },
                    border: { display: false }
                }
            }
        }
    });
</script>
@endsection