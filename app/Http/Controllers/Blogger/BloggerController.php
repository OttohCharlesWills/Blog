<?php

namespace App\Http\Controllers\Blogger;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\BlogSubmittedMail;
use App\Mail\BlogPendingAdminMail;
use Illuminate\Support\Facades\Mail;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class BloggerController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('user_id', auth()->id())->latest()->get();

        return view('bloggers.blogs.index', compact('blogs'));
    }

    public function pending()
    {
        $pendingBlogs = Blog::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('bloggers.blogs.pending', compact('pendingBlogs'));
    }

    public function create()
    {
        return view('bloggers.blogs.create');
    }

    public function store(Request $request)
    {
        $draft = $request->input('action') === 'draft';
        $data = $this->blogData($request, $draft);

        $blog = Blog::create($data + [
            'user_id' => auth()->id(),
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'focus' => auth()->user()->focus,
        ]);

        return $this->finish($blog, $draft, 'Blog Submitted', 'submitted a new blog');
    }

    public function edit(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        return view('bloggers.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        $draft = $request->input('action') === 'draft' && $blog->status === 'draft';
        $blog->update($this->blogData($request, $draft));

        return $this->finish($blog, $draft, 'Blog Updated', 'updated the blog');
    }

    public function destroy(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        Activity::log(
            'Blog Deleted',
            auth()->user()->name . ' deleted the blog "' . $blog->title . '"'
        );

        $blog->delete();

        return back()->with('success', 'Blog deleted 🗑️');
    }

    // ---------- helpers ----------

    private function blogData(Request $request, bool $draft): array
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => ($draft ? 'nullable' : 'required') . '|string|max:255',
            'content' => $draft ? 'nullable' : 'required',
            'excerpt' => 'nullable|string|max:600',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $content = $request->content ?? '';

        $data = [
            'title' => $request->title,
            'sub_title' => $request->sub_title ?? '',
            'content' => $content,
            'excerpt' => $request->excerpt ?? Str::limit(strip_tags($content), 150),
            'time_read' => max(1, ceil(str_word_count(strip_tags($content)) / 200)),
            'status' => $draft ? 'draft' : 'pending',
        ];

        // Only set the cover if a file was chosen, so editing keeps the old one
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = Cloudinary::upload(
                $request->file('cover_image')->getRealPath(),
                ['folder' => 'blog_covers', 'resource_type' => 'image']
            )->getSecurePath();
        }

        return $data;
    }

    private function finish(Blog $blog, bool $draft, string $log, string $action)
    {
        $index = redirect()->route('blogger.bloggers.index');

        if ($draft) {
            return $index->with('success', 'Draft saved 📝');
        }

        Activity::log($log, auth()->user()->name . ' ' . $action . ' "' . $blog->title . '"');

        $this->sendSubmissionEmails($blog, $action);

        return $index->with('success', 'Blog submitted for approval ✅');
    }

    private function sendSubmissionEmails(Blog $blog, string $action): void
    {
        // Blogger
        try {
            Mail::to(auth()->user()->email)->send(new BlogSubmittedMail($blog));
        } catch (\Throwable $e) {
            report($e);
        }

        // Admins (separate, so one failure doesn't stop the other)
        try {
            $admins = User::where('role', 'admin')->pluck('email');

            if ($admins->isEmpty()) {
                logger()->error('No admin users found to email');
            } else {
                Mail::to($admins)->send(new BlogPendingAdminMail($blog, $action));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}