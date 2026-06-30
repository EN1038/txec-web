<nav class="navbar">
    <a class="nav-logo" href="{{ route('txec.index', app()->getLocale()) }}">
        <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo">
    </a>

    <!-- Dynamic CMS Menu (Header) -->
    <!-- Dynamic CMS Menu (Header) -->
    <x-navigation-menu location="header" class="nav-links" />

    <div class="nav-actions">
        @php
            $currentRoute = Route::currentRouteName();
            $routeParams = Route::current() ? Route::current()->parameters() : [];
            $thUrl = $currentRoute ? route($currentRoute, array_merge($routeParams, ['locale' => 'th'])) : url('/th');
            $enUrl = $currentRoute ? route($currentRoute, array_merge($routeParams, ['locale' => 'en'])) : url('/en');
            $currentLocale = app()->getLocale();
        @endphp
        @if(false && in_array($currentRoute, ['txec.articles', 'txec.article.detail', 'txec.blog', 'txec.blog.detail']))
        <style>
            @media (max-width: 768px) { .lang-switcher { display: none !important; } }
        </style>
        <div class="lang-switcher" style="display:inline-flex; align-items:center; gap:4px; margin-right:12px; background:rgba(255,255,255,0.1); border-radius:20px; padding:4px;">
            <a href="{{ $thUrl }}" style="text-decoration:none; padding:4px 10px; border-radius:16px; font-size:12px; font-weight:700; color: {{ $currentLocale === 'th' ? '#fff' : 'rgba(255,255,255,0.5)' }}; background: {{ $currentLocale === 'th' ? 'var(--blue)' : 'transparent' }}; transition:all 0.2s;">TH</a>
            <a href="{{ $enUrl }}" style="text-decoration:none; padding:4px 10px; border-radius:16px; font-size:12px; font-weight:700; color: {{ $currentLocale === 'en' ? '#fff' : 'rgba(255,255,255,0.5)' }}; background: {{ $currentLocale === 'en' ? 'var(--blue)' : 'transparent' }}; transition:all 0.2s;">EN</a>
        </div>
        @endif

        @auth
            @php
                $navUser = auth()->user();
                $navName = $navUser->firstname ?? $navUser->name ?? 'สมาชิก';
            @endphp
            <div id="profileMenuWrap" style="position:relative;">
                <button type="button" id="profileMenuBtn" class="btn-profile" style="display:inline-flex;align-items:center;gap:8px;padding:8px 14px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.15s;cursor:pointer;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>{{ $navName }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div id="profileMenuDropdown" style="display:none;position:absolute;right:0;top:calc(100% + 8px);min-width:180px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 12px 28px rgba(2,6,23,0.15);padding:8px;z-index:1000;">
                    <a href="{{ route('profile.show') }}" style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:8px;color:#0f172a;text-decoration:none;font-size:13px;font-weight:600;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        โปรไฟล์
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" style="width:100%;display:flex;align-items:center;gap:8px;padding:10px 12px;border:none;background:transparent;border-radius:8px;color:#b91c1c;font-size:13px;font-weight:600;cursor:pointer;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            ออกจากระบบ
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;color:rgba(255,255,255,0.8);font-size:13px;font-weight:600;text-decoration:none;transition:color 0.15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.8)'">เข้าสู่ระบบ</a>
            <a href="{{ route('txec.register', app()->getLocale()) }}" class="btn-register">สมัครสมาชิก</a>
        @endauth
    </div>

    <!-- Hamburger -->
    <button class="hamburger" id="hamburger" aria-label="เมนู" onclick="toggleMenu()">
        <span></span><span></span><span></span>
    </button>
</nav>

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    var menuWrap = document.getElementById('profileMenuWrap');
    var btn = document.getElementById('profileMenuBtn');
    var dropdown = document.getElementById('profileMenuDropdown');
    if (!menuWrap || !btn || !dropdown) return;

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', function (e) {
        if (!menuWrap.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
</script>
@endauth
