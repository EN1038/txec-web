@extends('layouts.txec')

@section('title', $article->meta_title ?: $article->title . ' — TXEC Articles')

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
    
    <!-- Open Graph -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $article->meta_title ?: $article->title }}">
    @if($article->meta_description)
    <meta property="og:description" content="{{ $article->meta_description }}">
    @endif
    @if($article->use_og_image && $article->featured_image)
    <meta property="og:image" content="{{ asset('storage/'.$article->featured_image) }}">
    <meta property="og:image:secure_url" content="{{ asset('storage/'.$article->featured_image) }}">
    @endif
    <meta property="og:type" content="article">
@endsection

@section('styles')
<style>
  .detail-wrapper {
    background: var(--light-bg);
    min-height: 80vh;
    padding: 40px 20px 80px;
  }
  .detail-inner {
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 48px;
    align-items: start;
  }
  /* ---- Breadcrumb ---- */
  .detail-breadcrumb {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 20px;
    font-weight: 500;
  }
  .detail-breadcrumb a {
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .detail-breadcrumb a:hover { color: var(--navy); }
  /* ---- Tags ---- */
  .detail-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }
  .detail-tag {
    background: rgba(37,99,235,0.1);
    color: var(--blue);
    padding: 4px 14px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 700;
  }
  /* ---- Title & Meta ---- */
  .detail-title {
    font-size: 38px;
    font-weight: 800;
    color: var(--navy);
    line-height: 1.3;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
  }
  .detail-meta {
    color: var(--text-muted);
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 32px;
  }
  /* ---- Featured Image ---- */
  .detail-cover {
    margin-bottom: 36px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
  }
  .detail-cover img { width: 100%; height: auto; display: block; }
  /* ---- Content Box ---- */
  .detail-content-box {
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    font-size: 17px;
    line-height: 1.85;
    color: var(--text);
  }
  .detail-content-box p { margin-bottom: 24px; }
  .detail-content-box h2 {
    font-size: 26px;
    font-weight: 800;
    color: var(--navy);
    margin: 40px 0 16px;
  }
  .detail-content-box h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--red);
    margin: 32px 0 12px;
  }
  .detail-content-box blockquote {
    margin: 32px 0;
    padding: 20px 28px;
    border-left: 4px solid var(--red);
    background: rgba(239,68,68,0.04);
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: var(--text);
    font-size: 18px;
  }
  .detail-content-box strong { color: var(--navy); font-weight: 700; }
  .detail-content-box img { max-width: 100%; border-radius: 8px; }
  /* ---- Author ---- */
  .detail-author {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 40px;
    padding-top: 28px;
    border-top: 1px solid #e5e7eb;
  }
  .detail-author-avatar {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: var(--light-bg);
    border: 1px solid #e5e7eb;
    display: flex; align-items: center; justify-content: center;
    color: var(--navy);
    flex-shrink: 0;
  }
  .detail-author-name { font-weight: 800; font-size: 15px; color: var(--navy); }
  .detail-author-pos { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

  /* ---- Sidebar ---- */
  .sidebar-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    padding: 24px;
    margin-bottom: 24px;
  }
  .sidebar-heading {
    font-size: 15px;
    font-weight: 800;
    color: var(--navy);
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f3f4f6;
  }
  /* Social share */
  .share-buttons { display: flex; gap: 10px; }
  .share-btn {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    color: var(--navy);
    text-decoration: none;
    border: none; cursor: pointer;
    transition: all 0.2s;
    flex-shrink: 0;
  }
  .share-btn:hover { transform: scale(1.1); }
  .share-btn.fb:hover  { background: #1877F2; color: #fff; }
  .share-btn.tw:hover  { background: #1DA1F2; color: #fff; }
  .share-btn.li:hover  { background: #0A66C2; color: #fff; }
  .share-btn.cp:hover  { background: var(--blue); color: #fff; }
  /* Related sidebar */
  .related-item {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    text-decoration: none;
    padding: 12px 0;
    border-bottom: 1px solid #f3f4f6;
  }
  .related-item:last-child { border-bottom: none; padding-bottom: 0; }
  .related-item-thumb {
    width: 90px; height: 64px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
    background: #f3f4f6;
  }
  .related-item-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .related-item-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--navy);
    line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s;
    margin-bottom: 6px;
  }
  .related-item:hover .related-item-title { color: var(--blue); }
  .related-item-date { font-size: 11px; color: var(--text-muted); font-weight: 500; }
  /* ---- Comments ---- */
  .comments-section {
    margin-top: 48px;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    padding: 32px;
  }
  .comment-item {
    padding: 16px 0;
    border-bottom: 1px solid #f3f4f6;
  }
  .comment-item:last-child { border-bottom: none; }

  @media (max-width: 960px) {
    .detail-inner {
      grid-template-columns: 1fr;
    }
    .detail-title { font-size: 28px; }
    .detail-content-box { padding: 24px; }
    aside.detail-sidebar { position: static !important; }
  }
  @media (max-width: 600px) {
    .detail-wrapper { padding: 24px 16px 60px; }
  }
</style>
@endsection

@section('content')
<div class="detail-wrapper">
  <div class="detail-inner">

    <!-- ═══════ LEFT: MAIN CONTENT ═══════ -->
    <main>
      <!-- Breadcrumb -->
      <nav class="detail-breadcrumb" aria-label="Breadcrumb">
        <a href="/">หน้าหลัก</a> /
        <a href="{{ route('txec.articles') }}">บทความ</a> /
        <span style="color:var(--navy);font-weight:600;">{{ $article->category ? $article->category->name_th : 'ทั่วไป' }}</span>
      </nav>

      <!-- Category Tags -->
      <div class="detail-tags">
        @if($article->category)
          <span class="detail-tag">{{ $article->category->name_th }}</span>
        @endif
        @if($article->tags_input)
          @foreach(explode(',', $article->tags_input) as $tag)
            <span class="detail-tag">{{ trim($tag) }}</span>
          @endforeach
        @endif
      </div>

      <!-- Title -->
      <h1 class="detail-title">
        {{ app()->getLocale() === 'en' && !empty($article->title_en) ? $article->title_en : $article->title }}
      </h1>

      <!-- Meta -->
      <div class="detail-meta">
        <span>{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
        <span style="color:#d1d5db;">•</span>
        <span>อ่าน {{ $article->reading_time ?? 3 }} นาที</span>
      </div>

      <!-- Featured Image -->
      @if($article->featured_image)
      <div class="detail-cover">
        <img src="{{ Storage::url($article->featured_image) }}" alt="{{ $article->title }}">
      </div>
      @endif

      <!-- Content -->
      <div class="detail-content-box">
        {!! app()->getLocale() === 'en' && !empty($article->content_en) ? $article->content_en : $article->content !!}
      </div>

      <!-- Author -->
      <div class="detail-author">
        <div class="detail-author-avatar">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div>
          <div class="detail-author-name">
            @if($article->cmsAuthor)
              @if($article->cmsAuthor->link)
                <a href="{{ $article->cmsAuthor->link }}" target="_blank" rel="noopener" style="text-decoration:underline;color:inherit;">{{ $article->cmsAuthor->name }}</a>
              @else
                {{ $article->cmsAuthor->name }}
              @endif
            @else
              {{ $article->author ? (trim($article->author->firstname . ' ' . $article->author->lastname) ?: $article->author->name ?: 'TXEC Team') : 'TXEC Team' }}
            @endif
          </div>
          <div class="detail-author-pos">
            @if($article->cmsAuthor)
              Guest Author
            @else
              {{ ($article->author && $article->author->position) ? $article->author->position : 'Content Team' }}
            @endif
          </div>
        </div>
      </div>

      <!-- COMMENTS -->
      @if($article->allow_comments)
      @php
        $isPopup = $article->comment_placement === 'popup';
        $scrollPercent = $article->comment_popup_scroll ?? 50;
      @endphp

      @if($isPopup)
      <div id="commentPopupBackdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9998; backdrop-filter:blur(4px);"></div>
      @endif

      <div id="commentsSection" class="comments-section" style="{{ $isPopup ? 'display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); z-index:9999; width:90%; max-width:600px; max-height:90vh; overflow-y:auto;' : '' }}">
        @if($isPopup)
        <button id="closeCommentPopup" style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:24px;cursor:pointer;color:var(--text-muted);">&times;</button>
        @endif

        <h3 style="font-size:20px;font-weight:800;color:var(--navy);margin-bottom:24px;">{{ isset($commentForm) ? 'แบบฟอร์ม' : 'ความคิดเห็น' }}</h3>

        @if(session('success'))
          <div style="padding:12px;background:#ecfdf5;color:#065f46;border-radius:8px;margin-bottom:24px;">{{ session('success') }}</div>
        @endif

        <div style="background:var(--light-bg);padding:20px;border-radius:12px;margin-bottom:32px;">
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
              <div style="text-align:right;margin-top:16px;">
                <button type="submit" style="padding:10px 24px;font-size:14px;background:var(--blue);color:white;border:none;border-radius:8px;cursor:pointer;font-weight:bold;">ส่งความคิดเห็น</button>
              </div>
              @endif
            </form>
          @else
            <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $article->id]) }}" method="POST">
              @csrf
              <textarea name="custom_fields[comment]" rows="4" style="width:100%;border-radius:8px;border:1px solid #d1d5db;padding:12px;font-family:inherit;font-size:15px;" placeholder="แสดงความคิดเห็นของคุณที่นี่..." required></textarea>
              <div style="text-align:right;margin-top:12px;">
                <button type="submit" style="padding:10px 24px;font-size:14px;background:var(--blue);color:white;border:none;border-radius:8px;cursor:pointer;font-weight:bold;">ส่งความคิดเห็น</button>
              </div>
            </form>
          @endif
        </div>

        <div>
          @foreach($article->comments()->latest()->get() as $comment)
            <div class="comment-item">
              <div style="display:flex;gap:14px;">
                <div style="width:40px;height:40px;border-radius:50%;background:var(--navy);display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;flex-shrink:0;">
                  {{ substr($comment->user->name ?? 'A', 0, 1) }}
                </div>
                <div style="flex:1;">
                  <div style="font-weight:700;color:var(--navy);margin-bottom:4px;">
                    {{ $comment->user->name ?? 'Anonymous' }}
                    <span style="font-size:12px;color:var(--text-muted);font-weight:normal;margin-left:8px;">{{ $comment->created_at->diffForHumans() }}</span>
                  </div>
                  <div style="font-size:15px;color:var(--text);line-height:1.6;margin-top:6px;">
                    @if(is_array($comment->custom_fields))
                      @foreach($comment->custom_fields as $key => $val)
                        @if(!is_array($val))
                          <div>{!! nl2br(e($val)) !!}</div>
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
      @endif
    </main>

    <!-- ═══════ RIGHT: SIDEBAR ═══════ -->
    <aside class="detail-sidebar" style="position:sticky;top:100px;">

      <!-- Share -->
      <div class="sidebar-card">
        <div class="sidebar-heading">แชร์บทความนี้</div>
        <div class="share-buttons">
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn fb" title="Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
          </a>
          <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" class="share-btn tw" title="Twitter / X">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l11.733 16h4.267l-11.733-16z"/><path d="M4 20l6.768-6.768m2.46-2.46l6.772-6.772"/></svg>
          </a>
          <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn li" title="LinkedIn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
          </a>
          <button onclick="navigator.clipboard.writeText('{{ url()->current() }}').then(()=>{ this.style.background='#22c55e'; setTimeout(()=>this.style.background='',1500); })" class="share-btn cp" title="คัดลอกลิงก์">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
          </button>
        </div>
      </div>

      <!-- Related Articles -->
      @if($relatedArticles->count())
      <div class="sidebar-card">
        <div class="sidebar-heading">บทความที่เกี่ยวข้อง</div>
        @foreach($relatedArticles as $related)
        <a href="{{ route('txec.article.detail', $related->frontend_slug) }}" class="related-item">
          <div class="related-item-thumb">
            @if($related->featured_image)
              <img src="{{ Storage::url($related->featured_image) }}" alt="{{ $related->title }}">
            @endif
          </div>
          <div>
            <div class="related-item-title">{{ $related->title }}</div>
            <div class="related-item-date">{{ $related->published_at ? $related->published_at->translatedFormat('d M Y') : 'N/A' }}</div>
          </div>
        </a>
        @endforeach
      </div>
      @endif

    </aside>
  </div>
</div>

@if($article->allow_comments && $article->comment_placement === 'popup')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const scrollThreshold = {{ $article->comment_popup_scroll ?? 50 }};
    let hasShown = false;
    const backdrop = document.getElementById('commentPopupBackdrop');
    const popup = document.getElementById('commentsSection');
    const closeBtn = document.getElementById('closeCommentPopup');

    @if($errors->any() || session('success'))
      hasShown = true;
      backdrop.style.display = 'block';
      popup.style.display = 'block';
    @endif

    window.addEventListener('scroll', function() {
      if (hasShown) return;
      const scrollPct = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
      if (scrollPct >= scrollThreshold) {
        hasShown = true;
        backdrop.style.display = 'block';
        popup.style.display = 'block';
      }
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        backdrop.style.display = 'none';
        popup.style.display = 'none';
      });
    }
    backdrop.addEventListener('click', function() {
      backdrop.style.display = 'none';
      popup.style.display = 'none';
    });
  });
</script>
@endif
@endsection
