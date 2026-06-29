@extends('layouts.txec')

@section('title', 'ข่าวสารทั้งหมด — TXEC Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
<style>
  /* ══ PAGE HERO ══ */
  .page-hero { background: url('{{ asset('images/artwork/BG.png') }}') center center / cover no-repeat; padding:64px 80px 56px; text-align:center; color:#fff; position:relative; overflow:hidden; }
  .page-hero::before { content:''; position:absolute; inset:0; background: rgba(8,16,64,0.54); }
  .page-hero h1 { font-size:36px; font-weight:800; line-height:1.25; margin-bottom:14px; position:relative; }
  .page-hero p { font-size:16px; color:rgba(255,255,255,0.7); max-width:560px; margin:0 auto 28px; line-height:1.75; position:relative; }

  /* ══ NEWS SECTION ══ */
  .news-section { padding:56px 80px 72px; background:#fff; }
  .news-list { display:flex; flex-direction:column; gap:0; }
  .news-item { display:flex; gap:20px; align-items:flex-start; padding:24px 28px; border:1px solid #E5E7EB; border-radius:16px; margin-bottom:16px; transition:all 0.2s; text-decoration:none; color:inherit; background:var(--white); box-shadow:0 2px 10px rgba(25,44,132,0.03); }
  .news-item:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(25,44,132,0.08); border-color:#d1d5db; }
  .news-num { font-size:32px; font-weight:900; color:#E5E7EB; flex-shrink:0; width:48px; line-height:1; }
  .news-content { flex:1; }
  .news-cat { font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:var(--blue); margin-bottom:6px; }
  .news-title { font-size:18px; font-weight:800; color:var(--navy); line-height:1.4; margin-bottom:8px; transition:color 0.15s; }
  .news-item:hover .news-title { color:var(--blue); }
  .news-meta { font-size:13px; color:var(--text-muted); }
  .news-arrow { color:var(--gray); font-size:24px; flex-shrink:0; align-self:center; transition:transform 0.15s; }
  .news-item:hover .news-arrow { transform:translateX(4px); color:var(--blue); }

  @media (max-width:768px) {
    .page-hero { padding:48px 20px 36px; }
    .page-hero h1 { font-size:26px; }
    .news-section { padding:40px 20px; }
    .news-item { padding:20px; }
    .news-num { font-size:24px; width:36px; }
    .news-title { font-size:16px; }
  }
</style>
@endsection

@section('content')
<!-- ══ PAGE HERO ══ -->
<section class="page-hero centered">
  <div class="container">
    <h1>ข่าวสาร Cybersecurity</h1>
    <p>ติดตามข่าวสารล่าสุดและแจ้งเตือนภัยคุกคามทางไซเบอร์ที่สำคัญจากทั่วโลก</p>
  </div>
</section>

<!-- ══ NEWS SECTION ══ -->
<section class="news-section section">
  <div class="container" style="max-width: 900px;">
    <div class="news-list">
      @forelse($newsItems as $index => $news)
      <a href="{{ route('txec.news.detail', $news->frontend_slug) }}" class="news-item">
        <div class="news-num">{{ str_pad($newsItems->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}</div>
        <div class="news-content">
          <div class="news-cat">{{ $news->category ? $news->category->name_th : 'News' }}</div>
          <div class="news-title">{{ app()->getLocale() === 'en' && !empty($news->title_en) ? $news->title_en : $news->title }}</div>
          <div class="news-meta">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px; margin-right: 4px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> {{ $news->published_at ? $news->published_at->translatedFormat('d F Y') : 'N/A' }} 
            @if($news->reading_time) 
            <span style="margin: 0 4px;">·</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px; margin-right: 4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> อ่าน @readingTime($news->reading_time) 
            @endif
          </div>
        </div>
        <div class="news-arrow">›</div>
      </a>
      @empty
      <div style="text-align: center; color: var(--text-muted); padding: 40px; background: #f8f9fe; border-radius: 16px; border: 1px dashed #e0e4ef;">ยังไม่มีข่าวสารในขณะนี้</div>
      @endforelse
    </div>
    
    <div style="margin-top: 40px;">
        {{ $newsItems->links() }}
    </div>
  </div>
</section>

@endsection
