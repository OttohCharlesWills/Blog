<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * List all blogs, with search + status filter.
     * (To show ONLY the logged-in admin's own blogs, add
     *  ->where('user_id', auth()->id()) to the query below.)
     */
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $blogs = Blog::with('user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                      ->orWhereHas('user', function ($u) use ($q) {
                          $u->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                      });
                });
            })
            ->when(
                in_array($status, ['draft', 'pending', 'published', 'revoked'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'q', 'status'));
    }

    /**
     * Show create blog form
     */
    public function create()
    {
        return view('admin.blogs.create');
    }

    /**
     * Store blog (ADMIN → publish instantly)
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('blog-covers', 'public');
        }

        Blog::create([
            'user_id'      => auth()->id(),
            'title'        => $request->title,
            'slug'         => Str::slug($request->title),
            'content'      => $request->content, // plain HTML from the editor (do NOT json_encode)
            'cover_image'  => $coverPath,
            'status'       => 'published',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog published successfully 🔥');
    }

    /**
     * Edit form (only the admin who created the blog)
     */
    public function edit(Blog $blog)
    {
        $this->ensureOwner($blog);

        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update blog (only the admin who created the blog)
     */
    public function update(Request $request, Blog $blog)
    {
        $this->ensureOwner($blog);

        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title'   => $request->title,
            'content' => $request->content,
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('blog-covers', 'public');
        }

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully 🔥');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return back()->with('success', 'Blog deleted 🗑');
    }

    /**
     * Only the admin who created the blog may edit it.
     */
    private function ensureOwner(Blog $blog): void
    {
        abort_unless(
            (int) $blog->user_id === (int) auth()->id(),
            403,
            'You can only edit your own blogs.'
        );
    }
}