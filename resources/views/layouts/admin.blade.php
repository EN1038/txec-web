<!DOCTYPE html>
<html lang="th" data-theme="{{ session('admin_theme', 'light') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ระบบจัดการ') — TXEC Admin</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}?v=1.0">
  @yield('styles')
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
          <a href="{{ route('custom.admin.website.pages') }}" class="nav-item {{ request()->routeIs('custom.admin.website.pages') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            <span class="nav-text">หน้าเว็บ</span>
            <span class="nav-coming">เร็วๆ นี้</span>
          </a>
          <a href="{{ route('custom.admin.website.navigation') }}" class="nav-item {{ request()->routeIs('custom.admin.website.navigation') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
            <span class="nav-text">เมนูนำทาง</span>
            <span class="nav-coming">เร็วๆ นี้</span>
          </a>
          <a href="{{ route('custom.admin.website.banners') }}" class="nav-item {{ request()->routeIs('custom.admin.website.banners') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
            </svg>
            <span class="nav-text">แบนเนอร์ / สไลด์</span>
            <span class="nav-coming">เร็วๆ นี้</span>
          </a>
          <a href="{{ route('custom.admin.website.cta') }}" class="nav-item {{ request()->routeIs('custom.admin.website.cta') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59"/>
            </svg>
            <span class="nav-text">CTA Management</span>
            <span class="nav-coming">เร็วๆ นี้</span>
          </a>
          <a href="{{ route('custom.admin.website.media') }}" class="nav-item {{ request()->routeIs('custom.admin.website.media') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"/>
            </svg>
            <span class="nav-text">ไฟล์สื่อ</span>
            <span class="nav-coming">เร็วๆ นี้</span>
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
            @php $articleCount = \App\Models\Article::count(); @endphp
            @if($articleCount > 0)
              <span class="nav-badge">{{ $articleCount }}</span>
            @endif
          </a>
          <a href="{{ route('custom.admin.blog.index') }}" class="nav-item {{ request()->routeIs('custom.admin.blog.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
            </svg>
            <span class="nav-text">บล็อก</span>
            @php $blogCount = \App\Models\BlogPost::count(); @endphp
            @if($blogCount > 0)
              <span class="nav-badge">{{ $blogCount }}</span>
            @endif
          </a>
          <a href="{{ route('custom.admin.categories.index') }}" class="nav-item {{ request()->routeIs('custom.admin.categories.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6z"/>
            </svg>
            <span class="nav-text">หมวดหมู่</span>
          </a>
          <a href="{{ route('custom.admin.tags.index') }}" class="nav-item {{ request()->routeIs('custom.admin.tags.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
            </svg>
            <span class="nav-text">แท็ก</span>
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
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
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
</script>

@yield('scripts')
</body>
</html>
