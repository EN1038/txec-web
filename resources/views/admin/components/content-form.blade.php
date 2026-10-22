@php
  if (!isset($article) && isset($blog)) {
      $article = $blog;
  }
  if (!isset($article) && isset($news)) {
      $article = $news;
  }
  
  $isActivity = (isset($article) && in_array($article->content_type, ['activity', 'blog'])) || request()->routeIs('custom.admin.blog.*');
  $isNews = (isset($article) && $article->content_type === 'news') || request()->routeIs('custom.admin.news.*');
  
  if ($isNews) {
      $storeRoute = route('custom.admin.news.store');
      $updateRoute = isset($article->id) ? route('custom.admin.news.update', $article->id) : null;
      $indexRoute = route('custom.admin.news.index');
  } elseif ($isActivity) {
      $storeRoute = route('custom.admin.blog.store');
      $updateRoute = isset($article->id) ? route('custom.admin.blog.update', $article->id) : null;
      $indexRoute = route('custom.admin.blog.index');
  } else {
      $storeRoute = route('custom.admin.articles.store');
      $updateRoute = isset($article->id) ? route('custom.admin.articles.update', $article->id) : null;
      $indexRoute = route('custom.admin.articles.index');
  }
@endphp
@extends('layouts.admin')
@section('title', isset($article) ? 'แก้ไขบทความ' : 'สร้างบทความ')
@section('page-title')
  <input type="text" form="articleForm" name="title" id="topTitle" class="editor-title-input" placeholder="พิมพ์ชื่อบทความของคุณที่นี่..." value="{{ old('title', $article->title ?? '') }}" oninput="updateTitle(this.value)" required>
@endsection

@section('topbar-actions')
  <div style="display:flex;gap:10px;align-items:center;">
    <a href="{{ $indexRoute }}" class="btn btn-secondary btn-sm" style="background:#f1f5f9; border:none; color:#64748b; margin-right: 8px;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px; height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
      กลับ
    </a>
    <span class="badge" style="background:#f1f5f9;color:#64748b">Draft</span>
    <button type="submit" form="articleForm" name="status" value="draft" class="btn btn-secondary btn-sm">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px; height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
      บันทึกเป็นฉบับร่าง
    </button>
    <button type="submit" form="articleForm" name="status" value="published" class="btn btn-primary btn-sm" style="background:#a855f7;border:none;box-shadow:none;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px; height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
      เผยแพร่ขึ้นหน้าเว็บ
    </button>
  </div>
@endsection

