<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Str;

class PublicBlogController extends Controller
{
    public function show(Blog $blog)
    {
        $isOwner = auth()->check() && auth()->id() === $blog->user_id;

        // Only published posts are public. The author can still preview their own.
        abort_unless($blog->status === 'published' || $isOwner, 404);

        // Count a view once per visitor session (the author's own visits don't count)
        $key = 'viewed_blog_' . $blog->id;
        if ($blog->status === 'published' && ! $isOwner && ! session()->has($key)) {
            $blog->increment('views_count');
            session()->put($key, true);
        }

        $blog->load('user');

        // Safe HTML: uses the mews/purifier package if installed, otherwise plain text
        $content = function_exists('clean')
            ? clean($blog->content)
            : nl2br(e(strip_tags($blog->content)));

        // Tags can be stored as an array (cast) or as a JSON string
        $tags = is_array($blog->tags)
            ? $blog->tags
            : (json_decode($blog->tags ?? '[]', true) ?: []);

        $metaDescription = Str::limit(
            strip_tags($blog->meta_description ?? $blog->excerpt ?? $blog->content),
            160
        );

        // Comments (newest first, latest 100) and total count
        $comments      = $blog->comments()->with('user')->latest()->take(100)->get();
        $commentsCount = $blog->comments()->count();
        $allowComments = (bool) ($blog->allow_comments ?? true);

        // More from the same topic
        $related = Blog::with('user')
            ->where('status', 'published')
            ->where('id', '!=', $blog->id)
            ->when($blog->focus, fn ($q) => $q->where('focus', $blog->focus))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('show', compact(
            'blog', 'content', 'tags', 'metaDescription',
            'comments', 'commentsCount', 'allowComments', 'related'
        ));
    }
}