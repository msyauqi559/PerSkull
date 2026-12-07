<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PerSkull - Perpustakaan Digital SMK Negeri 1')</title>

    <!-- Progressive Enhancement: Tambah class 'js' segera sebelum render -->
    <script>
        document.documentElement.classList.add('js');
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reduced-motion');
        }
    </script>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Bootstrap 5.3.3 CSS (Versi Terkunci) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons 1.11.3 (Versi Terkunci) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Variabel & Tema PerSkull -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">

    <!-- CSS Khusus Landing Page Warm Dashboard -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="landing-body">

    <!-- Bilah Progres Gulir Tipis Amber -->
    <div id="scroll-progress" class="landing-scroll-progress" aria-hidden="true"></div>

    <!-- 1. NAVBAR Melayang Bentuk Pil -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main id="mainLandingContent">
        @yield('content')
    </main>

    <!-- 9. FOOTER (Charcoal) -->
    @include('partials.footer', ['showWatermark' => true])

    <!-- Bootstrap 5.3.3 JS Bundle (Versi Terkunci) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>

    <!-- GSAP 3.12.5 & ScrollTrigger (Versi Terkunci via CDNJS) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <!-- JS Khusus Landing Page -->
    <script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>

