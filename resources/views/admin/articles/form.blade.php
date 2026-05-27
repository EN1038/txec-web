@extends('layouts.admin')
@section('title', isset($article) ? 'แก้ไขบทความ' : 'สร้างบทความ')
@section('page-title')
  <input type="text" form="articleForm" name="title" id="topTitle" class="editor-title-input" placeholder="พิมพ์ชื่อบทความของคุณที่นี่..." value="{{ old('title', $article->title ?? '') }}" oninput="updateTitle(this.value)" required>
@endsection

@section('topbar-actions')
  <div style="display:flex;gap:10px;align-items:center;">
    <span class="badge" style="background:#f1f5f9;color:#64748b">Draft</span>
    <button type="button" class="btn btn-secondary btn-sm" onclick="alert('แสดงพรีวิว')">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      ดูตัวอย่าง
    </button>
    <button type="submit" form="articleForm" name="status" value="draft" class="btn btn-secondary btn-sm">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
      บันทึกฉบับร่าง
    </button>
    <button type="submit" form="articleForm" name="status" value="published" class="btn btn-primary btn-sm" style="background:#a855f7;border:none;box-shadow:none;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
      เผยแพร่
    </button>
  </div>
@endsection

@section('content')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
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
    height: 240px; color: var(--text-sub); cursor: pointer;
    position: relative; overflow: hidden;
  }
  .cover-upload-box:hover { border-color: var(--blue-500); background: var(--blue-50); }
  [data-theme="dark"] .cover-upload-box:hover { background: rgba(59,130,246,0.1); }
  .cover-upload-box input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
  .cover-preview { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: none; }
  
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
  
  .checklist-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-main); }
  .check-icon { color: var(--red-500); width: 16px; height: 16px; }
  .check-icon.passed { color: #10b981; }
</style>

<form id="articleForm" method="POST" action="{{ isset($article) ? route('custom.admin.articles.update', $article->id) : route('custom.admin.articles.store') }}" enctype="multipart/form-data">
  @csrf
  @if(isset($article)) @method('PUT') @endif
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
        <div style="display:flex;gap:8px">
          <button type="button" class="btn-ai"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> AI ช่วยเขียน</button>
          <button type="button" class="btn-ai" style="background:#fefce8;color:#ca8a04;border-color:#fde047;"><svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg> ร่างโครงร่างด้วย AI</button>
        </div>
      </div>

      {{-- Cover Image --}}
      <div class="cover-upload-box" id="coverBox">
        <img id="coverPreview" class="cover-preview" src="{{ isset($article) && $article->featured_image ? asset('storage/'.$article->featured_image) : '' }}" style="{{ isset($article) && $article->featured_image ? 'display:block' : '' }}">
        <div style="z-index:2" id="coverPlaceholder">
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
            <div id="editor-container">{!! old('content', $article->content ?? '') !!}</div>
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
            <div id="editor-en-container">{!! old('content_en', $article->content_en ?? '') !!}</div>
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
          <svg style="width:14px;transition:transform 0.2s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>
        <div class="sidebar-body">
          <div class="form-group">
            <label>ผู้เขียน</label>
            <select name="author_id" class="form-control">
              <option value="{{ auth()->id() }}">{{ auth()->user()->name ?? 'Admin' }}</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="categorySelect">หมวดหมู่ <span class="text-danger">*</span></label>
            <select name="category_id" id="categorySelect" class="form-control">
                <option value="">เลือกหมวดหมู่...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (isset($article) && $article->category_id == $cat->id) ? 'selected' : '' }}>
                        {{ $cat->name_th }}
                    </option>
                @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>วันที่เผยแพร่</label>
            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}">
          </div>
          <div class="form-group">
            <label>ประเภทเนื้อหา (Content Type)</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
              <label class="content-type-label {{ (!isset($article) || $article->content_type == 'article') ? 'active' : '' }}" onclick="updateContentTypeUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid var(--border);background:var(--bg-main);color:var(--text-sub);">
                <input type="radio" name="content_type" value="article" {{ (!isset($article) || $article->content_type == 'article') ? 'checked' : '' }} style="display:none"> บทความ (Article)
              </label>
              <label class="content-type-label {{ (isset($article) && $article->content_type == 'news') ? 'active' : '' }}" onclick="updateContentTypeUI(this)" style="padding:8px;border-radius:6px;text-align:center;cursor:pointer;font-size:13px;font-weight:500;border:1px solid var(--border);background:var(--bg-main);color:var(--text-sub);">
                <input type="radio" name="content_type" value="news" {{ (isset($article) && $article->content_type == 'news') ? 'checked' : '' }} style="display:none"> ข่าวสาร (News)
              </label>
            </div>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-main)">บทความแนะนำ (Featured)</div>
              <div style="font-size:11px;color:var(--text-sub)">แสดงเป็น Hero บนหน้าเว็บ</div>
            </div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="is_featured" value="1" {{ (isset($article) && $article->is_featured) ? 'checked' : '' }} style="opacity:0;width:0;height:0;" id="featuredToggle">
              <span style="position:absolute;cursor:pointer;inset:0;background:var(--border);border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-main)">เปิดคอมเมนต์</div>
            </div>
            <label style="position:relative;display:inline-block;width:36px;height:20px;">
              <input type="checkbox" name="allow_comments" value="1" {{ (!isset($article) || $article->allow_comments) ? 'checked' : '' }} style="opacity:0;width:0;height:0;">
              <span style="position:absolute;cursor:pointer;inset:0;background:var(--border);border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div class="form-group" style="margin-top:12px;">
            <label>เวลาอ่าน (นาที)</label>
            <div style="display:flex;gap:8px">
              <input type="number" id="readingTimeInput" name="reading_time" class="form-control" value="{{ old('reading_time', $article->reading_time ?? '') }}" placeholder="อัตโนมัติ" readonly style="flex:1;background:var(--bg-main)">
              <button type="button" class="btn btn-secondary btn-sm" style="flex:1" onclick="calculateReadingTime()">คำนวณอัตโนมัติ</button>
            </div>
          </div>
          <div class="form-group">
            <label>Slug (URL) - Thai</label>
            <input type="text" name="slug" id="slugInput" class="form-control" value="{{ old('slug', $article->slug ?? '') }}" placeholder="auto-generated-slug">
          </div>
          <div class="form-group">
            <label>Slug (URL) - English</label>
            <input type="text" name="slug_en" id="slugInputEn" class="form-control" value="{{ old('slug_en', $article->slug_en ?? '') }}" placeholder="auto-generated-slug-en">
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
          <svg style="width:14px;transition:transform 0.2s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>
        <div class="sidebar-body">
          <div class="form-group">
            <label>คีย์เวิร์ดหลัก (Focus Keyword)</label>
            <input type="text" name="focus_keyword" id="focusKeyword" class="form-control" placeholder="เช่น สุขภาพ, การลงทุน..." value="{{ old('focus_keyword', $article->focus_keyword ?? '') }}">
          </div>
          
          <div style="background:#f3e8ff;border:1px solid #d8b4fe;padding:12px;border-radius:8px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
              <div style="font-size:12px;font-weight:700;color:#7e22ce;display:flex;align-items:center;gap:4px">
                <svg style="width:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Featured Snippet (AI)
              </div>
              <button type="button" class="btn-ai" style="padding:2px 8px;font-size:10px">AI สร้างให้</button>
            </div>
            <div style="font-size:12px;color:#6b21a8;line-height:1.5">
              ระบบจะแนะนำข้อความสั้นๆ ที่ตอบคำถามผู้ใช้โดยตรง เพื่อเพิ่มโอกาสติดอันดับ 0 บน Google...
            </div>
          </div>

          <div class="form-group">
            <label>หัวข้อ SEO (Meta Title)</label>
            <input type="text" name="meta_title" id="metaTitle" class="form-control" placeholder="หัวข้อที่จะแสดงใน Google" value="{{ old('meta_title', $article->meta_title ?? '') }}" oninput="updateGooglePreview()">
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaTitleCount">0/60</div>
          </div>
          <div class="form-group">
            <label>คำอธิบาย SEO (Meta Description)</label>
            <textarea name="meta_description" id="metaDesc" class="form-control" rows="3" placeholder="คำอธิบายที่จะแสดงในผลการค้นหา..." oninput="updateGooglePreview()">{{ old('meta_description', $article->meta_description ?? '') }}</textarea>
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaDescCount">0/160</div>
          </div>
          <div class="form-group" style="margin-top:12px;">
            <label>หัวข้อ SEO (Meta Title) - English</label>
            <input type="text" name="meta_title_en" id="metaTitleEn" class="form-control" placeholder="English Title for Google" value="{{ old('meta_title_en', $article->meta_title_en ?? '') }}" oninput="updateGooglePreviewEn()">
            <div style="font-size:11px;color:var(--text-sub);text-align:right;margin-top:2px" id="metaTitleCountEn">0/60</div>
          </div>
          <div class="form-group">
            <label>คำอธิบาย SEO (Meta Description) - English</label>
            <textarea name="meta_description_en" id="metaDescEn" class="form-control" rows="3" placeholder="English Description..." oninput="updateGooglePreviewEn()">{{ old('meta_description_en', $article->meta_description_en ?? '') }}</textarea>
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
          <svg style="width:14px;transition:transform 0.2s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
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
              <span style="position:absolute;cursor:pointer;inset:0;background:var(--border);border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          <div style="font-size:12px;font-weight:600;margin-bottom:8px;color:var(--text-main);display:flex;align-items:center;gap:4px">
            <svg style="width:14px;color:#a855f7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            ตัวอย่าง Facebook / LINE
          </div>
          <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;background:var(--bg-card)">
            <div id="fbPreviewImgContainer" style="width:100%;aspect-ratio:1.91/1;background:#f1f5f9;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--text-sub);position:relative">
              <img id="fbPreviewImg" src="" style="width:100%;height:100%;object-fit:cover;display:none;position:absolute;inset:0">
              <svg style="width:32px;height:32px;opacity:0.5;margin-bottom:8px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
              <span style="font-size:12px;position:relative;z-index:1">ไม่มีรูป OG Image</span>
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
      <div class="sidebar-section">
        <div class="sidebar-header" onclick="toggleSection(this)">
          <div style="display:flex;align-items:center;gap:6px">
            <svg style="width:16px;color:var(--text-sub)" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            ตั้งค่าขั้นสูง
          </div>
          <svg style="width:14px;transition:transform 0.2s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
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
              <span style="position:absolute;cursor:pointer;inset:0;background:var(--border);border-radius:20px;transition:0.4s;" class="slider"></span>
            </label>
          </div>
          
        </div>
      </div>

    </div>
  </div>
