@extends('layouts.txec')

@section('title', 'บทความและข่าวสาร — TXEC Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
<style>
  /* ── PAGE HERO ── */
  .page-hero{background:url('{{ asset('images/artwork/BG.png') }}') center/cover no-repeat;padding:52px 80px 0;color:#fff;position:relative;overflow:hidden;text-align:left;display:flex;flex-direction:column;align-items:flex-start;}
  .page-hero::before{content:'';position:absolute;inset:0;background:rgba(8,16,64,.62);}
  .page-hero>*{position:relative;z-index:1;}
  .eyebrow{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.5);margin:0 0 10px 0;}
  .page-hero h1{font-size:32px;font-weight:800;margin:0 0 10px 0;text-align:left;}
  .page-hero p{font-size:15px;color:rgba(255,255,255,.65);max-width:520px;line-height:1.7;margin:0 0 28px 0;text-align:left;}

  /* ── TAB BAR (part of hero) ── */
  .tab-bar{display:flex;gap:0;border-bottom:none;position:relative;z-index:1;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;max-width:100%;width:100%;}
  .tab-bar::-webkit-scrollbar{display:none;}
  .tab-btn{padding:13px 28px;font-size:14px;font-weight:700;font-family:'Sarabun',sans-serif;color:rgba(255,255,255,.55);background:transparent;border:none;border-bottom:3px solid transparent;cursor:pointer;transition:all .15s;white-space:nowrap;display:flex;align-items:center;gap:7px;flex-shrink:0;}
  .tab-btn:hover{color:rgba(255,255,255,.85);}
  .tab-btn.active{color:#fff;border-bottom-color:#fff;}
  .tab-count{background:rgba(255,255,255,.15);border-radius:10px;padding:1px 8px;font-size:11px;font-weight:700;}
  .tab-btn.active .tab-count{background:var(--blue);}

  /* ── TOOLBAR ── */
  .toolbar{background:#fff;border-bottom:1px solid var(--g200);padding:16px 80px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;position:sticky;top:64px;z-index:100;box-shadow:0 2px 8px rgba(0,0,0,.05);}
  .search-wrap{flex:1;min-width:200px;max-width:340px;position:relative;}
  .search-wrap input{width:100%;height:40px;box-sizing:border-box;padding:9px 14px 9px 36px;border:1.5px solid #94a3b8;border-radius:8px;font-size:13px;font-family:'Sarabun',sans-serif;color:#334155;outline:none;transition:border-color .15s;}
  .search-wrap input::placeholder{color:#64748b;}
  .search-wrap input:focus{border-color:var(--navy);}
  .search-icon{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#64748b;display:flex;}
  .cat-filters{display:flex;gap:8px;flex-wrap:wrap;flex:1;}
  .cat-pill-container{display:flex;gap:8px;flex-wrap:wrap;}
  .cat-pill{padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600;color:#334155;border:1.5px solid #94a3b8;background:#fff;cursor:pointer;font-family:'Sarabun',sans-serif;transition:all .2s;white-space:nowrap;}
  .cat-pill:hover{border-color:#64748b;color:#0f172a;background:#f8fafc;}
  .cat-pill.active{background:var(--navy);border-color:var(--navy);color:#fff;}
  .cat-select{display:none;height:40px;box-sizing:border-box;padding:8px 32px 8px 12px;border:1.5px solid #94a3b8;border-radius:8px;font-size:13px;font-family:'Sarabun',sans-serif;color:#334155;outline:none;background:#fff;flex:1;max-width:300px;appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:14px;}
  @media(max-width:1024px){ .cat-pill-container{display:none;} .cat-select{display:block;} }
  .sort-select{height:40px;box-sizing:border-box;padding:8px 32px 8px 12px;border:1.5px solid #94a3b8;border-radius:8px;font-size:12px;font-family:'Sarabun',sans-serif;color:#334155;outline:none;cursor:pointer;background:#fff;appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:14px;}
  .result-count{font-size:13px;color:var(--text-muted);white-space:nowrap;margin-left:auto;}

  /* ── CONTENT AREA ── */
  .content-area{padding:36px 80px 64px;min-height:400px;background:#fff;}
  .tab-panel{display:none;}
  .tab-panel.active{display:block;}

  /* ── ARTICLE GRID (Public) ── */
  .article-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
  .art-card{background:#fff;border-radius:16px;overflow:hidden;border:1px solid var(--g200);box-shadow:0 2px 10px rgba(25,44,132,.05);transition:all .2s;display:flex;flex-direction:column;text-decoration:none;color:inherit;}
  .art-card:hover{box-shadow:0 8px 28px rgba(25,44,132,.13);transform:translateY(-3px);}
  .art-card-img{aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;font-size:48px;position:relative;overflow:hidden;background-size:cover;background-repeat:no-repeat;background-position:center;}
  .art-card-body{padding:20px;flex:1;display:flex;flex-direction:column;gap:8px;}
  .art-cat{font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;display:flex;align-items:center;gap:5px;}
  .cat-dot{width:6px;height:6px;border-radius:50%;flex-shrink:0;background:var(--blue);}
  .art-title{font-size:15px;font-weight:800;color:var(--navy);line-height:1.45;flex:1;}
  .art-title:hover{color:var(--blue);}
  .art-desc{font-size:13px;color:var(--text-muted);line-height:1.65;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
  .art-tags{display:flex;gap:6px;flex-wrap:wrap;}
  .tag{background:rgba(25,44,132,0.06);color:var(--navy);border:1px solid rgba(25,44,132,0.15);border-radius:20px;padding:4px 10px;font-size:11px;font-weight:600;display:inline-block;margin-top:4px;}
  .art-card-footer{padding:12px 20px;border-top:1px solid var(--g100);display:flex;align-items:center;justify-content:space-between;}
  .art-meta-sm{font-size:11px;color:var(--text-muted);display:flex;align-items:center;gap:10px;}
  .read-link{font-size:12px;font-weight:700;color:var(--blue);text-decoration:none;display:flex;align-items:center;gap:4px;}
  .read-link:hover{color:var(--navy);}

  /* color themes */
  .c-navy{background-image:linear-gradient(135deg,#192C84,#1D66B0);}
  .c-red{background-image:linear-gradient(135deg,#BF1319,#ea580c);}

  /* ── EXCLUSIVE GRID ── */
  .excl-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
  .excl-card{background:#fff;border-radius:16px;overflow:hidden;border:1px solid var(--g200);box-shadow:0 2px 10px rgba(25,44,132,.05);display:flex;flex-direction:column;position:relative;transition:all .2s;}
  .excl-card:hover{box-shadow:0 8px 28px rgba(25,44,132,.12);transform:translateY(-3px);}
  .excl-card-img{aspect-ratio:16/9;display:flex;align-items:center;justify-content:center;font-size:44px;position:relative;overflow:hidden;background-size:cover;background-repeat:no-repeat;background-position:center;}
  .lock-badge{position:absolute;top:12px;right:12px;background:rgba(191,19,25,.9);color:#fff;font-size:10px;font-weight:800;padding:3px 10px;border-radius:6px;backdrop-filter:blur(4px);display:flex;align-items:center;gap:4px;}
  .excl-card-body{padding:20px;flex:1;display:flex;flex-direction:column;gap:8px;}
  .excl-title{font-size:15px;font-weight:800;color:var(--navy);line-height:1.45;flex:1;}
  .excl-desc{font-size:13px;color:var(--text-muted);line-height:1.65;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
  /* Blur overlay for locked content */
  .excl-card-body.locked .excl-desc{filter:blur(3px);user-select:none;pointer-events:none;}
  .lock-overlay{background:linear-gradient(to bottom,transparent 0%,rgba(255,255,255,.95) 40%,#fff 100%);position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding:20px;gap:8px;}
  .lock-overlay-icon{display:flex;color:var(--navy);}
  .lock-overlay-text{font-size:13px;font-weight:700;color:var(--navy);text-align:center;}
  .lock-overlay-sub{font-size:12px;color:var(--text-muted);text-align:center;margin-bottom:4px;}
  .btn-unlock{background:var(--red);color:#fff;font-size:12px;font-weight:800;padding:9px 22px;border-radius:8px;text-decoration:none;display:inline-block;transition:background .15s;}
  .btn-unlock:hover{background:#a01016;}
  .excl-card-footer{padding:12px 20px;border-top:1px solid var(--g100);display:flex;align-items:center;justify-content:space-between;}

  /* Exclusive member notice bar */
  .excl-notice{background:linear-gradient(135deg,#06103a,var(--navy));border-radius:14px;padding:20px 28px;display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:28px;flex-wrap:wrap;}
  .excl-notice-text h4{color:#fff;font-size:16px;font-weight:800;margin-bottom:4px;display:flex;align-items:center;gap:6px;}
  .excl-notice-text p{color:rgba(255,255,255,.6);font-size:13px;margin:0;}
  .btn-free-sm{background:#fff;color:var(--navy);font-size:13px;font-weight:800;padding:10px 24px;border-radius:8px;text-decoration:none;white-space:nowrap;flex-shrink:0;transition:all .15s;}
  .btn-free-sm:hover{background:#EFF6FF;color:var(--blue);}

  /* ── NEWS LIST ── */
  .news-list{display:flex;flex-direction:column;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.04);}
  .news-item{display:flex;align-items:center;padding:24px;gap:24px;border-bottom:1px solid #cbd5e1;text-decoration:none;transition:background .2s;}
  .news-item:last-child{border-bottom:none;}
  .news-item:hover{background:#f8fafc;}
  .news-num{font-size:28px;font-weight:900;color:#E5E7EB;width:40px;flex-shrink:0;line-height:1;padding-top:2px;text-align:right;}
  .news-thumb{width:80px;height:56px;border-radius:8px;flex-shrink:0;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#fff;background-size:cover;background-position:center;}
  .news-content{flex:1;min-width:0;}
  .news-cat-row{display:flex;align-items:center;gap:8px;margin-bottom:5px;}
  .news-cat{font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:var(--blue);}
  .news-title{font-size:15px;font-weight:700;color:var(--navy);line-height:1.45;margin-bottom:5px;}
  .news-desc{font-size:13px;color:var(--text-muted);line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
  .news-meta-row{display:flex;align-items:center;gap:12px;margin-top:7px;}
  .news-meta-item{font-size:11px;color:var(--text-muted);display:flex;align-items:center;gap:4px;}
  .news-arrow{display:flex;color:var(--g200);flex-shrink:0;align-self:center;transition:color .15s;}
  .news-item:hover .news-arrow{color:var(--blue);}

  /* ── PAGINATION ── */
  .pagination{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:40px;}
  .pagination svg{width:16px;height:16px;}
  .page-item.active .page-link{background:var(--navy);border-color:var(--navy);color:#fff;}
  .page-link{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;border:1.5px solid var(--g200);background:#fff;color:var(--text-muted);cursor:pointer;font-family:'Sarabun',sans-serif;transition:all .15s;}
  .page-link:hover{border-color:var(--navy);color:var(--navy);}

  /* ── RESPONSIVE ── */
  @media(max-width:1024px){
    .article-grid,.excl-grid{grid-template-columns:repeat(2,1fr);}
    .content-area,.toolbar,.page-hero{padding-left:40px;padding-right:40px;}
  }
  @media(max-width:768px){
    .page-hero{padding:36px 20px 0;}
    .page-hero h1{font-size:24px;}
    .tab-btn{padding:11px 16px;font-size:13px;}
    .toolbar{padding:12px 20px;top:60px;}
    .content-area{padding:24px 20px 48px;}
    .article-grid,.excl-grid{grid-template-columns:1fr;}
    .news-thumb{display:none;}
    .excl-notice{flex-direction:column;text-align:center;}
  }

  /* ── SKELETON LOADING ── */
  @keyframes shimmer {
    0% { background-position: -1000px 0; }
    100% { background-position: 1000px 0; }
  }
  .skeleton {
    animation: shimmer 2s infinite linear;
    background: linear-gradient(to right, #f1f5f9 4%, #e2e8f0 25%, #f1f5f9 36%);
    background-size: 1000px 100%;
    border-radius: 4px;
  }
  .skeleton-card { height: 320px; width: 100%; border-radius: 12px; margin-bottom: 20px; }
  .skeleton-news { height: 100px; width: 100%; margin-bottom: 0; border-bottom: 1px solid #cbd5e1; }
  #skeleton-container { display: none; width: 100%; }
  .grid-skeleton { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; width: 100%; }
</style>
@endsection

@section('content')
<!-- ── PAGE HERO + TABS ── -->
<div class="page-hero">
  <span class="eyebrow">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8l-4 4v14a2 2 0 0 0 2 2z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path></svg>
    Knowledge Hub
  </span>
  <h1>บทความและข่าวสาร</h1>
  <p>Threat Intelligence เชิงลึก, Exclusive Content สำหรับสมาชิก และข่าวสารภัยคุกคามล่าสุด</p>
  <div class="tab-bar" id="tab-bar">
    <button class="tab-btn active" onclick="switchTab('public', this)">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
      บทความทั้งหมด <span class="tab-count">{{ $public->total() + ($featured ? 1 : 0) }}</span>
    </button>
    <button class="tab-btn" onclick="switchTab('exclusive', this)">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
      Exclusive Blog <span class="tab-count">{{ $exclusive->total() }}</span>
    </button>
    <button class="tab-btn" onclick="switchTab('news', this)">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle></svg>
      ข่าวสาร <span class="tab-count">{{ $newsItems->total() }}</span>
    </button>
  </div>
</div>

<!-- ── TOOLBAR ── -->
<div class="toolbar">
  <form action="{{ route('txec.articles') }}" method="GET" class="search-wrap" id="search-form" onsubmit="showSkeletonSubmit()">
    <input type="hidden" name="tab" id="search-tab" value="{{ request('tab', 'public') }}">
    <input type="hidden" name="sort" id="search-sort" value="{{ request('sort', 'newest') }}">
    <input type="text" name="search" id="search-input" placeholder="ค้นหาบทความ..." value="{{ request('search') }}" onkeyup="handleSearch(this.value)">
    <div class="search-icon">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    </div>
  </form>
  <div class="cat-filters" id="cat-filters">
    <!-- populated by JS per tab -->
  </div>
  <select class="sort-select" onchange="handleSort(this.value)">
    <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>ล่าสุดก่อน</option>
    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>เก่าสุดก่อน</option>
    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>ยอดนิยม</option>
  </select>
  <div class="result-count" id="result-count">
    แสดง 0 รายการ
  </div>
</div>

<!-- ── CONTENT AREA ── -->
<div class="content-area" style="position: relative;">

  <!-- SKELETON LOADER -->
  <div id="skeleton-container" style="display: none; padding-bottom: 40px;">
    <div id="skeleton-grid" class="grid-skeleton">
      <div class="skeleton skeleton-card"></div>
      <div class="skeleton skeleton-card"></div>
      <div class="skeleton skeleton-card"></div>
      <div class="skeleton skeleton-card"></div>
      <div class="skeleton skeleton-card"></div>
      <div class="skeleton skeleton-card"></div>
    </div>
    <div id="skeleton-list" style="display:none; width:100%; border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden;">
      <div class="skeleton skeleton-news"></div>
      <div class="skeleton skeleton-news"></div>
      <div class="skeleton skeleton-news"></div>
      <div class="skeleton skeleton-news"></div>
    </div>
  </div>

  <!-- ════ TAB 1: PUBLIC ARTICLES ════ -->
  <div class="tab-panel active" id="panel-public">
    <div class="article-grid" id="grid-public">


      @foreach($public as $item)
        @if($item->access_level === 'exclusive')
          <div class="excl-card" data-category="{{ $item->category->name_th ?? 'EXCLUSIVE' }}" style="cursor:pointer;" onclick="window.location='{{ route('txec.article.detail', $item->frontend_slug) }}'">
            <div class="excl-card-img c-red" @if($item->featured_image) style="background-image: url('{{ Storage::url($item->featured_image) }}');" @endif>
              @if(!$item->featured_image)
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
              @endif
              <span class="lock-badge"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Members</span>
            </div>
            <div class="excl-card-body {{ !auth()->check() ? 'locked' : '' }}" style="position:relative;overflow:hidden;">
              <div class="art-cat"><span style="color:#BF1319;font-size:10px;font-weight:800;">{{ $item->category->name_th ?? 'EXCLUSIVE' }}</span></div>
              <div class="excl-title">{{ $item->title }}</div>
              <div class="excl-desc">{{ Str::limit(html_entity_decode(strip_tags($item->excerpt ?? $item->content)), 120) }}</div>
              
              @if(!auth()->check())
              <div class="lock-overlay">
                <span class="lock-overlay-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
                <div class="lock-overlay-text">เนื้อหาสำหรับสมาชิก TXEC</div>
                <div class="lock-overlay-sub">สมัครฟรีเพื่ออ่านบทความนี้</div>
                <div style="display:flex; gap:8px; justify-content:center; width:100%; padding:0 10px; box-sizing:border-box;">
                  <a href="{{ route('login', ['redirect' => route('txec.article.detail', $item->frontend_slug)]) }}" class="btn-unlock" style="flex:1; text-align:center; background:#fff; color:var(--navy); border:1.5px solid var(--navy); padding:9px 10px;" onclick="event.stopPropagation()">เข้าสู่ระบบ</a>
                  <a href="{{ route('txec.register', ['redirect' => route('txec.article.detail', $item->frontend_slug)]) }}" class="btn-unlock" style="flex:1; text-align:center; padding:9px 10px; border:1.5px solid var(--red);" onclick="event.stopPropagation()">สมัครสมาชิก</a>
                </div>
              </div>
              @endif
            </div>
            <div class="excl-card-footer">
              <div class="art-meta-sm">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  {{ $item->published_at ? $item->published_at->translatedFormat('d M Y') : '' }}
                </span>
                @if($item->reading_time)
                  <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom;margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>@readingTime($item->reading_time)</span>
                @endif
              </div>
              @if(auth()->check())
                <a href="{{ route('txec.article.detail', $item->frontend_slug) }}" style="font-size:12px;color:var(--blue);font-weight:700;text-decoration:none;" onclick="event.stopPropagation()">อ่านต่อ &rarr;</a>
              @else
                <span style="font-size:12px;color:var(--red);font-weight:700;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:-2px;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Members Only</span>
              @endif
            </div>
          </div>
        @else
          <a href="{{ route('txec.article.detail', $item->frontend_slug) }}" class="art-card" data-category="{{ $item->category->name_th ?? 'ทั่วไป' }}">
            <div class="art-card-img c-navy" @if($item->featured_image) style="background-image: url('{{ Storage::url($item->featured_image) }}');" @endif>
              @if(!$item->featured_image)
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              @endif
            </div>
            <div class="art-card-body">
              <div class="art-cat"><span class="cat-dot"></span><span style="color:var(--blue);">{{ $item->category->name_th ?? 'ทั่วไป' }}</span></div>
              <div class="art-title">{{ $item->title }}</div>
              <div class="art-desc">{{ Str::limit(html_entity_decode(strip_tags($item->excerpt ?? $item->content)), 120) }}</div>
              @if($item->tags && $item->tags->isNotEmpty())
              <div class="art-tags">
                @foreach($item->tags->take(3) as $tag)
                  <span class="tag">{{ $tag->name_th }}</span>
                @endforeach
              </div>
              @endif
            </div>
            <div class="art-card-footer">
              <div class="art-meta-sm">
                <span>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  {{ $item->published_at ? $item->published_at->translatedFormat('d M Y') : '' }}
                </span>
                @if($item->reading_time)
                  <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom;margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>@readingTime($item->reading_time)</span>
                @endif
              </div>
              <span class="read-link">อ่านต่อ <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
            </div>
          </a>
        @endif
      @endforeach
    </div>
    
    @if($public->hasPages())
    <div class="pagination-wrap" style="margin-top: 40px;">
      {{ $public->appends(array_merge(request()->except('public_page'), ['tab' => 'public']))->links('txec.partials.pagination') }}
    </div>
    @endif
  </div>

  <!-- ════ TAB 2: EXCLUSIVE BLOG ════ -->
  <div class="tab-panel" id="panel-exclusive">
    <!-- Member notice -->
    @if(!auth()->check())
    <div class="excl-notice">
      <div class="excl-notice-text">
        <h4><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Exclusive Blog — สำหรับสมาชิก TXEC ทุกระดับ</h4>
        <p>สมัครสมาชิกฟรีเพื่อเข้าถึงบทความ Threat Report เชิงลึก, IOC จริง และ Analysis จากทีม SOSECURE</p>
      </div>
      <a href="{{ route('txec.register') }}" class="btn-free-sm">สมัครสมาชิกฟรี &rarr;</a>
    </div>
    @endif

    <div class="excl-grid" id="grid-exclusive">
      @foreach($exclusive as $item)
      <div class="excl-card" data-category="{{ $item->category->name_th ?? 'EXCLUSIVE' }}" style="cursor:pointer;" onclick="window.location='{{ route('txec.article.detail', $item->frontend_slug) }}'">
        <div class="excl-card-img c-red" @if($item->featured_image) style="background-image: url('{{ Storage::url($item->featured_image) }}');" @endif>
          @if(!$item->featured_image)
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          @endif
          <span class="lock-badge"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Members</span>
        </div>
        <div class="excl-card-body {{ !auth()->check() ? 'locked' : '' }}" style="position:relative;overflow:hidden;">
          <div class="art-cat"><span style="color:#BF1319;font-size:10px;font-weight:800;">{{ $item->category->name_th ?? 'EXCLUSIVE' }}</span></div>
          <div class="excl-title">{{ $item->title }}</div>
          <div class="excl-desc">{{ Str::limit(html_entity_decode(strip_tags($item->excerpt ?? $item->content)), 120) }}</div>
          
          @if(!auth()->check())
          <div class="lock-overlay">
            <span class="lock-overlay-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
            <div class="lock-overlay-text">เนื้อหาสำหรับสมาชิก TXEC</div>
            <div class="lock-overlay-sub">สมัครฟรีเพื่ออ่านบทความนี้</div>
            <div style="display:flex; gap:8px; justify-content:center; width:100%; padding:0 10px; box-sizing:border-box;">
              <a href="{{ route('login', ['redirect' => route('txec.article.detail', $item->frontend_slug)]) }}" class="btn-unlock" style="flex:1; text-align:center; background:#fff; color:var(--navy); border:1.5px solid var(--navy); padding:9px 10px;" onclick="event.stopPropagation()">เข้าสู่ระบบ</a>
              <a href="{{ route('txec.register', ['redirect' => route('txec.article.detail', $item->frontend_slug)]) }}" class="btn-unlock" style="flex:1; text-align:center; padding:9px 10px; border:1.5px solid var(--red);" onclick="event.stopPropagation()">สมัครสมาชิก</a>
            </div>
          </div>
          @endif
        </div>
        <div class="excl-card-footer">
          <div class="art-meta-sm">
            <span>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              {{ $item->published_at ? $item->published_at->translatedFormat('d M Y') : '' }}
            </span>
            @if($item->reading_time)
              <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:text-bottom;margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>@readingTime($item->reading_time)</span>
            @endif
          </div>
          @if(auth()->check())
            <a href="{{ route('txec.article.detail', $item->frontend_slug) }}" style="font-size:12px;color:var(--blue);font-weight:700;text-decoration:none;" onclick="event.stopPropagation()">อ่านต่อ &rarr;</a>
          @else
            <span style="font-size:12px;color:var(--red);font-weight:700;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:-2px;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Members Only</span>
          @endif
        </div>
      </div>
      @endforeach
    </div>

    @if($exclusive->hasPages())
    <div class="pagination-wrap" style="margin-top: 40px;">
      {{ $exclusive->appends(array_merge(request()->except('exclusive_page'), ['tab' => 'exclusive']))->links('txec.partials.pagination') }}
    </div>
    @endif
  </div>

  <!-- ════ TAB 3: NEWS ════ -->
  <div class="tab-panel" id="panel-news">
    @php
      $getNewsCategoryStyle = function ($catName) {
        $name = strtoupper(trim($catName));
        if (str_contains($name, 'GLOBAL') || str_contains($name, 'ทั่วโลก')) {
          return ['color' => '#3b82f6', 'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>'];
        }
        if (str_contains($name, 'THAILAND') || str_contains($name, 'ไทย')) {
          return ['color' => '#059669', 'text' => 'TH'];
        }
        if (str_contains($name, 'BREACH') || str_contains($name, 'ข้อมูล')) {
          return ['color' => '#ea580c', 'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>'];
        }
        if (str_contains($name, 'THREAT') || str_contains($name, 'คุกคาม')) {
          return ['color' => '#8b5cf6', 'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a2 2 0 0 1 2 2v2.5a2.5 2.5 0 0 1 5 0V9a2 2 0 0 1-2 2h-1v1a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-1H5a2 2 0 0 1-2-2V6.5a2.5 2.5 0 0 1 5 0V4a2 2 0 0 1 2-2z"></path></svg>'];
        }
        // Default
        return ['color' => '#1a237e', 'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle></svg>'];
      };
    @endphp
    
    <div class="news-list" id="list-news">
      @foreach($newsItems as $index => $news)
      @php
        $catName = $news->category->name_th ?? 'NEWS';
        $style = $getNewsCategoryStyle($catName);
        $globalIndex = ($newsItems->currentPage() - 1) * $newsItems->perPage() + $index + 1;
      @endphp
      <a href="{{ route('txec.news.detail', $news->frontend_slug) }}" class="news-item" data-category="{{ $catName }}">
        <div class="news-num">{{ str_pad($globalIndex, 2, '0', STR_PAD_LEFT) }}</div>
        
        <div class="news-thumb" style="background-color: {{ $style['color'] }}; @if($news->featured_image) background-image: url('{{ Storage::url($news->featured_image) }}'); @endif">
          @if(!$news->featured_image)
            @if(isset($style['text']))
              <span style="font-size: 24px; font-weight: 900; color: #fff;">{{ $style['text'] }}</span>
            @else
              {!! str_replace('stroke="currentColor"', 'stroke="#ffffff"', $style['icon']) !!}
            @endif
          @endif
        </div>
        
        <div class="news-content">
          <div class="news-cat-row" style="color: {{ $style['color'] }};">
            @if(isset($style['icon']))
              <span style="display:inline-flex;align-items:center;">{!! str_replace('width="24" height="24"', 'width="12" height="12"', $style['icon']) !!}</span>
            @else
              <span style="font-size: 11px; font-weight: 900;">{{ $style['text'] }}</span>
            @endif
            <span class="news-cat" style="color: inherit;">{{ $catName }}</span>
            @if($news->access_level === 'exclusive')
              <span style="font-size: 9px; background: var(--red); color: #fff; padding: 2px 6px; border-radius: 4px; font-weight: 800; margin-left: 6px;"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:-1px;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> MEMBERS</span>
            @endif
          </div>
          <div class="news-title">{{ $news->title }}</div>
          <div class="news-desc">{{ Str::limit(html_entity_decode(strip_tags($news->excerpt ?? $news->content)), 120) }}</div>
          @if($news->tags && $news->tags->isNotEmpty())
            <div class="art-tags" style="margin-top: 6px;">
              @foreach($news->tags as $tag)
                <span class="tag">#{{ app()->getLocale() === 'en' && !empty($tag->name_en) ? $tag->name_en : $tag->name_th }}</span>
              @endforeach
            </div>
          @endif
          <div class="news-meta-row">
            <span class="news-meta-item">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              {{ $news->published_at ? $news->published_at->translatedFormat('d M Y') : '' }}
            </span>
            @if($news->reading_time)
              <span class="news-meta-item">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> อ่าน @readingTime($news->reading_time)
              </span>
            @endif
          </div>
        </div>
        <span class="news-arrow">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </span>
      </a>
      @endforeach
    </div>

    @if($newsItems->hasPages())
    <div class="pagination-wrap" style="margin-top: 40px;">
      {{ $newsItems->appends(array_merge(request()->except('news_page'), ['tab' => 'news']))->links('txec.partials.pagination') }}
    </div>
    @endif
  </div>

</div>
@endsection

@section('scripts')
<script>
  /* ── Tab switching & Categories ── */
  var catConfig = {
    public: ['ทั้งหมด', @foreach($publicCategories as $cat) '{{ $cat->name_th }}', @endforeach],
    exclusive: ['ทั้งหมด', @foreach($exclusiveCategories as $cat) '{{ $cat->name_th }}', @endforeach],
    news: ['ทั้งหมด', @foreach($newsCategories as $cat) '{{ $cat->name_th }}', @endforeach]
  };

  var countConfig = {
    public: 'แสดง {{ $public->total() + ($featured ? 1 : 0) }} บทความ',
    exclusive: 'แสดง {{ $exclusive->total() }} บทความ',
    news: 'แสดง {{ $newsItems->total() }} ข่าว'
  };

  var currentTab = 'public';
  var searchTimeout = null;

  function showSkeleton(callback) {
    document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
    var skel = document.getElementById('skeleton-container');
    skel.style.display = 'block';
    
    if (currentTab === 'news') {
      document.getElementById('skeleton-grid').style.display = 'none';
      document.getElementById('skeleton-list').style.display = 'block';
    } else {
      document.getElementById('skeleton-grid').style.display = 'grid';
      document.getElementById('skeleton-list').style.display = 'none';
    }

    setTimeout(function() {
      skel.style.display = 'none';
      document.getElementById('panel-' + currentTab).classList.add('active');
      if (callback) callback();
    }, 400);
  }

  function showSkeletonSubmit() {
    document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
    var skel = document.getElementById('skeleton-container');
    skel.style.display = 'block';
    
    if (currentTab === 'news') {
      document.getElementById('skeleton-grid').style.display = 'none';
      document.getElementById('skeleton-list').style.display = 'block';
    } else {
      document.getElementById('skeleton-grid').style.display = 'grid';
      document.getElementById('skeleton-list').style.display = 'none';
    }
  }

  function renderCatFilters(tab) {
    var cats = catConfig[tab] || [];
    cats = cats.filter(function(item, pos) { return cats.indexOf(item) == pos; });
    
    var pillHtml = '<div class="cat-pill-container">' + cats.map(function(c, i) {
      return '<button class="cat-pill' + (i===0?' active':'') + '" onclick="filterCat(this, \'' + c + '\')">' + c + '</button>';
    }).join('') + '</div>';

    var selectHtml = '<select class="cat-select" onchange="filterCatSelect(this.value)">' + cats.map(function(c, i) {
      return '<option value="' + c + '">' + c + '</option>';
    }).join('') + '</select>';

    document.getElementById('cat-filters').innerHTML = pillHtml + selectHtml;
  }

  function filterCatSelect(category) {
    var pills = document.querySelectorAll('.cat-pill');
    var targetBtn = null;
    pills.forEach(function(p) { if(p.innerText.trim() === category.trim()) targetBtn = p; });
    if(targetBtn) filterCat(targetBtn, category);
  }

  function filterCat(btn, category) {
    document.querySelectorAll('.cat-pill').forEach(function(b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    
    var sel = document.querySelector('.cat-select');
    if (sel && sel.value !== category) sel.value = category;

    showSkeleton(function() {
      var containerId = '';
      var itemClass = '';
      if (currentTab === 'public') { containerId = 'grid-public'; itemClass = '.art-card, .excl-card'; }
      else if (currentTab === 'exclusive') { containerId = 'grid-exclusive'; itemClass = '.excl-card'; }
      else if (currentTab === 'news') { containerId = 'list-news'; itemClass = '.news-item'; }

      var container = document.getElementById(containerId);
      if(!container) return;

      var items = container.querySelectorAll(itemClass);
      var visibleCount = 0;

      items.forEach(function(item) {
        var itemCat = (item.getAttribute('data-category') || '').trim();
        var txt = document.createElement("textarea");
        txt.innerHTML = itemCat;
        itemCat = txt.value.trim();
        var targetCat = category.trim();

        if (targetCat === 'ทั้งหมด' || itemCat === targetCat || itemCat.indexOf(targetCat) !== -1) {
          item.style.display = (currentTab === 'news') ? 'flex' : 'flex';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });
      
      document.getElementById('result-count').textContent = 'แสดง ' + visibleCount + ' รายการ';
      
      var searchVal = document.getElementById('search-input').value;
      if (searchVal) handleSearch(searchVal, true);
    });
  }

  function switchTab(tab, btn) {
    currentTab = tab;
    document.getElementById('search-tab').value = tab;
    document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
    document.getElementById('panel-' + tab).classList.add('active');
    document.getElementById('search-input').value = '';
    
    renderCatFilters(tab);
    
    var defaultBtn = document.querySelector('.cat-pill');
    if(defaultBtn) filterCat(defaultBtn, 'ทั้งหมด');
    else document.getElementById('result-count').textContent = countConfig[tab];
  }

  function handleSearch(val, skipSkeleton) {
    var executeSearch = function() {
      var query = val.toLowerCase();
      
      var containerId = '';
      var itemClass = '';
      var titleClass = '';
      if (currentTab === 'public') { containerId = 'grid-public'; itemClass = '.art-card, .excl-card'; }
      else if (currentTab === 'exclusive') { containerId = 'grid-exclusive'; itemClass = '.excl-card'; titleClass = '.excl-title'; }
      else if (currentTab === 'news') { containerId = 'list-news'; itemClass = '.news-item'; titleClass = '.news-title'; }

      var container = document.getElementById(containerId);
      if (!container) return;

      var items = container.querySelectorAll(itemClass);
      var visibleCount = 0;

      items.forEach(function(item) {
        var titleEl = item.querySelector('.art-title') || item.querySelector('.excl-title') || item.querySelector('.news-title');
        var titleText = titleEl ? titleEl.textContent.toLowerCase() : '';
        var activeFilter = document.querySelector('.cat-pill.active');
        var categoryMatch = true;
        
        if (activeFilter && activeFilter.textContent !== 'ทั้งหมด') {
          var itemCat = (item.getAttribute('data-category') || '').trim();
          var txt = document.createElement("textarea");
          txt.innerHTML = itemCat;
          itemCat = txt.value.trim();
          var targetCat = activeFilter.textContent.trim();
          
          categoryMatch = (itemCat === targetCat || itemCat.indexOf(targetCat) !== -1);
        }
        
        if (categoryMatch && titleText.includes(query)) {
          item.style.display = (currentTab === 'news') ? 'flex' : 'flex';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });
      
      document.getElementById('result-count').textContent = 'แสดง ' + visibleCount + ' รายการ';
    };

    if (skipSkeleton) {
      executeSearch();
    } else {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(function() {
        showSkeleton(executeSearch);
      }, 300); // 300ms debounce
    }
  }

  function handleSort(val) {
    document.getElementById('search-sort').value = val;
    document.getElementById('search-form').submit();
  }

  /* Init */
  renderCatFilters('public');
  document.getElementById('result-count').textContent = countConfig['public'];

  /* Check URL hash or query for active tab */
  var urlParams = new URLSearchParams(window.location.search);
  var defaultTab = urlParams.get('tab') || 'public';
  if(window.location.hash) {
    var h = window.location.hash.replace('#','');
    if(['public','exclusive','news'].indexOf(h) > -1) {
      defaultTab = h;
    }
  }
  
  if (defaultTab !== 'public') {
    var btns = document.querySelectorAll('.tab-btn');
    var targetBtn = null;
    btns.forEach(function(b) {
      if (b.getAttribute('onclick').includes(defaultTab)) {
        targetBtn = b;
      }
    });
    if (targetBtn) {
      switchTab(defaultTab, targetBtn);
    }
  }
</script>
@endsection
