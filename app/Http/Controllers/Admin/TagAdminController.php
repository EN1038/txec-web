<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Tag::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_th', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $tags = $query->orderBy('name_th')->paginate(20)->withQueryString();
        $parentTags = Tag::where('parent_id', null)->orderBy('name_th')->get();

        return view('admin.tags.index', compact('tags', 'parentTags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tags,slug',
            'color' => 'nullable|string|max:50',
            'type' => 'required|in:article,activity,news,content',
            'status' => 'required|in:active,archived',
            'parent_id' => 'nullable|exists:tags,id',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name_th'] . ($validated['name_en'] ? '-' . $validated['name_en'] : ''));
            // Ensure unique
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Tag::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        Tag::create($validated);

        return back()->with('success', 'สร้างแท็กสำเร็จ');
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:tags,slug,' . $tag->id,
            'color' => 'nullable|string|max:50',
            'type' => 'required|in:article,activity,news,content',
            'status' => 'required|in:active,archived',
            'parent_id' => 'nullable|exists:tags,id',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        $tag->update($validated);

        return back()->with('success', 'แก้ไขแท็กสำเร็จ');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', 'ลบแท็กสำเร็จ');
    }
}