</form>

<style>
  /* Slider Toggle */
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
<script>
// Toggle Sidebar Sections
function updateContentTypeUI(el) {
    document.querySelectorAll('.content-type-label').forEach(label => label.classList.remove('active'));
    el.classList.add('active');
}
function toggleSection(el) {
  const body = el.nextElementSibling;
  const icon = el.querySelector('svg:last-child');
  if(body.style.display === 'none') {
    body.style.display = 'flex';
    icon.style.transform = 'rotate(0deg)';
  } else {
    body.style.display = 'none';
    icon.style.transform = 'rotate(-90deg)';
  }
}

// Image Preview
function previewImage(input) {
  const preview = document.getElementById('coverPreview');
  const placeholder = document.getElementById('coverPlaceholder');
  if(input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      placeholder.style.display = 'none';
      document.getElementById('fbPreviewImg').src = e.target.result;
      document.getElementById('fbPreviewImg').style.display = 'block';
      checkPublishList();
    }
    reader.readAsDataURL(input.files[0]);
  }
}

// Quill Editor Init
var quill = new Quill('#editor-container', {
  theme: 'snow',
  placeholder: 'เขียนเนื้อหาบทความที่นี่ (รองรับการจัดรูปแบบ)...',
  modules: {
    toolbar: [
      [{ 'header': [1, 2, 3, 4, false] }],
      ['bold', 'italic', 'underline', 'strike'],
      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
      ['link', 'image', 'blockquote', 'code-block'],
      ['clean']
    ]
  }
});
quill.on('text-change', function() {
  document.getElementById('hiddenContent').value = quill.root.innerHTML;
  checkPublishList();
});

