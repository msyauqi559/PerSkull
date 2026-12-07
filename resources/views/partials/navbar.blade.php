<!-- Navbar Melayang Bentuk Pil (Komponen Bersama PerSkull) -->
<header class="landing-nav-wrapper" id="landingHeader">
    <nav class="landing-pill-navbar" id="landingNav" aria-label="Navigasi Utama">
        <!-- Brand Logo -->
        <a href="{{ route('public.beranda') }}" class="landing-nav-brand">
            <span class="landing-brand-icon" aria-hidden="true">
                <i class="bi bi-book-half"></i>
            </span>
            <span class="landing-brand-text">Per<span class="text-amber">Skull</span></span>
        </a>

        <!-- Nav Links Desktop: gulir satu halaman berurutan -->
        @php
            $isLanding = request()->routeIs('public.beranda');
            $isCatalog = request()->routeIs('public.katalog*') || request()->routeIs('public.buku*');
        @endphp
        <ul class="landing-nav-links d-none d-lg-flex">
            <li>
                <a href="{{ url('/#beranda') }}" data-spy="beranda" class="landing-link {{ $isLanding ? 'active' : '' }}" {!! $isLanding ? 'aria-current="location"' : '' !!}>
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ url('/#koleksi') }}" data-spy="koleksi" class="landing-link">
                    Koleksi
                </a>
            </li>
            <li>
                <a href="{{ url('/#panduan') }}" data-spy="panduan" class="landing-link">
                    Panduan
                </a>
            </li>
            <li>
                <a href="{{ url('/#tentang') }}" data-spy="tentang" class="landing-link">
                    Tentang
                </a>
            </li>
            <li>
                <a href="{{ url('/#kontak') }}" data-spy="kontak" class="landing-link">
                    Kontak
                </a>
            </li>
        </ul>

        <!-- Auth Actions + Tautan Halaman Katalog Penuh -->
        <div class="landing-nav-actions d-none d-lg-flex align-items-center gap-2">
            <a href="{{ route('public.katalog') }}" class="landing-nav-catalog {{ $isCatalog ? 'is-active' : '' }}" {!! $isCatalog ? 'aria-current="page"' : '' !!}>
                <i class="bi bi-grid" aria-hidden="true"></i>
                <span>Katalog</span>
            </a>
            <span class="landing-nav-sep" aria-hidden="true"></span>
            @auth
                @if(auth()->user()->isPeminjam())
                    <div class="nav-user-dropdown" id="navUserDropdown">
                        <button class="nav-user-pill-btn"
                                type="button"
                                id="navUserMenuBtn"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="navUserMenu">
                            <span class="user-avatar-circle-sm" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'P', 0, 1)) }}
                            </span>
                            <span class="user-pill-name">{{ auth()->user()->NamaLengkap }}</span>
                            <i class="bi bi-chevron-down nav-user-caret" aria-hidden="true"></i>
                        </button>
                        <div class="nav-user-menu" id="navUserMenu" role="menu" aria-labelledby="navUserMenuBtn" hidden>
                            <div class="nav-user-menu-header">
                                <div class="nav-user-menu-role">Anggota Peminjam</div>
                                <div class="nav-user-menu-fullname">{{ auth()->user()->NamaLengkap }}</div>
                            </div>
                            <a class="nav-user-menu-item {{ request()->routeIs('peminjam.pengembalian') ? 'is-active' : '' }}" href="{{ route('peminjam.pengembalian') }}" role="menuitem" tabindex="-1">
                                <i class="bi bi-arrow-return-left" aria-hidden="true"></i>
                                <span>Pengembalian</span>
                            </a>
                            <a class="nav-user-menu-item {{ request()->routeIs('peminjam.riwayat') ? 'is-active' : '' }}" href="{{ route('peminjam.riwayat') }}" role="menuitem" tabindex="-1">
                                <i class="bi bi-clock-history" aria-hidden="true"></i>
                                <span>Riwayat</span>
                            </a>
                            <a class="nav-user-menu-item {{ request()->routeIs('peminjam.koleksi') ? 'is-active' : '' }}" href="{{ route('peminjam.koleksi') }}" role="menuitem" tabindex="-1">
                                <i class="bi bi-bookmark" aria-hidden="true"></i>
                                <span>Koleksi Saya</span>
                            </a>
                            <div class="nav-user-menu-divider" role="separator"></div>
                            <a class="nav-user-menu-item {{ request()->routeIs('peminjam.beranda') ? 'is-active' : '' }}" href="{{ route('peminjam.beranda') }}" role="menuitem" tabindex="-1">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                <span>Dasbor Saya</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="nav-user-menu-item nav-user-menu-logout" role="menuitem" tabindex="-1">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-landing-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn-landing-primary">Daftar</a>
            @endauth
        </div>

        <!-- Mobile Menu Toggle Button -->
        <button class="landing-mobile-toggle d-lg-none" type="button" id="mobileMenuOpen" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobileMenuOverlay">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
    </nav>
</header>

