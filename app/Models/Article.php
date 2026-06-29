<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Article extends Model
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
        'participant_count',
        'status',
        'access_level',
        'comment_form_id',
        'comment_placement',
        'comment_popup_scroll',
        'event_date',
        'event_type',
        'event_location',
        'youtube_url',
        'speaker_name',
        'speaker_title',
        'speaker_bio',
        'cms_author_ids',
        'agenda_json',
        'video_timestamps_json',
        'resources_json',
        'gallery_images',
        'register_link',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
        'no_index' => 'boolean',
        'use_og_image' => 'boolean',
        'event_date' => 'date',
        'agenda_json' => 'array',
        'video_timestamps_json' => 'array',
        'resources_json' => 'array',
        'gallery_images' => 'array',
        'cms_author_ids' => 'array',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function cmsAuthor()
    {
        return $this->belongsTo(Author::class, 'cms_author_id');
    }

    public function cmsAuthors()
    {
        return $this->belongsToMany(Author::class, 'article_author', 'article_id', 'author_id');
    }

    public function getCmsAuthorListAttribute()
    {
        if (empty($this->cms_author_ids)) {
            return collect();
        }
        return \App\Models\Author::whereIn('id', $this->cms_author_ids)->get();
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

    public function getFrontendSlugAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'en' && !empty($this->slug_en)) {
            return $this->slug_en;
        }
        return $this->slug ?: $this->id;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->status === 'published' && $this->event_date && $this->event_date > today();
    }
}