@section('content')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
  /* Custom styles for Tom Select */
  .ts-control { border-radius: 8px; border: 1px solid var(--border); font-size: 14px; background: var(--bg-main); min-height: 40px; }
  .ts-control.focus { border-color: #a855f7; box-shadow: 0 0 0 2px rgba(168, 85, 247, 0.2); }
  [data-theme="dark"] .ts-control { background: var(--bg-main); color: var(--text-main); }
  [data-theme="dark"] .ts-dropdown { background: var(--bg-card); color: var(--text-main); border-color: var(--border); }
  [data-theme="dark"] .ts-dropdown .option { color: var(--text-main); }
  [data-theme="dark"] .ts-dropdown .option.active { background: rgba(255,255,255,0.1); color: #f0abfc; }
  .ts-control > input { color: var(--text-main); }
  [data-theme="dark"] .ts-control .item { background: #4a044e; color: #f0abfc; border-color: #86198f; }

  .editor-title-input {
    border: none; background: transparent; outline: none;
    font-size: 20px; font-weight: 700; color: var(--text-main);
    width: 100%; min-width: 300px;
  }
  .editor-title-input::placeholder { color: var(--text-sub); font-weight: 400; }
  .topbar-page-name { flex: 1; }
  
  .editor-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
  }
  .editor-main, .editor-sidebar {
    display: flex; flex-direction: column; gap: 20px;
  }
  
  .mock-toolbar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px; background: var(--bg-card);
    border: 1px solid var(--border); border-radius: 12px;
  }
  .mock-tabs { display: flex; gap: 4px; background: var(--bg-main); padding: 4px; border-radius: 8px; border: 1px solid var(--border); }
  .mock-tab { padding: 4px 12px; font-size: 13px; font-weight: 500; border-radius: 6px; color: var(--text-sub); cursor: pointer; }
  .mock-tab.active { background: var(--bg-card); color: var(--text-main); box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
  
  .btn-ai {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 12px; font-size: 12px; font-weight: 600;
    border-radius: 6px; border: 1px solid #e879f9;
    color: #c026d3; background: #fdf4ff; cursor: pointer;
  }
  [data-theme="dark"] .btn-ai { background: #4a044e; color: #f0abfc; border-color: #86198f; }

  .cover-upload-box {
    border: 2px dashed var(--border); border-radius: 12px;
    background: var(--bg-card); display: flex; flex-direction: column;
    align-items: center; justify-content: center; text-align: center;
    min-height: 240px; color: var(--text-sub); cursor: pointer;
    position: relative; overflow: hidden;
  }
  .cover-upload-box:hover { border-color: var(--blue-500); background: var(--blue-50); }
  [data-theme="dark"] .cover-upload-box:hover { background: rgba(59,130,246,0.1); }
  .cover-upload-box input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 10; }
  .cover-preview { width: 100%; height: auto; display: none; object-fit: contain; }
  
  .google-preview-box {
    border: 1px solid var(--border); border-radius: 12px;
    padding: 16px; background: var(--bg-card);
  }
  .gp-header { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; font-size: 13px; color: var(--text-main); }
  .gp-icon { width: 28px; height: 28px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
  .gp-title { font-size: 18px; color: #1a0dab; font-weight: 500; cursor: pointer; line-height: 1.3; }
  .gp-title:hover { text-decoration: underline; }
  [data-theme="dark"] .gp-title { color: #8ab4f8; }
  .gp-desc { font-size: 13px; color: #4d5156; margin-top: 4px; line-height: 1.5; }
  [data-theme="dark"] .gp-desc { color: #bdc1c6; }
  
  .taxonomy-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  
  .ql-container { font-family: 'Sarabun', sans-serif; font-size: 15px; border-radius: 0 0 12px 12px; min-height: 400px; background: var(--bg-card); }
  .ql-toolbar { border-radius: 12px 12px 0 0; background: var(--bg-card); font-family: 'Sarabun', sans-serif; }
  .ql-snow .ql-editor pre.ql-syntax {
    background-color: #111111;
    color: #f3f4f6;
    border-radius: 10px;
    padding: 16px 18px;
    margin: 12px 0;
    font-family: Consolas, "Courier New", monospace;
    font-size: 13px;
    line-height: 1.65;
    overflow-x: auto;
    white-space: pre-wrap;
  }
  
  .lang-mode-parallel { display: flex; flex-direction: column; gap: 40px; }
  .lang-mode-split { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  
  .sidebar-section {
    border: 1px solid var(--border); border-radius: 12px;
    background: var(--bg-card); overflow: hidden;
  }
  .sidebar-header {
    padding: 14px 16px; font-size: 14px; font-weight: 700;
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(0,0,0,0.02); border-bottom: 1px solid var(--border);
    cursor: pointer;
  }
  .sidebar-body { padding: 16px; display: flex; flex-direction: column; gap: 16px; }
  .sidebar-chevron { width: 14px; flex-shrink: 0; transition: transform 0.2s; }
  .sidebar-section.collapsed .sidebar-chevron { transform: rotate(-90deg); }
  
  .checklist-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-main); }
  .check-icon { color: var(--red-500); width: 16px; height: 16px; }
  .check-icon.passed { color: #10b981; }
</style>

@php
@endphp
<form id="articleForm" method="POST" action="{{ isset($article->id) ? $updateRoute : $storeRoute }}" enctype="multipart/form-data">
  @if ($errors->any())
    <div style="background: #fef2f2; border: 1px solid #f87171; color: #b91c1c; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
      <h4 style="margin-top: 0; margin-bottom: 8px; font-size: 14px; font-weight: 600;">พบข้อผิดพลาด:</h4>
      <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  @csrf
  @if(isset($article->id)) @method('PUT') @endif
  <input type="hidden" name="content" id="hiddenContent">
  <input type="hidden" name="content_en" id="hiddenContentEn">

  <div class="editor-grid">
    {{-- LEFT COLUMN --}}
    <div class="editor-main">
      
      {{-- Mock Toolbar --}}
      <div class="mock-toolbar">
        <div class="mock-tabs">
          <div class="mock-tab active" onclick="setLangMode('th', this)">ไทย</div>
          <div class="mock-tab" onclick="setLangMode('en', this)">English</div>
          <div class="mock-tab" onclick="setLangMode('parallel', this)" style="display:flex;align-items:center;gap:4px;"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg> Parallel</div>
          <div class="mock-tab" onclick="setLangMode('split', this)" style="display:flex;align-items:center;gap:4px;"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg> Split View</div>
        </div>
        <div style="display:none;gap:8px">
          <button type="button" class="btn-ai"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> AI ช่วยเขียน</button>
          <button type="button" class="btn-ai" style="background:#fefce8;color:#ca8a04;border-color:#fde047;"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg> ร่างโครงร่างด้วย AI</button>
        </div>
      </div>

      {{-- Cover Image --}}
      <div class="cover-upload-box" id="coverBox">
        <img id="coverPreview" class="cover-preview" src="{{ isset($article) && $article->featured_image ? asset('storage/'.$article->featured_image) : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=' }}" style="{{ isset($article) && $article->featured_image ? 'display:block' : '' }}" onerror="this.style.display='none'; document.getElementById('coverPlaceholder').style.display='block';">
        <div style="z-index:2; {{ isset($article) && $article->featured_image ? 'display:none;' : '' }}" id="coverPlaceholder">
          <svg style="width:40px;height:40px;margin:0 auto 10px;opacity:0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          <div style="font-weight:600">คลิกเพื่อเพิ่มรูปภาพปก</div>
          <div style="font-size:12px;opacity:0.7;margin-top:4px">รูปจะถูกครอบเป็นอัตราส่วน 16:9 อัตโนมัติ</div>
        </div>
        <input type="file" name="featured_image" id="featured_image" accept="image/*" onchange="previewImage(this)">
      </div>

      <div id="lang-container" class="lang-mode-th">
        {{-- THAI CONTENT --}}
        <div class="lang-col lang-th">
          <div style="padding: 10px 0; border-bottom: 1px solid var(--border); margin-bottom: 20px;">
            <input type="text" id="mainTitleInput" name="title" class="editor-title-input" style="font-size: 28px; margin-bottom: 8px;" placeholder="คลิกที่นี่เพื่อแก้ไขชื่อบทความ (ภาษาไทย)" value="{{ old('title', $article->title ?? '') }}" oninput="document.getElementById('topTitle').value = this.value; updateTitle(this.value)">
            <div style="font-size:12px;color:var(--text-sub);display:flex;justify-content:space-between">
              <span>ความยาวที่เหมาะสมสำหรับ Google: 12-60 ตัวอักษร</span>
              <span id="titleCount">0/60</span>
            </div>
          </div>
          <div>
            <div style="font-weight:600;font-size:14px;margin-bottom:12px">เนื้อหาบทความ (ไทย)</div>
            <div id="editor-container" style="white-space: pre-wrap;">{!! old('content', $article->content ?? '') !!}</div>
          </div>
        </div>

        {{-- ENGLISH CONTENT --}}
        <div class="lang-col lang-en" style="display:none;">
          <div style="padding: 10px 0; border-bottom: 1px solid var(--border); margin-bottom: 20px;">
            <input type="text" id="mainTitleInputEn" name="title_en" class="editor-title-input" style="font-size: 28px; margin-bottom: 8px;" placeholder="Click here to edit title (English)" value="{{ old('title_en', $article->title_en ?? '') }}" oninput="updateTitleEn(this.value)">
            <div style="font-size:12px;color:var(--text-sub);display:flex;justify-content:space-between">
              <span>ความยาวที่เหมาะสมสำหรับ Google: 12-60 ตัวอักษร</span>
              <span id="titleCountEn">0/60</span>
            </div>
          </div>
          <div>
            <div style="font-weight:600;font-size:14px;margin-bottom:12px">เนื้อหาบทความ (English)</div>
            <div id="editor-en-container" style="white-space: pre-wrap;">{!! old('content_en', $article->content_en ?? '') !!}</div>
          </div>
        </div>
      </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div class="editor-sidebar">
      
      {{-- Details --}}
      <div class="sidebar-section">
        <div class="sidebar-header" onclick="toggleSection(this)">
          <div style="display:flex;align-items:center;gap:6px">
            <svg style="width:16px;color:var(--text-sub)" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            รายละเอียดบทความ
          </div>
          <svg class="sidebar-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </div>
        <div class="sidebar-body">
          <div class="form-group">
            <label>ผู้เขียน (แสดงผลหน้าเว็บ)</label>
            <select name="cms_author_id" class="form-control">
              <option value="">-- ไม่ระบุ --</option>
              @php
                $currentCmsAuthorId = $article->cms_author_id ?? null;
              @endphp
              @if(isset($authors))
                @foreach($authors as $author)
                  <option value="{{ $author->id }}" {{ $currentCmsAuthorId == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                  </option>
                @endforeach
              @endif
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="categorySelect">หมวดหมู่ <span class="text-danger">*</span></label>
            <select name="category_id" id="categorySelect" class="form-control" required onchange="checkPublishList()">
                <option value="">เลือกหมวดหมู่...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (isset($article) && $article->category_id == $cat->id) ? 'selected' : '' }}>
                        {{ $cat->name_th }}
                    </option>
                @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="tagsSelect">แท็ก (Tags)</label>
            <select name="tags[]" id="tagsSelect" multiple placeholder="พิมพ์หรือเลือกแท็ก...">
                @if(isset($tags))
                    @php $articleTags = isset($article) ? $article->tags->pluck('id')->toArray() : []; @endphp
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, $articleTags) ? 'selected' : '' }}>
                            {{ $tag->name_th }}
                        </option>
                    @endforeach
                @endif
            </select>
          </div>
          <div class="form-group">
            <label>วันที่เผยแพร่</label>
            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}">
          </div>
          <div class="form-group" style="display:none;">
            <label>ประเภทเนื้อหา (Content Type)</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
              <label class="content-type-label {{ (isset($article) ? $article->content_type == 'article' : !$isNews) ? 'active' : '' }}" onclick="updateContentTypeUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid var(--border);background:var(--bg-main);color:var(--text-sub);">
                <input type="radio" name="content_type" value="article" {{ (isset($article) ? $article->content_type == 'article' : !$isNews) ? 'checked' : '' }} style="display:none"> บทความ (Article)
              </label>
              <label class="content-type-label {{ (isset($article) && $article->content_type == 'activity') ? 'active' : '' }}" onclick="updateContentTypeUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid var(--border);background:var(--bg-main);color:var(--text-sub);">
                <input type="radio" name="content_type" value="activity" {{ (isset($article) && $article->content_type == 'activity') ? 'checked' : '' }} style="display:none"> กิจกรรม
              </label>
              <label class="content-type-label {{ (isset($article) ? $article->content_type == 'news' : $isNews) ? 'active' : '' }}" onclick="updateContentTypeUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid var(--border);background:var(--bg-main);color:var(--text-sub);">
                <input type="radio" name="content_type" value="news" {{ (isset($article) ? $article->content_type == 'news' : $isNews) ? 'checked' : '' }} style="display:none"> ข่าวสาร (News)
              </label>
            </div>
          </div>
          <div style="display:none;align-items:center;justify-content:space-between;padding:12px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-main)">บทความแนะนำ (Featured)</div>
              <div style="font-size:11px;color:var(--text-sub)">แสดงเป็น Hero บนหน้าเว็บ</div>
            </div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="is_featured" value="1" {{ (isset($article) && $article->is_featured) ? 'checked' : '' }} style="opacity:0;width:0;height:0;" id="featuredToggle">
              <span style="position:absolute;cursor:pointer;inset:0;border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-main)">ฟอร์มข้อมูล</div>
            </div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="allow_comments" value="1" {{ (!isset($article) || $article->allow_comments) ? 'checked' : '' }} style="opacity:0;width:0;height:0;" onchange="document.getElementById('commentFormGroup').style.display = this.checked ? 'block' : 'none'">
              <span style="position:absolute;cursor:pointer;inset:0;border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div class="form-group" id="commentFormGroup" style="margin-top:12px; display: {{ (!isset($article) || $article->allow_comments) ? 'block' : 'none' }};">
            <label>แบบฟอร์มคอมเมนต์ (Comment Form)</label>
            <select name="comment_form_id" class="form-control" style="margin-bottom: 12px;">
              <option value="">ฟอร์มเริ่มต้น (Default)</option>
              @foreach(\App\Models\Form::all() as $formOpt)
                <option value="{{ $formOpt->id }}" {{ (isset($article) && $article->comment_form_id == $formOpt->id) ? 'selected' : '' }}>
                  {{ $formOpt->name }}
                </option>
              @endforeach
            </select>
            
            <label>ตำแหน่งการแสดงผล (Placement)</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px; margin-bottom: 12px;">
              <label class="placement-label {{ (!isset($article) || $article->comment_placement == 'footer') ? 'active' : '' }}" onclick="updatePlacementUI(this, 'footer')" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid {{ (!isset($article) || $article->comment_placement == 'footer') ? '#a855f7' : 'var(--border)' }};background:{{ (!isset($article) || $article->comment_placement == 'footer') ? '#faf5ff' : 'var(--bg-main)' }};color:{{ (!isset($article) || $article->comment_placement == 'footer') ? '#a855f7' : 'var(--text-sub)' }};">
                <input type="radio" name="comment_placement" value="footer" {{ (!isset($article) || $article->comment_placement == 'footer') ? 'checked' : '' }} style="display:none"> Footer
              </label>
              <label class="placement-label {{ (isset($article) && $article->comment_placement == 'popup') ? 'active' : '' }}" onclick="updatePlacementUI(this, 'popup')" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid {{ (isset($article) && $article->comment_placement == 'popup') ? '#a855f7' : 'var(--border)' }};background:{{ (isset($article) && $article->comment_placement == 'popup') ? '#faf5ff' : 'var(--bg-main)' }};color:{{ (isset($article) && $article->comment_placement == 'popup') ? '#a855f7' : 'var(--text-sub)' }};">
                <input type="radio" name="comment_placement" value="popup" {{ (isset($article) && $article->comment_placement == 'popup') ? 'checked' : '' }} style="display:none"> Popup
              </label>
            </div>

            <div id="popupScrollGroup" style="display: {{ (isset($article) && $article->comment_placement == 'popup') ? 'block' : 'none' }};">
              <label>แสดงเมื่อเลื่อนเนื้อหาลงมากี่เปอร์เซ็นต์ (%)</label>
              <input type="number" name="comment_popup_scroll" class="form-control" value="{{ old('comment_popup_scroll', $article->comment_popup_scroll ?? 50) }}" min="0" max="100">
            </div>
          </div>
          <div class="form-group" style="margin-top:12px;">
            <label>ระดับการเข้าถึง (Access Level)</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
              <label class="access-level-label {{ (!isset($article) || $article->access_level == 'public') ? 'active' : '' }}" onclick="updateAccessLevelUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid {{ (!isset($article) || $article->access_level == 'public') ? '#a855f7' : 'var(--border)' }};background:{{ (!isset($article) || $article->access_level == 'public') ? '#faf5ff' : 'var(--bg-main)' }};color:{{ (!isset($article) || $article->access_level == 'public') ? '#a855f7' : 'var(--text-sub)' }};">
                <input type="radio" name="access_level" value="public" {{ (!isset($article) || $article->access_level == 'public') ? 'checked' : '' }} style="display:none"> สาธารณะ
              </label>
              <label class="access-level-label {{ (isset($article) && $article->access_level == 'exclusive') ? 'active' : '' }}" onclick="updateAccessLevelUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid {{ (isset($article) && $article->access_level == 'exclusive') ? '#a855f7' : 'var(--border)' }};background:{{ (isset($article) && $article->access_level == 'exclusive') ? '#faf5ff' : 'var(--bg-main)' }};color:{{ (isset($article) && $article->access_level == 'exclusive') ? '#a855f7' : 'var(--text-sub)' }};">
                <input type="radio" name="access_level" value="exclusive" {{ (isset($article) && $article->access_level == 'exclusive') ? 'checked' : '' }} style="display:none"> สมาชิกเท่านั้น
              </label>
            </div>
          </div>
          <div class="form-group" style="margin-top:12px;">
            <label>เวลาอ่าน (นาที)</label>
            <div style="display:flex;gap:8px">
              <input type="number" id="readingTimeInput" name="reading_time" class="form-control" value="{{ old('reading_time', $article->reading_time ?? '') }}" placeholder="อัตโนมัติ" style="flex:1;">
              <button type="button" class="btn btn-secondary btn-sm" style="flex:1" onclick="calculateReadingTime()">คำนวณอัตโนมัติ</button>
            </div>
          </div>
          <div class="form-group">
            <label>Slug (URL) - Thai</label>
            <input type="text" name="slug" id="slugInput" class="form-control"
              value="{{ old('slug', $article->slug ?? '') }}"
              {{ (old('slug', $article->slug ?? '')) ? 'data-manual=1' : '' }}
              placeholder="auto-generated-slug" style="background: var(--bg-card); cursor: text;">
          </div>
          <div class="form-group">
            <label>Slug (URL) - English</label>
            <input type="text" name="slug_en" id="slugInputEn" class="form-control"
              value="{{ old('slug_en', $article->slug_en ?? '') }}"
              {{ (old('slug_en', $article->slug_en ?? '')) ? 'data-manual=1' : '' }}
              placeholder="auto-generated-slug-en" style="background: var(--bg-card); cursor: text;">
          </div>
        </div>
      </div>

      {{-- SEO & Preview --}}
      <div class="sidebar-section" style="border-color:#e879f9">
        <div class="sidebar-header" style="background:#fdf4ff;color:#a855f7;border-bottom-color:#f5d0fe" onclick="toggleSection(this)">
          <div style="display:flex;align-items:center;gap:6px">
            <svg style="width:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            SEO & พรีวิว <span style="font-size:11px;background:#ef4444;color:#fff;padding:2px 6px;border-radius:4px;margin-left:6px" id="seoScoreBad">ต้องปรับปรุง</span>
          </div>
          <svg class="sidebar-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </div>
        <div class="sidebar-body">
          <div class="form-group">
            <label>คีย์เวิร์ดหลัก (Focus Keyword)</label>
            <input type="text" name="focus_keyword" id="focusKeyword" class="form-control" placeholder="เช่น สุขภาพ, การลงทุน..." value="{{ old('focus_keyword', $article->focus_keyword ?? '') }}">
          </div>
          
          <div class="form-group">
            <label>หัวข้อ SEO (Meta Title)</label>
            <input type="text" name="meta_title" id="metaTitle" class="form-control" placeholder="หัวข้อที่จะแสดงใน Google" value="{{ old('meta_title', $article->meta_title ?? '') }}" oninput="updateGooglePreview()" maxlength="60">
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaTitleCount">0/60</div>
          </div>
          <div class="form-group">
            <label>คำอธิบาย SEO (Meta Description)</label>
            <textarea name="meta_description" id="metaDesc" class="form-control" rows="3" placeholder="คำอธิบายที่จะแสดงในผลการค้นหา..." oninput="updateGooglePreview()" maxlength="160">{{ old('meta_description', $article->meta_description ?? '') }}</textarea>
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaDescCount">0/160</div>
          </div>
          <div class="form-group" style="margin-top:12px;">
            <label>หัวข้อ SEO (Meta Title) - English</label>
            <input type="text" name="meta_title_en" id="metaTitleEn" class="form-control" placeholder="English Title for Google" value="{{ old('meta_title_en', $article->meta_title_en ?? '') }}" oninput="updateGooglePreviewEn()" maxlength="60">
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaTitleCountEn">0/60</div>
          </div>
          <div class="form-group">
            <label>คำอธิบาย SEO (Meta Description) - English</label>
            <textarea name="meta_description_en" id="metaDescEn" class="form-control" rows="3" placeholder="English Description..." oninput="updateGooglePreviewEn()" maxlength="160">{{ old('meta_description_en', $article->meta_description_en ?? '') }}</textarea>
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaDescCountEn">0/160</div>
          </div>


          <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:8px">
            <div style="font-size:13px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:6px">
              <svg style="width:16px;color:#1a0dab" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
              ตัวอย่าง Google Search
            </div>
            <div class="google-preview-box">
              <div class="gp-header">
                <div class="gp-icon"><svg style="width:14px" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg></div>
                <div>
                  <div style="font-weight:600;line-height:1">yoursite.com</div>
                  <div style="font-size:11px;color:var(--text-sub);margin-top:2px">https://yoursite.com/article/<span id="gpSlug">slug</span></div>
                </div>
              </div>
              <div class="gp-title" id="gpTitle">ชื่อบทความของคุณจะแสดงที่นี่</div>
              <div class="gp-desc" id="gpDesc">คำอธิบายบทความจะแสดงที่นี่เป็นข้อความตัวอย่างจาก Google Search...</div>
            </div>
          </div>

          {{-- Publish Checklist --}}
          <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:8px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
              <div style="font-size:12px;font-weight:700;color:var(--text-sub);letter-spacing:1px">PUBLISH CHECKLIST</div>
              <div style="font-size:11px;color:var(--red-600);border:1px solid var(--red-200);padding:2px 8px;border-radius:10px;background:var(--red-50)" id="checkScore">0/6</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
              <div class="checklist-item" id="chk-title"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> ชื่อบทความ (TH)</div>
              <div class="checklist-item" id="chk-content"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> เนื้อหา (>50 ตัวอักษร)</div>
              <div class="checklist-item" id="chk-cover"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> รูปภาพปก</div>
              <div class="checklist-item" id="chk-cat"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> หมวดหมู่</div>
              <div class="checklist-item" id="chk-mtitle"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Meta Title</div>
              <div class="checklist-item" id="chk-mdesc"><svg class="check-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Meta Description</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Social Meta & Taxonomy --}}
      <div class="sidebar-section">
        <div class="sidebar-header" onclick="toggleSection(this)">
          <div style="display:flex;align-items:center;gap:6px">
            <svg style="width:16px;color:var(--text-sub)" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            เผยแพร่ & การจัดกลุ่ม
          </div>
          <svg class="sidebar-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </div>
        <div class="sidebar-body">
          <div style="font-size:13px;font-weight:600;margin-bottom:8px;display:flex;align-items:center;gap:6px">
            <svg style="width:16px;color:#a855f7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            Social Meta (Open Graph)
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div style="font-size:12px;color:var(--text-main)">ใช้รูปปกเป็น OG Image</div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="use_og_image" value="1" {{ (!isset($article) || $article->use_og_image) ? 'checked' : '' }} style="opacity:0;width:0;height:0;" id="ogImageToggle">
              <span style="position:absolute;cursor:pointer;inset:0;border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div style="font-size:12px;font-weight:600;margin-bottom:8px;color:var(--text-main);display:flex;align-items:center;gap:4px">
            <svg style="width:14px;color:#a855f7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            ตัวอย่าง Facebook / LINE
          </div>
          <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;background:var(--bg-card)">
            <div id="fbPreviewImgContainer" style="width:100%;aspect-ratio:1.91/1;background:#f1f5f9;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--text-sub);position:relative">
              <img id="fbPreviewImg" src="{{ isset($article) && $article->featured_image ? asset('storage/'.$article->featured_image) : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=' }}" style="width:100%;height:100%;object-fit:cover;{{ isset($article) && $article->featured_image ? 'display:block;' : 'display:none;' }}position:absolute;inset:0;z-index:2" onerror="this.style.display='none'; document.getElementById('fbPreviewPlaceholder').style.display='flex';">
              <div id="fbPreviewPlaceholder" style="flex-direction:column; align-items:center; position:relative; z-index:1; {{ isset($article) && $article->featured_image ? 'display:none;' : 'display:flex;' }}">
                  <svg style="width:32px;height:32px;opacity:0.5;margin-bottom:8px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                  <span style="font-size:12px;">ไม่มีรูป OG Image</span>
              </div>
            </div>
            <div style="padding:10px;background:#f8fafc;border-top:1px solid var(--border)">
              <div style="font-size:10px;color:var(--text-sub);text-transform:uppercase;margin-bottom:2px">yoursite.com</div>
              <div style="font-size:14px;font-weight:600;color:var(--text-main);margin-bottom:2px" id="fbPreviewTitle">ชื่อบทความ</div>
              <div style="font-size:12px;color:var(--text-sub);white-space:nowrap;overflow:hidden;text-overflow:ellipsis" id="fbPreviewDesc">คำอธิบายจะแสดงที่นี่...</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Advanced Settings --}}
      <div class="sidebar-section" style="display:none;">
        <div class="sidebar-header" onclick="toggleSection(this)">
          <div style="display:flex;align-items:center;gap:6px">
            <svg style="width:16px;color:var(--text-sub)" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            ตั้งค่าขั้นสูง
          </div>
          <svg class="sidebar-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </div>
        <div class="sidebar-body">
          <div class="form-group">
            <label>ลิงก์ถาวร (Canonical URL)</label>
            <input type="text" name="canonical_url" class="form-control" placeholder="https://yoursite.com/..." style="font-family:monospace;font-size:12px" value="{{ old('canonical_url', $article->canonical_url ?? '') }}">
            <div style="font-size:11px;color:var(--text-sub);margin-top:4px">ค่าเริ่มต้น: <span id="canonicalDefault">https://yoursite.com/article/slug</span></div>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-top:1px solid var(--border)">
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-main)">ไม่ให้ Google Index</div>
              <div style="font-size:11px;color:var(--text-sub)">ซ่อนหน้านี้จากผลการค้นหา</div>
            </div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="no_index" value="1" {{ (isset($article) && $article->no_index) ? 'checked' : '' }} style="opacity:0;width:0;height:0;">
              <span style="position:absolute;cursor:pointer;inset:0;border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          
        </div>
      </div>

    </div>
  </div>
