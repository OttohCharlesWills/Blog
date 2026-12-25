<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GuestCommentController extends Controller
{
    // Reader side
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

    public function store(Request $request, Blog $blog)
    {
        abort_unless($blog->allow_comments && $blog->status === 'published', 403);
        $who = json_decode($request->cookie('commenter', ''), true);
        abort_unless($who, 403);

        $data = $request->validate(['body' => 'required|string|max:2000']);
        $blog->guestComments()->create($data + $who);

        return redirect(route('blog.show', $blog->slug) . '#comments');
    }

    public function forget()
    {
        cookie()->queue(cookie()->forget('commenter'));
        return back();
    }

    // Blogger and admin side
    private function isAdmin(): bool
    {
        return (bool) auth()->user()->is_admin; // change to match how you mark admins
    }

    private function myBlogs()
    {
        return Blog::query()->when(!$this->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()));
    }

    public function manage()
    {
        $blogs = $this->myBlogs()->with(['guestComments', 'user'])->latest()->paginate(20);
        return view($this->isAdmin() ? 'admin.comment.comment' : 'bloggers.comment.comment', compact('blogs'));
    }

    public function toggle(Blog $blog)
    {
        abort_unless($this->isAdmin() || $blog->user_id == auth()->id(), 403);
        $blog->allow_comments = !$blog->allow_comments;
        $blog->save();
        return back();
    }

    public function toggleAll(Request $request)
    {
        $this->myBlogs()->update(['allow_comments' => $request->boolean('on')]);
        return back();
    }

    public function destroy(BlogComment $comment)
    {
        $blog = Blog::findOrFail($comment->blog_id);
        abort_unless($this->isAdmin() || $blog->user_id == auth()->id(), 403);
        $comment->delete();
        return back();
    }
}