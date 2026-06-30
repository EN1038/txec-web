@extends('layouts.txec')

@section('title', $post->meta_title ?: $post->title . ' — TXEC Thailand')

@section('seo')
    @if($post->meta_description)
    <meta name="description" content="{{ $post->meta_description }}">
    @endif
    @if($post->focus_keyword)
    <meta name="keywords" content="{{ $post->focus_keyword }}">
    @endif
    @if($post->canonical_url)
    <link rel="canonical" href="{{ $post->canonical_url }}">
    @endif
    @if($post->no_index)
    <meta name="robots" content="noindex, nofollow">
    @else
    <meta name="robots" content="index, follow">
    @endif
    
    <!-- Open Graph (overrides layout defaults) -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $post->meta_title ?: $post->title }}">
    @if($post->meta_description)
    <meta property="og:description" content="{{ $post->meta_description }}">
    @endif
    @if($post->use_og_image && $post->featured_image)
    <meta property="og:image" content="{{ asset('storage/'.$post->featured_image) }}">
    <meta property="og:image:secure_url" content="{{ asset('storage/'.$post->featured_image) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/'.$post->featured_image) }}">
    @endif
    <meta property="og:type" content="article">
@endsection

@if($post->use_og_image && $post->featured_image)
@section('og_image', asset('storage/'.$post->featured_image))
@endif
@if($post->meta_description)
@section('og_description', $post->meta_description)
@endif

