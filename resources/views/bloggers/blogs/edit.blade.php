@extends('layouts.blogger')

@section('blogcontent')
<div class="container">
    <h2>Edit Blog</h2>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST"
          action="{{ route('blogger.bloggers.update', $blog) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="blog-form-grid">

            {{-- LEFT SIDE --}}
            <div class="left-panel">

                {{-- Title --}}
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                </div>

                {{-- Sub-title --}}
                <div class="mb-3">
                    <label>Sub-Title
                        <span class="info-icon" title="Your sub-title must be at least 150 characters.">i</span>
                    </label>
                    <input type="text" name="sub_title" class="form-control" value="{{ old('sub_title', $blog->sub_title) }}" required>
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label>Content</label>
                    <textarea name="content" id="content" class="form-control" rows="15">{{ old('content', $blog->content) }}</textarea>
                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="right-panel">

                {{-- Cover Image --}}
                <div class="mb-3">
                    <label>Cover Image
                        <span class="info-icon" title="Upload A Cover Image">i</span>
                    </label>
                    @if($blog->cover_image)
                        <img src="{{ asset($blog->cover_image) }}" alt="Current cover" class="img-fluid rounded mb-2">
                        <div class="text-muted small mb-1">Choose a file only to replace this image.</div>
                    @endif
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                </div>

                {{-- Excerpt --}}
                <div class="mb-3">
                    <label>
                        Excerpt
                        <span class="info-icon" title="Short summary (600 characters)">i</span>
                    </label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="4" maxlength="600">{{ old('excerpt', $blog->excerpt) }}</textarea>

                    <div class="text-muted small">
                        <span id="excerptWords">0</span> words •
                        <span id="excerptChars">0</span>/600 characters
                    </div>
                </div>

                <div class="mb-3 hint-box">
                    ⏱ Estimated reading time: <strong><span id="readTime">0</span> min read</strong>
                </div>

                {{-- Reading Time (auto note) --}}
                <div class="mb-3 hint-box">
                    ⏱ Reading time is auto-calculated from content
                </div>

                <button type="submit" class="btn btn-success w-100">
                    {{ $blog->status === 'draft' ? 'Submit for Approval 🚀' : 'Update Blog ✏️' }}
                </button>

                @if($blog->status === 'draft')
                    <button type="submit" name="action" value="draft" formnovalidate
                            class="btn btn-outline-secondary w-100 mt-2">
                        Save draft 📝
                    </button>
                @endif

                <div class="text-muted small text-center mt-2" id="autosaveNote"></div>

            </div>

        </div>
    </form>
</div>


@include('components.head.tinymce-config')
<script>
const excerpt = document.getElementById('excerpt');
const wordsEl = document.getElementById('excerptWords');
const charsEl = document.getElementById('excerptChars');

function countExcerpt() {
    const text = excerpt.value.trim();
    wordsEl.innerText = text === '' ? 0 : text.split(/\s+/).length;
    charsEl.innerText = text.length;
}
excerpt.addEventListener('input', countExcerpt);
countExcerpt();

// Autosave in this browser every 5 seconds (works offline)
window.addEventListener('load', () => {
    const key = 'draft:{{ auth()->id() }}:' + location.pathname;
    const fields = ['title', 'sub_title', 'excerpt'];
    const field = name => document.querySelector('[name="' + name + '"]');

    const wait = setInterval(() => {
        const ed = window.tinymce && tinymce.get('content');
        if (!ed || !ed.initialized) return;
        clearInterval(wait);

        // Reading time: show it on load and while typing
        const readTime = () => {
            const words = ed.getContent({ format: 'text' }).trim().split(/\s+/).filter(Boolean).length;
            document.getElementById('readTime').innerText = Math.ceil(words / 200);
        };
        readTime();
        ed.on('input change SetContent', readTime);

        try {
            const old = JSON.parse(localStorage.getItem(key));
            if (old && old.content !== ed.getContent() && confirm('Restore your unsaved writing?')) {
                fields.forEach(name => field(name).value = old[name] || '');
                ed.setContent(old.content);
                countExcerpt();
            }
        } catch (e) {}

        setInterval(() => {
            const data = { content: ed.getContent() };
            fields.forEach(name => data[name] = field(name).value);
            if (!data.content && !data.title) return;
            try {
                localStorage.setItem(key, JSON.stringify(data));
                document.getElementById('autosaveNote').innerText = 'Autosaved on this device';
            } catch (e) {}
        }, 5000);
    }, 500);
});
</script>


<style>
.info-icon {
    color: red;
    display: inline-flex;
    align-items: center;
    font-weight: bold;
    cursor: pointer;
    margin-left: 4px;
    margin-bottom: 4px;
    border: 1px solid red;
    border-radius: 50%;
    width: 16px;
    height: 16px;
    padding-left: 6px;
    font-size: 0.6rem;
    line-height: 1;
    vertical-align: middle;
    background-color: transparent;
    transition: all 0.2s ease;
}

.info-icon:hover {
    background-color: red;
    color: white;
}

.info-icon[title]:hover::after {
    content: attr(title);
    position: absolute;
    background: #333;
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 0.8rem;
    white-space: nowrap;
    margin-left: 5px;
    z-index: 100;
}
</style>
@endsection