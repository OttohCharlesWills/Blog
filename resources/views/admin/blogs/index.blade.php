@extends('layouts.admin')

@section('admincontent')
<div class="container">
    <h2>All Blogs</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('admin.blogs.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control"
                   placeholder="Search by title, creator name or email…">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['published', 'pending', 'draft', 'revoked'] as $s)
                    <option value="{{ $s }}" @selected(($status ?? '') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary">Search 🔍</button>
            @if(!empty($q) || !empty($status))
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Creator</th>
                <th>Actions</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
        @forelse($blogs as $blog)
            <tr>
                <td>{{ $blog->title }}</td>

                <td>
                    <span class="badge
                        {{ $blog->status === 'published' ? 'bg-success' :
                           ($blog->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                        {{ ucfirst($blog->status) }}
                    </span>
                </td>

                <td>
                    {{ $blog->user?->name ?? 'Deleted user' }} <br>
                    <small>{{ $blog->user?->email }}</small>
                </td>

                <td class="d-flex gap-2 flex-wrap">

                    {{-- VIEW --}}
                    <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-primary btn-sm">
                        View 👁
                    </a>

                    {{-- EDIT (only the admin's own blogs) --}}
                    @if((int) $blog->user_id === (int) auth()->id())
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-info btn-sm">
                            Edit ✏️
                        </a>
                    @endif

                    {{-- FEATURE / UNFEATURE --}}
                    @if(!$blog->is_featured)
                        <form method="POST" action="{{ route('admin.blogs.feature', $blog) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-warning btn-sm">⭐ Feature</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.blogs.unfeature', $blog) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-secondary btn-sm">❌ Remove Feature</button>
                        </form>
                    @endif

                    {{-- REVOKE --}}
                    @if($blog->status !== 'revoked')
                        <a href="{{ route('admin.blogs.revoke', $blog) }}" class="btn btn-warning btn-sm">
                            Revoke 🚫
                        </a>
                    @endif

                    {{-- DELETE --}}
                    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}"
                          onsubmit="return confirm('Delete permanently?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete 🗑</button>
                    </form>

                </td>
                <td>{{ $blog->created_at->diffForHumans() }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    No blogs found{{ !empty($q) ? ' for "' . $q . '"' : '' }}.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if(method_exists($blogs, 'links'))
        {{ $blogs->links('pagination::bootstrap-5') }}
    @endif
</div>
@endsection