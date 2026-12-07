<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin - PerSkull')</title>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Bootstrap 5.3.3 CSS (Versi Terkunci) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons 1.11.3 (Versi Terkunci) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Tema PerSkull & Gaya Khusus Admin -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

    <div class="admin-layout">
        <!-- Sidebar Admin Desktop (>= 992px) -->
        <aside class="admin-sidebar d-none d-lg-flex">
            <!-- Brand Box -->
            <div class="sidebar-brand-box">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                    <div class="sidebar-logo-circle">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="sidebar-logo-text">Per<span class="logo-skull">Skull</span></span>
                        <span class="sidebar-logo-subtitle">Admin Sirkulasi</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="sidebar-nav-container">
                <div class="sidebar-group-title">Menu Utama</div>
                
                <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-group-title">Katalog & Pustaka</div>

                <a class="sidebar-link {{ request()->routeIs('admin.buku*') ? 'active' : '' }}" href="{{ route('admin.buku.index') }}">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Data Buku</span>
                </a>

                <a class="sidebar-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori Buku</span>
                </a>

                <div class="sidebar-group-title">Sirkulasi & Pengguna</div>

                <a class="sidebar-link {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transaksi Peminjaman</span>
                    @if(($jumlahMenungguAdmin ?? 0) > 0)
                        <span class="sidebar-nav-badge" aria-label="{{ $jumlahMenungguAdmin }} pengajuan menunggu">{{ $jumlahMenungguAdmin }}</span>
                    @endif
                </a>

                <a class="sidebar-link {{ request()->routeIs('admin.anggota*') ? 'active' : '' }}" href="{{ route('admin.anggota.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Kelola Anggota</span>
                </a>

                <div class="sidebar-group-title">Laporan</div>

                <a class="sidebar-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Generate Laporan</span>
                </a>
            </div>

            <!-- Sidebar Footer (Keluar / Logout) -->
            <div class="sidebar-footer-box">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout-btn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Offcanvas Sidebar Mobile (< 992px) -->
        <div class="offcanvas offcanvas-start admin-offcanvas d-lg-none" tabindex="-1" id="adminSidebarMobile" aria-labelledby="adminSidebarMobileLabel">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                    <div class="sidebar-logo-circle" style="width: 36px; height: 36px; font-size: 16px;">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="sidebar-logo-text" style="font-size: 16px;">Per<span class="logo-skull">Skull</span></span>
                        <span class="sidebar-logo-subtitle">Admin Sirkulasi</span>
                    </div>
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                <div class="sidebar-nav-container">
                    <div class="sidebar-group-title">Menu Utama</div>
                    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2"></i>
                        <span>Dashboard</span>
                    </a>

                    <div class="sidebar-group-title">Katalog & Pustaka</div>
                    <a class="sidebar-link {{ request()->routeIs('admin.buku*') ? 'active' : '' }}" href="{{ route('admin.buku.index') }}">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Data Buku</span>
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori Buku</span>
                    </a>

                    <div class="sidebar-group-title">Sirkulasi & Pengguna</div>
                    <a class="sidebar-link {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Transaksi Peminjaman</span>
                        @if(($jumlahMenungguAdmin ?? 0) > 0)
                            <span class="sidebar-nav-badge" aria-label="{{ $jumlahMenungguAdmin }} pengajuan menunggu">{{ $jumlahMenungguAdmin }}</span>
                        @endif
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.anggota*') ? 'active' : '' }}" href="{{ route('admin.anggota.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Kelola Anggota</span>
                    </a>

                    <div class="sidebar-group-title">Laporan</div>
                    <a class="sidebar-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Generate Laporan</span>
                    </a>
                </div>

                <div class="sidebar-footer-box">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="admin-main">
            <!-- Header Topbar Sticky -->
            <header class="admin-header">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-admin-outline d-lg-none p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile" aria-label="Toggle navigation">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="page-topbar-title">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('breadcrumb')
                            <nav class="admin-breadcrumb d-none d-sm-flex">
                                @yield('breadcrumb')
                            </nav>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    @if(($jumlahMenungguAdmin ?? 0) > 0)
                        <a href="{{ route('admin.transaksi.index', ['status' => 'Menunggu']) }}" class="admin-pending-pill d-none d-sm-inline-flex">
                            <i class="bi bi-bell-fill" style="color: #8A5410;" aria-hidden="true"></i>
                            <span>{{ $jumlahMenungguAdmin }} Pengajuan Menunggu</span>
                        </a>
                    @endif
                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <div class="admin-user-pill" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                            <div class="admin-user-avatar">
                                {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'A', 0, 1)) }}
                            </div>
                            <div class="d-none d-md-flex flex-column text-start me-1">
                                <span class="fw-bold text-dark lh-1" style="font-size: 13px;">{{ auth()->user()->NamaLengkap }}</span>
                                <span class="fw-medium mt-0.5" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);">Administrator</span>
                            </div>
                            <i class="bi bi-chevron-down" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 py-2" style="border-radius: 14px; min-width: 220px; border-color: var(--ps-sand, #E2D7C8) !important;">
                            <li class="px-3 py-2 border-bottom" style="border-color: var(--ps-sand, #E2D7C8) !important;">
                                <div class="fw-bold text-dark small">{{ auth()->user()->NamaLengkap }}</div>
                                <div class="text-secondary small text-truncate">{{ auth()->user()->Email ?? auth()->user()->Username }}</div>
                            </li>
                            <li class="pt-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item small py-2 d-flex align-items-center gap-2" style="color: #A63A2B;">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-3 p-md-4 flex-grow-1">
                <x-flash />
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="admin-footer">
                <div>PerSkull Perpustakaan &copy; {{ date('Y') }} - Panel Administrasi Sirkulasi</div>
                <div style="font-size: 12px; color: var(--ps-warm-gray, #7C756C);">Sistem Desain Warm Dashboard</div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle (Versi Terkunci) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    @include('partials.swal-script')

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-trigger-delete').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var form = this.closest('form');
                var itemName = this.getAttribute('data-item-name') || 'data ini';
                window.perskullConfirm(
                    'Konfirmasi Penghapusan',
                    'Apakah Anda yakin ingin menghapus "' + itemName + '"? Tindakan ini tidak dapat dibatalkan.',
                    'Hapus',
                    true
                ).then(function(result) {
                    if (result && result.isConfirmed && form) {
                        form.submit();
                    }
                });
            });
        });

        // Close mobile offcanvas on link click
        document.querySelectorAll('#adminSidebarMobile .sidebar-link').forEach(function (link) {
            link.addEventListener('click', function () {
                const offcanvasEl = document.getElementById('adminSidebarMobile');
                if (offcanvasEl) {
                    const inst = bootstrap.Offcanvas.getInstance(offcanvasEl);
                    if (inst) inst.hide();
                }
            });
        });
    });
    </script>
    @stack('scripts')
</body>
</html>