</form>

<style>
  /* Slider Toggle */
  .slider { background: var(--border); }
  .slider::before {
    position: absolute; content: ""; height: 16px; width: 16px;
    left: 2px; bottom: 2px; background: white; border-radius: 50%;
    transition: 0.4s;
  }
  input:checked + .slider { background: #a855f7; }
  input:checked + .slider::before { transform: translateX(16px); }
  
  /* Content Type Label Active State */
  .content-type-label.active {
      border-color: #a855f7 !important;
      background: #f3e8ff !important;
      color: #7e22ce !important;
      font-weight: 600 !important;
  }
</style>
@endsection

@section('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
  new TomSelect("#tagsSelect", {
    plugins: ['remove_button'],
    create: false,
    sortField: { field: "text", direction: "asc" }
  });
</script>
<script>
// Toggle Sidebar Sections
function updateContentTypeUI(el) {
  document.querySelectorAll('.content-type-label').forEach(lbl => {
    lbl.classList.remove('active');
    lbl.style.borderColor = 'var(--border)';
    lbl.style.color = 'var(--text-sub)';
    lbl.style.background = 'var(--bg-main)';
  });
  el.classList.add('active');
  el.style.borderColor = '#a855f7';
  el.style.color = '#a855f7';
  el.style.background = '#faf5ff';
}

function updatePlacementUI(el, mode) {
  document.querySelectorAll('.placement-label').forEach(lbl => {
    lbl.classList.remove('active');
    lbl.style.borderColor = 'var(--border)';
    lbl.style.color = 'var(--text-sub)';
    lbl.style.background = 'var(--bg-main)';
  });
  el.classList.add('active');
  el.style.borderColor = '#a855f7';
  el.style.color = '#a855f7';
  el.style.background = '#faf5ff';
  
  if (mode === 'popup') {
    document.getElementById('popupScrollGroup').style.display = 'block';
  } else {
    document.getElementById('popupScrollGroup').style.display = 'none';
  }
}

function updateAccessLevelUI(el) {
  document.querySelectorAll('.access-level-label').forEach(lbl => {
    lbl.classList.remove('active');
    lbl.style.borderColor = 'var(--border)';
    lbl.style.color = 'var(--text-sub)';
    lbl.style.background = 'var(--bg-main)';
  });
  el.classList.add('active');
  el.style.borderColor = '#a855f7';
  el.style.color = '#a855f7';
  el.style.background = '#faf5ff';
}

function toggleSection(el) {
  const section = el.closest('.sidebar-section');
  const body = el.nextElementSibling;
  if (!section || !body) return;

  section.classList.toggle('collapsed');
  body.style.display = section.classList.contains('collapsed') ? 'none' : 'flex';
}

// Image Preview
function previewImage(input) {
  const preview = document.getElementById('coverPreview');
  const placeholder = document.getElementById('coverPlaceholder');
  const fbPlaceholder = document.getElementById('fbPreviewPlaceholder');
  if(input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      placeholder.style.display = 'none';
      document.getElementById('fbPreviewImg').src = e.target.result;
      document.getElementById('fbPreviewImg').style.display = 'block';
      if(fbPlaceholder) fbPlaceholder.style.display = 'none';
      checkPublishList();
    }
    reader.readAsDataURL(input.files[0]);
  }
}

var icons = Quill.import('ui/icons');
icons['spoiler'] = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>';

// Quill Editor Init
var quill = new Quill('#editor-container', {
  theme: 'snow',
  placeholder: 'เขียนเนื้อหาบทความที่นี่ (รองรับการจัดรูปแบบ)...',
  modules: {
    toolbar: {
      container: [
        [{ 'header': [1, 2, 3, 4, false] }],
        [{ 'size': ['small', false, 'large', 'huge'] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'align': [] }],
        ['link', 'image', 'video', 'blockquote', 'code-block', 'spoiler'],
        ['clean']
      ],
      handlers: {
        'spoiler': function() {
          const range = this.quill.getSelection(true);
          const text = '\n[spoiler title="หัวข้อที่ซ่อน"]\n\nเนื้อหาที่ถูกซ่อนไว้...\n\n[/spoiler]\n';
          this.quill.insertText(range.index, text, 'user');
          this.quill.setSelection(range.index + text.length);
        }
      }
    },

    keyboard: {
      bindings: {
        tab: {
          key: 9,
          handler: function(range, context) {
            if (context.format.list || context.format.blockquote || context.format['code-block']) {
              return true; 
            }
            this.quill.insertText(range.index, '    ');
            this.quill.setSelection(range.index + 4);
            return false;
          }
        }
      }
    }
  }
});
quill.on('text-change', function() {
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
  checkPublishList();
});

var quillEn = new Quill('#editor-en-container', {
  theme: 'snow',
  placeholder: 'Write English content here (supports formatting)...',
  modules: {
    toolbar: {
      container: [
        [{ 'header': [1, 2, 3, 4, false] }],
        [{ 'size': ['small', false, 'large', 'huge'] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'align': [] }],
        ['link', 'image', 'video', 'blockquote', 'code-block', 'spoiler'],
        ['clean']
      ],
      handlers: {
        'spoiler': function() {
          const range = this.quill.getSelection(true);
          const text = '\n[spoiler title="Hidden Title"]\n\nHidden content...\n\n[/spoiler]\n';
          this.quill.insertText(range.index, text, 'user');
          this.quill.setSelection(range.index + text.length);
        }
      }
    },

    keyboard: {
      bindings: {
        tab: {
          key: 9,
          handler: function(range, context) {
            if (context.format.list || context.format.blockquote || context.format['code-block']) {
              return true; 
            }
            this.quill.insertText(range.index, '    ');
            this.quill.setSelection(range.index + 4);
            return false;
          }
        }
      }
    }
  }
});
quillEn.on('text-change', function() {
  document.getElementById('hiddenContentEn').value = quillEn.root.innerHTML.replace(/  /g, ' &nbsp;');
});

function setLangMode(mode, el) {
  document.querySelectorAll('.mock-tab').forEach(t => t.classList.remove('active'));
  if(el) el.classList.add('active');
  
  const container = document.getElementById('lang-container');
  const th = container.querySelector('.lang-th');
  const en = container.querySelector('.lang-en');
  
  container.className = 'lang-mode-' + mode;
  
  if(mode === 'th') {
    th.style.display = 'block'; en.style.display = 'none';
  } else if(mode === 'en') {
    th.style.display = 'none'; en.style.display = 'block';
  } else {
    th.style.display = 'block'; en.style.display = 'block';
  }
}

function updateTitleEn(val) {
  document.getElementById('titleCountEn').textContent = val.length + '/60';
  const slugInputEn = document.getElementById('slugInputEn');
  if (!slugInputEn.dataset.manual) {
    slugInputEn.value = val.replace(/[^\u0E00-\u0E7Fa-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }
}

document.getElementById('slugInput').addEventListener('input', function() {
  this.dataset.manual = '1';
});

document.getElementById('slugInputEn').addEventListener('input', function() {
  this.dataset.manual = '1';
});


function calculateReadingTime() {
    let text = "";
    if (document.getElementById('lang-container').classList.contains('lang-mode-en')) {
        text = quillEn.getText().trim();
    } else {
        text = quill.getText().trim();
    }
    const words = text.split(/\s+/).length;
    const time = Math.ceil(words / 250);
    document.getElementById('readingTimeInput').value = time;
}

// Sync Titles & Google Preview & Slug
function updateTitle(val) {
  if(document.activeElement.id === 'topTitle') {
    document.getElementById('mainTitleInput').value = val;
  } else {
    document.getElementById('topTitle').value = val;
  }
  document.getElementById('titleCount').textContent = val.length + '/60';
  
  if(!document.getElementById('metaTitle').value) {
    document.getElementById('gpTitle').textContent = val || 'ชื่อบทความของคุณจะแสดงที่นี่';
  }
  
  const slugInput = document.getElementById('slugInput');
  if (!slugInput.dataset.manual) {
    slugInput.value = val.replace(/[^\u0E00-\u0E7Fa-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('gpSlug').textContent = slugInput.value || 'slug';
    document.getElementById('canonicalDefault').textContent = 'https://yoursite.com/article/' + (slugInput.value || 'slug');
  }
  checkPublishList();
}


function updateGooglePreviewEn() {
  const mTitle = document.getElementById('metaTitleEn') ? document.getElementById('metaTitleEn').value : '';
  const mDesc = document.getElementById('metaDescEn') ? document.getElementById('metaDescEn').value : '';
  
  if (document.getElementById('metaTitleCountEn')) {
    document.getElementById('metaTitleCountEn').textContent = mTitle.length + '/60';
    document.getElementById('metaDescCountEn').textContent = mDesc.length + '/160';
  }
}

function updateGooglePreview() {
  const mTitle = document.getElementById('metaTitle').value;
  const mDesc = document.getElementById('metaDesc').value;
  
  document.getElementById('metaTitleCount').textContent = mTitle.length + '/60';
  document.getElementById('metaDescCount').textContent = mDesc.length + '/160';
  
  document.getElementById('gpTitle').textContent = mTitle || document.getElementById('topTitle').value || 'ชื่อบทความของคุณจะแสดงที่นี่';
  document.getElementById('gpDesc').textContent = mDesc || 'คำอธิบายบทความจะแสดงที่นี่เป็นข้อความตัวอย่างจาก Google Search...';
  document.getElementById('fbPreviewTitle').textContent = mTitle || document.getElementById('topTitle').value || 'ชื่อบทความ';
  document.getElementById('fbPreviewDesc').textContent = mDesc || 'คำอธิบายจะแสดงที่นี่...';
  
  checkPublishList();
}

document.getElementById('slugInput').addEventListener('input', function() {
  this.dataset.manual = '1';
  document.getElementById('gpSlug').textContent = this.value;
  document.getElementById('canonicalDefault').textContent = 'https://yoursite.com/article/' + this.value;
});

// If editing an existing article, mark slugs as manual so they don't get overwritten by title changes
// (Also handled via inline data-manual attribute on the inputs themselves)
window.addEventListener('DOMContentLoaded', function() {
  if (document.getElementById('slugInput').value) {
    document.getElementById('slugInput').dataset.manual = '1';
  }
  if (document.getElementById('slugInputEn').value) {
    document.getElementById('slugInputEn').dataset.manual = '1';
  }
});

// Checklist Logic
function setCheck(id, pass) {
  const el = document.getElementById(id);
  const icon = el.querySelector('svg');
  if(pass) {
    icon.classList.add('passed');
    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
  } else {
    icon.classList.remove('passed');
    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
  }
  return pass ? 1 : 0;
}

function checkPublishList() {
  let score = 0;
  
  const title = document.getElementById('topTitle').value;
  score += setCheck('chk-title', title.length > 0);
  
  const contentText = quill.getText().trim();
  score += setCheck('chk-content', contentText.length > 50);
  
  const coverSrc = document.getElementById('coverPreview').src;
  const hasCoverFile = document.getElementById('featured_image').files.length > 0;
  const hasValidCover = coverSrc.length > 0 && !coverSrc.includes('data:image/gif');
  score += setCheck('chk-cover', hasValidCover || hasCoverFile);
  
  const cat = document.getElementById('categorySelect').value;
  score += setCheck('chk-cat', cat !== '');
  
  const mTitle = document.getElementById('metaTitle').value;
  score += setCheck('chk-mtitle', mTitle.length > 0);
  
  const mDesc = document.getElementById('metaDesc').value;
  score += setCheck('chk-mdesc', mDesc.length > 0);
  
  document.getElementById('checkScore').textContent = score + '/6';
  
  const badge = document.getElementById('seoScoreBad');
  if(score === 6) {
    badge.textContent = 'สมบูรณ์';
    badge.style.background = '#10b981';
    document.getElementById('checkScore').style.color = '#15803d';
    document.getElementById('checkScore').style.background = '#dcfce7';
    document.getElementById('checkScore').style.borderColor = '#bbf7d0';
  } else {
    badge.textContent = 'ต้องปรับปรุง';
    badge.style.background = '#ef4444';
    document.getElementById('checkScore').style.color = '#dc2626';
    document.getElementById('checkScore').style.background = '#fef2f2';
    document.getElementById('checkScore').style.borderColor = '#fecaca';
  }
}

// Initial Call
document.addEventListener('DOMContentLoaded', () => {
  updateTitle(document.getElementById('topTitle').value);
  updateTitleEn(document.getElementById('mainTitleInputEn').value);
  updateGooglePreview();
  updateGooglePreviewEn();
  if(document.getElementById('coverPreview').src) {
    document.getElementById('fbPreviewImg').src = document.getElementById('coverPreview').src;
    document.getElementById('fbPreviewImg').style.display = 'block';
  }
  // Fill initial content
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
});

document.getElementById('articleForm').addEventListener('submit', function(e) {
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
  document.getElementById('hiddenContentEn').value = quillEn.root.innerHTML.replace(/  /g, ' &nbsp;');
});
</script>
@endsection
