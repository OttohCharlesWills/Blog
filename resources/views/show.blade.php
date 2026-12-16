<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles: shared site styles first, then blog page styles -->
    <!-- Styles: shared site styles first, then blog page styles -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('blog.css') }}">

    @php
        $topic    = ucwords(str_replace('-', ' ', $blog->focus ?? 'General'));
        $pageTitle = $blog->meta_title ?: $blog->title;
        $when     = $blog->published_at ?? $blog->created_at;
        $shareUrl = urlencode(url()->current());
        $shareText = urlencode($blog->title);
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
            <div class="prose">{!! $content !!}</div>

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
        <section class="comments" id="comments">
            <div class="narrow">
                <h2 class="comments-title">Comments <span class="count">{{ $commentsCount }}</span></h2>

                @if(session('comment_status'))
                    <div class="notice notice-ok" role="status">{{ session('comment_status') }}</div>
                @endif

                @if(! $allowComments)
                    <div class="notice">Comments are turned off for this article.</div>
                @else
                    @auth
                        <form method="POST" action="{{ route('blog.comments.store', $blog->slug) }}" class="comment-form">
                            @csrf
                            <span class="avatar sm">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <div class="cf-field">
                                <label for="body" class="sr-only">Add a comment</label>
                                <textarea id="body" name="body" rows="4" maxlength="1500" required
                                          placeholder="Share your thoughts or ask a question…"
                                          class="@error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                                @error('body')
                                    <span class="field-error" role="alert">{{ $message }}</span>
                                @enderror
                                <div class="cf-foot">
                                    <span class="cf-count" id="cfCount">0 / 1500</span>
                                    <button type="submit" class="btn btn-amber">Post comment</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="login-prompt">
                            <div>
                                <h3>Join the conversation</h3>
                                <p>Log in to leave a comment.</p>
                            </div>
                            <div class="login-actions">
                                <a href="{{ route('login') }}" class="btn btn-amber">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-outline">Create account</a>
                                @endif
                            </div>
                        </div>
                    @endauth
                @endif

                <ul class="comment-list">
                    @forelse($comments as $comment)
                        <li class="comment" id="comment-{{ $comment->id }}">
                            <span class="avatar sm">{{ strtoupper(mb_substr($comment->user?->name ?? '?', 0, 1)) }}</span>
                            <div class="c-body">
                                <div class="c-head">
                                    <strong>{{ $comment->user?->name ?? 'Deleted user' }}</strong>
                                    @if($comment->user_id === $blog->user_id)
                                        <span class="tag">Author</span>
                                    @endif
                                    <span class="muted" title="{{ $comment->created_at->format('M d, Y g:i A') }}">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                <p class="c-text">{!! nl2br(e($comment->body)) !!}</p>

                                @auth
                                    @if(auth()->id() === $comment->user_id || auth()->id() === $blog->user_id)
                                        <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                              onsubmit="return confirm('Delete this comment?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="c-delete"><i class="fa-regular fa-trash-can"></i> Delete</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </li>
                    @empty
                        @if($allowComments)
                            <li class="comment-empty">No comments yet. Be the first to share your thoughts.</li>
                        @endif
                    @endforelse
                </ul>

                @if($commentsCount > $comments->count())
                    <p class="muted comments-note">Showing the latest {{ $comments->count() }} of {{ $commentsCount }} comments.</p>
                @endif
            </div>
        </section>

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
                                <span class="chip">{{ ucwords(str_replace('-', ' ', $item->focus ?? 'General')) }}</span>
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