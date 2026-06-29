<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'title_en', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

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
        'author_id',
        'cms_author_id',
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
        'status',
        'access_level',
        'comment_form_id',
        'comment_placement',
        'comment_popup_scroll',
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

    public function cmsAuthor()
    {
        return $this->belongsTo(Author::class, 'cms_author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function commentForm()
    {
        return $this->belongsTo(Form::class, 'comment_form_id');
    }
}
