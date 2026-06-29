<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Form;
use Illuminate\Support\Str;

class PageAdminController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $forms = Form::all();
        return view('admin.pages.create', compact('forms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:pages,slug',
            'form_id' => 'nullable|exists:forms,id',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'html_file' => 'nullable|file|mimes:html,htm|max:51200',
        ]);

        if ($request->hasFile('html_file')) {
            $path = $request->file('html_file')->store('pages/html', 'public');
            $validated['html_file_path'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['published_at'] = $validated['is_active'] ? now() : null;

        Page::create($validated);
        return redirect()->route('custom.admin.pages.index')->with('success', 'สร้างหน้าเพจสำเร็จ');
    }

    public function edit(Page $page)
    {
        $forms = Form::all();
        return view('admin.pages.edit', compact('page', 'forms'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'form_id' => 'nullable|exists:forms,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'html_file' => 'nullable|file|mimes:html,htm|max:51200',
        ]);

        if ($request->hasFile('html_file')) {
            // Delete old file if exists
            if ($page->html_file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($page->html_file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($page->html_file_path);
            }
            $path = $request->file('html_file')->store('pages/html', 'public');
            $validated['html_file_path'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');

        $page->update($validated);
        return redirect()->route('custom.admin.pages.index')->with('success', 'อัปเดตหน้าเพจสำเร็จ');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('custom.admin.pages.index')->with('success', 'ลบหน้าเพจสำเร็จ');
    }
}
