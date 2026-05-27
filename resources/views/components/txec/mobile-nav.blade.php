<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-header">
        <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo" class="mobile-logo">
        <button class="m-close-btn" onclick="toggleMenu()">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <div class="mobile-nav-content">
        <div class="m-nav-section">
            <a href="{{ route('txec.index') }}" class="m-nav-link {{ Request::routeIs('txec.index') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>หน้าแรก</span>
            </a>
        </div>

        <div class="m-nav-section">
            <div class="m-nav-group">
                <a href="{{ route('txec.about') }}" class="m-nav-link {{ Request::routeIs('txec.about') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <span>เกี่ยวกับเรา</span>
                </a>
                <div class="m-nav-sub">
                    <a href="{{ url('/about#what') }}">TXEC คืออะไร</a>
                    <a href="{{ url('/about#vision') }}">Vision</a>
                    <a href="{{ url('/about#mission') }}">Mission</a>
                </div>
            </div>
        </div>

        <div class="m-nav-section">
            <div class="m-nav-group">
                <a href="{{ route('txec.services') }}" class="m-nav-link {{ Request::routeIs('txec.services') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span>บริการของเรา</span>
                </a>
                <div class="m-nav-sub">
                    <a href="{{ url('/services#base') }}">บริการพื้นฐาน (ฟรี)</a>
                    <a href="{{ url('/services#s1') }}">Step 1 — Intelligence & Protection</a>
                    <a href="{{ url('/services#s2') }}">Step 2 — Active Defense</a>
                    <a href="{{ url('/services#s3') }}">Step 3 — Full Response</a>
                </div>
            </div>
        </div>

        <div class="m-nav-section">
            <div class="m-nav-group">
                <a href="{{ route('txec.packages') }}" class="m-nav-link {{ Request::routeIs('txec.packages') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    <span>สมาชิก</span>
                </a>
                <div class="m-nav-sub">
                    <a href="{{ url('/packages#benefits') }}">สิทธิประโยชน์ (Benefit)</a>
                    <a href="{{ url('/packages#packages') }}">แพ็คเกจ (Package)</a>
                </div>
            </div>
        </div>

        <div class="m-nav-section">
            <a href="{{ route('txec.articles') }}" class="m-nav-link {{ Request::routeIs('txec.articles', 'txec.article.detail') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                <span>บทความ</span>
            </a>
        </div>

        <div class="m-nav-section">
            <a href="{{ route('txec.blog') }}" class="m-nav-link {{ Request::routeIs('txec.blog', 'txec.blog.detail') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>กิจกรรม</span>
            </a>
        </div>

        <div class="m-nav-section">
            <a href="{{ url('/about#contact') }}" class="m-nav-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                <span>ติดต่อเรา</span>
            </a>
        </div>
    </div>

    <div class="mobile-nav-footer">
        <a href="{{ route('txec.register') }}" class="m-btn-primary">
            <span>สมัครสมาชิก ฟรี</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
    </div>
</div>
