<?php

namespace App\Http\Controllers\Blogger;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\activity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\BlogSubmittedMail;
use Illuminate\Support\Facades\Mail;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class BloggerController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('user_id', auth()->id())
                     ->latest()
                     ->get();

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



//     public function store(Request $request)
// {
//     $request->validate([
//         'title' => 'required|string|max:255',
//         'sub_title' => 'required|string|max:255',
//         'content' => 'required',
//         'excerpt' => 'nullable|string|max:600',
//         'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//     ]);

//     $coverPath = null;

//     if ($request->hasFile('cover_image')) {
//         $coverPath = Cloudinary::upload(
//             $request->file('cover_image')->getRealPath(),
//             [
//                 'folder' => 'blog_covers',
//                 'overwrite' => true,
//                 'resource_type' => 'image'
//             ]
//         )->getSecurePath();
//     }

//     // 🔥 AUTO reading time (200 words per min)
//     $wordCount = str_word_count(strip_tags($request->content));
//     $timeRead = max(1, ceil($wordCount / 200));

//     $blog = Blog::create([
//         'user_id' => auth()->id(),
//         'title' => $request->title,
//         'sub_title' => $request->sub_title,
//         'slug' => Str::slug($request->title) . '-' . uniqid(),
//         'content' => $request->content,
//         'excerpt' => $request->excerpt ?? Str::limit(strip_tags($request->content), 150),
//         'cover_image' => $coverPath,
//         'time_read' => $timeRead,
//         'status' => 'pending',
//         'focus' => auth()->user()->focus,
//     ]);

//     // Send confirmation email
//     Mail::to(auth()->user()->email)
//         ->send(new BlogSubmittedMail($blog));

//     Activity::log(
//         'Blog Submitted',
//         auth()->user()->name . ' submitted a blog titled "' . $blog->title . '"'
//     );

//     return redirect()
//         ->route('blogger.bloggers.index')
//         ->with('success', 'Blog submitted for approval ✅');
// }

public function store(Request $request)
{
    $draft = $request->input('action') === 'draft';

    $request->validate([
        'title' => 'required|string|max:255',
        'sub_title' => ($draft ? 'nullable' : 'required') . '|string|max:255',
        'content' => $draft ? 'nullable' : 'required',
        'excerpt' => 'nullable|string|max:600',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $coverPath = null;

    if ($request->hasFile('cover_image')) {
        $coverPath = Cloudinary::upload(
            $request->file('cover_image')->getRealPath(),
            [
                'folder' => 'blog_covers',
                'overwrite' => true,
                'resource_type' => 'image'
            ]
        )->getSecurePath();
    }

    // A draft may have no content or sub title yet
    $content = $request->content ?? '';

    // 🔥 AUTO reading time (200 words per min)
    $wordCount = str_word_count(strip_tags($content));
    $timeRead = max(1, ceil($wordCount / 200));

    $blog = Blog::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'sub_title' => $request->sub_title ?? '',
        'slug' => Str::slug($request->title) . '-' . uniqid(),
        'content' => $content,
        'excerpt' => $request->excerpt ?? Str::limit(strip_tags($content), 150),
        'cover_image' => $coverPath,
        'time_read' => $timeRead,
        'status' => $draft ? 'draft' : 'pending',
        'focus' => auth()->user()->focus,
    ]);

    // Drafts stop here: no emails to anyone
    if ($draft) {
        return redirect()
            ->route('blogger.bloggers.index')
            ->with('success', 'Draft saved 📝');
    }

    // Send confirmation email (a mail problem won't stop the submission)
    rescue(fn () => Mail::to(auth()->user()->email)
        ->send(new BlogSubmittedMail($blog)));

    $this->notifyAdmins($blog, 'submitted a new blog');

    Activity::log(
        'Blog Submitted',
        auth()->user()->name . ' submitted a blog titled "' . $blog->title . '"'
    );

    return redirect()
        ->route('blogger.bloggers.index')
        ->with('success', 'Blog submitted for approval ✅');
}



    public function edit(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        return view('bloggers.blogs.edit', compact('blog'));
    }

//     public function update(Request $request, Blog $blog)
// {
//     abort_if($blog->user_id !== auth()->id(), 403);

//     $request->validate([
//         'title' => 'required|string|max:255',
//         'content' => 'required',
//     ]);

//     $blog->update([
//         'title'   => $request->title,
//         'content' => $request->content,
//         'status'  => 'pending',
//     ]);

//     // 🔥 ACTIVITY LOG
//     Activity::log(
//         'Blog Updated',
//         auth()->user()->name . ' updated the blog "' . $blog->title . '"'
//     );

//     $this->notifyAdmins($blog, 'updated the blog');

//     return redirect()
//         ->route('blogger.bloggers.index')
//         ->with('success', 'Blog updated and sent for review ✨');
// }


// Replace update() in app/Http/Controllers/Blogger/BloggerController.php
public function update(Request $request, Blog $blog)
{
    abort_if($blog->user_id !== auth()->id(), 403);

    $draft = $request->input('action') === 'draft' && $blog->status === 'draft';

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

    // Only replace the cover if a new one was chosen
    if ($request->hasFile('cover_image')) {
        $data['cover_image'] = Cloudinary::upload(
            $request->file('cover_image')->getRealPath(),
            ['folder' => 'blog_covers', 'resource_type' => 'image']
        )->getSecurePath();
    }

    $blog->update($data);

    if ($draft) {
        return redirect()->route('blogger.bloggers.index')->with('success', 'Draft saved 📝');
    }

    Activity::log('Blog Updated', auth()->user()->name . ' updated the blog "' . $blog->title . '"');
    $this->notifyAdmins($blog, 'updated the blog');

    return redirect()
        ->route('blogger.bloggers.index')
        ->with('success', 'Blog updated and sent for review ✨');
}

    public function destroy(Blog $blog)
    {
        abort_if($blog->user_id !== auth()->id(), 403);

        // 🔥 ACTIVITY LOG (log BEFORE delete)
        Activity::log(
            'Blog Deleted',
            auth()->user()->name . ' deleted the blog "' . $blog->title . '"'
        );

        $blog->delete();

        return back()->with('success', 'Blog deleted 🗑️');
    }

    private function notifyAdmins(Blog $blog, string $action): void
    {
        try {
            $emails = \App\Models\User::where('role', 'admin')->pluck('email');

            if ($emails->isNotEmpty()) {
                Mail::to($emails)->send(new \App\Mail\BlogPendingAdminMail($blog, $action));
            }
        } catch (\Throwable $e) {
            report($e); // a mail problem won't stop the submission
        }
    }
}
