<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_th', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('name_th')->paginate(20)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug'    => 'required|string|max:255|unique:categories,slug',
            'type'    => 'required|in:article,activity,news,content',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'bg_color'       => 'nullable|string|max:7',
            'text_color'     => 'nullable|string|max:7',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name_th'] . ($validated['name_en'] ? '-' . $validated['name_en'] : ''));
            // Ensure unique
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Category::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        Category::create($validated);

        return back()->with('success', 'สร้างหมวดหมู่สำเร็จ');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug'    => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'type'    => 'required|in:article,activity,news,content',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'bg_color'       => 'nullable|string|max:7',
            'text_color'     => 'nullable|string|max:7',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        $category->update($validated);

        return back()->with('success', 'แก้ไขหมวดหมู่สำเร็จ');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'ลบหมวดหมู่สำเร็จ');
    }
}
