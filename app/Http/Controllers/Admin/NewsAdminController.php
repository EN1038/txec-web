<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsAdminController extends Controller
{
    public function index()
    {
        $articles = Article::where('content_type', 'news')->latest()->paginate(20);
        return view('admin.news.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::where('type', 'news')->orWhere('type', 'content')->get();
        $tags = Tag::where('type', 'news')->orWhere('type', 'content')->get();
        $authors = \App\Models\Author::where('is_active', true)->orderBy('name')->get();
        
        // Use a dummy article instance to pre-select 'news' content_type in form
        $article = new Article(['content_type' => 'news']);
        return view('admin.articles.create', compact('categories', 'tags', 'authors', 'article'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:articles,slug',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags'         => 'nullable|array',
            'tags.*'       => 'exists:tags,id',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'nullable|in:public,exclusive',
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
            'comment_form_id' => 'nullable|exists:forms,id',
            'comment_placement' => 'nullable|string|in:footer,popup',
            'comment_popup_scroll' => 'nullable|integer|min:0|max:100',
            'cms_author_id' => 'nullable|exists:authors,id',
        ]);

        $titleSlug = trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $request->title), '-');
        $slug = $validated['slug'] ?: ($titleSlug ?: Str::random(8));
        $titleEnSlug = !empty($validated['title_en']) ? trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $validated['title_en']), '-') : null;
        $slug_en = $validated['slug_en'] ?? $titleEnSlug;

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('articles', 'public');
        }

        $article = Article::create([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'excerpt'        => $validated['excerpt'] ?? null,
            'content'        => $validated['content'],
            'category_id'    => $validated['category_id'] ?? null,
            'status'         => $validated['status'],
            'access_level'   => $validated['access_level'] ?? 'public',
            'published_at'   => $validated['published_at'],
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
            'content_type'   => $validated['content_type'] ?? 'news',
            'reading_time'   => $validated['reading_time'] ?? null,
            'comment_form_id'=> $validated['comment_form_id'] ?? null,
            'comment_placement' => $validated['comment_placement'] ?? 'footer',
            'comment_popup_scroll' => $validated['comment_popup_scroll'] ?? 50,
            'author_id'      => auth()->id(),
            'cms_author_id'  => $validated['cms_author_id'] ?? null,
        ]);

        $tagIds = $request->input('tags', []);
        $article->tags()->sync($tagIds);

        $redirectRoute = match($request->content_type) {
            'article' => 'custom.admin.articles.index',
            'activity', 'blog' => 'custom.admin.blog.index',
            default => 'custom.admin.news.index',
        };
        return redirect()->route($redirectRoute)
            ->with('success', 'สร้างข่าวสารเรียบร้อยแล้ว');
    }

    public function edit($id)
    {
        $article = Article::where('content_type', 'news')->findOrFail($id);
        $categories = Category::where('type', 'news')->orWhere('type', 'content')->get();
        $tags = Tag::where('type', 'news')->orWhere('type', 'content')->get();
        $authors = \App\Models\Author::where('is_active', true)->orderBy('name')->get();
        return view('admin.articles.edit', compact('article', 'categories', 'tags', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::where('content_type', 'news')->findOrFail($id);
        
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'category_id'  => 'nullable|exists:categories,id',
            'tags'         => 'nullable|array',
            'tags.*'       => 'exists:tags,id',
            'status'       => 'required|in:draft,published,archived',
            'access_level' => 'nullable|in:public,exclusive',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|max:51200',
            'title_en'     => 'nullable|string|max:255',
            'slug_en'      => 'nullable|string|max:255|unique:articles,slug_en,' . $article->id,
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
            'comment_form_id' => 'nullable|exists:forms,id',
            'comment_placement' => 'nullable|string|in:footer,popup',
            'comment_popup_scroll' => 'nullable|integer|min:0|max:100',
            'cms_author_id' => 'nullable|exists:authors,id',
        ]);

        $titleSlug = trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $request->title), '-');
        $slug = $validated['slug'] ?: ($titleSlug ?: ($article->slug ?: Str::random(8)));
        $titleEnSlug = !empty($validated['title_en']) ? trim(preg_replace('/[^\x{0E00}-\x{0E7F}a-zA-Z0-9]+/u', '-', $validated['title_en']), '-') : null;
        $slug_en = $validated['slug_en'] ?? $titleEnSlug;

        $imagePath = $article->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('featured_image')->store('articles', 'public');
        }

        $article->update([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'excerpt'        => $validated['excerpt'] ?? null,
            'content'        => $validated['content'],
            'category_id'    => $validated['category_id'] ?? null,
            'status'         => $validated['status'],
            'access_level'   => $validated['access_level'] ?? 'public',
            'published_at'   => $validated['published_at'],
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
            'content_type'   => $validated['content_type'] ?? 'news',
            'reading_time'   => $validated['reading_time'] ?? null,
            'comment_form_id'=> $validated['comment_form_id'] ?? null,
            'comment_placement' => $validated['comment_placement'] ?? 'footer',
            'comment_popup_scroll' => $validated['comment_popup_scroll'] ?? 50,
            'cms_author_id'  => $validated['cms_author_id'] ?? null,
        ]);

        $tagIds = $request->input('tags', []);
        $article->tags()->sync($tagIds);

        $redirectRoute = match($request->content_type) {
            'article' => 'custom.admin.articles.index',
            'activity', 'blog' => 'custom.admin.blog.index',
            default => 'custom.admin.news.index',
        };
        return redirect()->route($redirectRoute)
            ->with('success', 'อัปเดตข่าวสารเรียบร้อยแล้ว');
    }

    public function destroy($id)
    {
        $article = Article::where('content_type', 'news')->findOrFail($id);
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }
        $article->delete();
        return redirect()->route('custom.admin.news.index')
            ->with('success', 'ลบข่าวสารเรียบร้อยแล้ว');
    }
}
