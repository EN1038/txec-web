<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_th', 'name_en', 'slug', 'description_th', 'description_en', 'type'
    ];

    public function articles()
    {
        return $this->morphedByMany(Article::class, 'categoriable');
    }

    public function blogPosts()
    {
        return $this->morphedByMany(BlogPost::class, 'categoriable');
    }
}