<!-- Mobile Navigation Overlay -->
<div class="landing-mobile-overlay" id="mobileMenuOverlay" aria-hidden="true">
    <div class="landing-mobile-overlay-header">
        <a href="{{ route('public.beranda') }}" class="landing-nav-brand">
            <span class="landing-brand-icon" aria-hidden="true">
                <i class="bi bi-book-half"></i>
            </span>
            <span class="landing-brand-text">Per<span class="text-amber">Skull</span></span>
        </a>
        <button class="landing-mobile-close" type="button" id="mobileMenuClose" aria-label="Tutup Menu Navigasi">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
    <div class="landing-mobile-overlay-body">
        <ul class="landing-mobile-links">
            <li><a href="{{ url('/#beranda') }}" data-spy="beranda" class="mobile-nav-item">Beranda</a></li>
            <li><a href="{{ url('/#koleksi') }}" data-spy="koleksi" class="mobile-nav-item">Koleksi Terbaru</a></li>
            <li><a href="{{ url('/#panduan') }}" data-spy="panduan" class="mobile-nav-item">Panduan</a></li>
            <li><a href="{{ url('/#tentang') }}" data-spy="tentang" class="mobile-nav-item">Tentang</a></li>
            <li><a href="{{ url('/#kontak') }}" data-spy="kontak" class="mobile-nav-item">Kontak</a></li>
            <li class="pt-2"><a href="{{ route('public.katalog') }}" class="mobile-nav-item text-amber-dark"><i class="bi bi-grid me-2" aria-hidden="true"></i>Katalog Lengkap</a></li>
        </ul>

        <div class="landing-mobile-actions pt-4 border-top mt-4">
            @auth
                @if(auth()->user()->isPeminjam())
                    <div class="d-flex align-items-center gap-2 mb-3 px-1">
                        <span class="user-avatar-circle-sm" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'P', 0, 1)) }}
                        </span>
                        <span class="fw-bold text-charcoal">{{ auth()->user()->NamaLengkap }}</span>
                    </div>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <a href="{{ route('peminjam.pengembalian') }}" class="btn-landing-outline w-100 text-start">Pengembalian</a>
                        <a href="{{ route('peminjam.riwayat') }}" class="btn-landing-outline w-100 text-start">Riwayat</a>
                        <a href="{{ route('peminjam.koleksi') }}" class="btn-landing-outline w-100 text-start">Koleksi Saya</a>
                        <a href="{{ route('peminjam.beranda') }}" class="btn-landing-primary w-100 text-center">Dasbor Saya</a>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-landing-outline w-100 text-center">Keluar</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-landing-outline w-100 text-center mb-2">Masuk</a>
                <a href="{{ route('register') }}" class="btn-landing-primary w-100 text-center">Daftar</a>
            @endauth
        </div>
    </div>
</div>

<script>
    (function() {
        function setupMobileNav() {
            var openBtn = document.getElementById('mobileMenuOpen');
            var closeBtn = document.getElementById('mobileMenuClose');
            var overlay = document.getElementById('mobileMenuOverlay');

            function closeOverlay() {
                if (!overlay) return;
                overlay.classList.remove('active');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
            }

            if (openBtn && overlay && !openBtn.dataset.navBound) {
                openBtn.dataset.navBound = 'true';
                openBtn.addEventListener('click', function() {
                    overlay.classList.add('active');
                    overlay.setAttribute('aria-hidden', 'false');
                    openBtn.setAttribute('aria-expanded', 'true');
                    document.body.style.overflow = 'hidden';
                    if (closeBtn) closeBtn.focus();
                });
            }
            if (closeBtn && overlay && !closeBtn.dataset.navBound) {
                closeBtn.dataset.navBound = 'true';
                closeBtn.addEventListener('click', function() {
                    closeOverlay();
                    if (openBtn) openBtn.focus();
                });
            }
            if (overlay && !overlay.dataset.navBound) {
                overlay.dataset.navBound = 'true';
                overlay.querySelectorAll('.mobile-nav-item, a').forEach(function(link) {
                    link.addEventListener('click', closeOverlay);
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && overlay.classList.contains('active')) {
                        closeOverlay();
                        if (openBtn) openBtn.focus();
                    }
                });
            }
        }

        function setupUserDropdown() {
            var wrap = document.getElementById('navUserDropdown');
            var btn = document.getElementById('navUserMenuBtn');
            var menu = document.getElementById('navUserMenu');
            if (!wrap || !btn || !menu || btn.dataset.dropdownBound) return;

            btn.dataset.dropdownBound = 'true';
            var items = Array.prototype.slice.call(menu.querySelectorAll('[role="menuitem"]'));

            function isOpen() {
                return !menu.hasAttribute('hidden');
            }

            function openMenu(focusIndex) {
                menu.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                if (typeof focusIndex === 'number' && items[focusIndex]) {
                    items[focusIndex].focus();
                }
            }

            function closeMenu(returnFocus) {
                if (!isOpen()) return;
                menu.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                if (returnFocus) {
                    btn.focus();
                }
            }

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (isOpen()) {
                    closeMenu(false);
                } else {
                    openMenu();
                }
            });

            btn.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openMenu(0);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    openMenu(items.length - 1);
                } else if (e.key === 'Escape') {
                    closeMenu(true);
                }
            });

            menu.addEventListener('keydown', function(e) {
                var idx = items.indexOf(document.activeElement);
                if (e.key === 'Escape') {
                    e.preventDefault();
                    closeMenu(true);
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    var next = (idx + 1) % items.length;
                    items[next].focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    var prev = (idx - 1 + items.length) % items.length;
                    items[prev].focus();
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    if (items[0]) items[0].focus();
                } else if (e.key === 'End') {
                    e.preventDefault();
                    if (items[items.length - 1]) items[items.length - 1].focus();
                } else if (e.key === 'Tab') {
                    closeMenu(false);
                }
            });

            document.addEventListener('click', function(e) {
                if (isOpen() && !wrap.contains(e.target)) {
                    closeMenu(false);
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isOpen()) {
                    e.preventDefault();
                    closeMenu(true);
                }
            });
        }

        function initNav() {
            setupMobileNav();
            setupUserDropdown();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNav);
        } else {
            initNav();
        }
    })();
</script>
