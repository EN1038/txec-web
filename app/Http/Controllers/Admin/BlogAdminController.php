<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogAdminController extends Controller
{
    public function index()
    {
        $blogs = BlogPost::latest()->paginate(20);
        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::where('type', 'blog')->orWhere('type', 'content')->get();
        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:blog_posts,slug',
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags_input'   => 'nullable|string',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'required|in:public,exclusive',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|max:2048',
            'title_en'     => 'nullable|string|max:255',
            'slug_en'      => 'nullable|string|max:255|unique:blog_posts,slug_en',
            'excerpt_en'   => 'nullable|string',
            'content_en'   => 'nullable|string',
            'meta_title'   => 'nullable|string|max:255',
            'meta_title_en'=> 'nullable|string|max:255',
            'meta_description'   => 'nullable|string',
                        'meta_description_en'=> 'nullable|string',
            'focus_keyword'=> 'nullable|string|max:255',
            'canonical_url'=> 'nullable|url|max:255',
            'content_type' => 'nullable|string|max:50',
            'reading_time' => 'nullable|integer',
        ]);

        $slug = $validated['slug'] ?: Str::slug($request->title) ?: Str::random(8);
        $slug_en = $validated['slug_en'] ?? ($validated['title_en'] ? Str::slug($validated['title_en']) : null);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blog', 'public');
        }

        $blogPost = BlogPost::create([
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
            'content_type'   => $validated['content_type'] ?? 'blog',
            'reading_time'   => $validated['reading_time'] ?? null,
            'author_id'      => auth()->id(),
        ]);

        $tagIds = [];
        if (!empty($validated['tags_input'])) {
            $tagNames = array_filter(array_map('trim', explode(',', $validated['tags_input'])));
            foreach ($tagNames as $name) {
                if(empty($name)) continue;
                $slug = Str::slug($name);
                if(empty($slug)) {
                    $slug = 'tag-' . substr(md5($name), 0, 8);
                }
                $tag = Tag::firstOrCreate(['name_th' => $name], ['slug' => $slug]);
                $tagIds[] = $tag->id;
            }
        }
        $blogPost->tags()->sync($tagIds);

        return redirect()->route('custom.admin.blog.index')
            ->with('success', 'สร้างบล็อกเรียบร้อยแล้ว');
    }

    public function edit(BlogPost $blogPost)
    {
        $blog = $blogPost;
        $categories = Category::where('type', 'blog')->orWhere('type', 'content')->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:blog_posts,slug,' . $blogPost->id,
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags_input'   => 'nullable|string',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'required|in:public,exclusive',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|max:2048',
            'title_en'     => 'nullable|string|max:255',
            'slug_en'      => 'nullable|string|max:255|unique:blog_posts,slug_en,' . $blogPost->id,
            'excerpt_en'   => 'nullable|string',
            'content_en'   => 'nullable|string',
            'meta_title'   => 'nullable|string|max:255',
            'meta_title_en'=> 'nullable|string|max:255',
            'meta_description'   => 'nullable|string',
                        'meta_description_en'=> 'nullable|string',
            'focus_keyword'=> 'nullable|string|max:255',
            'canonical_url'=> 'nullable|url|max:255',
            'content_type' => 'nullable|string|max:50',
            'reading_time' => 'nullable|integer',
        ]);

        $slug = $validated['slug'] ?: Str::slug($request->title);
        $slug_en = $validated['slug_en'] ?? ($validated['title_en'] ? Str::slug($validated['title_en']) : null);

        $imagePath = $blogPost->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('featured_image')->store('blog', 'public');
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
            'content_type'   => $validated['content_type'] ?? 'blog',
            'reading_time'   => $validated['reading_time'] ?? null,
        ]);

        $tagIds = [];
        if (!empty($validated['tags_input'])) {
            $tagNames = array_filter(array_map('trim', explode(',', $validated['tags_input'])));
            foreach ($tagNames as $name) {
                if(empty($name)) continue;
                $slug = Str::slug($name);
                if(empty($slug)) {
                    $slug = 'tag-' . substr(md5($name), 0, 8);
                }
                $tag = Tag::firstOrCreate(['name_th' => $name], ['slug' => $slug]);
                $tagIds[] = $tag->id;
            }
        }
        $blogPost->tags()->sync($tagIds);

        return redirect()->route('custom.admin.blog.index')
            ->with('success', 'อัปเดตบล็อกเรียบร้อยแล้ว');
    }

    public function destroy(BlogPost $blogPost)
    {
        if ($blogPost->featured_image) {
            Storage::disk('public')->delete($blogPost->featured_image);
        }
        $blogPost->delete();
        return redirect()->route('custom.admin.blog.index')
            ->with('success', 'ลบบล็อกเรียบร้อยแล้ว');
    }
}
