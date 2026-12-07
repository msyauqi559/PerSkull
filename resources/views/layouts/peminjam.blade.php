<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Area Anggota - PerSkull')</title>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Bootstrap 5.3.3 CSS (Versi Terkunci) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons 1.11.3 (Versi Terkunci) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Variabel & Gaya Khusus Area Peminjam -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">
    <link rel="stylesheet" href="{{ asset('css/peminjam.css') }}">
</head>
<body class="peminjam-body">

    <div class="peminjam-shell">
        <!-- Sidebar Kiri Desktop (>= 992px) -->
        <aside class="peminjam-sidebar d-none d-lg-flex" aria-label="Sidebar Anggota">
            <div class="peminjam-brand-box">
                <a href="{{ route('peminjam.beranda') }}" class="peminjam-brand-link">
                    <span class="peminjam-brand-icon" aria-hidden="true">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="peminjam-brand-text">Per<span>Skull</span></span>
                        <span class="peminjam-brand-sub">Portal Anggota</span>
                    </div>
                </a>
            </div>

            <nav class="peminjam-nav-container" aria-label="Navigasi Peminjam">
                <div class="peminjam-nav-group-label">Menu Utama</div>
                <a href="{{ route('peminjam.beranda') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.beranda') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.beranda') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-house-door" aria-hidden="true"></i>
                    <span>Beranda Saya</span>
                </a>

                <div class="peminjam-nav-group-label">Pustaka & Sirkulasi</div>
                <a href="{{ route('public.katalog') }}"
                   class="peminjam-nav-link {{ request()->routeIs('public.katalog*') || request()->routeIs('public.buku*') ? 'active' : '' }}"
                   {!! (request()->routeIs('public.katalog*') || request()->routeIs('public.buku*')) ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-book" aria-hidden="true"></i>
                    <span>Katalog</span>
                </a>

                <a href="{{ route('peminjam.pengajuan') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.pengajuan*') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.pengajuan*') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                    <span>Pengajuan</span>
                    @if(($jumlahPengajuanMenunggu ?? 0) > 0)
                        <span class="peminjam-nav-badge">{{ $jumlahPengajuanMenunggu }}</span>
                    @endif
                </a>

                <a href="{{ route('peminjam.pengembalian') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.pengembalian') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.pengembalian') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-arrow-return-left" aria-hidden="true"></i>
                    <span>Pengembalian</span>
                    @if(($jumlahPinjamanAktif ?? 0) > 0)
                        <span class="peminjam-nav-badge {{ ($adaTerlambat ?? false) ? 'is-danger' : '' }}">
                            {{ $jumlahPinjamanAktif }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('peminjam.riwayat') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.riwayat') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.riwayat') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    <span>Riwayat</span>
                </a>

                <a href="{{ route('peminjam.koleksi') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.koleksi') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.koleksi') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-bookmark" aria-hidden="true"></i>
                    <span>Koleksi Saya</span>
                </a>
            </nav>

            <div class="peminjam-sidebar-footer">
                @auth
                    <div class="peminjam-user-box">
                        <div class="peminjam-user-avatar" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'P', 0, 1)) }}
                        </div>
                        <div class="peminjam-user-meta">
                            <div class="peminjam-user-name">{{ auth()->user()->NamaLengkap }}</div>
                            <div class="peminjam-user-handle">{{ auth()->user()->Username }}</div>
                        </div>
                    </div>
                @endauth
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="peminjam-logout-btn">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Latar & Drawer Navigasi Mobile (< 992px) -->
        <div class="peminjam-drawer-backdrop d-lg-none" id="peminjamDrawerBackdrop" hidden></div>
        <aside class="peminjam-drawer d-lg-none" id="peminjamDrawer" role="dialog" aria-modal="true" aria-label="Menu Navigasi Anggota" hidden>
            <div class="peminjam-brand-box d-flex align-items-center justify-content-between">
                <a href="{{ route('peminjam.beranda') }}" class="peminjam-brand-link">
                    <span class="peminjam-brand-icon" aria-hidden="true">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="peminjam-brand-text">Per<span>Skull</span></span>
                        <span class="peminjam-brand-sub">Portal Anggota</span>
                    </div>
                </a>
                <button type="button" class="peminjam-drawer-close" id="peminjamDrawerClose" aria-label="Tutup Menu">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="peminjam-nav-container" aria-label="Navigasi Peminjam Mobile">
                <div class="peminjam-nav-group-label">Menu Utama</div>
                <a href="{{ route('peminjam.beranda') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.beranda') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.beranda') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-house-door" aria-hidden="true"></i>
                    <span>Beranda Saya</span>
                </a>

                <div class="peminjam-nav-group-label">Pustaka & Sirkulasi</div>
                <a href="{{ route('public.katalog') }}"
                   class="peminjam-nav-link {{ request()->routeIs('public.katalog*') || request()->routeIs('public.buku*') ? 'active' : '' }}"
                   {!! (request()->routeIs('public.katalog*') || request()->routeIs('public.buku*')) ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-book" aria-hidden="true"></i>
                    <span>Katalog</span>
                </a>

                <a href="{{ route('peminjam.pengajuan') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.pengajuan*') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.pengajuan*') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                    <span>Pengajuan</span>
                    @if(($jumlahPengajuanMenunggu ?? 0) > 0)
                        <span class="peminjam-nav-badge">{{ $jumlahPengajuanMenunggu }}</span>
                    @endif
                </a>

                <a href="{{ route('peminjam.pengembalian') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.pengembalian') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.pengembalian') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-arrow-return-left" aria-hidden="true"></i>
                    <span>Pengembalian</span>
                    @if(($jumlahPinjamanAktif ?? 0) > 0)
                        <span class="peminjam-nav-badge {{ ($adaTerlambat ?? false) ? 'is-danger' : '' }}">
                            {{ $jumlahPinjamanAktif }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('peminjam.riwayat') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.riwayat') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.riwayat') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    <span>Riwayat</span>
                </a>

                <a href="{{ route('peminjam.koleksi') }}"
                   class="peminjam-nav-link {{ request()->routeIs('peminjam.koleksi') ? 'active' : '' }}"
                   {!! request()->routeIs('peminjam.koleksi') ? 'aria-current="page"' : '' !!}>
                    <i class="bi bi-bookmark" aria-hidden="true"></i>
                    <span>Koleksi Saya</span>
                </a>
            </nav>

            <div class="peminjam-sidebar-footer">
                @auth
                    <div class="peminjam-user-box">
                        <div class="peminjam-user-avatar" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'P', 0, 1)) }}
                        </div>
                        <div class="peminjam-user-meta">
                            <div class="peminjam-user-name">{{ auth()->user()->NamaLengkap }}</div>
                            <div class="peminjam-user-handle">{{ auth()->user()->Username }}</div>
                        </div>
                    </div>
                @endauth
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="peminjam-logout-btn">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama Peminjam -->
        <div class="peminjam-main">
            <header class="peminjam-topbar">
                <div class="peminjam-topbar-left">
                    <button type="button"
                            class="peminjam-menu-toggle d-lg-none"
                            id="peminjamDrawerOpen"
                            aria-label="Buka Menu Navigasi"
                            aria-expanded="false"
                            aria-controls="peminjamDrawer">
                        <i class="bi bi-list" aria-hidden="true"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="peminjam-topbar-title">@yield('page_title', 'Beranda Saya')</h1>
                        @hasSection('page_subtitle')
                            <p class="peminjam-topbar-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>
            </header>

            <main class="peminjam-content">
                <x-flash />
                @yield('content')
            </main>

            <footer class="peminjam-footer">
                <span>PerSkull Perpustakaan Sekolah &copy; {{ date('Y') }}</span>
                <span>{{ config('perskull.sekolah.nama', 'SMK Negeri 1') }}</span>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle (Versi Terkunci) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    @include('partials.swal-script')

    <script>
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                var openBtn = document.getElementById('peminjamDrawerOpen');
                var closeBtn = document.getElementById('peminjamDrawerClose');
                var drawer = document.getElementById('peminjamDrawer');
                var backdrop = document.getElementById('peminjamDrawerBackdrop');
                if (!openBtn || !drawer || !backdrop) return;

                function getFocusable() {
                    return Array.prototype.slice.call(
                        drawer.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
                    );
                }

                function openDrawer() {
                    drawer.removeAttribute('hidden');
                    backdrop.removeAttribute('hidden');
                    openBtn.setAttribute('aria-expanded', 'true');
                    document.body.style.overflow = 'hidden';
                    if (closeBtn) closeBtn.focus();
                }

                function closeDrawer(restoreFocus) {
                    if (drawer.hasAttribute('hidden')) return;
                    drawer.setAttribute('hidden', '');
                    backdrop.setAttribute('hidden', '');
                    openBtn.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                    if (restoreFocus) openBtn.focus();
                }

                openBtn.addEventListener('click', openDrawer);
                if (closeBtn) closeBtn.addEventListener('click', function() { closeDrawer(true); });
                backdrop.addEventListener('click', function() { closeDrawer(true); });

                drawer.querySelectorAll('.peminjam-nav-link').forEach(function(link) {
                    link.addEventListener('click', function() { closeDrawer(false); });
                });

                document.addEventListener('keydown', function(e) {
                    if (drawer.hasAttribute('hidden')) return;
                    if (e.key === 'Escape') {
                        e.preventDefault();
                        closeDrawer(true);
                        return;
                    }
                    if (e.key === 'Tab') {
                        var focusable = getFocusable();
                        if (!focusable.length) return;
                        var first = focusable[0];
                        var last = focusable[focusable.length - 1];
                        if (e.shiftKey && document.activeElement === first) {
                            e.preventDefault();
                            last.focus();
                        } else if (!e.shiftKey && document.activeElement === last) {
                            e.preventDefault();
                            first.focus();
                        }
                    }
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
