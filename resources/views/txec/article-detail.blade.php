@extends('layouts.txec')

@section('title', $article->meta_title ?: $article->title . ' — TXEC Article')

@section('seo')
    @if($article->meta_description)
    <meta name="description" content="{{ $article->meta_description }}">
    @endif
    @if($article->focus_keyword)
    <meta name="keywords" content="{{ $article->focus_keyword }}">
    @endif
    @if($article->canonical_url)
    <link rel="canonical" href="{{ $article->canonical_url }}">
    @endif
    @if($article->no_index)
    <meta name="robots" content="noindex, nofollow">
    @else
    <meta name="robots" content="index, follow">
    @endif
    
    <!-- Open Graph (overrides layout defaults) -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $article->meta_title ?: $article->title }}">
    @if($article->meta_description)
    <meta property="og:description" content="{{ $article->meta_description }}">
    @endif
    @if($article->use_og_image && $article->featured_image)
    <meta property="og:image" content="{{ asset('storage/'.$article->featured_image) }}">
    <meta property="og:image:secure_url" content="{{ asset('storage/'.$article->featured_image) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/'.$article->featured_image) }}">
    @endif
    <meta property="og:type" content="article">
@endsection

@if($article->use_og_image && $article->featured_image)
@section('og_image', asset('storage/'.$article->featured_image))
@endif
@if($article->meta_description)
@section('og_description', $article->meta_description)
@endif

