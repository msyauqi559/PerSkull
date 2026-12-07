<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PerSkull - Perpustakaan Digital Sekolah')</title>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Bootstrap 5.3.3 CSS (Versi Terkunci) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons 1.11.3 (Versi Terkunci) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Variabel & Tema PerSkull (Satu Sumber Gaya) -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Melayang Bentuk Pil Bersama -->
    @include('partials.navbar')

    <!-- Konten Utama Halaman Publik -->
    <main class="page-content-offset flex-grow-1">
        <div class="container">
            <x-flash />
            @yield('content')
        </div>
    </main>

    <!-- Footer Charcoal Bersama -->
    @include('partials.footer')

    <!-- Bootstrap 5.3.3 JS Bundle (Versi Terkunci) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    @include('partials.swal-script')
    @stack('scripts')
</body>
</html>
