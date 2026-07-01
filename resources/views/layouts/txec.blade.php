<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')</title>
    <!-- Open Graph defaults (overrideable via @section('seo') in child views) -->
    <meta property="og:site_name" content="TXEC — Thailand Threat eXchange and Enhanced Cybersecurity">
    <meta property="og:locale" content="{{ app()->getLocale() === 'th' ? 'th_TH' : 'en_US' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')">
    <meta property="og:description" content="@yield('og_description', 'TXEC คือศูนย์กลางในการแบ่งปันข้อมูลภัยคุกคามทางไซเบอร์ให้กับทุกหน่วยงานและองค์กรในประเทศไทย')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.png'))">
    <meta property="og:image:secure_url" content="@yield('og_image', asset('images/og-default.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')">
    <meta name="twitter:description" content="@yield('og_description', 'TXEC คือศูนย์กลางในการแบ่งปันข้อมูลภัยคุกคามทางไซเบอร์ให้กับทุกหน่วยงานและองค์กรในประเทศไทย')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.png'))">
    @yield('seo')
    @php
        $currentRoute = Route::currentRouteName();
        $routeParams = Route::current() ? Route::current()->parameters() : [];
        if($currentRoute) {
            $thUrl = route($currentRoute, array_merge($routeParams, ['locale' => 'th']));
            $enUrl = route($currentRoute, array_merge($routeParams, ['locale' => 'en']));
        } else {
            $thUrl = url('/th');
            $enUrl = url('/en');
        }
    @endphp
    <link rel="alternate" hreflang="th" href="{{ $thUrl }}" />
    <link rel="alternate" hreflang="en" href="{{ $enUrl }}" />
    <link rel="alternate" hreflang="x-default" href="{{ $thUrl }}" />
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/txec-styles.css') }}?v=1.3">
    <link rel="stylesheet" href="{{ asset('css/txec/components.css') }}?v=1.5">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    @yield('styles')
    <!-- HubSpot Base Library -->
    <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/embed/v2.js"></script>
</head>
<body class="reveal-content">
    <div class="page-loader" id="pageLoader">
        <div class="spinner"></div>
    </div>

    <x-txec.navbar />
    <x-txec.mobile-nav />

    <main>
        @yield('content')
    </main>

    <x-txec.footer />

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="กลับไปด้านบน">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 15l-6-6-6 6"/></svg>
    </button>

    <script>
        // 1. Page Loader
        window.addEventListener('load', () => {
            const loader = document.getElementById('pageLoader');
            loader.classList.add('hidden');
        });

        // 2. Mobile Menu Toggle
        function toggleMenu() {
            const btn = document.getElementById('hamburger');
            const nav = document.getElementById('mobileNav');
            btn.classList.toggle('open');
            nav.classList.toggle('open');
            document.body.style.overflow = nav.classList.contains('open') ? 'hidden' : '';
        }
        document.querySelectorAll('#mobileNav a').forEach(a => {
            a.addEventListener('click', (e) => {
                // If it's a dropdown toggle (has next sibling .m-nav-sub)
                if (a.nextElementSibling && a.nextElementSibling.classList.contains('m-nav-sub')) {
                    return;
                }
                // Ignore # links
                if (a.getAttribute('href') === '#') {
                    return;
                }
                document.getElementById('hamburger').classList.remove('open');
                document.getElementById('mobileNav').classList.remove('open');
                document.body.style.overflow = '';
            });
        });

        // 3. Back to Top Logic
        const backToTopBtn = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // 4. Scroll Reveal Intersection Observer
        const revealOptions = { threshold: 0.15 };
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, revealOptions);

        // 5. Number Counter Logic
        const countObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const endValue = parseInt(target.getAttribute('data-count'));
                    let startValue = 0;
                    const duration = 2000;
                    const startTime = performance.now();

                    const animate = (currentTime) => {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const easeOut = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(easeOut * endValue);
                        target.innerText = current + (target.innerText.includes('+') ? '+' : '');
                        
                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        } else {
                            target.innerText = endValue + (target.hasAttribute('data-suffix') ? target.getAttribute('data-suffix') : '');
                        }
                    };
                    requestAnimationFrame(animate);
                    observer.unobserve(target);
                }
            });
        }, { threshold: 0.5 });

        // Initialize Observers
        document.addEventListener('DOMContentLoaded', () => {
            // Apply reveal to sections and cards
            const elementsToReveal = document.querySelectorAll('.section, .svc-card, .tx-benefit-card, .pkg-card, .tx-section-header');
            elementsToReveal.forEach(el => {
                el.classList.add('reveal');
                revealObserver.observe(el);
            });

            // Setup counter elements
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const text = counter.innerText;
                const match = text.match(/(\d+)/);
                if (match) {
                    counter.setAttribute('data-count', match[0]);
                    counter.setAttribute('data-suffix', text.replace(match[0], ''));
                    counter.innerText = '0';
                    countObserver.observe(counter);
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>
</html>
