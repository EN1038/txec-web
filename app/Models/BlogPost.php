<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'title_en',
        'slug_en',
        'excerpt_en',
        'content_en',
        'category_id',
        'meta_title',
        'meta_title_en',
        'meta_description',
        'meta_description_en',
        'focus_keyword',
        'canonical_url',
        'no_index',
        'use_og_image',
        'is_featured',
        'allow_comments',
        'content_type',
        'reading_time',
        'published_at',
        'view_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
        'no_index' => 'boolean',
        'use_og_image' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
