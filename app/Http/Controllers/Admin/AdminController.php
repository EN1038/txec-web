<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;

use App\Models\Member;
use App\Models\Lead;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'articleCount'      => Article::whereIn('content_type', ['article', 'news'])->count(),
            'publishedArticles' => Article::whereIn('content_type', ['article', 'news'])->where('status', 'published')->count(),
            'blogCount'         => Article::whereIn('content_type', ['activity', 'blog'])->count(),
            'publishedBlogs'    => Article::whereIn('content_type', ['activity', 'blog'])->where('status', 'published')->count(),
            'memberCount'       => Member::count(),
            'leadCount'         => Lead::count(),
            'recentArticles'    => Article::whereIn('content_type', ['article', 'news'])->latest()->take(5)->get(),
            'recentBlogs'       => Article::whereIn('content_type', ['activity', 'blog'])->latest()->take(5)->get(),
        ]);
    }

    public function themeToggle(\Illuminate\Http\Request $request)
    {
        $theme = $request->input('theme', 'light');
        session(['admin_theme' => $theme]);
        return response()->json(['ok' => true]);
    }

    // Website placeholder pages
    public function websitePages()       { return view('admin.website.placeholder', ['page' => 'pages']); }
    public function websiteNavigation()  { return view('admin.website.placeholder', ['page' => 'navigation']); }
    public function websiteBanners()     { return view('admin.website.placeholder', ['page' => 'banners']); }
    public function websiteCta()         { return view('admin.website.placeholder', ['page' => 'cta']); }
    public function websiteMedia()       { return view('admin.website.placeholder', ['page' => 'media']); }
}
