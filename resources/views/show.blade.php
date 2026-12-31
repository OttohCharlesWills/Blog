<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles: shared site styles first, then blog page styles -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('blog.css') }}">

    @php
        $topic     = ucwords(str_replace('-', ' ', $blog->topic));
        $pageTitle = $blog->meta_title ?: $blog->title;
        $when      = $blog->published_at ?? $blog->created_at;
        $shareUrl  = urlencode(url()->current());
        $shareText = urlencode($blog->title);

        // ---- Article body ----
        // 1) remove WordPress/Gutenberg comment markers like <!-- wp:paragraph -->
        // $body = preg_replace('/<!--.*?-->/s', '', $content ?? '');

        $body = clean($blog->content, [
            'HTML.Allowed' => 'p,br,b,strong,i,em,u,a[href|title],ul,ol,li,h1,h2,h3,h4,h5,h6,blockquote,pre,code,hr,div,span,img[src|alt|width|height],table,thead,tbody,tr,th,td',
        ]);

        // 2) old WordPress posts have no <p> tags (just blank lines between paragraphs),
        //    so wrap them. Posts that already contain block tags are left untouched.
        if (! preg_match('/<(p|h[1-6]|ul|ol|li|blockquote|table|pre|figure|div)\b/i', $body)) {
            $body = collect(preg_split('/\R{2,}/', trim($body)))
                ->filter()
                ->map(fn ($para) => '<p>' . nl2br(trim($para)) . '</p>')
                ->implode("\n");
        }
    @endphp

    <title>{{ $pageTitle }} | Equipment</title>
    <meta name="description" content="{{ $metaDescription }}">

    {{-- Link previews (WhatsApp, Facebook, X, etc.) --}}
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($blog->cover_image)
        <meta property="og:image" content="{{ asset($blog->cover_image) }}">
    @endif

    <!-- Fonts & icons -->
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-semi-condensed:600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    {{-- Article body typography. Restores paragraphs, headings, lists etc. that a CSS reset may strip. --}}
    <style>
        .prose { line-height: 1.8; font-size: 1.05rem; overflow-wrap: anywhere; }
        .prose > *:first-child { margin-top: 0; }
        .prose p { margin: 0 0 1.25em; }
        .prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
            line-height: 1.25; margin: 1.8em 0 .6em; font-weight: 700;
        }
        .prose h1 { font-size: 2rem; }
        .prose h2 { font-size: 1.6rem; }
        .prose h3 { font-size: 1.3rem; }
        .prose h4 { font-size: 1.1rem; }
        .prose ul, .prose ol { margin: 0 0 1.25em; padding-left: 1.6em; }
        .prose ul { list-style: disc; }
        .prose ol { list-style: decimal; }
        .prose li { margin: .35em 0; }
        .prose li > ul, .prose li > ol { margin: .35em 0 0; }
        .prose a { color: inherit; text-decoration: underline; }
        .prose strong, .prose b { font-weight: 700; }
        .prose em, .prose i { font-style: italic; }
        .prose img, .prose video, .prose iframe { max-width: 100%; height: auto; border-radius: 6px; margin: 1em 0; }
        .prose figure { margin: 1.5em 0; }
        .prose figcaption { font-size: .9em; opacity: .7; text-align: center; margin-top: .4em; }
        .prose blockquote { margin: 1.5em 0; padding: .2em 1.1em; border-left: 4px solid currentColor; opacity: .85; }
        .prose pre { background: rgba(0,0,0,.06); padding: 1em; border-radius: 6px; overflow-x: auto; margin: 0 0 1.25em; }
        .prose code { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: .92em; }
        .prose table { width: 100%; border-collapse: collapse; margin: 0 0 1.25em; display: block; overflow-x: auto; }
        .prose th, .prose td { border: 1px solid rgba(0,0,0,.15); padding: .55em .75em; text-align: left; }
        .prose hr { border: 0; border-top: 1px solid rgba(0,0,0,.15); margin: 2em 0; }
    </style>