@section('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
  /* ── LAYOUT ── */
  .page-wrap{background:#FAFAFA;min-height:100vh;max-width:1200px;margin:0 auto;}
  .content-area{display:grid;grid-template-columns:1fr 340px;gap:40px;padding:48px 24px;}
  @media(max-width:960px){.content-area{grid-template-columns:1fr;}}

  /* ── BACK LINK ── */
  .back-bar{padding:20px 0 0; max-width:1200px; margin: 0 auto; padding-left: 24px; padding-right: 24px;}
  .back-link{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--text-muted);text-decoration:none;transition:color .15s;}
  .back-link:hover{color:var(--navy);}

  /* ── VIDEO HERO SECTION ── */
  .video-hero{background:var(--dark);margin-top:0;padding:0;}
  .video-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
  .video-player-wrap{position:relative;width:100%;padding-bottom:56.25%;background:#000;border-radius:0 0 16px 16px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,.5);}
  .video-player-wrap iframe{position:absolute;inset:0;width:100%;height:100%;border:none;}

  .video-top-bar{display:flex;align-items:center;gap:12px;padding:20px 0 14px;}
  .rec-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(191,19,25,.15);border:1px solid rgba(191,19,25,.3);color:#F87171;font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:4px 12px;border-radius:20px;}
  .yt-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.65);font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;}
  .yt-badge svg{width:14px;height:14px;fill:#FF0000;}

  /* ── MAIN CONTENT ── */
  .main-col{min-width:0;}

  .article-header{margin-bottom:24px;}
  .meta-row{display:flex;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap;}
  .cat-chip{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;padding:4px 12px;border-radius:4px;}
  .chip-talk{background:#DBEAFE;color:#1d4ed8;}
  .meta-date{font-size:13px;color:var(--text-muted);}
  .meta-dot{color:#D1D5DB;}
  .article-title{font-size:clamp(24px, 5vw, 32px);font-weight:800;color:var(--text);line-height:1.3;margin-bottom:18px;word-break:break-word;overflow-wrap:anywhere;}
  .article-sub{font-size:16px;color:var(--text-muted);line-height:1.7;margin-bottom:20px;}

  .author-row{display:flex;align-items:center;gap:12px;padding:14px 0;border-top:1px solid #E5E7EB;border-bottom:1px solid #E5E7EB;margin-bottom:28px;}
  .author-avatar{width:40px;height:40px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;color:var(--navy);flex-shrink:0;}
  .author-name{font-size:14px;font-weight:700;color:var(--navy);}
  .author-role{font-size:12px;color:var(--text-muted);}
  .author-right{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;}
  .event-pill{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;padding:4px 11px;border-radius:20px;background:#fff;border:1px solid #E5E7EB;color:var(--navy);white-space:nowrap;}
  .event-pill.attended{background:#D1FAE5;border-color:#D1FAE5;color:#065F46;}

  .stats-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:#E5E7EB;border:1px solid #E5E7EB;border-radius:12px;overflow:hidden;margin-bottom:32px;}
  .stat-item{background:#fff;padding:16px;text-align:center;}
  .stat-num{font-size:22px;font-weight:900;color:var(--navy);line-height:1;}
  .stat-label{font-size:11px;color:var(--text-muted);font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.5px;}
  @media(max-width:640px){.stats-strip{grid-template-columns:repeat(2,1fr);}}

  .section-body{font-size:16px;color:#374151;line-height:1.8;margin-bottom:32px;}
  .section-body h2, .main-col > h2{font-size:clamp(18px, 3vw, 20px);font-weight:800;color:var(--navy);padding-bottom:10px;border-bottom:2px solid #E5E7EB;word-break:break-word;overflow-wrap:anywhere;line-height:1.4;}
  .section-body strong, .section-body b { font-weight: 700; color: var(--navy); }
  .section-body ul { list-style-type: disc; }
  .section-body ol { list-style-type: decimal; }
  .section-body a { color: var(--blue, #2563EB); text-decoration: underline; }
  .section-body a:hover { color: var(--navy); }
  .section-body i, .section-body em { font-style: italic; }
  .section-body u { text-decoration: underline; }
  .section-body s, .section-body strike { text-decoration: line-through; }
  .section-body h1, .section-body h3, .section-body h4, .section-body h5, .section-body h6 { color: var(--navy); font-weight: 700; word-break: break-word; overflow-wrap: anywhere; line-height: 1.4; }
  .section-body table { width: 100%; border-collapse: collapse; margin: 24px 0; }
  .section-body th, .section-body td { border: 1px solid #e5e7eb; padding: 12px; }
  .section-body th { background: #FAFAFA; font-weight: 700; }
  .section-body .ql-editor {
    padding: 0;
    min-height: auto;
    overflow: visible;
    border: none;
    font-family: inherit;
  }

  /* ── EVENT INFO STRIP (ย้ายจาก sidebar มาอยู่ฝั่งซ้าย) ── */
  .event-info-strip{background:#fff;border:1px solid #E5E7EB;border-radius:12px;overflow:hidden;margin-bottom:32px;box-shadow:0 2px 12px rgba(0,0,0,.02);}
  .event-info-strip .ei-inner{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:#E5E7EB;}
  .event-info-strip .ei-item{background:#fff;padding:14px 18px;display:flex;align-items:center;gap:12px;}
  .event-info-strip .ei-icon{width:20px;flex-shrink:0;display:flex;justify-content:center;color:var(--navy);}
  .event-info-strip .ei-label{font-size:10px;font-weight:700;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;}
  .event-info-strip .ei-val{font-size:14px;font-weight:700;color:var(--text);}
  @media(max-width:768px){.event-info-strip .ei-inner{grid-template-columns:repeat(2,1fr);}}
  @media(max-width:480px){.event-info-strip .ei-inner{grid-template-columns:1fr;}}

  .section-body img{max-width:100%;border-radius:8px;margin:16px 0;}

  /* ── AGENDA TIMELINE (สวยขึ้น เล็กน้อย) ── */
  .agenda-wrap{margin:24px 0 40px;}

  .agenda-item{display:grid;grid-template-columns:80px 1fr;position:relative;}
  .agenda-item:not(:last-child) .a-dot-col::after{content:'';position:absolute;left:-1px;top:40px;bottom:0;width:2px;background:linear-gradient(180deg,#D1D5DB,#E5E7EB);}

  .a-time-col{padding:8px 12px 8px 0;text-align:right;}
  .a-time-col span{font-size:12px;font-weight:700;color:#6B7280;letter-spacing:.3px;}

  .a-dot-col{padding:8px 0 20px 24px;position:relative;border-left:2px solid transparent;}
  .a-dot-col::before{content:'';position:absolute;left:-7px;top:16px;width:12px;height:12px;border-radius:50%;background:var(--blue2,#2F4EE1);border:2px solid #fff;box-shadow:0 0 0 2px var(--blue2,#2F4EE1);}

  .a-title{font-size:15px;font-weight:700;color:#1F2937;margin-bottom:3px;line-height:1.4;}
  .a-desc{font-size:14px;color:#6B7280;line-height:1.6;}

  /* Speaker card */
  .speaker-card{background:#fff;border:1px solid #E5E7EB;border-radius:14px;padding:24px;display:flex;gap:20px;align-items:flex-start;margin-bottom:12px;box-shadow:0 4px 20px rgba(0,0,0,0.02);}
  .sp-photo{width:72px;height:72px;border-radius:50%;background:#F3F4F6;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:var(--navy);border:3px solid #fff;box-shadow:0 4px 14px rgba(25,44,132,.08);}
  .sp-photo img{width:72px;height:72px;border-radius:50%;object-fit:cover;display:block;}
  .sp-tag{font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:var(--blue2);display:block;margin-bottom:6px;}
  .sp-name{font-size:18px;font-weight:800;color:var(--navy);margin-bottom:4px;}
  .sp-title{font-size:14px;color:var(--text-muted);margin-bottom:12px;}

  /* Gallery */
  .gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:16px 0 32px;}
  .gallery-img{border-radius:12px;overflow:hidden;aspect-ratio:16/10;background:#F3F4F6;display:flex;align-items:center;justify-content:center;cursor:pointer;}
  .gallery-img img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .3s;}
  .gallery-img:hover img{transform:scale(1.04);}
  @media(max-width:640px){.gallery-grid{grid-template-columns:repeat(2,1fr);}}

  /* Share */
  .share-row{display:flex;align-items:center;gap:12px;padding:24px 0;border-top:1px solid #E5E7EB;margin-top:16px;}
  .share-label{font-size:14px;font-weight:700;color:var(--text-muted);margin-right:8px;}
  .share-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:24px;font-size:13px;font-weight:700;cursor:pointer;border:1px solid #E5E7EB;background:#fff;color:var(--text);text-decoration:none;transition:all .15s;}
  .share-btn:hover{border-color:var(--navy);color:var(--navy);background:#F9FAFB;}

  /* ── SIDEBAR ── */
  .sidebar-card{background:#fff;border:1px solid #E5E7EB;border-radius:16px;overflow:hidden;margin-bottom:24px;box-shadow:0 4px 20px rgba(0,0,0,.02);}
  .sidebar-card-head{padding:16px 20px;border-bottom:1px solid #E5E7EB;background:#FAFAFA;}
  .sidebar-card-head h3{font-size:14px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;color:#6B7280;}
  .sidebar-card-body{padding:8px 0;}
  .event-info-list{padding:0 20px;}
  .ei-item{display:flex;align-items:flex-start;gap:12px;padding:14px 0;border-bottom:1px solid #F3F4F6;}
  .ei-item:last-child{border-bottom:none;}
  .ei-icon{width:24px;display:flex;justify-content:center;color:var(--navy);margin-top:2px;}
  .ei-label{font-size:11px;font-weight:700;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;}
  .ei-val{font-size:14px;font-weight:700;color:var(--text);}

  .material-list{padding:0; max-height:365px; overflow-y:auto; padding-right:4px;}
  .material-list::-webkit-scrollbar { width: 4px; }
  .material-list::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 4px; }
  .material-item{display:flex;align-items:center;gap:14px;padding:16px 20px;border-bottom:1px solid #F3F4F6;transition:background .12s;}
  .material-item:last-child{border-bottom:none;}
  .material-item:hover{background:#F9FAFB;}
  .mat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
  .mat-icon.video{background:#FEE2E2;color:#DC2626;}
  .mat-icon.pdf{background:#DBEAFE;color:#2563EB;}
  .mat-icon.slide{background:#EDE9FE;color:#7C3AED;}
  .mat-info{flex:1;min-width:0;}
  .mat-name{font-size:14px;font-weight:700;color:var(--text);line-height:1.3;margin-bottom:4px;}
  .mat-meta{font-size:12px;color:#9CA3AF;}
  .mat-btn{flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;gap:4px;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;transition:all .15s;min-width:90px;box-sizing:border-box;}
  .mat-btn.watch{background:#DC2626;color:#fff;border:1px solid #DC2626;}
  .mat-btn.watch:hover{background:#B91C1C;border-color:#B91C1C;}
  .mat-btn.dl{background:var(--navy);color:#fff;border:1px solid var(--navy);}
  .mat-btn.dl:hover{background:#142269;border-color:#142269;}

  .related-list{padding:0 20px 8px;}
  .related-item{display:flex;align-items:flex-start;gap:14px;padding:16px 0;border-bottom:1px solid #F3F4F6;text-decoration:none;transition:opacity .15s;}
  .related-item:last-child{border-bottom:none;}
  .related-item:hover{opacity:.75;}
  .rel-thumb{width:64px;height:48px;border-radius:8px;background:#F3F4F6;flex-shrink:0;overflow:hidden;}
  .rel-thumb img{width:100%;height:100%;object-fit:cover;}
  .rel-title{font-size:14px;font-weight:700;color:var(--navy);line-height:1.4;margin-bottom:4px;}
  .rel-meta{font-size:12px;color:#9CA3AF;}

  .cta-join{background:linear-gradient(135deg, var(--navy, #192C84), var(--blue2, #2F4EE1));border-radius:16px;padding:32px 24px;text-align:center;box-shadow:0 8px 32px rgba(25,44,132,.15);}
  .cta-icon{color:#fff;margin-bottom:16px;}
  .cta-title{font-size:18px;font-weight:800;color:#fff;margin-bottom:8px;}
  .cta-desc{font-size:14px;color:rgba(255,255,255,.8);margin-bottom:24px;line-height:1.6;}
  .cta-btn{display:block;background:#fff;color:var(--navy);font-size:15px;font-weight:800;padding:12px 24px;border-radius:10px;text-decoration:none;transition:all .15s;}
  .cta-btn:hover{background:#F9FAFB;transform:translateY(-2px);}

  /* Timestamps */
  .timestamps{background:#F9FAFB;border-radius:14px;padding:20px 24px;margin:24px 0 32px;border:1px solid #DBEAFE;}
  .ts-head{font-size:13px;font-weight:800;color:var(--navy);letter-spacing:.5px;text-transform:uppercase;margin-bottom:16px;}
  .ts-list{display:flex;flex-direction:column;gap:0;}
  .ts-item{display:flex;gap:16px;align-items:baseline;padding:8px 0;border-bottom:1px solid #E5E7EB;}
  .ts-item:last-child{border-bottom:none;padding-bottom:0;}
  .ts-time{font-size:14px;font-weight:800;color:var(--blue2);min-width:60px;cursor:pointer;text-decoration:none;}
  .ts-time:hover{color:var(--navy);text-decoration:underline;}
  .ts-label{font-size:14px;color:var(--text);}

  /* Lightbox */
  .lb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:1000;align-items:center;justify-content:center;cursor:zoom-out;}
  .lb-overlay.open{display:flex;}
  .lb-img{max-width:90vw;max-height:85vh;border-radius:10px;object-fit:contain;box-shadow:0 0 60px rgba(0,0,0,.6);}
  .lb-close{position:fixed;top:20px;right:28px;color:#fff;font-size:32px;cursor:pointer;opacity:.75;line-height:1;font-weight:300;}
  .lb-nav{position:fixed;top:50%;transform:translateY(-50%);color:#fff;font-size:36px;cursor:pointer;opacity:.6;padding:12px;line-height:1;}
  .lb-prev{left:16px;} .lb-next{right:16px;}
</style>
@endsection

@section('content')

@if($post->youtube_url)
<div class="video-hero" id="video-top">
  <div class="video-hero-inner">
    <div class="video-top-bar">
      <span class="rec-badge">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" style="margin-right:2px"><path d="M8 5v14l11-7z"/></svg> Recording
      </span>
      <span class="yt-badge">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
        YouTube
      </span>
    </div>
    @php
      $ytUrl = $post->youtube_url;
      if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ytUrl, $m)) {
          $ytUrl = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1&color=white';
      }
    @endphp
    <div class="video-player-wrap">
      <iframe src="{{ $ytUrl }}" title="{{ $post->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
  </div>
</div>
@endif

<div class="back-bar">
  <a href="{{ route('txec.blog', ['locale' => app()->getLocale()]) }}" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
    กลับไปหน้ากิจกรรม
  </a>
</div>

<div class="page-wrap">
  <div class="content-area">

    <!-- LEFT: MAIN -->
    <div class="main-col">

      @if(!$post->youtube_url && $post->featured_image)
      <div style="margin-bottom: 24px; border-radius: 16px; overflow: hidden;">
        <img src="{{ Storage::url($post->featured_image) }}" style="width: 100%; height: auto; display: block;">
      </div>
      @endif

      <div class="article-header">
        <div class="meta-row">
          @if($post->category)
            <span style="display:inline-block;padding:4px 12px;background:{{ $post->category->bg_color ?? '#E5E7EB' }};border-radius:4px;font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:{{ $post->category->text_color ?? '#4B5563' }};">{{ $post->category->name_th }}</span>
          @endif
          @if($post->access_level === 'exclusive')
            <span class="cat-chip" style="background:#FEF2F2;color:#DC2626;">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:baseline;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> สำหรับสมาชิกเท่านั้น
            </span>
          @endif
          @if($post->event_date)
            <span class="meta-dot">•</span>
            <span class="meta-date">{{ $post->event_date->translatedFormat('d F Y') }}</span>
          @endif
          @if($post->event_location)
            <span class="meta-dot">•</span>
            <span class="meta-date">{{ $post->event_location }}</span>
          @endif
        </div>
        <h1 class="article-title">{{ $post->title }}</h1>
        @if($post->excerpt)
          <p class="article-sub">{{ $post->excerpt }}</p>
        @endif
      </div>

      <div class="author-row">
        <div class="author-avatar">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div class="author-info">
          <div class="author-name">
            @if($post->cmsAuthor)
              @if($post->cmsAuthor->link)
                <a href="{{ $post->cmsAuthor->link }}" target="_blank" style="color:inherit;text-decoration:none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">{{ $post->cmsAuthor->name }}</a>
              @else
                {{ $post->cmsAuthor->name }}
              @endif
            @else
              {{ $post->author ? (trim($post->author->firstname . ' ' . $post->author->lastname) ?: $post->author->name ?: 'TXEC Team') : 'TXEC Team' }}
            @endif
          </div>
          <div class="author-role">
            @if($post->cmsAuthor) ผู้ประกาศกิจกรรม
            @else {{ ($post->author && $post->author->position) ? $post->author->position : 'SOSECURE & พันธมิตรร่วม' }}
            @endif
          </div>
        </div>

      </div>
      
      {{-- SHARE BUTTONS --}}
      @php
        $settings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        $shareUrl = urlencode(url()->current());
        $shareTitle = urlencode($post->title);
      @endphp
      <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px;">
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

      @php
        $topicCount = !empty($post->agenda_json) && is_array($post->agenda_json) ? count($post->agenda_json) : 0;
        
        $calculatedHours = $post->reading_time ?? 1;
        if (!empty($post->agenda_json) && is_array($post->agenda_json) && count($post->agenda_json) > 1) {
            $agendaArray = $post->agenda_json;
            $firstTimeStr = $agendaArray[0]['time'] ?? '';
            $lastItem = end($agendaArray);
            $lastTimeStr = $lastItem['time'] ?? '';
            
            if (preg_match('/^\d{1,2}:\d{2}/', $firstTimeStr) && preg_match('/^\d{1,2}:\d{2}/', $lastTimeStr)) {
                $firstTime = strtotime(date('Y-m-d') . ' ' . trim(explode('-', $firstTimeStr)[0]));
                $lastTime = strtotime(date('Y-m-d') . ' ' . trim(explode('-', $lastTimeStr)[0]));
                if ($lastTime && $firstTime && $lastTime > $firstTime) {
                    $diffHours = round(($lastTime - $firstTime) / 3600, 1);
                    if ($diffHours > 0) {
                        $calculatedHours = rtrim(rtrim(number_format($diffHours, 1), '0'), '.');
                    }
                }
            }
        }
        
        $speakerIds = $post->cms_author_ids ?? [];
        if (!is_array($speakerIds)) $speakerIds = [];
        $speakerCount = count($speakerIds);
      @endphp
      <div class="stats-strip">
        <div class="stat-item">
          <div class="stat-num">{{ number_format($post->participant_count ?? $post->view_count) }}</div>
          <div class="stat-label">ผู้เข้าร่วม</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">{{ $calculatedHours }}</div>
          <div class="stat-label">ชั่วโมง</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">{{ $topicCount > 0 ? $topicCount : '-' }}</div>
          <div class="stat-label">ช่วงกำหนดการ</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">{{ $speakerCount > 0 ? $speakerCount : '-' }}</div>
          <div class="stat-label">วิทยากร</div>
        </div>
      </div>



      <div class="section-body">
        <h2>เกี่ยวกับงานนี้</h2>
        <div class="ql-editor" style="line-height: 1.8;">
            {!! $post->content !!}
        </div>

        <!-- Timestamps -->
        @if(!empty($post->video_timestamps_json) && is_array($post->video_timestamps_json))
        <div class="timestamps">
          <div class="ts-head">📌 เนื้อหาในวิดีโอ</div>
          <div class="ts-list">
            @foreach($post->video_timestamps_json as $ts)
            <div class="ts-item">
              <a class="ts-time" onclick="seekTo({{ $ts['seconds'] ?? 0 }})" href="javascript:void(0)">
                {{ gmdate(($ts['seconds'] ?? 0) >= 3600 ? "H:i:s" : "i:s", $ts['seconds'] ?? 0) }}
              </a>
              <span class="ts-label">{{ $ts['label'] ?? '' }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif

        <!-- Agenda (static timeline — ใช้สำหรับ recorded event เท่านั้น) -->
        @if(!empty($post->agenda_json) && is_array($post->agenda_json))
        <h2>กำหนดการ (Agenda)</h2>
        <div class="agenda-wrap">
          @foreach($post->agenda_json as $item)
          <div class="agenda-item">
            <div class="a-time-col"><span>{{ $item['time'] ?? '' }}</span></div>
            <div class="a-dot-col">
              <div class="a-title">{{ $item['title'] ?? '' }}</div>
              @if(!empty($item['desc']))
              <div class="a-desc">{{ $item['desc'] ?? '' }}</div>
              @endif
            </div>
          </div>
          @endforeach
        </div>
        @endif
      </div>

      @php
        $allSpeakers = collect();
        if (!empty($post->cms_author_ids) && is_array($post->cms_author_ids)) {
          $extraSpeakers = \App\Models\Author::whereIn('id', $post->cms_author_ids)->get();
          $allSpeakers = $allSpeakers->merge($extraSpeakers)->unique('id');
        }
      @endphp
      @if($allSpeakers->isNotEmpty())
      <h2>วิทยากรในงาน</h2>
        @foreach($allSpeakers as $speaker)
        <div class="speaker-card">
          <div class="sp-photo">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </div>
          <div class="sp-info">
            <div class="sp-name">
              @if($speaker->link)
                <a href="{{ $speaker->link }}" target="_blank" style="color:inherit;text-decoration:none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">{{ $speaker->name }}</a>
              @else
                {{ $speaker->name }}
              @endif
            </div>
            <div class="sp-title">Speaker / Author</div>
          </div>
        </div>
        @endforeach
      @endif

      @if(!empty($post->gallery_images))
      <h2>ภาพบรรยากาศงาน</h2>
      <div class="gallery-grid">
        @foreach($post->gallery_images as $idx => $img)
        <div class="gallery-img" onclick="lbOpen({{ $idx }})">
          <img src="{{ Storage::url($img) }}" alt="Gallery Image {{ $idx+1 }}" class="gal-img-src">
        </div>
        @endforeach
      </div>
      @endif

    </div><!-- /main-col -->

    <!-- RIGHT: SIDEBAR -->
    <div class="sidebar-col">
      <div class="sidebar-card">
        <div class="sidebar-card-head"><h3>ข้อมูลงาน</h3></div>
        <div class="sidebar-card-body">
          <div class="event-info-list">
            <div class="ei-item">
              <div class="ei-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              </div>
              <div>
                <div class="ei-label">วันที่จัดงาน</div>
                <div class="ei-val">{{ $post->event_date ? $post->event_date->translatedFormat('d F Y') : 'TBA' }}</div>
              </div>
            </div>
            
            @php
              $timeString = '';
              if(!empty($post->agenda_json) && is_array($post->agenda_json)) {
                  $times = array_filter(array_column($post->agenda_json, 'time'));
                  if(count($times) > 0) {
                      $firstTime = reset($times);
                      $lastTime = end($times);
                      $firstParts = explode('-', $firstTime);
                      $lastParts = explode('-', $lastTime);
                      $startTime = trim($firstParts[0]);
                      $endTime = trim(end($lastParts));
                      if($startTime && $endTime && $startTime !== $endTime) {
                          $timeString = $startTime . ' - ' . $endTime . ' น.';
                      } elseif($startTime) {
                          $timeString = $startTime . ' น.';
                      }
                  }
              }
            @endphp
            
            @if($timeString)
            <div class="ei-item">
              <div class="ei-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
              </div>
              <div>
                <div class="ei-label">เวลา</div>
                <div class="ei-val">{{ $timeString }}</div>
              </div>
            </div>
            @endif

            @if($post->event_location)
            <div class="ei-item">
              <div class="ei-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              </div>
              <div>
                <div class="ei-label">สถานที่ / รูปแบบ</div>
                <div class="ei-val">{{ $post->event_location }}</div>
              </div>
            </div>
            @endif
            <div class="ei-item">
              <div class="ei-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              </div>
              <div>
                <div class="ei-label">ผู้เข้าร่วม</div>
                <div class="ei-val">{{ number_format($post->participant_count ?? $post->view_count) }} คน</div>
              </div>
            </div>
            <div class="ei-item">
              <div class="ei-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
              </div>
              <div>
                <div class="ei-label">ประเภท</div>
                <div class="ei-val">
                  @if($post->category)
                    {{ $post->category->name_th }}
                  @else
                    <span style="color:#94a3b8;font-size:14px;">ไม่มีหมวดหมู่</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if($post->youtube_url || (!empty($post->resources_json) && count($post->resources_json) > 0))
      <div class="sidebar-card">
        <div class="sidebar-card-head"><h3>สื่อและเอกสารประกอบ</h3></div>
        <div class="sidebar-card-body">
          <div class="material-list">
            @if($post->youtube_url)
            <div class="material-item">
              <div class="mat-icon video">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
              </div>
              <div class="mat-info">
                <div class="mat-name">วิดีโอบันทึกย้อนหลัง</div>
                <div class="mat-meta">YouTube · สาธารณะ</div>
              </div>
              <a href="#video-top" class="mat-btn watch" onclick="scrollToVideo()">รับชม</a>
            </div>
            @endif
            @if(!empty($post->resources_json) && is_array($post->resources_json))
              @foreach($post->resources_json as $res)
                @php
                  $isLocked = ($res['access'] ?? 'public') === 'exclusive' && !auth()->check();
                  $type = $res['type'] ?? 'pdf';
                @endphp
                <div class="material-item">
                  <div class="mat-icon {{ $type === 'video' ? 'video' : ($type === 'slide' ? 'slide' : 'pdf') }}">
                    @if($type === 'video')
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                    @elseif($type === 'slide')
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    @else
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    @endif
                  </div>
                  <div class="mat-info">
                    <div class="mat-name">{{ $res['name'] ?? 'เอกสาร' }}</div>
                    @if($isLocked)
                      <div class="mat-meta" style="color:#92400E;">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:baseline;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> สมาชิกเท่านั้น
                      </div>
                    @else
                      <div class="mat-meta">{{ strtoupper($type) }} · สาธารณะ</div>
                    @endif
                  </div>
                  @if($isLocked)
                    <a href="{{ route('txec.register', ['locale' => app()->getLocale(), 'redirect' => url()->current()]) }}" class="mat-btn dl" style="background:#F3F4F6;color:#9CA3AF;border-color:#E5E7EB;">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </a>
                  @else
                    <a href="{{ route('txec.download', ['locale' => app()->getLocale(), 'url' => $res['url'], 'name' => $res['name'] ?? '']) }}" class="mat-btn dl">ดาวน์โหลด</a>
                  @endif
                </div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
      @endif

      @if($relatedPosts->count())
      <div class="sidebar-card">
        <div class="sidebar-card-head"><h3>กิจกรรมที่เกี่ยวข้อง</h3></div>
        <div class="sidebar-card-body">
          <div class="related-list">
            @foreach($relatedPosts as $related)
            @php
              $isExcl = $related->access_level === 'exclusive';
              $link = ($isExcl && !auth()->check()) 
                      ? route('txec.register', ['locale'=>app()->getLocale(), 'redirect' => route('txec.blog.detail', ['locale'=>app()->getLocale(), 'id'=>$related->frontend_slug])])
                      : route('txec.blog.detail', ['locale'=>app()->getLocale(), 'id'=>$related->frontend_slug]);
            @endphp
            <a href="{{ $link }}" class="related-item">
              <div class="rel-thumb" style="position:relative;">
                @if($related->featured_image)
                  <img src="{{ Storage::url($related->featured_image) }}" alt="{{ $related->title }}">
                @else
                  <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--navy),var(--blue2));color:#fff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  </div>
                @endif
                @if($isExcl)
                  <div style="position:absolute; inset:0; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; color:#fff;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                  </div>
                @endif
              </div>
              <div class="rel-info">
                <div class="rel-title">
                  {{ $related->title }}
                  @if($isExcl)
                    <span style="color:var(--red); margin-left:4px; display:inline-flex; align-items:center; vertical-align:middle;">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                  @endif
                </div>
                <div class="rel-meta">{{ $related->event_date ? $related->event_date->translatedFormat('d M y') : 'TBA' }}</div>
              </div>
            </a>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      <div class="cta-join">
        <div class="cta-icon">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        </div>
        <div class="cta-title">สนใจเข้าร่วม TXEC?</div>
        <div class="cta-desc">รับข้อมูล Threat Intelligence และเข้าร่วมชุมชนความมั่นคงไซเบอร์ของไทย</div>
        <a href="{{ route('txec.packages', ['locale'=>app()->getLocale()]) }}" class="cta-btn">ดูแพ็กเกจสมาชิก →</a>
      </div>

    </div><!-- /sidebar-col -->

  </div><!-- /content-area -->
</div><!-- /page-wrap -->

<div class="lb-overlay" id="lb-overlay" onclick="lbClose(event)">
  <span class="lb-close" onclick="lbCloseAll()">×</span>
  <span class="lb-nav lb-prev" onclick="lbMove(-1);event.stopPropagation()">‹</span>
  <img class="lb-img" id="lb-img" src="" alt="">
  <span class="lb-nav lb-next" onclick="lbMove(1);event.stopPropagation()">›</span>
</div>
@endsection

@section('scripts')
<script>
  function seekTo(seconds) {
    var iframe = document.querySelector('.video-player-wrap iframe');
    if (!iframe) return;
    var src = iframe.src;
    src = src.replace(/[&?]start=\d+/, '');
    var sep = src.includes('?') ? '&' : '?';
    iframe.src = src + sep + 'start=' + seconds + '&autoplay=1';
    var top = document.getElementById('video-top');
    if(top) top.scrollIntoView({behavior:'smooth'});
  }

  function scrollToVideo() {
    var top = document.getElementById('video-top');
    if(top) top.scrollIntoView({behavior:'smooth'});
  }

  function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(function() {
      var btn = document.querySelector('.share-copy');
      var origHtml = btn.innerHTML;
      btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> คัดลอกแล้ว';
      setTimeout(function(){ btn.innerHTML = origHtml; }, 2000);
    });
  }

  /* Lightbox */
  var lbImages = [];
  var lbIndex = 0;
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.gal-img-src').forEach(function(img) { lbImages.push(img.src); });
  });
  function lbOpen(idx) {
    lbIndex = idx;
    document.getElementById('lb-img').src = lbImages[lbIndex];
    document.getElementById('lb-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function lbCloseAll() {
    document.getElementById('lb-overlay').classList.remove('open');
    document.body.style.overflow = '';
  }
  function lbClose(e) { if (e.target === document.getElementById('lb-overlay')) lbCloseAll(); }
  function lbMove(dir) {
    if(lbImages.length === 0) return;
    lbIndex = (lbIndex + dir + lbImages.length) % lbImages.length;
    document.getElementById('lb-img').src = lbImages[lbIndex];
  }
  document.addEventListener('keydown', function(e) {
    var ov = document.getElementById('lb-overlay');
    if (!ov.classList.contains('open')) return;
    if (e.key === 'Escape') lbCloseAll();
    if (e.key === 'ArrowLeft') lbMove(-1);
    if (e.key === 'ArrowRight') lbMove(1);
  });
</script>
@endsection