<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Find maintenance and repair guides by topic.">
    <title>Topics | Equipment</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-semi-condensed:600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .tp-hero { background: #0f172a; color: #fff; padding: 64px 20px; }
        .tp-in { max-width: 1040px; margin: 0 auto; }
        .tp-hero h1 { margin: 0 0 10px; color: #fff; font: 700 clamp(2.2rem, 6vw, 3.6rem)/1.05 'Barlow Semi Condensed', sans-serif; }
        .tp-hero p { margin: 0 0 24px; color: #cbd5e1; }
        .tp-find { width: 100%; max-width: 460px; box-sizing: border-box; padding: 14px 16px; border: 0; border-radius: 8px; font: inherit; background: #fff; color: #0f172a; }
        .tp-jump { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 18px; }
        .tp-jump a { color: #fff; text-decoration: none; border: 1px solid #475569; border-radius: 99px; padding: 6px 14px; }
        .tp-jump a:hover { border-color: #f59e0b; color: #f59e0b; }
        .tp-list { padding: 24px 20px 64px; }
        .tp-row { display: grid; grid-template-columns: 280px 1fr; gap: 32px; padding: 36px 0; border-bottom: 2px solid #e2e8f0; scroll-margin-top: 80px; }
        .tp-row[hidden] { display: none; }
        .tp-row h2 { margin: 0 0 6px; font: 700 2rem/1.1 'Barlow Semi Condensed', sans-serif; border-left: 6px solid #f59e0b; padding-left: 12px; }
        .tp-count { color: #64748b; margin: 0 0 14px; }
        .tp-all { font-weight: 700; color: inherit; }
        .tp-guide { display: flex; gap: 16px; align-items: center; padding: 12px; border-radius: 10px; color: inherit; text-decoration: none; }
        .tp-guide:hover { background: #f1f5f9; }
        .tp-guide img, .tp-noimg { width: 96px; height: 72px; object-fit: cover; border-radius: 8px; flex: none; background: #e2e8f0; }
        .tp-guide strong { display: block; font-size: 1.1rem; }
        .tp-guide small { color: #64748b; }
        .tp-empty { display: none; text-align: center; padding: 48px 0; color: #64748b; }
        @media (max-width: 700px) { .tp-row { grid-template-columns: 1fr; gap: 12px; } }
    </style>
</head>
<body>
    @include('partials.site-nav')

    <main>
        <header class="tp-hero">
            <div class="tp-in">
                <h1>What needs fixing?</h1>
                <p>Pick a topic and go straight to the guides.</p>
                <input type="search" id="tpFind" class="tp-find" placeholder="Type a topic or guide title" aria-label="Find a topic or guide">
                <nav class="tp-jump" aria-label="Topics">
                    @foreach($topics as $name => $guides)
                        <a href="#{{ Str::slug($name) }}">{{ Str::headline($name) }}</a>
                    @endforeach
                </nav>
            </div>
        </header>

        <div class="tp-in tp-list">
            @forelse($topics as $name => $guides)
                <section class="tp-row" id="{{ Str::slug($name) }}">
                    <div>
                        <h2>{{ Str::headline($name) }}</h2>
                        <p class="tp-count">{{ $guides->count() }} {{ Str::plural('guide', $guides->count()) }}</p>
                        <a class="tp-all" href="{{ route('blog.index', ['topic' => $name]) }}" target="_blank">See all &rarr;</a>
                    </div>
                    <div>
                        @foreach($guides->take(3) as $blog)
                            <a class="tp-guide" href="{{ route('blog.show', $blog->slug) }}">
                                @if($blog->cover_image)
                                    <img src="{{ asset($blog->cover_image) }}" alt="" loading="lazy">
                                @else
                                    <span class="tp-noimg"></span>
                                @endif
                                <span>
                                    <strong>{{ $blog->title }}</strong>
                                    <small>{{ $blog->time_read ?? 5 }} min read</small>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <p>No topics yet. Check back soon.</p>
            @endforelse
            <p class="tp-empty" id="tpNone">Nothing matches. Try another word.</p>
        </div>
    </main>

    @include('partials.site-footer')

    <script>
        document.getElementById('tpFind').addEventListener('input', function () {
            const word = this.value.trim().toLowerCase();
            let shown = 0;
            document.querySelectorAll('.tp-row').forEach(row => {
                row.hidden = !row.textContent.toLowerCase().includes(word);
                if (!row.hidden) shown++;
            });
            document.getElementById('tpNone').style.display = word && !shown ? 'block' : 'none';
        });
    </script>
</body>
</html>