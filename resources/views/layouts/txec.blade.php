<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/txec-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/txec/components.css') }}">
    @yield('styles')
</head>
<body>

    <x-txec.navbar />
    <x-txec.mobile-nav />

    <main>
        @yield('content')
    </main>

    <x-txec.footer />

    <script>
        function toggleMenu() {
            const btn = document.getElementById('hamburger');
            const nav = document.getElementById('mobileNav');
            btn.classList.toggle('open');
            nav.classList.toggle('open');
            document.body.style.overflow = nav.classList.contains('open') ? 'hidden' : '';
        }
        // Close mobile nav on link click
        document.querySelectorAll('#mobileNav a').forEach(a => {
            a.addEventListener('click', () => {
                document.getElementById('hamburger').classList.remove('open');
                document.getElementById('mobileNav').classList.remove('open');
                document.body.style.overflow = '';
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