</head>
<body>

    @include('partials.site-nav')

    <main>
        <article class="narrow post">

            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('welcome') }}">Home</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ $topic }}</span>
            </nav>

            <header class="post-head">
                <span class="tag">{{ $topic }}</span>
                <h1 class="post-title">{{ $blog->title }}</h1>
                @if($blog->sub_title)
                    <p class="post-lede">{{ $blog->sub_title }}</p>
                @endif

                <div class="post-meta">
                    <div class="post-author">
                        <span class="avatar sm">{{ strtoupper(mb_substr($blog->user?->name ?? 'A', 0, 1)) }}</span>
                        <div>
                            <strong>{{ $blog->user?->name ?? 'Unknown author' }}</strong>
                            <span class="muted">{{ $when->format('F d, Y') }}</span>
                        </div>
                    </div>
                    <div class="post-stats">
                        <span><i class="fa-regular fa-clock"></i>{{ $blog->time_read ?? 5 }} min read</span>
                        <span><i class="fa-solid fa-eye"></i>{{ number_format($blog->views_count ?? 0) }} views</span>
                    </div>
                </div>
            </header>

            @if($blog->cover_image)
                <figure class="post-cover">
                    <img src="{{ asset($blog->cover_image) }}" alt="{{ $blog->title }}">
                </figure>
            @endif

            {{-- Article body --}}
            <div class="prose">{!! $body !!}</div>

            @if(count($tags))
                <ul class="post-tags" aria-label="Tags">
                    @foreach($tags as $t)
                        <li>#{{ is_array($t) ? ($t['name'] ?? '') : $t }}</li>
                    @endforeach
                </ul>
            @endif

            {{-- Share --}}
            <div class="share">
                <span class="share-label">Share this article</span>
                <div class="share-btns">
                    <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <button type="button" id="copyLink" aria-label="Copy link"><i class="fa-solid fa-link"></i><span id="copyLabel">Copy link</span></button>
                </div>
            </div>

            {{-- About the author --}}
            <aside class="author-box">
                <span class="avatar">{{ strtoupper(mb_substr($blog->user?->name ?? 'A', 0, 1)) }}</span>
                <div>
                    <p class="muted">Written by</p>
                    <h3>{{ $blog->user?->name ?? 'Unknown author' }}</h3>
                    @if($blog->user?->focus)
                        <p class="muted">{{ ucwords(str_replace('-', ' ', $blog->user->focus)) }} writer</p>
                    @endif
                </div>
            </aside>

        </article>

        {{-- ================= COMMENTS ================= --}}
        {{-- ================= COMMENTS ================= --}}
        {{-- ================= COMMENTS ================= --}}
        @if($blog->allow_comments)
        @php
            $who  = json_decode(request()->cookie('commenter', ''), true);
            $list = $blog->guestComments;
        @endphp
        <section class="comments" id="comments">
            <div class="narrow">
                <h2 class="comments-title">Comments <span class="count">{{ $list->count() }}</span></h2>

                @if($who)
                    <form method="POST" action="{{ route('comments.store', $blog->id) }}" class="comment-form">
                        @csrf
                        <span class="avatar sm">{{ strtoupper(mb_substr($who['name'], 0, 1)) }}</span>
                        <div class="cf-field">
                            <p class="muted">Commenting as {{ $who['email'] }}. Your email will be visible to everyone.</p>
                            <label for="body" class="sr-only">Add a comment</label>
                            <textarea id="body" name="body" rows="4" maxlength="1500" required
                                    placeholder="Share your thoughts or ask a question…">{{ old('body') }}</textarea>
                            @error('body') <span class="field-error" role="alert">{{ $message }}</span> @enderror
                            <div class="cf-foot">
                                <span class="cf-count" id="cfCount">0 / 1500</span>
                                <button type="submit" class="btn btn-amber">Post comment</button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('comments.forget') }}">
                        @csrf
                        <button type="submit" class="c-delete">Not you? Sign out</button>
                    </form>
                @else
                    <div class="login-prompt">
                        <div>
                            <h3>Join the conversation</h3>
                            <p>No account needed. Sign in once with Google.</p>
                        </div>
                        <div class="login-actions">
                            <a href="{{ route('comments.login', $blog->id) }}" class="btn btn-amber">
                                <i class="fa-brands fa-google"></i> Continue with Google
                            </a>
                        </div>
                    </div>
                @endif

                <ul class="comment-list">
                    @forelse($list->whereNull('parent_id') as $comment)
                        <li class="comment">
                            <span class="avatar sm">{{ strtoupper(mb_substr($comment->name, 0, 1)) }}</span>
                            <div class="c-body">
                                <div class="c-head">
                                    <strong>{{ $comment->name }}</strong>
                                    <span class="muted">{{ $comment->email }}</span>
                                    <span class="muted">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="c-text">{!! nl2br(e($comment->body)) !!}</p>

                                @foreach($list->where('parent_id', $comment->id)->reverse() as $reply)
                                    <div style="margin:10px 0 0 12px;padding-left:12px;border-left:3px solid #f0a30f">
                                        <div class="c-head">
                                            <strong>{{ $reply->name }}</strong>
                                            <span class="muted">{{ $reply->email }}</span>
                                            <span class="muted">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="c-text">{!! nl2br(e($reply->body)) !!}</p>
                                    </div>
                                @endforeach

                                @if($who)
                                    <details style="margin-top:10px">
                                        <summary style="cursor:pointer;font-weight:600">Reply</summary>
                                        <form method="POST" action="{{ route('comments.store', $blog->id) }}">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <textarea name="body" rows="3" maxlength="1500" required
                                                    style="width:100%;margin:8px 0" placeholder="Write a reply…"></textarea>
                                            <button type="submit" class="btn btn-amber">Post reply</button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="comment-empty">No comments yet. Be the first to share your thoughts.</li>
                    @endforelse
                </ul>
            </div>
        </section>
        @endif

        {{-- ================= KEEP READING ================= --}}
        @if($related->count())
        <section class="sec sec-paper">
            <div class="wrap">
                <div class="sec-head">
                    <h2>Keep reading</h2>
                    <p>More from {{ $topic }}.</p>
                </div>

                <div class="card-grid">
                    @foreach($related as $item)
                        <article class="blog-card">
                            <div class="blog-image">
                                @if($item->cover_image)
                                    <img src="{{ asset($item->cover_image) }}" alt="{{ $item->title }}" loading="lazy">
                                @endif
                                <span class="chip">{{ ucwords(str_replace('-', ' ', $item->topic)) }}</span>
                            </div>
                            <div class="blog-content">
                                <h3><a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a></h3>
                                <p>{{ Str::limit($item->sub_title ?? $item->excerpt ?? strip_tags($item->content), 120) }}</p>
                                <div class="meta">
                                    <span>{{ $item->user?->name }}</span>
                                    <span><i class="fa-regular fa-clock"></i>{{ $item->time_read ?? 5 }} min read</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    </main>

    @include('partials.site-footer')

    <script>
        // Copy link
        const copyBtn = document.getElementById('copyLink');
        copyBtn?.addEventListener('click', async () => {
            const label = document.getElementById('copyLabel');
            try {
                await navigator.clipboard.writeText(window.location.href.split('#')[0]);
                label.textContent = 'Copied!';
            } catch (e) {
                label.textContent = 'Press Ctrl+C';
            }
            setTimeout(() => label.textContent = 'Copy link', 2000);
        });

        // Comment character counter
        const body = document.getElementById('body');
        const count = document.getElementById('cfCount');
        if (body && count) {
            const update = () => count.textContent = body.value.length + ' / 1500';
            body.addEventListener('input', update);
            update();
        }
    </script>
</body>
</html>