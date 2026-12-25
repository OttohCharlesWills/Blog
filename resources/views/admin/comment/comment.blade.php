@extends('layouts.admin')

@section('admincontent')

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .cm { max-width: 820px; margin: 32px auto; padding: 0 16px; }
        .cm form { display: inline; }
        .cm button { padding: 6px 14px; cursor: pointer; }
        .cm .row { border-bottom: 1px solid #ddd; padding: 14px 0; }
        .cm .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .cm .on { background: #176b3a; color: #fff; border: 1px solid #176b3a; }
    </style>
    <main class="cm">
        <h1>All post comments</h1>
        <p>Every blogger's posts. Turn all affects everyone.</p>

        @foreach([1 => 'Turn all on', 0 => 'Turn all off'] as $on => $label)
            <form method="POST" action="{{ route('comments.all') }}" onsubmit="return confirm('{{ $label }}?')">
                @csrf
                <input type="hidden" name="on" value="{{ $on }}">
                <button>{{ $label }}</button>
            </form>
        @endforeach

        @forelse($blogs as $blog)
            <div class="row">
                <div class="top">
                    <span>
                        <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        ({{ $blog->status }}) <small>by {{ $blog->user?->name ?? 'Unknown' }}</small>
                    </span>
                    <form method="POST" action="{{ route('comments.toggle', $blog->id) }}">
                        @csrf
                        <button class="{{ $blog->allow_comments ? 'on' : '' }}">
                            Comments {{ $blog->allow_comments ? 'on' : 'off' }}
                        </button>
                    </form>
                </div>

                @if($blog->guestComments->count())
                    <details>
                        <summary>{{ $blog->guestComments->count() }} comment(s)</summary>
                        @foreach($blog->guestComments as $comment)
                            <div>
                                <p><strong>{{ $comment->name }}</strong> ({{ $comment->email }}): {{ $comment->body }}</p>
                                <form method="POST" action="{{ route('comments.remove', $comment->id) }}"
                                    onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button>Delete</button>
                                </form>
                            </div>
                        @endforeach
                    </details>
                @endif
            </div>
        @empty
            <p>No posts yet.</p>
        @endforelse

        <p>
            @if($blogs->previousPageUrl()) <a href="{{ $blogs->previousPageUrl() }}">Previous</a> @endif
            @if($blogs->nextPageUrl()) <a href="{{ $blogs->nextPageUrl() }}">Next</a> @endif
        </p>
    </main>
@endsection