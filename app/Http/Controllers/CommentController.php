<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class CommentController extends Controller
{
    // ---------- READER ----------
    public function login(Blog $blog)
    {
        session(['comment_return' => $blog->id]);
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        $blog = Blog::findOrFail(session('comment_return'));
        $back = redirect(route('blog.show', $blog->slug) . '#comments');

        if ($request->has('error')) {
            return $back;
        }

        $user = Socialite::driver('google')->user();

        // Remember the reader on this device for one year (Laravel encrypts cookies)
        cookie()->queue('commenter', json_encode([
            'name' => $user->getName() ?: 'Reader',
            'email' => $user->getEmail(),
            'avatar' => $user->getAvatar(),
        ]), 60 * 24 * 365);

        return $back;
    }

    // public function store(Request $request, Blog $blog)
    // {
    //     abort_unless($blog->allow_comments && $blog->status === 'published', 403);
    //     $who = json_decode($request->cookie('commenter', ''), true);
    //     abort_unless($who, 403);

    //     $data = $request->validate(['body' => 'required|string|max:2000']);
    //     $blog->guestComments()->create($data + $who);

    //     return redirect(route('blog.show', $blog->slug) . '#comments');
    // }

    public function store(Request $request, Blog $blog)
    {
        abort_unless($blog->allow_comments && $blog->status === 'published', 403);
        $who = json_decode($request->cookie('commenter', ''), true);
        abort_unless($who, 403);

        $data = $request->validate([
            'body' => 'required|string|max:1500',
            'parent_id' => ['nullable', \Illuminate\Validation\Rule::exists('blog_comments', 'id')
                ->where('blog_id', $blog->id)->whereNull('parent_id')],
        ]);
        $blog->guestComments()->create($data + $who);

        if ($blog->user && $blog->user->email !== $who['email']) {
            rescue(fn () => \Illuminate\Support\Facades\Mail::to($blog->user->email)->send(new \App\Mail\NoticeMail(
                'New comment on your post', "{$who['name']} wrote on \"{$blog->title}\":\n\n{$data['body']}",
                route('blog.show', $blog->slug) . '#comments', 'View and reply')));
        }
        return redirect(route('blog.show', $blog->slug) . '#comments');
    }

    public function forget()
    {
        cookie()->queue(cookie()->forget('commenter'));
        return back();
    }

    // ---------- ADMIN (all posts) ----------
    private function isAdmin(): bool
    {
        return strtolower((string) auth()->user()->role) === 'admin';
    }

    public function adminIndex()
    {
        abort_unless($this->isAdmin(), 403);
        $blogs = Blog::with(['guestComments', 'user'])->latest()->paginate(20);
        return view('admin.comment.comment', compact('blogs'));
    }

    public function adminToggle(Blog $blog)
    {
        abort_unless($this->isAdmin(), 403);
        $blog->allow_comments = !$blog->allow_comments;
        $blog->save();
        return back();
    }

    public function adminToggleAll(Request $request)
    {
        abort_unless($this->isAdmin(), 403);
        Blog::query()->update(['allow_comments' => $request->boolean('on')]);
        return back();
    }

    public function adminDestroy(BlogComment $comment)
    {
        abort_unless($this->isAdmin(), 403);
        $comment->delete();
        return back();
    }

    // ---------- BLOGGER (own posts only) ----------
    public function bloggerIndex()
    {
        $blogs = Blog::where('user_id', auth()->id())
            ->with(['guestComments', 'user'])->latest()->paginate(20);
        return view('bloggers.comment.comment', compact('blogs'));
    }

    public function bloggerToggle(Blog $blog)
    {
        abort_unless($blog->user_id == auth()->id(), 403);
        $blog->allow_comments = !$blog->allow_comments;
        $blog->save();
        return back();
    }

    public function bloggerToggleAll(Request $request)
    {
        Blog::where('user_id', auth()->id())
            ->update(['allow_comments' => $request->boolean('on')]);
        return back();
    }

    public function bloggerDestroy(BlogComment $comment)
    {
        $blog = Blog::findOrFail($comment->blog_id);
        abort_unless($blog->user_id == auth()->id(), 403);
        $comment->delete();
        return back();
    }
}