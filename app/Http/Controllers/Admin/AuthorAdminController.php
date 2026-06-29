<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class AuthorAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Author::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $authors = $query->orderBy('name', 'asc')->paginate(15);
        return view('admin.authors.index', compact('authors'));
    }

    public function create()
    {
        $author = new Author();
        $author->is_active = true;
        return view('admin.authors.form', compact('author'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Author::create($validated);

        return redirect()->route('custom.admin.authors.index')
            ->with('success', 'เพิ่มผู้เขียนใหม่สำเร็จ');
    }

    public function edit(Author $author)
    {
        return view('admin.authors.form', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $author->update($validated);

        return redirect()->route('custom.admin.authors.index')
            ->with('success', 'อัปเดตผู้เขียนสำเร็จ');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('custom.admin.authors.index')
            ->with('success', 'ลบผู้เขียนสำเร็จ');
    }
}
