@extends('layouts.admin')
@section('title', 'แดชบอร์ด')
@section('page-title', 'แดชบอร์ด')

@section('topbar-actions')
  <a href="{{ route('custom.admin.articles.create') }}" class="btn-topbar btn-topbar-primary">
    <svg fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    สร้างบทความใหม่
  </a>
@endsection

@section('content')

{{-- Stats Cards --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
      บทความทั้งหมด
    </div>
    <div class="stat-value">{{ $articleCount }}</div>
    <div class="stat-change neutral">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;height:12px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5"/></svg>
      เผยแพร่แล้ว {{ $publishedArticles }} รายการ
    </div>
    <div class="stat-icon blue">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-label">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
      กิจกรรมทั้งหมด
    </div>
    <div class="stat-value">{{ $blogCount }}</div>
    <div class="stat-change neutral">
      เผยแพร่แล้ว {{ $publishedBlogs }} รายการ
    </div>
    <div class="stat-icon red">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-label">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
      สมาชิก
    </div>
    <div class="stat-value">{{ $memberCount }}</div>
    <div class="stat-change neutral">ผู้ใช้งานในระบบ</div>
    <div class="stat-icon blue">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-label">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
      ลูกค้าเป้าหมาย
    </div>
    <div class="stat-value">{{ $leadCount }}</div>
    <div class="stat-change neutral">รายการทั้งหมด</div>
    <div class="stat-icon red">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
    </div>
  </div>
</div>

{{-- Main Grid --}}
<div class="dash-grid">

  {{-- Recent Articles --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
        บทความล่าสุด
      </div>
      <a href="{{ route('custom.admin.articles.index') }}" class="btn btn-sm btn-secondary">ดูทั้งหมด</a>
    </div>
    <div class="card-body" style="padding:0">
      <div class="recent-list" style="padding:16px 20px">
        @forelse($recentArticles as $i => $article)
          <div class="recent-item">
            <div class="recent-num">{{ $i + 1 }}</div>
            <div style="flex:1;min-width:0">
              <div class="recent-title" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ $article->title }}
              </div>
              <div class="recent-meta">
                {{ $article->category ? $article->category->name_th : 'ไม่มีหมวดหมู่' }} •
                {{ $article->created_at->diffForHumans() }}
              </div>
            </div>
            <span class="badge badge-{{ $article->status }}">{{ $article->status === 'published' ? 'เผยแพร่' : ($article->status === 'draft' ? 'ฉบับร่าง' : 'เก็บถาวร') }}</span>
          </div>
        @empty
          <p style="color:var(--text-sub);font-size:13px;text-align:center;padding:20px">ยังไม่มีบทความ</p>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Quick Actions + Recent Blog --}}
  <div style="display:flex;flex-direction:column;gap:20px">

    {{-- Quick Actions --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
          การดำเนินการด่วน
        </div>
      </div>
      <div class="card-body">
        <div class="quick-actions">
          <a href="{{ route('custom.admin.articles.create') }}" class="quick-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            + บทความใหม่
          </a>
          <a href="{{ route('custom.admin.blog.create') }}" class="quick-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
            + กิจกรรมใหม่
          </a>
          <a href="{{ route('custom.admin.articles.index') }}" class="quick-btn red">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
            จัดการบทความ
          </a>
          <a href="{{ route('custom.admin.blog.index') }}" class="quick-btn red">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
            จัดการกิจกรรม
          </a>
        </div>
      </div>
    </div>

    {{-- Recent Blog --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
          กิจกรรมล่าสุด
        </div>
        <a href="{{ route('custom.admin.blog.index') }}" class="btn btn-sm btn-secondary">ดูทั้งหมด</a>
      </div>
      <div class="card-body" style="padding:16px 20px">
        <div class="recent-list">
          @forelse($recentBlogs as $i => $blog)
            <div class="recent-item">
              <div class="recent-num" style="background:var(--red-100);color:var(--red-600)">{{ $i + 1 }}</div>
              <div style="flex:1;min-width:0">
                <div class="recent-title" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $blog->title }}</div>
                <div class="recent-meta">{{ $blog->created_at->diffForHumans() }}</div>
              </div>
              <span class="badge badge-{{ $blog->status }}">{{ $blog->status === 'published' ? 'เผยแพร่' : 'ฉบับร่าง' }}</span>
            </div>
          @empty
            <p style="color:var(--text-sub);font-size:13px;text-align:center;padding:20px">ยังไม่มีกิจกรรม</p>
          @endforelse
        </div>
      </div>
    </div>

  </div>
</div>

@endsection
