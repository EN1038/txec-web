<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ActivityAdminController extends Controller
{
    public function index()
    {
        $blogs = Article::whereIn('content_type', ['activity', 'blog'])->orderBy('is_featured', 'desc')->latest()->paginate(20);
        return view('admin.activity.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::where('type', 'activity')->get();
        $tags = Tag::where('type', 'activity')->get();
        $authors = \App\Models\Author::where('is_active', true)->orderBy('name')->get();
        return view('admin.activity.create', compact('categories', 'tags', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:articles,slug',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags_input'   => 'nullable|string',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'required|in:public,exclusive',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|max:51200',
            'title_en'     => 'nullable|string|max:255',
            'slug_en'      => 'nullable|string|max:255|unique:articles,slug_en',
            'excerpt_en'   => 'nullable|string',
            'content_en'   => 'nullable|string',
            'meta_title'   => 'nullable|string|max:60',
            'meta_title_en'=> 'nullable|string|max:60',
            'meta_description'   => 'nullable|string|max:160',
            'meta_description_en'=> 'nullable|string|max:160',
            'focus_keyword'=> 'nullable|string|max:255',
            'canonical_url'=> 'nullable|url|max:255',
            'content_type' => 'nullable|string|max:50',
            'reading_time' => 'nullable|integer',
            'event_date'   => 'nullable|date',
            'event_type'   => 'nullable|string|max:50',
            'event_location' => 'nullable|string|max:255',
            'youtube_url'  => 'nullable|string|max:255',
            'cms_author_id'=> 'nullable|exists:authors,id',
            'cms_author_ids'   => 'nullable|array',
            'cms_author_ids.*' => 'exists:authors,id',
            'resource_files'   => 'nullable|array',
            'resource_files.*' => 'nullable|file|max:51200',
            'gallery_images'   => 'nullable|array',
            'gallery_images.*' => 'image|max:51200',
            'agenda_json' => 'nullable|string',
            'register_link' => 'nullable|url|max:255',
            'participant_count' => 'nullable|integer|min:0',
        ]);

        // Auto-generate slug from title if empty, then ensure uniqueness
        $titleSlug = trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $request->title), '-');
        $slug = $validated['slug'] ?: ($titleSlug ?: Str::random(8));
        $originalSlug = $slug;
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $titleEnSlug = !empty($validated['title_en']) ? trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $validated['title_en']), '-') : null;
        $slug_en = $validated['slug_en'] ?? $titleEnSlug;
        if ($slug_en) {
            $originalSlugEn = $slug_en;
            $counterEn = 1;
            while (Article::where('slug_en', $slug_en)->exists()) {
                $slug_en = $originalSlugEn . '-' . $counterEn++;
            }
        }

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blog', 'public');
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('blog_gallery', 'public');
            }
        }

        // Handle resource file uploads
        $resourcesJson = null;
        if ($request->hasFile('resource_files')) {
            $resources = [];
            foreach ($request->file('resource_files') as $file) {
                $path = $file->store('blog_resources', 'public');
                $resources[] = [
                    'name' => $file->getClientOriginalName(),
                    'type' => strtolower($file->getClientOriginalExtension()),
                    'url'  => Storage::url($path),
                    'access' => 'public',
                ];
            }
            $resourcesJson = $resources;
        }

        if ($request->has('is_featured')) {
            // Reset is_featured on all other activities to enforce single featured
            Article::where('is_featured', true)->update(['is_featured' => false]);
        }

        $blogPost = Article::create([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'excerpt'        => $validated['excerpt'] ?? null,
            'content'        => $validated['content'],
            'category_id'    => $validated['category_id'] ?? null,
            'status'         => $validated['status'],
            'access_level'   => $validated['access_level'],
            'published_at'   => $validated['published_at'] ?? null,
            'featured_image' => $imagePath,
            'title_en'       => $validated['title_en'] ?? null,
            'slug_en'        => $slug_en,
            'excerpt_en'     => $validated['excerpt_en'] ?? null,
            'content_en'     => $validated['content_en'] ?? null,
            'meta_title'     => $validated['meta_title'] ?? null,
            'meta_title_en'  => $validated['meta_title_en'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
                        'meta_description_en' => $validated['meta_description_en'] ?? null,
            'focus_keyword'  => $validated['focus_keyword'] ?? null,
            'canonical_url'  => $validated['canonical_url'] ?? null,
            'no_index'       => $request->has('no_index'),
            'use_og_image'   => $request->has('use_og_image'),
            'is_featured'    => $request->has('is_featured'),
            'allow_comments' => $request->has('allow_comments'),
            'content_type'   => $validated['content_type'] ?? 'activity',
            'reading_time'   => $validated['reading_time'] ?? null,
            'event_date'     => $validated['event_date'] ?? null,
            'event_type'     => $validated['event_type'] ?? null,
            'event_location' => $validated['event_location'] ?? null,
            'youtube_url'    => $validated['youtube_url'] ?? null,
            'cms_author_id'  => $validated['cms_author_id'] ?? null,
            'cms_author_ids' => $request->has('cms_author_ids') ? ($validated['cms_author_ids'] ?? []) : null,
            'resources_json' => $resourcesJson,
            'agenda_json'    => !empty($validated['agenda_json']) ? json_decode($validated['agenda_json'], true) : null,
            'gallery_images' => !empty($galleryPaths) ? $galleryPaths : null,
            'register_link'  => $validated['register_link'] ?? null,
            'participant_count' => $validated['participant_count'] ?? null,
            'author_id'      => auth()->id(),
        ]);

        $tagIds = $request->input('tags', []);
        $blogPost->tags()->sync($tagIds);

        $redirectRoute = match($request->content_type) {
            'news' => 'custom.admin.news.index',
            'article' => 'custom.admin.articles.index',
            default => 'custom.admin.blog.index',
        };
        return redirect()->route($redirectRoute)
            ->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }

    public function toggleFeatured(Request $request, Article $blogPost)
    {
        $isFeatured = filter_var($request->input('is_featured'), FILTER_VALIDATE_BOOLEAN);

        if ($isFeatured) {
            // Reset others to false
            Article::where('id', '!=', $blogPost->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $blogPost->update(['is_featured' => $isFeatured]);

        return response()->json(['success' => true, 'is_featured' => $isFeatured]);
    }

    public function edit(Article $blogPost)
    {
        $blog = $blogPost;
        $categories = Category::where('type', 'activity')->get();
        $tags = Tag::where('type', 'activity')->get();
        $authors = \App\Models\Author::where('is_active', true)->orderBy('name')->get();
        return view('admin.activity.edit', compact('blog', 'categories', 'tags', 'authors'));
    }

    public function update(Request $request, Article $blogPost)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:articles,slug,' . $blogPost->id,
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags'         => 'nullable|array',
            'tags.*'       => 'exists:tags,id',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'required|in:public,exclusive',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|max:51200',
            'title_en'     => 'nullable|string|max:255',
            'slug_en'      => 'nullable|string|max:255|unique:articles,slug_en,' . $blogPost->id,
            'excerpt_en'   => 'nullable|string',
            'content_en'   => 'nullable|string',
            'meta_title'   => 'nullable|string|max:60',
            'meta_title_en'=> 'nullable|string|max:60',
            'meta_description'   => 'nullable|string|max:160',
            'meta_description_en'=> 'nullable|string|max:160',
            'focus_keyword'=> 'nullable|string|max:255',
            'canonical_url'=> 'nullable|url|max:255',
            'content_type' => 'nullable|string|max:50',
            'reading_time' => 'nullable|integer',
            'event_date'   => 'nullable|date',
            'event_type'   => 'nullable|string|max:50',
            'event_location' => 'nullable|string|max:255',
            'youtube_url'  => 'nullable|string|max:255',
            'cms_author_id'=> 'nullable|exists:authors,id',
            'cms_author_ids'   => 'nullable|array',
            'cms_author_ids.*' => 'exists:authors,id',
            'resource_files'   => 'nullable|array',
            'resource_files.*' => 'nullable|file|max:51200',
            'gallery_images'   => 'nullable|array',
            'gallery_images.*' => 'image|max:51200',
            'agenda_json' => 'nullable|string',
            'register_link' => 'nullable|url|max:255',
            'participant_count' => 'nullable|integer|min:0',
        ]);

        // Auto-generate slug from title if empty, then ensure uniqueness (exclude current record)
        $titleSlug = trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $request->title), '-');
        $slug = $validated['slug'] ?: ($titleSlug ?: ($blogPost->slug ?: Str::random(8)));
        $originalSlug = $slug;
        $counter = 1;
        while (Article::where('slug', $slug)->where('id', '!=', $blogPost->id)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $titleEnSlug = !empty($validated['title_en']) ? trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $validated['title_en']), '-') : null;
        $slug_en = $validated['slug_en'] ?? $titleEnSlug;
        if ($slug_en) {
            $originalSlugEn = $slug_en;
            $counterEn = 1;
            while (Article::where('slug_en', $slug_en)->where('id', '!=', $blogPost->id)->exists()) {
                $slug_en = $originalSlugEn . '-' . $counterEn++;
            }
        }

        $imagePath = $blogPost->featured_image;
        if ($request->has('delete_featured_image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }
        if ($request->hasFile('featured_image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('featured_image')->store('blog', 'public');
        }

        $galleryPaths = $blogPost->gallery_images ?? [];
        if ($request->has('delete_gallery') && is_array($request->delete_gallery)) {
            foreach ($request->delete_gallery as $idx) {
                if (isset($galleryPaths[$idx])) {
                    Storage::disk('public')->delete($galleryPaths[$idx]);
                    unset($galleryPaths[$idx]);
                }
            }
            $galleryPaths = array_values($galleryPaths);
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('blog_gallery', 'public');
            }
        }

        // Handle resource file uploads — append to existing
        $resourcesJson = $blogPost->resources_json ?? [];
        if ($request->has('delete_resources') && is_array($request->delete_resources)) {
            foreach ($request->delete_resources as $idx) {
                if (isset($resourcesJson[$idx])) {
                    $url = $resourcesJson[$idx]['url'] ?? '';
                    $storagePrefix = '/storage/';
                    if (str_starts_with($url, $storagePrefix)) {
                        $path = substr($url, strlen($storagePrefix));
                        Storage::disk('public')->delete($path);
                    }
                    unset($resourcesJson[$idx]);
                }
            }
            $resourcesJson = array_values($resourcesJson);
        }
        if ($request->hasFile('resource_files')) {
            foreach ($request->file('resource_files') as $file) {
                $path = $file->store('blog_resources', 'public');
                $resourcesJson[] = [
                    'name'   => $file->getClientOriginalName(),
                    'type'   => strtolower($file->getClientOriginalExtension()),
                    'url'    => Storage::url($path),
                    'access' => 'public',
                ];
            }
        }
        if (empty($resourcesJson)) $resourcesJson = null;

        if ($request->has('is_featured')) {
            // Reset is_featured on all other activities (excluding current) to enforce single featured
            Article::where('id', '!=', $blogPost->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $blogPost->update([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'excerpt'        => $validated['excerpt'] ?? null,
            'content'        => $validated['content'],
            'category_id'    => $validated['category_id'] ?? null,
            'status'         => $validated['status'],
            'access_level'   => $validated['access_level'],
            'published_at'   => $validated['published_at'] ?? null,
            'featured_image' => $imagePath,
            'title_en'       => $validated['title_en'] ?? null,
            'slug_en'        => $slug_en,
            'excerpt_en'     => $validated['excerpt_en'] ?? null,
            'content_en'     => $validated['content_en'] ?? null,
            'meta_title'     => $validated['meta_title'] ?? null,
            'meta_title_en'  => $validated['meta_title_en'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
                        'meta_description_en' => $validated['meta_description_en'] ?? null,
            'focus_keyword'  => $validated['focus_keyword'] ?? null,
            'canonical_url'  => $validated['canonical_url'] ?? null,
            'no_index'       => $request->has('no_index'),
            'use_og_image'   => $request->has('use_og_image'),
            'is_featured'    => $request->has('is_featured'),
            'allow_comments' => $request->has('allow_comments'),
            'content_type'   => $validated['content_type'] ?? 'activity',
            'reading_time'   => $validated['reading_time'] ?? null,
            'event_date'     => $validated['event_date'] ?? null,
            'event_type'     => $validated['event_type'] ?? null,
            'event_location' => $validated['event_location'] ?? null,
            'youtube_url'    => $validated['youtube_url'] ?? null,
            'cms_author_id'  => $validated['cms_author_id'] ?? null,
            'cms_author_ids' => $request->has('cms_author_ids') ? ($validated['cms_author_ids'] ?? []) : null,
            'resources_json' => $resourcesJson,
            'agenda_json'    => !empty($validated['agenda_json']) ? json_decode($validated['agenda_json'], true) : $blogPost->agenda_json,
            'gallery_images' => !empty($galleryPaths) ? $galleryPaths : null,
            'register_link'  => $validated['register_link'] ?? null,
            'participant_count' => $validated['participant_count'] ?? null,
        ]);

        $tagIds = $request->input('tags', []);
        $blogPost->tags()->sync($tagIds);

        $redirectRoute = match($request->content_type) {
            'news' => 'custom.admin.news.index',
            'article' => 'custom.admin.articles.index',
            default => 'custom.admin.blog.index',
        };
        return redirect()->route($redirectRoute)
            ->with('success', 'อัปเดตข้อมูลเรียบร้อยแล้ว');
    }

    public function destroy(Article $blogPost)
    {
        if ($blogPost->featured_image) {
            Storage::disk('public')->delete($blogPost->featured_image);
        }
        $blogPost->delete();
        return redirect()->route('custom.admin.blog.index')
            ->with('success', 'ลบข้อมูลเรียบร้อยแล้ว');
    }
}
