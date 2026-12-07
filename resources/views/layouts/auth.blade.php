<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi - PerSkull')</title>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!-- Bootstrap 5.3.3 CSS & Bootstrap Icons 1.11.3 (Locked CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Stylesheets PerSkull -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body @yield('body-class')">

    <!-- Container Toast Notifikasi Global (Non-blocking) -->
    <div id="authToastContainer" class="auth-toast-container" aria-live="assertive" aria-atomic="true"></div>

    <!-- Data Flash Server untuk Toast JS -->
    @if(session('success'))
        <div id="flashSuccessData" data-message="{{ session('success') }}" style="display:none;"></div>
    @endif
    @if(session('error'))
        <div id="flashErrorData" data-message="{{ session('error') }}" style="display:none;"></div>
    @endif
    @if(session('info'))
        <div id="flashInfoData" data-message="{{ session('info') }}" style="display:none;"></div>
    @endif
    @if($errors->any())
        <div id="flashValidationErrors" data-count="{{ $errors->count() }}" data-message="{{ $errors->first() }}" style="display:none;"></div>
    @endif

    @unless(View::hasSection('hide_global_header'))
        <!-- Header Global Tipis (Khusus Halaman Non-Split seperti /admin/login) -->
        <header class="auth-header">
            <div class="auth-header-inner">
                <a href="{{ route('public.beranda') }}" class="auth-brand" aria-label="Beranda PerSkull">
                    <span class="auth-brand-icon">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <span class="auth-brand-text">
                        <span class="auth-brand-text-per">Per</span><span class="auth-brand-text-skull">Skull</span>
                    </span>
                </a>

                <a href="{{ route('public.beranda') }}" class="auth-back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>
    @endunless

    <!-- Konten Utama Auth -->
    <main class="auth-main" id="authMain">
        @yield('content')
    </main>

    <!-- Footer Tipis Baris Bawah -->
    <footer class="auth-footer">
        <div class="auth-footer-inner">
            <span>&copy; {{ date('Y') }} PerSkull Perpustakaan Sekolah. Seluruh hak cipta dilindungi.</span>
            <span class="auth-footer-credit">Tugas Uji Kompetensi Keahlian SMK Jurusan RPL</span>
        </div>
    </footer>

    <!-- Bootstrap JS & Skrip Auth Khusus -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <script src="{{ asset('js/auth.js') }}" defer></script>
</body>
</html>
