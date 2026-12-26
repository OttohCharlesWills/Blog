@extends('layouts.admin')

@section('admincontent')
<link rel="stylesheet" href="{{ asset('style.css') }}">
<style>
    .cm { max-width: 900px; margin: 0 auto; padding: 32px 20px; color: #14202b; }
    .cm *, .cm *::before, .cm *::after { box-sizing: border-box; }
    .cm form { margin: 0; }
    .cm-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
    .cm-head h1 { margin: 0 0 4px; font-size: 2rem; line-height: 1.2; }
    .cm-head p { margin: 0; color: #64748b; }
    .cm-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .cm-btn { border: 1px solid #cbd5e1; background: #fff; color: #14202b; border-radius: 8px; padding: 10px 16px; font: inherit; font-weight: 600; cursor: pointer; }
    .cm-btn:hover { background: #f1f5f9; }
    .cm-btn.primary { background: #0f172a; border-color: #0f172a; color: #fff; }
    .cm-btn.primary:hover { background: #1e293b; }
    .cm-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 20px; margin-bottom: 14px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
    .cm-top { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
    .cm-title { color: #0f172a; font-weight: 700; font-size: 1.1rem; text-decoration: none; overflow-wrap: anywhere; }
    .cm-meta { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-top: 6px; color: #64748b; font-size: .9rem; }
    .cm-badge { padding: 2px 10px; border-radius: 99px; background: #fef3c7; color: #92400e; font-weight: 600; text-transform: capitalize; }
    .cm-badge.published { background: #dcfce7; color: #166534; }
    .cm-switch { display: flex; align-items: center; gap: 10px; border: 0; background: none; padding: 4px; cursor: pointer; font: inherit; font-weight: 600; color: #64748b; white-space: nowrap; }
    .cm-track { width: 46px; height: 26px; border-radius: 99px; background: #cbd5e1; position: relative; transition: background .2s; }
    .cm-track::after { content: ""; position: absolute; width: 20px; height: 20px; top: 3px; left: 3px; border-radius: 50%; background: #fff; transition: left .2s; }
    .cm-switch.on { color: #166534; }
    .cm-switch.on .cm-track { background: #16a34a; }
    .cm-switch.on .cm-track::after { left: 23px; }
    .cm details { margin-top: 14px; border-top: 1px solid #e2e8f0; padding-top: 12px; }
    .cm summary { cursor: pointer; font-weight: 600; }
    .cm-comment { display: flex; justify-content: space-between; gap: 14px; margin-top: 10px; padding: 12px 14px; background: #f8fafc; border-radius: 8px; overflow-wrap: anywhere; }
    .cm-comment small { color: #64748b; }
    .cm-comment p { margin: 6px 0 0; white-space: pre-line; }
    .cm-delete { border: 0; background: none; color: #dc2626; font: inherit; font-weight: 600; cursor: pointer; }
    .cm-empty { text-align: center; padding: 48px 16px; color: #64748b; }
    .cm-pager { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
    .cm-pager a { text-decoration: none; }
    @media (max-width: 560px) { .cm-top { flex-direction: column; align-items: flex-start; } }
</style>

<div class="cm">
    <div class="cm-head">
        <div>
            <h1>All post comments</h1>
            <p>Every blogger's posts. Turn all affects everyone.</p>
        </div>
        <div class="cm-actions">
            @foreach([1 => 'Turn all on', 0 => 'Turn all off'] as $on => $label)
                <form method="POST" action="{{ route('admin.comments.all') }}" onsubmit="return confirm('{{ $label }} for every post by every blogger?')">
                    @csrf
                    <input type="hidden" name="on" value="{{ $on }}">
                    <button class="cm-btn {{ $on ? 'primary' : '' }}">{{ $label }}</button>
                </form>
            @endforeach
        </div>
    </div>

    @forelse($blogs as $blog)
        <div class="cm-card">
            <div class="cm-top">
                <div>
                    <a class="cm-title" href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                    <div class="cm-meta">
                        <span class="cm-badge {{ $blog->status }}">{{ $blog->status }}</span>
                        <span>by {{ $blog->user?->name ?? 'Unknown' }}</span>
                        <span>{{ $blog->guestComments->count() }} comment(s)</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.comments.toggle', $blog->id) }}">
                    @csrf
                    <button class="cm-switch {{ $blog->allow_comments ? 'on' : '' }}" role="switch"
                            aria-checked="{{ $blog->allow_comments ? 'true' : 'false' }}">
                        <span class="cm-track"></span>
                        Comments {{ $blog->allow_comments ? 'on' : 'off' }}
                    </button>
                </form>
            </div>

            @if($blog->guestComments->count())
                <details>
                    <summary>View comments</summary>
                    @foreach($blog->guestComments as $comment)
                        <div class="cm-comment">
                            <div>
                                <strong>{{ $comment->name }}</strong>
                                <small>{{ $comment->email }} · {{ $comment->created_at->diffForHumans() }}</small>
                                <p>{{ $comment->body }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.comments.remove', $comment->id) }}"
                                  onsubmit="return confirm('Delete this comment?')">
                                @csrf
                                @method('DELETE')
                                <button class="cm-delete">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </details>
            @endif
        </div>
    @empty
        <div class="cm-card cm-empty">No posts yet.</div>
    @endforelse

    <div class="cm-pager">
        @if($blogs->previousPageUrl()) <a class="cm-btn" href="{{ $blogs->previousPageUrl() }}">Previous</a> @endif
        @if($blogs->nextPageUrl()) <a class="cm-btn" href="{{ $blogs->nextPageUrl() }}">Next</a> @endif
    </div>
</div>
@endsection