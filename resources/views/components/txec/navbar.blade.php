<nav class="navbar">
    <a class="nav-logo" href="{{ route('txec.index') }}">
        <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo">
    </a>

    <ul class="nav-links">
        <li class="{{ Request::routeIs('txec.index') ? 'active' : '' }}"><a href="{{ route('txec.index') }}">หน้าแรก</a></li>

        <li class="has-dropdown {{ Request::routeIs('txec.about') ? 'active' : '' }}">
            <a href="{{ route('txec.about') }}">เกี่ยวกับเรา</a>
            <div class="dropdown-menu">
                <a href="{{ url('/about#what') }}"><span class="dd-dot"></span>TXEC คืออะไร</a>
                <a href="{{ url('/about#vision') }}"><span class="dd-dot"></span>Vision</a>
                <a href="{{ url('/about#mission') }}"><span class="dd-dot"></span>Mission</a>
                <hr>
                <a href="{{ url('/about#team') }}"><span class="dd-dot teal"></span>ทีมงาน</a>
                <a href="{{ url('/about#partners') }}"><span class="dd-dot teal"></span>Partner</a>
            </div>
        </li>

        <li class="has-dropdown {{ Request::routeIs('txec.services') ? 'active' : '' }}">
            <a href="{{ route('txec.services') }}">บริการของเรา</a>
            <div class="dropdown-menu">
                <a href="{{ url('/services#base') }}"><span class="dd-dot teal"></span>บริการพื้นฐาน (ฟรี)</a>
                <a href="{{ url('/services#s1') }}"><span class="dd-dot"></span>Step 1 — Intelligence & Protection</a>
                <a href="{{ url('/services#s2') }}"><span class="dd-dot"></span>Step 2 — Active Defense</a>
                <hr>
                <a href="{{ url('/services#s3') }}"><span class="dd-dot red"></span>Step 3 — Full Response</a>
            </div>
        </li>

        <li class="has-dropdown {{ Request::routeIs('txec.packages') ? 'active' : '' }}">
            <a href="{{ route('txec.packages') }}">สมาชิก</a>
            <div class="dropdown-menu">
                <a href="{{ url('/packages#benefits') }}"><span class="dd-dot"></span>สิทธิประโยชน์ (Benefit)</a>
                <a href="{{ url('/packages#packages') }}"><span class="dd-dot red"></span>แพ็คเกจ (Package)</a>
            </div>
        </li>

        <li><a href="{{ url('/about#contact') }}">ติดต่อเรา</a></li>
    </ul>

    <div class="nav-actions">
        <a href="{{ route('txec.register') }}" class="btn-register">สมัครสมาชิก</a>
    </div>

    <!-- Hamburger -->
    <button class="hamburger" id="hamburger" aria-label="เมนู" onclick="toggleMenu()">
        <span></span><span></span><span></span>
    </button>
</nav>
