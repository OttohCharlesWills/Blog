<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'title',
        'sub_title',
        'slug',
        'content',
        'excerpt',
        'cover_image',
        'focus',
        'time_read',
        'meta_title',
        'meta_description',
        'views_count',
        'is_featured',
        'allow_comments',
        'tags',
        'status',
        'published_at',
        'last_edited_at',
    ];


    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
    ];

    /**
     * Auto-generate slug
     */
    protected static function booted()
    {
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }

    /**
     * Blog owner
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    // public function comments()
    // {
    //     return $this->hasMany(Comment::class);
    // }

    public function getTopicAttribute()
    {
        return $this->focus ?: ($this->user?->focus ?: 'General');
    }

    // public function comments()
    // {
    //     return $this->hasMany(BlogComment::class)->latest();
    // }

        public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function guestComments()
    {
        return $this->hasMany(BlogComment::class)->latest();
    }

    public function getCoverImageAttribute($value)
    {
        if ($value && str_starts_with($value, 'blogs/')) {
            return asset('storage/' . $value);
        }

        return $value; // Cloudinary links and other paths stay as they are
    }
}