var quillEn = new Quill('#editor-en-container', {
  theme: 'snow',
  placeholder: 'Write English content here (supports formatting)...',
  modules: {
    toolbar: [
      [{ 'header': [1, 2, 3, 4, false] }],
      ['bold', 'italic', 'underline', 'strike'],
      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
      ['link', 'image', 'blockquote', 'code-block'],
      ['clean']
    ]
  }
});
quillEn.on('text-change', function() {
  document.getElementById('hiddenContentEn').value = quillEn.root.innerHTML;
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
    slugInputEn.value = val.toLowerCase().replace(/[^\u0E00-\u0E7Fa-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
  }
}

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
    slugInput.value = val.toLowerCase().replace(/[^\u0E00-\u0E7Fa-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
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
  score += setCheck('chk-cover', coverSrc.length > 0 || hasCoverFile);
  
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
  updateGooglePreview();
  if(document.getElementById('coverPreview').src) {
    document.getElementById('fbPreviewImg').src = document.getElementById('coverPreview').src;
    document.getElementById('fbPreviewImg').style.display = 'block';
  }
  // Fill initial content
  document.getElementById('hiddenContent').value = quill.root.innerHTML;
});

document.getElementById('articleForm').addEventListener('submit', function(e) {
  document.getElementById('hiddenContent').value = quill.root.innerHTML;
  document.getElementById('hiddenContentEn').value = quillEn.root.innerHTML;
});
</script>
@endsection
