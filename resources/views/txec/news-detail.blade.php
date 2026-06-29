@extends('layouts.txec')

@section('title', $news->meta_title ?: $news->title . ' — TXEC News')

@section('seo')
    @if($news->meta_description)
    <meta name="description" content="{{ $news->meta_description }}">
    @endif
    @if($news->focus_keyword)
    <meta name="keywords" content="{{ $news->focus_keyword }}">
    @endif
    @if($news->canonical_url)
    <link rel="canonical" href="{{ $news->canonical_url }}">
    @endif
    @if($news->no_index)
    <meta name="robots" content="noindex, nofollow">
    @else
    <meta name="robots" content="index, follow">
    @endif
    
    <!-- Open Graph -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $news->meta_title ?: $news->title }}">
    @if($news->meta_description)
    <meta property="og:description" content="{{ $news->meta_description }}">
    @endif
    @if($news->use_og_image && $news->featured_image)
    <meta property="og:image" content="{{ asset('storage/'.$news->featured_image) }}">
    <meta property="og:image:secure_url" content="{{ asset('storage/'.$news->featured_image) }}">
    @endif
    <meta property="og:type" content="article">
@endsection

@section('styles')
<style>
  .article-header {
    background: var(--light-bg);
    padding: 80px 20px 60px;
    border-bottom: 1px solid #e5e7eb;
    position: relative;
    overflow: hidden;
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
    font-size: 42px;
    font-weight: 800;
    line-height: 1.35;
    margin-bottom: 40px;
    color: var(--navy);
    letter-spacing: -0.5px;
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
    padding: 64px 20px 80px;
    background: var(--white);
  }
  .article-content {
    max-width: 800px;
    margin: 0 auto;
    font-size: 17px;
    line-height: 1.8;
    color: var(--text);
  }
  .article-content p {
    margin-bottom: 24px;
  }
  .article-content h2, .article-content h3 {
    color: var(--navy);
    margin-top: 48px;
    margin-bottom: 16px;
    font-weight: 700;
  }
  .article-content h2 { font-size: 28px; }
  .article-content h3 { font-size: 22px; color: var(--red); }
  .article-content blockquote {
    margin: 40px 0;
    padding: 24px 32px;
    border-left: 4px solid var(--red);
    background: rgba(239, 68, 68, 0.05);
    font-size: 20px;
    font-style: italic;
    color: var(--text);
    border-radius: 0 8px 8px 0;
  }
  .article-content strong {
    color: var(--navy);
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
      <a href="{{ route('txec.articles') }}#news" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        กลับไปหน้าข่าวสาร
      </a>
      
      <div class="article-meta">
        <span class="article-cat" style="color: var(--blue);">{{ $news->category ? $news->category->name_th : '-' }}</span>
        <span class="article-date">{{ $news->published_at ? $news->published_at->translatedFormat('d F Y') : 'N/A' }}</span>
      </div>

      <h1 class="article-title">{{ app()->getLocale() === 'en' && !empty($news->title_en) ? $news->title_en : $news->title }}</h1>

      <div class="article-author">
        <div class="author-avatar">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div class="author-info">
          <div class="author-name">
            @if($news->cmsAuthor)
              @if($news->cmsAuthor->link)
                <a href="{{ $news->cmsAuthor->link }}" target="_blank" rel="noopener" style="text-decoration: underline; color: inherit;">{{ $news->cmsAuthor->name }}</a>
              @else
                {{ $news->cmsAuthor->name }}
              @endif
            @else
              {{ $news->author ? (trim($news->author->firstname . ' ' . $news->author->lastname) ?: $news->author->name ?: 'TXEC Team') : 'TXEC Team' }}
            @endif
          </div>
          <div class="author-pos">
            @if($news->cmsAuthor)
              Guest Author
            @else
              {{ ($news->author && $news->author->position) ? $news->author->position : 'Content Team' }}
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="article-content-section">
    <div class="article-content">
      @if($news->featured_image)
      <div style="margin-bottom: 40px; border-radius: 12px; overflow: hidden;">
        <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}" style="width: 100%; height: auto; display: block;" />
      </div>
      @endif
      {!! app()->getLocale() === 'en' && !empty($news->content_en) ? $news->content_en : $news->content !!}
    </div>
  </section>

  <!-- COMMENTS -->
  @if($news->allow_comments)
  @php
    $isPopup = $news->comment_placement === 'popup';
    $scrollPercent = $news->comment_popup_scroll ?? 50;
  @endphp

  @if($isPopup)
  <div id="commentPopupBackdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9998; backdrop-filter:blur(4px);"></div>
  @endif

  <section id="commentsSection" class="comments-section" style="{{ $isPopup ? 'display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); z-index:9999; width:90%; max-width:600px; background:var(--white); border-radius:16px; box-shadow:0 20px 40px rgba(0,0,0,0.2); max-height:90vh; overflow-y:auto; padding:32px;' : 'padding: 60px 20px; background: var(--white); border-top: 1px solid #e5e7eb;' }}">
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
          <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $news->id]) }}" method="POST">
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
          <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $news->id]) }}" method="POST">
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
        @foreach($news->comments()->latest()->get() as $comment)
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
        @foreach($relatedNews as $related)
        <div class="blog-card">
          <div class="blog-card-img" style="background: url('{{ $related->featured_image ? Storage::url($related->featured_image) : '' }}') center/cover no-repeat; @if(!$related->featured_image) background: linear-gradient(135deg, var(--light-bg) 0%, #fff 100%); @endif">
            @if(!$related->featured_image)
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-opacity="0.2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            @endif
          </div>
          <div class="blog-card-body">
            <div class="blog-card-cat" style="color: var(--blue);">{{ $related->category ? $related->category->name_th : '-' }}</div>
            <a href="{{ route('txec.news.detail', $related->frontend_slug) }}" class="blog-card-title" style="text-decoration:none;">{{ $related->title }}</a>
          </div>
          <div class="blog-card-footer">
            <span class="blog-card-date">{{ $related->published_at ? $related->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
            <a href="{{ route('txec.news.detail', $related->frontend_slug) }}" class="blog-card-read">อ่านต่อ <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  

  @if($news->allow_comments && $news->comment_placement === 'popup')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const scrollThreshold = {{ $news->comment_popup_scroll ?? 50 }};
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
