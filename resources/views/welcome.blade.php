<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Practical guides on equipment maintenance, servicing and repair.">

    <title>Equipment</title>

    <!-- Fonts & icons -->
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-semi-condensed:600,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Page styles -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    {{-- ================= NAVBAR ================= --}}
    <header class="navbar">
        <div class="wrap navbar-inner">
            <div class="logo">
                <a href="{{ route('welcome') }}">
                    <span class="logo-mark"></span>Equipment
                </a>
            </div>

            <nav class="nav-links">
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="{{ route('topics') }}">Topics</a>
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

    {{-- ================= HERO ================= --}}
    <section class="hero">
        <div class="wrap">
            <div class="hero-content">
                <div class="hero-bar"></div>
                <h1 class="hero-title">Keep your equipment running.</h1>
                <p class="hero-text">Maintenance guides, service checklists and repair notes from people who work with equipment every day.</p>

                {{-- SEARCH BAR (set the action to your blog search route when it exists) --}}
                <form action="{{ route('blog.index') }}" method="GET" target="_blank" class="hero-search" role="search">
                    <input type="text" name="q" placeholder="Search guides, topics, equipment…" aria-label="Search articles">
                    <button type="submit" class="btn btn-amber"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                </form>

                <div class="hero-buttons">
                    <a href="#featured" class="btn btn-amber">Read articles</a>
                    <a href="#newsletter" class="btn btn-ghost">Join the list</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATS ================= --}}
    @if(!empty($stats))
    <section class="stats-band">
        <div class="wrap">
            <div class="stats">
                <div class="stat">
                    <div class="stat-num">{{ number_format($stats['articles'] ?? 0) }}</div>
                    <div class="stat-label">Articles published</div>
                </div>
                <div class="stat">
                    <div class="stat-num">{{ number_format($stats['writers'] ?? 0) }}</div>
                    <div class="stat-label">Contributing writers</div>
                </div>
                <div class="stat">
                    <div class="stat-num">{{ number_format($stats['topics'] ?? 0) }}</div>
                    <div class="stat-label">Topics covered</div>
                </div>
                <div class="stat">
                    <div class="stat-num">{{ number_format($stats['views'] ?? 0) }}</div>
                    <div class="stat-label">Total reads</div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ================= FEATURED ================= --}}
    <section class="sec sec-paper" id="featured">
        <div class="wrap">
            <div class="sec-head">
                <h2>Featured articles</h2>
                <p>Curated guides and insights from our community of writers.</p>
            </div>

            <div class="card-grid">
                @forelse ($featuredBlogs as $blog)
                    <article class="blog-card">
                        <div class="blog-image">
                            @if($blog->cover_image)
                                <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" loading="lazy">
                            @endif
                            <span class="chip">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                        </div>

                        <div class="blog-content">
                            <h3><a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener">{{ $blog->title }}</a></h3>

                            <p>{{ Str::limit($blog->sub_title ?? strip_tags($blog->content), 120) }}</p>

                            <div class="meta">
                                <span><i class="fa-regular fa-calendar"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                                <span><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min read</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">No featured articles yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= CATEGORIES ================= --}}
    <section class="sec sec-dark" id="topics">
        <div class="wrap">
            <div class="sec-head">
                <h2>Explore by category</h2>
                <p>Browse articles by topic and find what you need to keep things working.</p>
            </div>

            <div id="categoriesGrid" class="cat-grid">
                @foreach ($categories as $index => $category)
                    {{-- TODO: link to your category page --}}
                    <a href="#" class="category-card {{ $index >= 4 ? 'is-hidden extra-category' : '' }}">
                        <span class="cat-icon"><i class="{{ $category->icon }}"></i></span>
                        <h3>{{ $category->name }}</h3>
                        <p class="cat-count">{{ $category->preview_text ?? $category->blogs_count . ' Articles Published' }}</p>

                        @if($category->latest_blog)
                            <p class="cat-latest">Latest: {{ Str::limit($category->latest_blog->title, 40) }}</p>
                        @endif
                    </a>
                @endforeach
            </div>

            @if(count($categories) > 4)
                <div class="cat-more">
                    <button id="toggleCategories" class="btn btn-ghost" type="button">See more</button>
                </div>
            @endif
        </div>
    </section>

    {{-- ================= TRENDING ================= --}}
    <section class="sec">
        <div class="wrap">
            <div class="sec-head">
                <h2>Trending this week</h2>
                <p>The most-read articles right now.</p>
            </div>

            <div class="trend-grid">
                @foreach ($trendingBlogs as $index => $blog)
                    <article class="trending-card">
                        <span class="rank-badge">{{ $index + 1 }}</span>

                        <div class="trend-img">
                            @if($blog->cover_image)
                                <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" loading="lazy">
                            @endif
                        </div>

                        <div class="trend-body">
                            <div class="trend-tags">
                                <span class="tag">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                                @if($blog->views_count > 100)
                                    <span class="hot-badge"><i class="fa-solid fa-arrow-trend-up"></i> Hot</span>
                                @endif
                            </div>

                            <h3><a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener">{{ $blog->title }}</a></h3>
                            <p class="author">by {{ $blog->user?->name }}</p>

                            <div class="meta">
                                <span><i class="fa-solid fa-eye"></i>{{ number_format($blog->views_count) }}</span>
                                <span><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= EDITOR'S PICKS ================= --}}
    @if($editorsPicks->count())
    <section class="sec sec-paper" x-data="carousel()" x-init="start()">
        <div class="wrap">
            <div class="carousel-header">
                <div class="carousel-header-top">
                    <span class="carousel-icon"><i class="fa-solid fa-star"></i></span>
                    <h2>Editor's picks</h2>
                </div>
                <p>Handpicked stories we think you'll find useful.</p>
            </div>

            <div class="carousel-box">
                @foreach($editorsPicks as $index => $post)
                    <div x-show="current === {{ $index }}" x-cloak
                         x-transition.opacity.duration.500ms
                         class="carousel-slide">

                        @if($post->cover_image)
                            <img src="{{ asset($post->cover_image) }}" alt="{{ $post->title }}">
                        @endif
                        <div class="carousel-overlay"></div>

                        <div class="carousel-content">
                            <span class="carousel-badge">{{ ucwords(str_replace('-', ' ', $post->topic)) }}</span>
                            <h3><a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener">{{ $post->title }}</a></h3>
                            <p class="carousel-excerpt">{{ $post->excerpt }}</p>
                            <div class="carousel-meta">By {{ $post->user?->name }} &bull; {{ $post->time_read ?? 5 }} min read</div>
                        </div>
                    </div>
                @endforeach

                <button @click="prev" type="button" class="carousel-nav carousel-nav-left" aria-label="Previous">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button @click="next" type="button" class="carousel-nav carousel-nav-right" aria-label="Next">
                    <i class="fa fa-chevron-right"></i>
                </button>

                <div class="carousel-dots">
                    @foreach($editorsPicks as $index => $post)
                        <button @click="go({{ $index }})" type="button"
                                :class="current === {{ $index }} ? 'active' : ''"
                                class="carousel-dot" aria-label="Go to slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ================= LATEST ARTICLES ================= --}}
    @if(!empty($latestBlogs) && count($latestBlogs))
    <section class="sec">
        <div class="wrap">
            <div class="sec-head is-row">
                <div>
                    <h2>Latest articles</h2>
                    <p>Fresh from our writers.</p>
                </div>
                {{-- TODO: link to your all-articles page --}}
                <a href="#" class="link-more">View all articles</a>
            </div>

            <div class="latest-grid">
                @foreach($latestBlogs as $blog)
                    <article class="latest-item">
                        <div class="latest-thumb">
                            @if($blog->cover_image)
                                <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}" loading="lazy">
                            @endif
                        </div>
                        <div class="latest-body">
                            <span class="tag">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                            <h3><a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener">{{ $blog->title }}</a></h3>
                            <div class="meta">
                                <span>{{ $blog->user?->name }}</span>
                                <span><i class="fa-regular fa-calendar"></i>{{ ($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= CONTRIBUTORS ================= --}}
    @if(!empty($topAuthors) && count($topAuthors))
    <section class="sec sec-paper">
        <div class="wrap">
            <div class="sec-head">
                <h2>Meet our writers</h2>
                <p>The people sharing what they know.</p>
            </div>

            <div class="author-grid">
                @foreach($topAuthors as $author)
                    <div class="author-card">
                        <div class="avatar">{{ strtoupper(mb_substr($author->name, 0, 1)) }}</div>
                        <h3>{{ $author->name }}</h3>
                        @if($author->focus)
                            <p class="author-focus">{{ ucwords(str_replace('-', ' ', $author->focus)) }}</p>
                        @endif
                        <span class="author-count">{{ $author->blogs_count }} {{ Str::plural('article', $author->blogs_count) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= MORE TO READ ================= --}}
    @if(!empty($moreBlogs) && count($moreBlogs))
    @php
        $moreTopics = $moreBlogs->pluck('topic')->filter()->unique()->values();
    @endphp
    <section class="sec" x-data="{ filter: 'all' }">
        <div class="wrap">
            <div class="sec-head is-row">
                <div>
                    <h2>More to read</h2>
                    <p>Keep browsing. Filter by topic to find what you need.</p>
                </div>
                {{-- TODO: link to your all-articles page --}}
                <a href="#" class="link-more">View all articles</a>
            </div>

            @if($moreTopics->count() > 1)
                <div class="filter-bar" role="group" aria-label="Filter by topic">
                    <button type="button" class="filter-pill"
                            :class="filter === 'all' ? 'is-active' : ''"
                            @click="filter = 'all'">All</button>
                    @foreach($moreTopics as $topic)
                        <button type="button" class="filter-pill"
                                :class="filter === '{{ Str::slug($topic) }}' ? 'is-active' : ''"
                                @click="filter = '{{ Str::slug($topic) }}'">
                            {{ ucwords(str_replace('-', ' ', $topic)) }}
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="more-panel">
                <div class="more-list">
                    @foreach($moreBlogs as $blog)
                        @php $when = $blog->published_at ?? $blog->created_at; @endphp
                        <article class="more-row"
                                 x-show="filter === 'all' || filter === '{{ Str::slug($blog->topic) }}'">
                            <div class="more-date">
                                <span class="more-day">{{ $when->format('d') }}</span>
                                <span class="more-month">{{ $when->format('M Y') }}</span>
                            </div>

                            <div class="more-main">
                                <h3><a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener">{{ $blog->title }}</a></h3>
                                <p>{{ Str::limit($blog->sub_title ?? $blog->excerpt ?? strip_tags($blog->content), 140) }}</p>
                                <span class="more-author">by {{ $blog->user?->name }}</span>
                            </div>

                            <div class="more-side">
                                <span class="tag">{{ ucwords(str_replace('-', ' ', $blog->topic)) }}</span>
                                <span class="more-read"><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min read</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ================= WRITE FOR US ================= --}}
    <section class="sec write">
        <div class="wrap write-grid">
            <div>
                <h2>Share what you know about equipment.</h2>
                <p>Got a repair trick, a service routine or a lesson learned? Write it up and help others keep their equipment in good shape.</p>
                @if (Route::has('register'))
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-amber">Become a writer</a>
                    @else
                        <a href="{{ url('/home') }}" class="btn btn-amber">Go to your dashboard</a>
                    @endguest
                @endif
            </div>

            <div class="steps">
                <div class="step">
                    <div>
                        <h3>Create your account</h3>
                        <p>Sign up with your email or Google.</p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Choose your focus</h3>
                        <p>Pick the topic you write about most.</p>
                    </div>
                </div>
                <div class="step">
                    <div>
                        <h3>Write and submit</h3>
                        <p>Follow the writer guidelines. We review each post before it goes live.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= NEWSLETTER ================= --}}
    <section class="sec sec-paper" id="newsletter">
        <div class="wrap">
            <div class="news">
                <div>
                    <h2>Get new guides in your inbox.</h2>
                    <p>Maintenance tips and our latest articles, delivered to you.</p>
                </div>

                {{-- TODO: point this action at your newsletter route --}}
                <form method="POST" action="{{ route('subscribe') }}">
                    @csrf
                    <div class="news-form">
                        <input type="email" name="email" placeholder="Your email address" required autocomplete="email" aria-label="Email address">
                        <button type="submit" class="btn btn-amber">Subscribe</button>
                    </div>

                    @if(session('subscribed'))
                        <p class="news-note" role="status">{{ session('subscribed') }}</p>
                    @else
                        <p class="news-note">No spam. Unsubscribe anytime.</p>
                    @endif

                    @error('email')
                        <p class="news-note" role="alert">{{ $message }}</p>
                    @enderror
                </form>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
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
                        <li><a href="#featured">Blog</a></li>
                        <li><a href="#topics">Topics</a></li>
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

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('toggleCategories');
        const extraCategories = document.querySelectorAll('.extra-category');

        toggleBtn?.addEventListener('click', () => {
            extraCategories.forEach(cat => cat.classList.toggle('is-hidden'));
            toggleBtn.textContent = toggleBtn.textContent === 'See more' ? 'See less' : 'See more';
        });

        function carousel() {
            return {
                current: 0,
                total: {{ $editorsPicks->count() }},
                interval: null,

                start() {
                    this.interval = setInterval(() => this.next(), 10000);
                },
                next() {
                    this.current = (this.current + 1) % this.total;
                },
                prev() {
                    this.current = (this.current - 1 + this.total) % this.total;
                },
                go(index) {
                    this.current = index;
                }
            }
        }
    </script>
</body>
</html>