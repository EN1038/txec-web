@extends('layouts.txec')

@section('title', 'บทความและข่าวสาร — TXEC Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
<style>
  /* ══ PAGE HERO ══ */
  .page-hero { background: url('{{ asset('images/artwork/BG.png') }}') center center / cover no-repeat; padding:64px 80px 56px; text-align:center; color:#fff; position:relative; overflow:hidden; }
  .page-hero::before { content:''; position:absolute; inset:0; background: rgba(8,16,64,0.54); }
  .page-hero-eyebrow { display:inline-block; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2); border-radius:20px; padding:5px 16px; font-size:13px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:rgba(255,255,255,0.75); margin-bottom:20px; }
  .page-hero h1 { font-size:36px; font-weight:800; line-height:1.25; margin-bottom:14px; position:relative; }
  .page-hero p { font-size:16px; color:rgba(255,255,255,0.7); max-width:560px; margin:0 auto 28px; line-height:1.75; position:relative; }
  .hero-filter-row { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; position:relative; }
  .filter-pill { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.18); border-radius:20px; padding:7px 18px; font-size:13px; font-weight:600; color:rgba(255,255,255,0.85); text-decoration:none; cursor:pointer; transition:all 0.15s; }
  .filter-pill:hover, .filter-pill.active { background:rgba(255,255,255,0.22); color:#fff; border-color:rgba(255,255,255,0.4); }

  /* ══ FEATURED ARTICLE ══ */
  .featured-section { padding:56px 80px 0; background:#fff; }
  .section-title { font-size:28px; font-weight:800; color:var(--navy); margin-bottom:24px; }
  .section-label { display:inline-flex; align-items:center; gap:8px; font-size:14px; font-weight:700; color:var(--text-muted); letter-spacing:1.5px; text-transform:uppercase; margin-bottom:16px; }
  .featured-card {
    display:grid; grid-template-columns:1fr 420px; border-radius:20px; overflow:hidden;
    border:1px solid #E5E7EB; box-shadow:0 4px 24px rgba(25,44,132,0.08);
    transition:all 0.2s;
  }
  .featured-card:hover { box-shadow:0 8px 40px rgba(25,44,132,0.14); transform:translateY(-2px); }
  .featured-img { background:linear-gradient(135deg, var(--navy) 0%, #1D66B0 100%); min-height:280px; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; }
  .featured-img-placeholder { text-align:center; color:rgba(255,255,255,0.6); }
  .featured-img-placeholder .big-icon { font-size:72px; display:block; margin-bottom:12px; }
  .featured-img-placeholder .img-label { font-size:13px; font-weight:600; }
  .featured-content { padding:36px 32px; display:flex; flex-direction:column; gap:14px; }
  .art-category { display:inline-flex; align-items:center; gap:6px; background:rgba(191,19,25,0.1); color:var(--red); border-radius:20px; padding:4px 12px; font-size:11px; font-weight:700; letter-spacing:0.5px; width:fit-content; }
  .art-title { font-size:22px; font-weight:800; color:var(--navy); line-height:1.35; cursor:pointer; }
  .art-title:hover { color:var(--blue); }
  .art-desc { font-size:14px; color:var(--text-muted); line-height:1.7; }
  .art-meta { display:flex; align-items:center; gap:16px; font-size:12px; color:var(--text-muted); }
  .art-meta-item { display:flex; align-items:center; gap:5px; }
  .art-tags { display:flex; gap:8px; flex-wrap:wrap; }
  .art-tag { background:var(--light-bg); color:var(--navy); border-radius:10px; padding:3px 10px; font-size:11px; font-weight:600; }
  .art-tag.red { background:rgba(191,19,25,0.08); color:var(--red); }
  .read-btn { display:inline-flex; align-items:center; gap:6px; background:var(--navy); color:#fff; border-radius:9px; padding:11px 22px; font-size:14px; font-weight:700; text-decoration:none; width:fit-content; transition:background 0.15s; margin-top:4px; }
  .read-btn:hover { background:#0f1f5e; }
  .members-lock { display:inline-flex; align-items:center; gap:6px; background:rgba(191,19,25,0.1); color:var(--red); border-radius:9px; padding:11px 22px; font-size:13px; font-weight:700; width:fit-content; margin-top:4px; }

  /* ══ EXCLUSIVE SECTION ══ */
  .exclusive-section { background:var(--light-bg); padding:56px 80px 64px; margin-top:48px; }
  .exclusive-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:16px; }
  .exclusive-badge { display:inline-flex; align-items:center; gap:8px; background:var(--red); color:#fff; border-radius:20px; padding:5px 16px; font-size:12px; font-weight:700; letter-spacing:0.5px; }
  .exclusive-note { font-size:13px; color:var(--text-muted); }
  .exclusive-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }

  .blog-card { background:#fff; border-radius:16px; overflow:hidden; border:1px solid #E5E7EB; box-shadow:0 2px 12px rgba(25,44,132,0.06); transition:all 0.2s; display:flex; flex-direction:column; }
  .blog-card:hover { box-shadow:0 6px 24px rgba(25,44,132,0.12); transform:translateY(-3px); }
  .blog-card-img { height:160px; display:flex; align-items:center; justify-content:center; font-size:48px; position:relative; }
  .card-locked { position:absolute; top:12px; right:12px; background:var(--red); color:#fff; font-size:10px; font-weight:700; padding:3px 8px; border-radius:8px; }
  .blog-card-body { padding:20px; flex:1; display:flex; flex-direction:column; gap:10px; }
  .blog-card-cat { font-size:10px; font-weight:700; letter-spacing:1px; text-transform:uppercase; }
  .blog-card-title { font-size:15px; font-weight:800; color:var(--navy); line-height:1.4; cursor:pointer; }
  .blog-card-title:hover { color:var(--blue); }
  .blog-card-desc { font-size:13px; color:var(--text-muted); line-height:1.65; flex:1; }
  .blog-card-footer { padding:14px 20px; border-top:1px solid #F3F4F6; display:flex; align-items:center; justify-content:space-between; }
  .blog-card-date { font-size:11px; color:var(--text-muted); }
  .blog-card-read { font-size:12px; font-weight:700; color:var(--blue); text-decoration:none; }
  .blog-card-read:hover { color:var(--navy); }
  .blog-card-lock { font-size:12px; font-weight:700; color:var(--red); }

  /* Color themes for card images */
  .img-navy { background:linear-gradient(135deg, var(--navy), #1D66B0); }
  .img-red { background:linear-gradient(135deg, var(--red), var(--orange)); }
  .img-teal { background:linear-gradient(135deg, #047857, #059669); }
  .img-purple { background:linear-gradient(135deg, #5b21b6, #7C3AED); }
  .img-amber { background:linear-gradient(135deg, #b45309, #EA580C); }
  .img-blue { background:linear-gradient(135deg, var(--blue), #60a5fa); }

  /* ══ NEWS SECTION ══ */
  .news-section { padding:56px 80px 72px; background:#fff; }
  .news-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:16px; }
  .see-all { font-size:14px; font-weight:700; color:var(--blue); text-decoration:none; }
  .see-all:hover { color:var(--navy); }
  .news-list { display:flex; flex-direction:column; gap:0; border:1px solid #E5E7EB; border-radius:16px; overflow:hidden; }
  .news-item { display:flex; gap:20px; align-items:flex-start; padding:20px 24px; border-bottom:1px solid #F3F4F6; transition:background 0.15s; text-decoration:none; color:inherit; }
  .news-item:last-child { border-bottom:none; }
  .news-item:hover { background:var(--light-bg); }
  .news-num { font-size:28px; font-weight:900; color:#E5E7EB; flex-shrink:0; width:40px; line-height:1; }
  .news-content { flex:1; }
  .news-cat { font-size:10px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:var(--blue); margin-bottom:4px; }
  .news-title { font-size:15px; font-weight:700; color:var(--navy); line-height:1.4; margin-bottom:4px; }
  .news-meta { font-size:12px; color:var(--text-muted); }
  .news-arrow { color:var(--gray); font-size:20px; flex-shrink:0; align-self:center; }

  /* ══ NEWSLETTER CTA ══ */
  .newsletter-section { background:linear-gradient(135deg, var(--navy) 0%, #0f1f6e 100%); padding:56px 80px; text-align:center; color:#fff; }
  .newsletter-section h2 { font-size:28px; font-weight:800; margin-bottom:10px; }
  .newsletter-section p { font-size:15px; color:rgba(255,255,255,0.7); margin-bottom:28px; }
  .newsletter-form { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; max-width:500px; margin:0 auto; }
  .newsletter-input { flex:1; min-width:200px; padding:12px 18px; border-radius:10px; border:none; font-size:14px; font-family:'Sarabun',sans-serif; outline:none; }
  .newsletter-btn { background:var(--red); color:#fff; border:none; padding:12px 24px; border-radius:10px; font-size:14px; font-weight:700; font-family:'Sarabun',sans-serif; cursor:pointer; transition:background 0.15s; white-space:nowrap; }
  .newsletter-btn:hover { background:#a01016; }

  /* ══ RESPONSIVE ══ */
  @media (max-width:1100px) {
    .page-hero { padding:48px 48px 40px; }
    .featured-section, .news-section { padding:48px 48px 0; }
    .exclusive-section { padding:48px; }
    .newsletter-section { padding:48px; }
    .featured-card { grid-template-columns:1fr 360px; }
    .exclusive-grid { grid-template-columns:repeat(2,1fr); }
  }
  @media (max-width:768px) {
    .page-hero { padding:48px 20px 36px; }
    .page-hero h1 { font-size:26px; }
    .featured-section, .news-section { padding:40px 20px 0; }
    .featured-card { grid-template-columns:1fr; }
    .featured-img { min-height:200px; }
    .featured-content { padding:24px 20px; }
    .exclusive-section { padding:40px 20px 48px; margin-top:32px; }
    .exclusive-grid { grid-template-columns:1fr; max-width:400px; margin:0 auto; }
    .section-title { font-size:22px; }
    .newsletter-section { padding:40px 20px; }
    .newsletter-form { flex-direction:column; }
    .newsletter-input { width:100%; min-width:unset; }
    .newsletter-btn { width:100%; }
  }
  @media (max-width:480px) {
    .hero-filter-row { gap:8px; }
    .filter-pill { font-size:12px; padding:6px 14px; }
    .news-section { padding:32px 20px 0; }
  }
</style>
@endsection

@section('content')
<!-- ══ PAGE HERO ══ -->
<section class="page-hero centered">
  <div class="container">
    <h1>บทความ Threat Intelligence</h1>
    <p>วิเคราะห์เชิงลึก เจาะลึกภัยคุกคามไซเบอร์ และความรู้ด้านความปลอดภัยจากผู้เชี่ยวชาญ</p>
  </div>
</section>

<!-- ══ FEATURED ══ -->
<section class="featured-section section">
  <div class="container">
    <div class="section-label" style="display: inline-flex; align-items: center; gap: 6px;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--blue);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
      บทความแนะนำ
    </div>
    @if($featured)
    <div class="featured-card">
      <div class="featured-img img-navy" style="background: url('{{ $featured->featured_image ? Storage::url($featured->featured_image) : '' }}') center/cover no-repeat; @if(!$featured->featured_image) background: linear-gradient(135deg, var(--navy) 0%, #1D66B0 100%); @endif">
        @if(!$featured->featured_image)
        <div class="featured-img-placeholder">
          <span class="big-icon-svg" style="display:block; margin-bottom:12px;">
            <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: rgba(255,255,255,0.85);"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
          </span>
          <div class="img-label">{{ $featured->category ?? 'Featured' }}</div>
        </div>
        @endif
      </div>
      <div class="featured-content">
        <div class="art-category" style="display: inline-flex; align-items: center; gap: 6px;">
          <svg width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1" style="color: var(--red);"><circle cx="12" cy="12" r="10"></circle></svg>
          {{ $featured->category ?? 'Article' }}
        </div>
        <a href="{{ route('txec.article.detail', $featured->id) }}" class="art-title" style="text-decoration:none;">{{ $featured->title }}</a>
        <div class="art-desc">{{ Str::limit(strip_tags($featured->content), 150) }}</div>
        <div class="art-tags">
          @if($featured->tags && is_array($featured->tags))
            @foreach($featured->tags as $tag)
              <span class="art-tag">{{ $tag }}</span>
            @endforeach
          @endif
          @if($featured->access_level === 'exclusive')
          <span class="art-tag red">สมาชิกเท่านั้น</span>
          @endif
        </div>
        <div class="art-meta">
          <span class="art-meta-item" style="display: inline-flex; align-items: center; gap: 4px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> 
            {{ $featured->published_at ? $featured->published_at->translatedFormat('d M Y') : 'N/A' }}
          </span>
          <span class="art-meta-item" style="display: inline-flex; align-items: center; gap: 4px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> 
            {{ $featured->author ? $featured->author->firstname . ' ' . $featured->author->lastname : 'TXEC Team' }}
          </span>
          <span class="art-meta-item" style="display: inline-flex; align-items: center; gap: 4px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> 
            อ่าน {{ max(1, round(str_word_count(strip_tags($featured->content)) / 250)) }} นาที
          </span>
        </div>
        @if($featured->access_level === 'exclusive' && !auth()->check())
        <div class="members-lock" style="display: inline-flex; align-items: center; gap: 6px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          เนื้อหาสำหรับสมาชิกเท่านั้น — 
          <a href="{{ route('txec.register') }}" style="color:var(--red);font-weight:800;margin-left:6px;text-decoration:none;">สมัครฟรี <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        </div>
        @else
        <a href="{{ route('txec.article.detail', $featured->id) }}" class="read-btn">อ่านบทความ <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        @endif
      </div>
    </div>
    @else
    <div style="text-align:center; padding: 40px; color: var(--text-muted); background: #f8f9fe; border-radius: 20px; border: 1px dashed #e0e4ef;">ยังไม่มีบทความแนะนำ</div>
    @endif
  </div>
</section>

<!-- ══ EXCLUSIVE BLOG ══ -->
<section class="exclusive-section section" id="exclusive">
  <div class="container">
    <div class="exclusive-header">
      <div>
        <div class="exclusive-badge" style="display: inline-flex; align-items: center; gap: 6px;">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          Exclusive — สำหรับสมาชิกเท่านั้น
        </div>
        <div style="font-size:22px;font-weight:800;color:var(--navy);margin-top:12px;">บทความเจาะลึก (Exclusive)</div>
      </div>
      <div class="exclusive-note">สมัครสมาชิกฟรีเพื่อเข้าถึงบทความเชิงลึกทั้งหมด</div>
    </div>

    <div class="exclusive-grid">
      @forelse($exclusive as $post)
      <div class="blog-card">
        <div class="blog-card-img img-navy" style="background: url('{{ $post->featured_image ? Storage::url($post->featured_image) : '' }}') center/cover no-repeat; @if(!$post->featured_image) background: linear-gradient(135deg, var(--navy) 0%, #1D66B0 100%); @endif">
          <div class="card-locked" style="display: inline-flex; align-items: center; gap: 4px;">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Members
          </div>
        </div>
        <div class="blog-card-body">
          <div class="blog-card-cat" style="color:var(--navy);">{{ $post->category ?? 'Exclusive' }}</div>
          <a href="{{ route('txec.article.detail', $post->id) }}" class="blog-card-title" style="text-decoration:none;">{{ $post->title }}</a>
          <div class="blog-card-desc">{{ Str::limit(strip_tags($post->content), 120) }}</div>
        </div>
        <div class="blog-card-footer">
          <span class="blog-card-date">{{ $post->published_at ? $post->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
          <span class="blog-card-lock" style="display: inline-flex; align-items: center; gap: 4px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> สมาชิกเท่านั้น
          </span>
        </div>
      </div>
      @empty
        <div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px; background: #fff; border-radius: 16px; border: 1px dashed #e0e4ef;">ยังไม่มีบทความ Exclusive</div>
      @endforelse
    </div>
  </div>
</section>

<!-- ══ PUBLIC ARTICLES ══ -->
<section class="section" style="padding:56px 80px 48px;background:#fff;">
  <div class="container">
    <div class="section-label" style="display: inline-flex; align-items: center; gap: 6px;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--blue);"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
      บทความทั่วไป
    </div>
    <div style="font-size:24px;font-weight:800;color:var(--navy);margin-bottom:24px;">บทความสาธารณะ</div>
    <div class="exclusive-grid">
      @forelse($public as $article)
      <div class="blog-card">
        <div class="blog-card-img" style="background: url('{{ $article->featured_image ? Storage::url($article->featured_image) : '' }}') center/cover no-repeat; @if(!$article->featured_image) background: linear-gradient(135deg, #047857, #059669); @endif">
        </div>
        <div class="blog-card-body">
          <div class="blog-card-cat" style="color:#059669;">{{ $article->category ?? 'Public Article' }}</div>
          <a href="{{ route('txec.article.detail', $article->id) }}" class="blog-card-title" style="text-decoration:none;">{{ $article->title }}</a>
          <div class="blog-card-desc">{{ Str::limit(strip_tags($article->content), 120) }}</div>
        </div>
        <div class="blog-card-footer">
          <span class="blog-card-date">{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
          <a href="{{ route('txec.article.detail', $article->id) }}" class="blog-card-read">อ่านต่อ <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        </div>
      </div>
      @empty
        <div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px; background: #f8f9fe; border-radius: 16px; border: 1px dashed #e0e4ef;">ยังไม่มีบทความทั่วไป</div>
      @endforelse
    </div>
    
    <div style="margin-top: 30px;">
        {{ $public->links() }}
    </div>
  </div>
</section>

<!-- Removing hardcoded news section since we display public articles dynamically -->

<!-- ══ NEWSLETTER ══ -->
<section class="newsletter-section section">
  <div class="container">
    <h2>รับ Threat Alert ก่อนใคร</h2>
    <p>สมัครรับข่าวสารและการแจ้งเตือนภัยคุกคามใหม่ส่งตรงถึงอีเมล์ของคุณทุกสัปดาห์</p>
    <div class="newsletter-form">
      <input class="newsletter-input" type="email" placeholder="อีเมล์ของคุณ" />
      <button class="newsletter-btn">สมัครรับข่าวสาร <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -3px;"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
    </div>
    <p style="font-size:12px;color:rgba(255,255,255,0.4);margin-top:14px;">ไม่มีสแปม ยกเลิกได้ตลอดเวลา · สมาชิก TXEC จะได้รับข้อมูล Exclusive เพิ่มเติม</p>
  </div>
</section>
@endsection
