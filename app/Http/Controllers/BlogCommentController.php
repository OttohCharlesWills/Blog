<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function store(Request $request, Blog $blog)
    {
        abort_unless($blog->status === 'published', 404);
        abort_unless($blog->allow_comments ?? true, 403, 'Comments are turned off for this article.');

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:1500'],
        ]);

        $blog->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => trim($data['body']),
        ]);

        return redirect(route('blog.show', $blog->slug) . '#comments')
            ->with('comment_status', 'Your comment has been posted.');
    }

    public function destroy(Request $request, Comment $comment)
    {
        $userId = $request->user()->id;

        // The comment's author, or the author of the blog, can delete it
        abort_unless(
            $userId === $comment->user_id || $userId === $comment->blog->user_id,
            403
        );

        $slug = $comment->blog->slug;
        $comment->delete();

        return redirect(route('blog.show', $slug) . '#comments')
            ->with('comment_status', 'Comment deleted.');
    }
}