<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\activity;
use Illuminate\Support\Facades\Mail;
use App\Mail\BlogRevokedMail;

class AdminBlogController extends Controller
{
    // LIST ALL BLOGS (search + status filter + pagination)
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

    // public function approve(Blog $blog)
    // {
    //     $blog->update(['status' => 'published']);

    //     Activity::log(
    //         "Blog approved",
    //         "Admin approved blog: {$blog->title}"
    //     );

    //     return back()->with('success', 'Blog approved');
    // }

    public function approve(Blog $blog)
    {
        if ($blog->status === 'published') return back();
        $first = !$blog->published_at;
        $blog->update(['status' => 'published', 'published_at' => $blog->published_at ?? now()]);
        Activity::log('Blog approved', "Admin approved blog: {$blog->title}");

        dispatch(function () use ($blog, $first) {
            $link = route('blog.show', $blog->slug);
            rescue(fn () => Mail::to($blog->user->email)->send(new \App\Mail\NoticeMail(
                'Your post is live', "\"{$blog->title}\" has been approved and published.", $link, 'View post')));

            if (!$first) return;
            foreach (\App\Models\Subscriber::whereNotNull('confirmed_at')->cursor() as $s) {
                rescue(fn () => Mail::to($s->email)->send(new \App\Mail\NoticeMail(
                    'New guide: ' . $blog->title, 'A new guide is up on Equipment.', $link, 'Read it',
                    \Illuminate\Support\Facades\URL::signedRoute('unsubscribe', $s->id))));
            }
        })->afterResponse();

        return back()->with('success', 'Blog approved');
    }

    public function pending()
    {
        // whereIn: the old where('status', [array]) does not work
        $blogs = Blog::whereIn('status', ['pending', 'revoked'])
            ->with('user')
            ->latest()
            ->get();

        return view('admin.blogs.pending', compact('blogs'));
    }

    // SHOW REVOKE FORM
    public function revokeForm(Blog $blog)
    {
        return view('admin.blogs.revoke', compact('blog'));
    }

    // REVOKE + EMAIL
    public function revokeSend(Request $request, Blog $blog)
{
    $request->validate(['reason' => 'required|string|min:10']);

    $blog->update(['status' => 'revoked']);

    Activity::log('Blog revoked', "Admin revoked blog: {$blog->title}");

    $message = 'Blog revoked and email sent';

    try {
        Mail::to($blog->user->email)->send(new BlogRevokedMail($blog, $request->reason));
    } catch (\Throwable $e) {
        report($e);
        $message = 'Blog revoked, but the email could not be sent. Check your mail settings.';
    }

    return redirect()->route('admin.blogs.index')->with('success', $message);
}

    // 🔁 MOVE BLOG BACK TO PENDING
    public function moveToPending(Blog $blog)
    {
        $blog->update([
            'status' => 'pending'
        ]);

        Activity::log(
            'Blog moved to pending',
            "Admin moved blog back to pending: {$blog->title}"
        );

        return back()->with('success', 'Blog moved back to pending');
    }

    // DELETE BLOG
    public function destroy(Blog $blog)
    {
        $blog->delete();

        Activity::log(
            'Blog deleted',
            "Admin deleted blog: {$blog->title}"
        );

        return back()->with('success', 'Blog deleted');
    }

    // FEATURES

    public function feature(Blog $blog)
    {
        $blog->update([
            'is_featured' => true,
        ]);

        Activity::log(
            'Blog featured',
            "Admin featured blog: {$blog->title}"
        );

        return back()->with('success', 'Blog marked as featured ⭐');
    }

    public function unfeature(Blog $blog)
    {
        $blog->update([
            'is_featured' => false,
        ]);

        Activity::log(
            'Blog unfeatured',
            "Admin removed featured status from: {$blog->title}"
        );

        return back()->with('success', 'Feature removed');
    }

    public function show(Blog $blog)
    {
        return view('admin.blogs.show', compact('blog'));
    }
}