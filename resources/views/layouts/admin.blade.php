<!DOCTYPE html>
<html lang="th" data-theme="{{ session('admin_theme', 'light') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ระบบจัดการ') — TXEC Admin</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}?v=1.1">
  @yield('styles')
  <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>
</head>
<body>

{{-- Sidebar Overlay (mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="admin-shell" id="adminShell">

  {{-- ======== SIDEBAR ======== --}}
  <aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
      <div class="brand-logo">T</div>
      <div class="brand-info">
        <span class="brand-name">TXEC Admin</span>
        <span class="brand-sub">ระบบจัดการเนื้อหา</span>
      </div>
      <button class="btn-collapse" onclick="toggleSidebarCollapse()" title="ย่อ/ขยาย เมนู">
        <svg id="collapseIcon" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
        </svg>
      </button>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

      {{-- Dashboard --}}
      <a href="{{ route('custom.admin.dashboard') }}"
         class="nav-dashboard {{ request()->routeIs('custom.admin.dashboard') ? 'active' : '' }}">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
        </svg>
        <span class="nav-text">แดชบอร์ด</span>
      </a>

      {{-- ─── GROUP: เว็บไซต์ ─── --}}
      <div class="nav-group" id="group-website">
        <div class="nav-group-header" onclick="toggleGroup('group-website')">
          <span class="nav-group-header-inner">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>
            </svg>
            <span class="nav-text">เว็บไซต์</span>
          </span>
          <svg class="nav-chevron" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div class="nav-group-items" id="items-group-website">
          {{--
          <a href="{{ route('custom.admin.pages.index') }}" class="nav-item {{ request()->routeIs('custom.admin.pages.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            <span class="nav-text">หน้าเว็บ</span>
          </a>
          --}}
          {{--
          <a href="{{ route('custom.admin.packages.index') }}" class="nav-item {{ request()->routeIs('custom.admin.packages.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
            </svg>
            <span class="nav-text">แพ็คเกจ</span>
          </a>
          --}}
          <a href="{{ route('custom.admin.menus.index') }}" class="nav-item {{ request()->routeIs('custom.admin.menus.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
            <span class="nav-text">เมนูนำทาง</span>
          </a>
          <a href="{{ route('custom.admin.activity-logs.index', ['module' => 'website']) }}" class="nav-item {{ request()->routeIs('custom.admin.activity-logs.*') && request('module') === 'website' ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="nav-text">ประวัติการทำงาน</span>
          </a>
        </div>
      </div>

      {{-- ─── ฟอร์มไดนามิก (Dynamic Forms) ─── --}}
      <div class="nav-group" id="group-forms">
        <div class="nav-group-header" onclick="toggleGroup('group-forms')">
          <span class="nav-group-header-inner">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
            </svg>
            <span class="nav-text">แบบฟอร์มไดนามิก</span>
          </span>
          <svg class="nav-chevron" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div class="nav-group-items" id="items-group-forms">
          <a href="{{ route('custom.admin.forms.index') }}" class="nav-item {{ request()->routeIs('custom.admin.forms.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            <span class="nav-text">จัดการฟอร์ม</span>
          </a>
          {{--
          <a href="{{ route('custom.admin.form_submissions.index') }}" class="nav-item {{ request()->routeIs('custom.admin.form_submissions.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
            </svg>
            <span class="nav-text">ข้อมูลผู้ติดต่อ</span>
          </a>
          --}}
          <a href="{{ route('custom.admin.activity-logs.index', ['module' => 'forms']) }}" class="nav-item {{ request()->routeIs('custom.admin.activity-logs.*') && request('module') === 'forms' ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="nav-text">ประวัติการทำงาน</span>
          </a>
          <a href="{{ route('custom.admin.settings.index') }}" class="nav-item {{ request()->routeIs('custom.admin.settings.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span class="nav-text">ตั้งค่าเว็บไซต์</span>
          </a>
        </div>
      </div>

      {{-- ─── GROUP: บทความ ─── --}}
      <div class="nav-group" id="group-articles">
        <div class="nav-group-header" onclick="toggleGroup('group-articles')">
          <span class="nav-group-header-inner">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/>
            </svg>
            <span class="nav-text">บทความ</span>
          </span>
          <svg class="nav-chevron" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div class="nav-group-items" id="items-group-articles">
          <a href="{{ route('custom.admin.articles.index') }}" class="nav-item {{ request()->routeIs('custom.admin.articles.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/>
            </svg>
            <span class="nav-text">บทความ</span>
          </a>
          <a href="{{ route('custom.admin.blog.index') }}" class="nav-item {{ request()->routeIs('custom.admin.blog.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            <span class="nav-text">กิจกรรม</span>
          </a>
          <a href="{{ route('custom.admin.news.index') }}" class="nav-item {{ request()->routeIs('custom.admin.news.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15" />
            </svg>
            <span class="nav-text">ข่าวสาร</span>
          </a>
          <a href="{{ route('custom.admin.categories.index') }}" class="nav-item {{ request()->routeIs('custom.admin.categories.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6z"/>
            </svg>
            <span class="nav-text">หมวดหมู่</span>
          </a>
          <a href="{{ route('custom.admin.authors.index') }}" class="nav-item {{ request()->routeIs('custom.admin.authors.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span class="nav-text">ผู้เขียน</span>
          </a>
          <a href="{{ route('custom.admin.tags.index') }}" class="nav-item {{ request()->routeIs('custom.admin.tags.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
            </svg>
            <span class="nav-text">แท็ก</span>
          </a>
          <a href="{{ route('custom.admin.activity-logs.index') }}" class="nav-item {{ request()->routeIs('custom.admin.activity-logs.*') && !in_array(request('module'), ['website', 'forms']) ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="nav-text">ประวัติการสร้าง</span>
          </a>
        </div>
      </div>

      {{-- ─── GROUP: สมาชิก ─── --}}
      <div class="nav-group" id="group-members">
        <div class="nav-group-header" onclick="toggleGroup('group-members')">
          <span class="nav-group-header-inner">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
            </svg>
            <span class="nav-text">สมาชิก</span>
          </span>
          <svg class="nav-chevron" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
          </svg>
        </div>
        <div class="nav-group-items" id="items-group-members">
          <a href="{{ route('custom.admin.members.index') }}" class="nav-item {{ request()->routeIs('custom.admin.members.*') && !request()->routeIs('custom.admin.members.create') && !request()->routeIs('custom.admin.members.history') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span class="nav-text">รายชื่อสมาชิก</span>
          </a>
          <a href="{{ route('custom.admin.members.create') }}" class="nav-item {{ request()->routeIs('custom.admin.members.create') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.66-1.546 9.816 9.816 0 01-2.006 1.442M10.5 17.5h3.045a9.638 9.638 0 01-6.545 3.25C4.673 20.75 2.5 19.345 2.5 17.5c0-1.545 1.745-2.83 4.14-3.14M16.5 17.5h.008v.008h-.008v-.008z" />
            </svg>
            <span class="nav-text">เพิ่มสมาชิกใหม่</span>
          </a>
          <a href="{{ route('custom.admin.members.history') }}" class="nav-item {{ request()->routeIs('custom.admin.members.history') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="nav-text">ประวัติการใช้งาน</span>
          </a>
        </div>
      </div>

    </nav>

    {{-- Footer --}}
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
        <div class="user-info">
          <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
          <div class="user-role">{{ auth()->user()->role ?? 'ผู้ดูแลระบบ' }}</div>
        </div>
        <form method="POST" action="{{ route('custom.admin.logout') }}" style="margin:0">
          @csrf
          <button type="submit" class="user-logout" title="ออกจากระบบ">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
            </svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  {{-- ======== MAIN CONTENT ======== --}}
  <div class="main-content">

    {{-- Topbar --}}
    <header class="topbar">
      <button class="btn-menu-toggle" onclick="openSidebar()">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
        </svg>
      </button>

      <div class="topbar-title">
        <div class="topbar-page-name">@yield('page-title', 'แดชบอร์ด')</div>
        <div class="topbar-breadcrumb">
          <span>หน้าหลัก</span>
          @hasSection('breadcrumb')
            <span>›</span>
            @yield('breadcrumb')
          @endif
        </div>
      </div>

      <div class="topbar-actions">
        @yield('topbar-actions')

        {{-- Theme Toggle --}}
        <button class="btn-theme" id="themeToggle" onclick="toggleTheme()" title="เปลี่ยนธีม">
          <svg id="iconSun" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="display:none">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
          </svg>
          <svg id="iconMoon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
          </svg>
        </button>

        {{-- User Avatar --}}
        <div class="topbar-avatar" title="{{ auth()->user()->name ?? 'Admin' }}">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
      </div>
    </header>

    {{-- Page Body --}}
    <main class="page-body fade-in">
      {{-- Toasts are handled globally at the end of body --}}


      @yield('content')
    </main>
  </div>
</div>

{{-- Global Toast Container --}}
<div class="toast-container" id="toastContainer">
  @if(session('success'))
    <div class="toast toast-success" id="toast-msg">
      <div class="toast-icon">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div class="toast-content">
        <div class="toast-title">สำเร็จ</div>
        <div class="toast-message">{{ session('success') }}</div>
      </div>
      <button class="toast-close" onclick="closeToast(this.parentElement)">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
  @endif

  @if(session('error'))
    <div class="toast toast-error" id="toast-msg">
      <div class="toast-icon">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
      </div>
      <div class="toast-content">
        <div class="toast-title">เกิดข้อผิดพลาด</div>
        <div class="toast-message">{{ session('error') }}</div>
      </div>
      <button class="toast-close" onclick="closeToast(this.parentElement)">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
  @endif
</div>

<script>
function closeToast(el) {
  el.classList.add('hiding');
  setTimeout(() => el.remove(), 300);
}

// Auto close toasts after 5 seconds
document.querySelectorAll('#toastContainer .toast').forEach(toast => {
  setTimeout(() => {
    if(toast) closeToast(toast);
  }, 5000);
});
</script>

<script>
// ─── Theme Toggle ───
const html = document.documentElement;
function applyTheme(theme) {
  html.setAttribute('data-theme', theme);
  document.getElementById('iconSun').style.display  = theme === 'dark' ? 'block' : 'none';
  document.getElementById('iconMoon').style.display = theme === 'dark' ? 'none'  : 'block';
}
function toggleTheme() {
  const current = html.getAttribute('data-theme');
  const next = current === 'dark' ? 'light' : 'dark';
  applyTheme(next);
  fetch('{{ route("custom.admin.theme") }}', {
    method: 'POST',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
    body: JSON.stringify({ theme: next })
  });
}
applyTheme('{{ session("admin_theme", "light") }}');

// ─── Sidebar Groups ───
function toggleGroup(id) {
  const group = document.getElementById(id);
  group.classList.toggle('collapsed');
  const items = document.getElementById('items-' + id);
  if (!group.classList.contains('collapsed')) {
    items.style.maxHeight = items.scrollHeight + 'px';
  } else {
    items.style.maxHeight = '0';
  }
}
// Init: set maxHeight on open groups
document.querySelectorAll('.nav-group:not(.collapsed) .nav-group-items').forEach(el => {
  el.style.maxHeight = el.scrollHeight + 'px';
});
// Auto-expand active groups
document.querySelectorAll('.nav-item.active, .nav-dashboard.active').forEach(item => {
  const group = item.closest('.nav-group');
  if (group && group.classList.contains('collapsed')) {
    toggleGroup(group.id);
  }
});

// ─── Mobile Sidebar ───
function openSidebar() {
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
}

// ─── Sidebar Collapse ───
function toggleSidebarCollapse() {
  document.getElementById('adminShell').classList.toggle('collapsed-sidebar');
  const isCollapsed = document.getElementById('adminShell').classList.contains('collapsed-sidebar');
  localStorage.setItem('sidebarCollapsed', isCollapsed ? '1' : '0');
}
// Init collapse state
if (localStorage.getItem('sidebarCollapsed') === '1') {
  document.getElementById('adminShell').classList.add('collapsed-sidebar');
}

// ─── Global Table Filter ───
function applyFilters(tableId) {
  try {
    const q = (document.getElementById('searchInput')?.value || '').toLowerCase();
    const status = document.getElementById('statusFilter')?.value || '';
    const category = document.getElementById('categoryFilter')?.value || '';
    const author = document.getElementById('authorFilter')?.value || '';

    const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
    
    rows.forEach(row => {
      if (row.querySelector('td[colspan]')) return;
      
      const rowTitle = (row.getAttribute('data-title') || '').toLowerCase();
      const rowStatus = row.getAttribute('data-status') || '';
      const rowCategory = row.getAttribute('data-category') || '';
      const rowAuthor = row.getAttribute('data-author') || '';

      let matchQ = q === '' || rowTitle.includes(q);
      let matchStatus = status === '' || rowStatus === status;
      let matchCategory = category === '' || rowCategory === category;
      let matchAuthor = author === '' || rowAuthor.split(',').includes(author);

      if (matchQ && matchStatus && matchCategory && matchAuthor) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  } catch(e) {
    console.error(e);
  }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[onsubmit*="confirm"]');
    forms.forEach(form => {
        // Extract the confirm message
        const onsubmitAttr = form.getAttribute('onsubmit');
        const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
        const msg = match ? match[1] : 'ยืนยันการทำรายการ?';
        
        // Remove the inline onsubmit
        form.removeAttribute('onsubmit');
        
        // Add event listener
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'ยืนยันการทำรายการ',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'ยืนยันการลบ',
                cancelButtonText: 'ยกเลิก',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@yield('scripts')
</body>
</html>
