<?php

use App\Models\BlogPost;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

$blogs = BlogPost::all();
$count = 0;

foreach ($blogs as $blog) {
    // Migrate to Article
    $article = new Article();
    $attributes = $blog->getAttributes();
    unset($attributes['id']); // don't copy old ID
    unset($attributes['created_at']);
    unset($attributes['updated_at']);
    unset($attributes['deleted_at']);
    
    $article->fill($attributes);
    $article->created_at = $blog->created_at;
    $article->updated_at = $blog->updated_at;
    $article->save();

    // Update taggables
    DB::table('taggables')
        ->where('taggable_type', 'App\\Models\\BlogPost')
        ->where('taggable_id', $blog->id)
        ->update([
            'taggable_type' => 'App\\Models\\Article',
            'taggable_id' => $article->id
        ]);
        
    // Update categoriables
    DB::table('categoriables')
        ->where('categoriable_type', 'App\\Models\\BlogPost')
        ->where('categoriable_id', $blog->id)
        ->update([
            'categoriable_type' => 'App\\Models\\Article',
            'categoriable_id' => $article->id
        ]);

    // Update comments
    DB::table('comments')
        ->where('commentable_type', 'App\\Models\\BlogPost')
        ->where('commentable_id', $blog->id)
        ->update([
            'commentable_type' => 'App\\Models\\Article',
            'commentable_id' => $article->id
        ]);

    // Delete old blog
    $blog->forceDelete();
    $count++;
}

echo "Migrated $count blog posts to articles successfully.\n";
