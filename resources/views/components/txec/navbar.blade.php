<nav class="navbar">
    <a class="nav-logo" href="{{ route('txec.index') }}">
        <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo">
    </a>

    <ul class="nav-links">
        <li class="{{ Request::routeIs('txec.index') ? 'active' : '' }}"><a href="{{ route('txec.index') }}">หน้าแรก</a></li>

        <li class="has-dropdown {{ Request::routeIs('txec.about') ? 'active' : '' }}">
            <a href="{{ route('txec.about') }}">เกี่ยวกับเรา</a>
            <div class="dropdown-menu">
                <div class="dropdown-inner">
                    <a href="{{ url('/about#what') }}"><span class="dd-dot"></span>TXEC คืออะไร</a>
                    <a href="{{ url('/about#vision') }}"><span class="dd-dot"></span>Vision</a>
                    <a href="{{ url('/about#mission') }}"><span class="dd-dot"></span>Mission</a>
                </div>
            </div>
        </li>

        <li class="has-dropdown {{ Request::routeIs('txec.services') ? 'active' : '' }}">
            <a href="{{ route('txec.services') }}">บริการของเรา</a>
            <div class="dropdown-menu">
                <div class="dropdown-inner">
                    <a href="{{ url('/services#base') }}"><span class="dd-dot teal"></span>บริการพื้นฐาน (ฟรี)</a>
                    <a href="{{ url('/services#s1') }}"><span class="dd-dot"></span>Step 1 — Intelligence & Protection</a>
                    <a href="{{ url('/services#s2') }}"><span class="dd-dot"></span>Step 2 — Active Defense</a>
                    <hr>
                    <a href="{{ url('/services#s3') }}"><span class="dd-dot red"></span>Step 3 — Full Response</a>
                </div>
            </div>
        </li>

        <li class="has-dropdown {{ Request::routeIs('txec.packages') ? 'active' : '' }}">
            <a href="{{ route('txec.packages') }}">สมาชิก</a>
            <div class="dropdown-menu">
                <div class="dropdown-inner">
                    <a href="{{ url('/packages#benefits') }}"><span class="dd-dot"></span>สิทธิประโยชน์ (Benefit)</a>
                    <a href="{{ url('/packages#packages') }}"><span class="dd-dot red"></span>แพ็คเกจ (Package)</a>
                </div>
            </div>
        </li>

        <li class="{{ Request::routeIs('txec.articles', 'txec.article.detail') ? 'active' : '' }}"><a href="{{ route('txec.articles') }}">บทความ</a></li>
        <li class="{{ Request::routeIs('txec.blog', 'txec.blog.detail') ? 'active' : '' }}"><a href="{{ route('txec.blog') }}">กิจกรรม</a></li>

        <li><a href="{{ url('/about#contact') }}">ติดต่อเรา</a></li>
    </ul>

    <div class="nav-actions">
        @auth
            <a href="{{ route('profile.show') }}" class="btn-profile" style="display:inline-flex;align-items:center;gap:8px;padding:8px 18px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;color:#fff;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                {{ auth()->user()->firstname ?? auth()->user()->name }}
            </a>
        @else
            <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;color:rgba(255,255,255,0.8);font-size:13px;font-weight:600;text-decoration:none;transition:color 0.15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.8)'">เข้าสู่ระบบ</a>
            <a href="{{ route('txec.register') }}" class="btn-register">สมัครสมาชิก</a>
        @endauth
    </div>

    <!-- Hamburger -->
    <button class="hamburger" id="hamburger" aria-label="เมนู" onclick="toggleMenu()">
        <span></span><span></span><span></span>
    </button>
</nav>
