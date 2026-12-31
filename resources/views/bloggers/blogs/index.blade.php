@extends('layouts.blogger')

@section('blogcontent')
<div class="container">
    <h2>My Blogs</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>

        {{-- The post was saved, so remove the autosaved copy --}}
        <script>
            Object.keys(localStorage)
                .filter(k => k.startsWith('draft:{{ auth()->id() }}:'))
                .forEach(k => localStorage.removeItem(k));
        </script>
    @endif

    <a href="{{ route('blogger.bloggers.create') }}" class="btn btn-primary mb-3">
        + New Blog
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($blogs as $blog)
                <tr>
                    <td>{{ $blog->title }}</td>
                    <td>
                        <span class="badge {{ match($blog->status) {
                            'published' => 'bg-success',
                            'pending'   => 'bg-warning text-dark',
                            'revoked'   => 'bg-danger',
                            default     => 'bg-secondary',
                        } }}">
                            {{ ucfirst($blog->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('blogger.bloggers.edit', $blog) }}"
                           class="btn btn-sm btn-warning">
                            {{ $blog->status === 'draft' ? 'Continue writing' : 'Edit' }}
                        </a>

                        <form method="POST"
                              action="{{ route('blogger.bloggers.destroy', $blog) }}"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this blog?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No blogs yet 😶</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection