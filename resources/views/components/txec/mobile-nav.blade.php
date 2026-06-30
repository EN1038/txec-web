<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-header">
        <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo" class="mobile-logo">
        <button class="m-close-btn" onclick="toggleMenu()">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <div class="mobile-nav-content">
        @php
            $currentRoute = Route::currentRouteName();
            $routeParams = Route::current() ? Route::current()->parameters() : [];
            $thUrl = $currentRoute ? route($currentRoute, array_merge($routeParams, ['locale' => 'th'])) : url('/th');
            $enUrl = $currentRoute ? route($currentRoute, array_merge($routeParams, ['locale' => 'en'])) : url('/en');
            $currentLocale = app()->getLocale();
        @endphp
        @if(false && in_array($currentRoute, ['txec.articles', 'txec.article.detail', 'txec.blog', 'txec.blog.detail']))
        <div class="m-nav-section" style="padding: 10px 24px; border-bottom: 1px solid rgba(0,0,0,0.05); display:flex; justify-content:center;">
            <div style="background:#f3f4f6; border-radius:30px; padding:4px; display:inline-flex; gap:4px;">
                <a href="{{ $thUrl }}" style="text-decoration:none; padding:8px 24px; border-radius:20px; font-size:14px; font-weight:700; color:{{ $currentLocale==='th'?'#fff':'var(--text-muted)' }}; background:{{ $currentLocale==='th'?'var(--blue)':'transparent' }};">ภาษาไทย</a>
                <a href="{{ $enUrl }}" style="text-decoration:none; padding:8px 24px; border-radius:20px; font-size:14px; font-weight:700; color:{{ $currentLocale==='en'?'#fff':'var(--text-muted)' }}; background:{{ $currentLocale==='en'?'var(--blue)':'transparent' }};">English</a>
            </div>
        </div>
        @endif

        <x-mobile-navigation-menu location="header" />
    </div>

    <div class="mobile-nav-footer">
        <a href="{{ route('txec.register', app()->getLocale()) }}" class="m-btn-primary">
            <span>สมัครสมาชิก ฟรี</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
    </div>
</div>
