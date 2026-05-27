<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_th', 'name_en', 'slug', 'color', 'type', 'status',
        'parent_id', 'seo_title', 'seo_description', 'seo_keywords'
    ];

    public function parent()
    {
        return $this->belongsTo(Tag::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Tag::class, 'parent_id');
    }

    public function articles()
    {
        return $this->morphedByMany(Article::class, 'taggable');
    }

    public function blogPosts()
    {
        return $this->morphedByMany(BlogPost::class, 'taggable');
    }
}