@section('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
  .article-header {
    background: var(--light-bg);
    padding: 80px 20px 60px;
    border-bottom: 1px solid #e5e7eb;
    position: relative;
    overflow: hidden;
  }
  @media (max-width: 768px) {
    .article-header {
      padding: 40px 20px 24px;
    }
  }
  .article-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at top right, rgba(25, 44, 132, 0.08), transparent 50%);
    pointer-events: none;
  }
  .article-container {
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
    text-align: left;
    position: relative;
    z-index: 1;
  }
  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--navy);
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    margin-bottom: 40px;
    transition: transform 0.2s;
  }
  .back-link:hover {
    transform: translateX(-4px);
  }
  .article-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
    font-size: 14px;
  }
  .article-cat {
    font-weight: 700;
    padding: 6px 14px;
    background: var(--white);
    border-radius: 100px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    border: 1px solid #e5e7eb;
  }
  .article-date {
    color: var(--text-muted);
    font-weight: 500;
  }
  .article-title {
    font-size: clamp(24px, 5vw, 42px);
    font-weight: 800;
    line-height: 1.35;
    margin-bottom: 40px;
    color: var(--navy);
    letter-spacing: -0.5px;
    word-break: break-word;
    overflow-wrap: anywhere;
  }
  .article-author {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    padding-top: 24px;
    border-top: 1px solid rgba(0,0,0,0.05);
    width: 100%;
  }
  .author-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--white);
    border: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy);
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
  }
  .author-info {
    text-align: left;
  }
  .author-name {
    font-weight: 800;
    font-size: 16px;
    color: var(--navy);
    line-height: 1.2;
  }
  .author-pos {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.2;
    margin-top: 4px;
  }

  /* Content */
  .article-content-section {
    padding: 0 48px;
    background: var(--white);
  }
  @media (max-width: 768px) {
    .article-content-section {
      padding: 0 20px;
    }
  }
  .article-content {
    max-width: 800px;
    margin: 0 auto;
    font-size: 17px;
    line-height: 1.8;
    color: var(--text);
  }
  /* ql-editor overrides for frontend display */
  .article-content.ql-editor {
    padding: 0;
    min-height: auto;
    overflow: visible;
    border: none;
    font-family: inherit;
  }
  .article-content h1, .article-content h2, .article-content h3,
  .article-content h4, .article-content h5, .article-content h6 {
    color: var(--navy);
    font-weight: 700;
    line-height: 1.4;
    word-break: break-word;
    overflow-wrap: anywhere;
  }
  .article-content blockquote {
    border-left: 4px solid var(--red);
    background: rgba(239, 68, 68, 0.05);
    font-size: 20px;
    font-style: italic;
    color: var(--text);
    border-radius: 0 8px 8px 0;
  }
  .article-content strong, .article-content b {
    color: var(--navy);
    font-weight: 700;
  }
  .article-content ul {
    list-style-type: disc;
  }
  .article-content ol {
    list-style-type: decimal;
  }
  .article-content a {
    color: var(--blue);
    text-decoration: underline;
  }
  .article-content a:hover {
    color: var(--navy);
  }
  .article-content i, .article-content em {
    font-style: italic;
  }
  .article-content u {
    text-decoration: underline;
  }
  .article-content s, .article-content strike {
    text-decoration: line-through;
  }
  .article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 24px 0;
  }
  .article-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 24px 0;
  }
  .article-content th, .article-content td {
    border: 1px solid #e5e7eb;
    padding: 12px;
  }
  .article-content th {
    background: var(--light-bg);
    font-weight: 700;
  }

  /* Related */
  .related-section {
    padding: 80px 20px;
    background: var(--light-bg);
    border-top: 1px solid #e5e7eb;
  }
  .related-header {
    text-align: center;
    margin-bottom: 48px;
  }
  .related-header h2 {
    font-size: 32px;
    font-weight: 800;
    color: var(--navy);
  }
  .related-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1200px;
    margin: 0 auto;
  }
  
  /* Inherit blog card styles from components.css where possible, or redefine a simplified version here for standalone use */
  .blog-card {
    background: var(--white);
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
  }
  .blog-card:hover {
    transform: translateY(-4px);
    border-color: #d1d5db;
    box-shadow: 0 12px 24px rgba(0,0,0,0.1);
  }
  .blog-card-img {
    aspect-ratio: 16/9;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--light-bg);
    border-bottom: 1px solid #e5e7eb;
  }
  .blog-card-body {
    padding: 24px;
    flex: 1;
  }
  .blog-card-cat {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 12px;
    letter-spacing: 0.5px;
  }
  .blog-card-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--navy);
    line-height: 1.4;
    margin-bottom: 12px;
  }
  .blog-card-footer {
    padding: 20px 24px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .blog-card-date {
    font-size: 13px;
    color: var(--text-muted);
  }
  .blog-card-read {
    font-size: 14px;
    font-weight: 700;
    color: var(--navy);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  .blog-card-read:hover {
    text-decoration: underline;
  }

  @media (max-width: 900px) {
    .related-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (max-width: 768px) {
    .article-title {
      font-size: 32px;
    }
    .article-header {
      padding: 60px 20px 32px;
    }
    .related-grid {
      grid-template-columns: 1fr;
      max-width: 400px;
    }
  }
</style>
@endsection

@section('content')
  <!-- HEADER -->
  <section class="article-header">
    <div class="article-container">
      <a href="{{ route('txec.articles') }}#{{ $article->access_level === 'exclusive' ? 'exclusive' : 'public' }}" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        กลับไปหน้าบทความ
      </a>
      
      <div class="article-meta">
        <span class="article-cat" style="color: var(--blue);">{{ $article->category ? $article->category->name_th : '-' }}</span>
        <span class="article-date">{{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : 'N/A' }}</span>
      </div>

      <h1 class="article-title">{{ app()->getLocale() === 'en' && !empty($article->title_en) ? $article->title_en : $article->title }}</h1>

      <div class="article-author">
        <div class="author-avatar">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div class="author-info">
          <div class="author-name">
            @if($article->cmsAuthor)
              @if($article->cmsAuthor->link)
                <a href="{{ $article->cmsAuthor->link }}" target="_blank" rel="noopener" style="text-decoration: underline; color: inherit;">{{ $article->cmsAuthor->name }}</a>
              @else
                {{ $article->cmsAuthor->name }}
              @endif
            @else
              {{ $article->author ? (trim($article->author->firstname . ' ' . $article->author->lastname) ?: $article->author->name ?: 'TXEC Team') : 'TXEC Team' }}
            @endif
          </div>
          <div class="author-pos">
            @if($article->cmsAuthor)
              Guest Author
            @else
              {{ ($article->author && $article->author->position) ? $article->author->position : 'Content Team' }}
            @endif
          </div>
        </div>
      </div>
      
      {{-- SHARE BUTTONS --}}
      @php
        $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        $shareUrl = urlencode(url()->current());
        $shareTitle = urlencode($article->title);
      @endphp
      <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 24px; padding-top: 24px; border-top: 1px solid rgba(0,0,0,0.05);">
        @if(!isset($settings['share_facebook']) || $settings['share_facebook'] == '1')
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:#f1f5f9; color:#1877f2; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'" title="Share on Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
          </a>
        @endif
        @if(!isset($settings['share_twitter']) || $settings['share_twitter'] == '1')
          <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:#f1f5f9; color:#000000; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'" title="Share on X">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
        @endif
        @if(!isset($settings['share_linkedin']) || $settings['share_linkedin'] == '1')
          <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:#f1f5f9; color:#0a66c2; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'" title="Share on LinkedIn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
          </a>
        @endif
        @if(!isset($settings['share_line']) || $settings['share_line'] == '1')
          <a href="https://social-plugins.line.me/lineit/share?url={{ $shareUrl }}" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:#f1f5f9; color:#00b900; text-decoration:none; transition:all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'" title="Share on Line">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 10.304c0-5.369-5.383-9.738-12-9.738-6.616 0-12 4.369-12 9.738 0 4.814 4.269 8.846 10.036 9.608.391.084.922.258 1.057.592.122.303.079.778.039 1.085l-.171 1.027c-.053.303-.242 1.186 1.039.647 1.281-.54 6.911-4.069 9.428-6.967 1.739-1.907 2.572-3.843 2.572-5.992zm-14.733 2.766h-3.414c-.31 0-.563-.254-.563-.563v-4.48c0-.31.254-.564.563-.564h3.414c.311 0 .564.254.564.564v.938c0 .31-.253.563-.564.563h-2.288v.688h2.288c.311 0 .564.254.564.564v.938c0 .31-.253.564-.564.564h.001zm5.244 0h-1.126c-.31 0-.564-.254-.564-.563v-4.48c0-.31.254-.564.564-.564h1.126c.311 0 .563.254.563.564v4.48c0 .309-.253.563-.563.563zm5.006 0h-1.077c-.15 0-.292-.06-.398-.168l-2.457-2.696v2.302c0 .31-.254.563-.564.563h-1.125c-.311 0-.564-.254-.564-.563v-4.48c0-.31.253-.564.564-.564h1.125c.15 0 .292.06.398.169l2.457 2.697v-2.303c0-.31.254-.564.564-.564h1.077c.31 0 .564.254.564.564v4.48c0 .309-.254.563-.564.563z"/></svg>
          </a>
        @endif
        <button onclick="navigator.clipboard.writeText('{{ url()->current() }}'); const t=this.title; this.title='Copied!'; setTimeout(()=>{this.title=t},2000);" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:50%; background:#f1f5f9; color:#64748b; border:none; cursor:pointer; transition:all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'" title="Copy Link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
        </button>
      </div>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="article-content-section">
    <div class="article-content ql-editor">
      @if($article->featured_image)
        <img src="{{ Storage::url($article->featured_image) }}" alt="{{ $article->title }}" style="width: 100%; height: auto; display: block; margin: 0; border-radius: 0;" />
      @endif
      {!! app()->getLocale() === 'en' && !empty($article->content_en) ? $article->content_en : $article->content !!}
    </div>
  </section>

  <!-- COMMENTS -->
  @if($article->allow_comments)
  @php
    $isPopup = $article->comment_placement === 'popup';
    $scrollPercent = $article->comment_popup_scroll ?? 50;
  @endphp

  @if($isPopup)
  <div id="commentPopupBackdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9998; backdrop-filter:blur(4px);"></div>
  @endif

  <section id="commentsSection" class="comments-section" style="{{ $isPopup ? 'display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); z-index:9999; width:90%; max-width:600px; background:var(--white); border-radius:16px; box-shadow:0 20px 40px rgba(0,0,0,0.2); max-height:90vh; overflow-y:auto; padding:32px;' : 'padding: 60px 20px; background: var(--white); border-top: 1px solid #e5e7eb;' }}">
  @if($isPopup)
  <style>
    @media (max-height: 700px), (max-width: 768px) {
      #commentsSection {
        top: 24px !important;
        margin-top: 0 !important;
        transform: translate(-50%, 0) !important;
        max-height: calc(100vh - 48px) !important;
        border-radius: 16px !important;
      }
    }
  </style>
  @endif
    @if($isPopup)
    <button id="closeCommentPopup" style="position:absolute; top:16px; right:16px; background:none; border:none; font-size:24px; cursor:pointer; color:var(--text-muted); line-height:1; padding:4px 8px; border-radius:4px;">&times;</button>
    @endif

    <div class="container" style="max-width: 800px; margin: 0 auto;">
      <h3 style="font-size: 24px; font-weight: 800; color: var(--navy); margin-bottom: 24px;">{{ isset($commentForm) ? 'แบบฟอร์ม' : 'ความคิดเห็น' }}</h3>
      
      @if(session('success'))
        <div style="padding: 12px; background: #ecfdf5; color: #065f46; border-radius: 8px; margin-bottom: 24px;">
          {{ session('success') }}
        </div>
      @endif
      
      {{-- Comment Form --}}
      <div class="comment-form-box" style="background: var(--light-bg); padding: 24px; border-radius: 12px; margin-bottom: 40px;">
        @php
          $hasScript = false;
          if(isset($commentForm) && $commentForm->customFields) {
             $hasScript = stripos(json_encode($commentForm->customFields), '<script') !== false;
          }
        @endphp
        @if(isset($commentForm))
          <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $article->id]) }}" method="POST">
            @csrf
            <x-dynamic-fields :form="$commentForm" :oldValues="old('custom_fields', [])" />
            @if(!$hasScript)
            <div style="text-align: right; margin-top: 16px;">
              <button type="submit" class="btn-submit" style="padding: 10px 24px; font-size: 14px; background: var(--blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight:bold;">ส่งความคิดเห็น</button>
            </div>
            @endif
          </form>
        @else
          {{-- Default Comment Form if no form is selected --}}
          <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $article->id]) }}" method="POST">
            @csrf
            <div class="form-group" style="margin-bottom:16px;">
              <textarea name="custom_fields[comment]" rows="4" class="form-control" style="width: 100%; border-radius: 8px; border: 1px solid #d1d5db; padding: 12px; font-family: inherit;" placeholder="แสดงความคิดเห็นของคุณที่นี่..." required></textarea>
            </div>
            <div style="text-align: right;">
              <button type="submit" class="btn-submit" style="padding: 10px 24px; font-size: 14px; background: var(--blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight:bold;">ส่งความคิดเห็น</button>
            </div>
          </form>
        @endif
      </div>

      {{-- List Comments --}}
      <div class="comments-list">
        @foreach($article->comments()->latest()->get() as $comment)
          <div class="comment-item" style="padding: 20px 0; border-bottom: 1px solid #e5e7eb;">
            <div style="display: flex; gap: 16px;">
              <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--navy); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                {{ substr($comment->user->name ?? 'A', 0, 1) }}
              </div>
              <div style="flex: 1;">
                <div style="font-weight: 700; color: var(--navy); margin-bottom: 4px;">{{ $comment->user->name ?? 'Anonymous' }} <span style="font-size: 12px; color: var(--text-muted); font-weight: normal; margin-left: 8px;">{{ $comment->created_at->diffForHumans() }}</span></div>
                
                <div style="font-size: 15px; color: var(--text); line-height: 1.6; margin-top: 8px;">
                  @if(is_array($comment->custom_fields))
                    @foreach($comment->custom_fields as $key => $val)
                        @if(!is_array($val))
                           <div style="margin-bottom: 4px;">{!! nl2br(e($val)) !!}</div>
                        @endif
                    @endforeach
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

    </div>
  </section>
  @endif

  <!-- RELATED POSTS -->
  <section class="related-section">
    <div class="container">
      <div class="related-header">
        <h2>บทความที่เกี่ยวข้อง</h2>
      </div>
      
      <div class="related-grid">
        @foreach($relatedArticles as $related)
        @php
          $isExcl = $related->access_level === 'exclusive';
          $link = ($isExcl && !auth()->check()) 
                  ? route('txec.register', ['redirect' => route('txec.article.detail', $related->frontend_slug)]) 
                  : route('txec.article.detail', $related->frontend_slug);
        @endphp
        <div class="blog-card">
          <a href="{{ $link }}" style="text-decoration:none; display:contents;">
            <div class="blog-card-img" style="position:relative; background: url('{{ $related->featured_image ? Storage::url($related->featured_image) : '' }}') center/cover no-repeat; @if(!$related->featured_image) background: linear-gradient(135deg, var(--light-bg) 0%, #fff 100%); @endif">
              @if(!$related->featured_image)
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-opacity="0.2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              @endif
              @if($isExcl)
                <span style="position:absolute; top:12px; right:12px; background:rgba(0,0,0,0.6); color:#fff; font-size:11px; font-weight:700; padding:4px 8px; border-radius:4px; display:flex; align-items:center; gap:4px; backdrop-filter:blur(4px);">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                  Members
                </span>
              @endif
            </div>
            <div class="blog-card-body">
              <div class="blog-card-cat" style="color: var(--blue);">{{ $related->category ? $related->category->name_th : '-' }}</div>
              <div class="blog-card-title" style="color:var(--navy);">
                {{ $related->title }}
              </div>
            </div>
          </a>
          <div class="blog-card-footer">
            <span class="blog-card-date">{{ $related->published_at ? $related->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
            @if($isExcl && !auth()->check())
              <a href="{{ $link }}" class="blog-card-read" style="color:var(--red);"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:4px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> เข้าสู่ระบบ <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            @else
              <a href="{{ $link }}" class="blog-card-read">อ่านต่อ <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  

  @if($article->allow_comments && $article->comment_placement === 'popup')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const scrollThreshold = {{ $article->comment_popup_scroll ?? 50 }};
      let hasShown = false;
      const backdrop = document.getElementById('commentPopupBackdrop');
      const popup = document.getElementById('commentsSection');
      const closeBtn = document.getElementById('closeCommentPopup');
      
      // If there are validation errors, open popup immediately
      @if($errors->any() || session('success'))
        hasShown = true;
        backdrop.style.display = 'block';
        popup.style.display = 'block';
      @endif

      window.addEventListener('scroll', function() {
        if(hasShown) return;
        const scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        if(scrollPercent >= scrollThreshold) {
          hasShown = true;
          backdrop.style.display = 'block';
          popup.style.display = 'block';
        }
      });

      closeBtn.addEventListener('click', function() {
        backdrop.style.display = 'none';
        popup.style.display = 'none';
      });
      backdrop.addEventListener('click', function() {
        backdrop.style.display = 'none';
        popup.style.display = 'none';
      });
    });
  </script>
  @endif
@endsection
