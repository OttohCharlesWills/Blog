<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Browse every maintenance, servicing and repair guide on Equipment.">

    <title>All articles | Equipment</title>

    <!-- Shared site styles -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <!-- Fonts & icons -->
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-semi-condensed:600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        main { min-height: 75vh; }
        .page-head { padding: 88px 0 44px; }
        .page-head h1 { margin: 0 0 10px; font-size: 2.8rem; line-height: 1.12; }
        .page-head p  { margin: 0; opacity: .75; }

        .blog-search { display: flex; gap: 10px; flex-wrap: wrap; margin: 24px 0 0; }
        .blog-search input[type="text"] {
            flex: 1 1 280px; padding: 12px 14px; border: 1px solid rgba(0,0,0,.18);
            border-radius: 8px; font: inherit; background: #fff;
        }

        .topic-bar { display: flex; gap: 8px; flex-wrap: wrap; margin: 18px 0 8px; }
        .topic-bar a.filter-pill { display: inline-block; text-decoration: none; }

        .results-note { margin: 18px 0 22px; opacity: .75; font-size: .95rem; }
        .results-note a { text-decoration: underline; color: inherit; }

        .empty-box { text-align: center; padding: 64px 16px; opacity: .85; }
        .empty-box h3 { margin: 0 0 8px; }

        .pager { display: flex; justify-content: center; align-items: center; gap: 18px; margin: 40px 0 8px; flex-wrap: wrap; }
        .pager a, .pager .is-off {
            padding: 10px 18px; border-radius: 8px; border: 1px solid rgba(0,0,0,.18);
            text-decoration: none; color: inherit; font-weight: 600;
        }
        .pager .is-off { opacity: .4; cursor: default; }
        .pager a:hover { background: rgba(0,0,0,.05); }
    </style>
</head>
<body>

    @include('partials.site-nav')

    <main>
        {{-- ================= PAGE HEADER + SEARCH ================= --}}
        <section class="sec sec-paper page-head">
            <div class="wrap">
                <h1>All articles</h1>
                <p>Maintenance guides, service checklists and repair notes from our writers.</p>

                <form method="GET" action="{{ route('blog.index') }}" class="blog-search" role="search">
                    @if($topic !== '')
                        <input type="hidden" name="topic" value="{{ $topic }}">
                    @endif
                    <input type="text" name="q" value="{{ $q }}" placeholder="Search guides, topics, equipment…" aria-label="Search articles">
                    <button type="submit" class="btn btn-amber"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                </form>

                @if($topics->count())
                    <div class="topic-bar" role="group" aria-label="Filter by topic">
                        <a href="{{ route('blog.index', array_filter(['q' => $q])) }}"
                           class="filter-pill {{ $topic === '' ? 'is-active' : '' }}">All</a>

                        @foreach($topics as $t)
                            <a href="{{ route('blog.index', array_filter(['q' => $q, 'topic' => $t])) }}"
                               class="filter-pill {{ $topic === $t ? 'is-active' : '' }}">
                                {{ ucwords(str_replace('-', ' ', $t)) }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- ================= MOST READ (shown only on the unfiltered first page) --}}
        @if(isset($popular) && $popular->count())
        <section class="sec">
            <div class="wrap">
                <div class="sec-head">
                    <h2>Most read</h2>
                    <p>What other readers are opening the most.</p>
                </div>

                <div class="card-grid">
                    @foreach($popular as $blog)
                        <article class="blog-card">
                            <div class="blog-image">
                                @if($blog->cover_image)
                                    <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" loading="lazy">
                                @endif
                                <span class="chip">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                            </div>
                            <div class="blog-content">
                                <h3><a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a></h3>
                                <p>{{ Str::limit($blog->sub_title ?? $blog->excerpt ?? strip_tags($blog->content), 120) }}</p>
                                <div class="meta">
                                    <span><i class="fa-solid fa-eye"></i>{{ number_format($blog->views_count ?? 0) }}</span>
                                    <span><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min read</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ================= RESULTS ================= --}}
        <section class="sec {{ isset($popular) && $popular->count() ? 'sec-paper' : '' }}">
            <div class="wrap">

                @if(isset($popular) && $popular->count())
                    <div class="sec-head">
                        <h2>All articles</h2>
                        <p>Everything we have published, newest first.</p>
                    </div>
                @endif

                <p class="results-note">
                    {{ number_format($blogs->total()) }} {{ Str::plural('article', $blogs->total()) }}
                    @if($q !== '') matching “{{ $q }}” @endif
                    @if($topic !== '') in {{ ucwords(str_replace('-', ' ', $topic)) }} @endif
                    @if($q !== '' || $topic !== '')
                        · <a href="{{ route('blog.index') }}">Clear filters</a>
                    @endif
                </p>

                @if($blogs->count())
                    <div class="card-grid">
                        @foreach($blogs as $blog)
                            <article class="blog-card">
                                <div class="blog-image">
                                    @if($blog->cover_image)
                                        <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" loading="lazy">
                                    @endif
                                    <span class="chip">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                                </div>

                                <div class="blog-content">
                                    <h3><a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a></h3>

                                    <p>{{ Str::limit($blog->sub_title ?? $blog->excerpt ?? strip_tags($blog->content), 120) }}</p>

                                    <div class="meta">
                                        <span>{{ $blog->user?->name }}</span>
                                        <span><i class="fa-regular fa-calendar"></i>{{ ($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</span>
                                        <span><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min read</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($blogs->hasPages())
                        <nav class="pager" aria-label="Pagination">
                            @if($blogs->onFirstPage())
                                <span class="is-off">&larr; Previous</span>
                            @else
                                <a href="{{ $blogs->previousPageUrl() }}" rel="prev">&larr; Previous</a>
                            @endif

                            <span>Page {{ $blogs->currentPage() }} of {{ $blogs->lastPage() }}</span>

                            @if($blogs->hasMorePages())
                                <a href="{{ $blogs->nextPageUrl() }}" rel="next">Next &rarr;</a>
                            @else
                                <span class="is-off">Next &rarr;</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="empty-box">
                        <h3>No articles found</h3>
                        <p>Try a different search or <a href="{{ route('blog.index') }}">view all articles</a>.</p>
                    </div>
                @endif

            </div>
        </section>
    </main>

    @include('partials.site-footer')

</body>
</html>