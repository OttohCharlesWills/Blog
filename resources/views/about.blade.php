<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Equipment shares practical maintenance, servicing and repair knowledge from the people who do the work.">

    <title>About | Equipment</title>

    <!-- Shared site styles -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <!-- Fonts & icons -->
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-semi-condensed:600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        .about-story { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start; }
        .about-story h2 { margin: 0 0 14px; }
        .about-story p { margin: 0 0 16px; line-height: 1.75; }
        .about-points { display: grid; gap: 14px; }
        .about-point {
            display: flex; gap: 14px; align-items: flex-start; padding: 18px 20px;
            border: 1px solid rgba(0,0,0,.12); border-radius: 12px; background: #fff;
        }
        .about-point i { font-size: 1.25rem; margin-top: 3px; color: #d97706; }
        .about-point h3 { margin: 0 0 4px; font-size: 1.05rem; }
        .about-point p { margin: 0; font-size: .95rem; opacity: .8; line-height: 1.55; }

        .value-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .value-card { padding: 28px 24px; border: 1px solid rgba(255,255,255,.14); border-radius: 12px; }
        .value-card i { font-size: 1.5rem; color: #fbbf24; margin-bottom: 14px; display: block; }
        .value-card h3 { margin: 0 0 8px; }
        .value-card p { margin: 0; opacity: .8; line-height: 1.6; }

        @media (max-width: 800px) {
            .about-story { grid-template-columns: 1fr; gap: 28px; }
            .value-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    @include('partials.site-nav')

    @php
        // Live numbers for the stats band and writers section
        $aboutStats = [
            'articles' => \App\Models\Blog::where('status', 'published')->count(),
            'writers'  => \App\Models\Blog::where('status', 'published')->distinct('user_id')->count('user_id'),
            'views'    => (int) \App\Models\Blog::where('status', 'published')->sum('views_count'),
        ];

        $aboutWriters = \App\Models\User::withCount(['blogs' => fn ($q) => $q->where('status', 'published')])
            ->having('blogs_count', '>', 0)
            ->orderByDesc('blogs_count')
            ->take(6)
            ->get();
    @endphp

    <main>
        {{-- ================= HERO ================= --}}
        <section class="hero">
            <div class="wrap">
                <div class="hero-content">
                    <div class="hero-bar"></div>
                    <h1 class="hero-title">Knowledge from people who do the work.</h1>
                    <p class="hero-text">Equipment is a home for practical maintenance guides, service checklists and repair notes, written by the people who work with equipment every day.</p>

                    <div class="hero-buttons">
                        <a href="{{ route('blog.index') }}" class="btn btn-amber">Read articles</a>
                        @if (Route::has('register'))
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-ghost">Become a writer</a>
                            @endguest
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= STATS ================= --}}
        <section class="stats-band">
            <div class="wrap">
                <div class="stats">
                    <div class="stat">
                        <div class="stat-num">{{ number_format($aboutStats['articles']) }}</div>
                        <div class="stat-label">Articles published</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">{{ number_format($aboutStats['writers']) }}</div>
                        <div class="stat-label">Contributing writers</div>
                    </div>
                    <div class="stat">
                        <div class="stat-num">{{ number_format($aboutStats['views']) }}</div>
                        <div class="stat-label">Total reads</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= OUR STORY ================= --}}
        <section class="sec sec-paper">
            <div class="wrap about-story">
                <div>
                    <h2>Why we exist</h2>
                    <p>Good maintenance knowledge is usually passed along on the shop floor, in a chat group, or not at all. A lot of it never gets written down, and what does is often buried in manuals that are hard to follow.</p>
                    <p>Equipment is our answer to that. We collect clear, practical write-ups on servicing, maintenance and repair, so the next person facing the same problem can find a straight answer.</p>
                    <p>Every article is written by someone who has done the job, and every post is reviewed before it goes live.</p>
                </div>

                <div class="about-points">
                    <div class="about-point">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <div>
                            <h3>Practical first</h3>
                            <p>Checklists, step-by-step guides and lessons learned, not theory for its own sake.</p>
                        </div>
                    </div>
                    <div class="about-point">
                        <i class="fa-solid fa-users"></i>
                        <div>
                            <h3>Written by practitioners</h3>
                            <p>Our writers work with equipment every day and write about what they know.</p>
                        </div>
                    </div>
                    <div class="about-point">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <h3>Reviewed before publishing</h3>
                            <p>Each post is checked by our team before it appears on the site.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= WHAT WE STAND FOR ================= --}}
        <section class="sec sec-dark">
            <div class="wrap">
                <div class="sec-head">
                    <h2>What we stand for</h2>
                    <p>The principles behind every article on the site.</p>
                </div>

                <div class="value-grid">
                    <div class="value-card">
                        <i class="fa-solid fa-bullseye"></i>
                        <h3>Clarity</h3>
                        <p>Plain language and clear steps, so a guide is useful the first time you read it.</p>
                    </div>
                    <div class="value-card">
                        <i class="fa-solid fa-shield-halved"></i>
                        <h3>Safety</h3>
                        <p>Good maintenance keeps people safe as well as equipment running, and our guides say so.</p>
                    </div>
                    <div class="value-card">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                        <h3>Sharing</h3>
                        <p>Knowledge gets better when it is shared. Anyone with something useful to teach is welcome to write.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= WRITERS ================= --}}
        @if($aboutWriters->count())
        <section class="sec sec-paper">
            <div class="wrap">
                <div class="sec-head">
                    <h2>Meet our writers</h2>
                    <p>The people sharing what they know.</p>
                </div>

                <div class="author-grid">
                    @foreach($aboutWriters as $writer)
                        <div class="author-card">
                            <div class="avatar">{{ strtoupper(mb_substr($writer->name, 0, 1)) }}</div>
                            <h3>{{ $writer->name }}</h3>
                            @if($writer->focus)
                                <p class="author-focus">{{ ucwords(str_replace('-', ' ', $writer->focus)) }}</p>
                            @endif
                            <span class="author-count">{{ $writer->blogs_count }} {{ Str::plural('article', $writer->blogs_count) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ================= HOW TO WRITE FOR US ================= --}}
        <section class="sec write">
            <div class="wrap write-grid">
                <div>
                    <h2>Have something to teach?</h2>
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
    </main>

    @include('partials.site-footer')

</body>
</html>