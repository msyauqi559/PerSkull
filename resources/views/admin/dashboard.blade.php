@extends('layouts.admin')

@section('title', 'Dashboard - PerSkull')
@section('page_title', 'Dashboard')

@section('content')
<!-- Hero Banner Administrator -->
<div class="admin-hero-banner mb-4">
    <div class="row align-items-center g-3">
        <div class="col-12 col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="admin-role-badge">
                    <i class="bi bi-shield-lock-fill"></i> Panel Administrator
                </span>
                <span class="admin-date-badge d-none d-sm-inline-flex">
                    <i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <h2 class="admin-hero-title">Halo, {{ auth()->user()->NamaLengkap }}</h2>
            <p class="admin-hero-subtitle">
                Kelola sirkulasi buku, verifikasi pengembalian, dan pantau aktivitas perpustakaan sekolah.
            </p>
        </div>
        <div class="col-12 col-lg-5 d-flex justify-content-lg-end gap-2 flex-wrap">
            <a href="{{ route('admin.buku.create') }}" class="btn-admin-primary">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Buku</span>
            </a>
            <a href="{{ route('admin.transaksi.create') }}" class="btn-admin-outline">
                <i class="bi bi-arrow-left-right"></i>
                <span>Peminjaman Baru</span>
            </a>
        </div>
    </div>
</div>

<!-- Grid 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Total Buku -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Total Koleksi</span>
                <div class="admin-stat-icon-circle admin-stat-icon-green">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
            </div>
            <div class="admin-stat-middle">
                <div class="admin-stat-value">{{ $totalBuku }}</div>
                <span class="admin-stat-unit">Judul</span>
            </div>
            <div class="admin-stat-bottom">
                <span class="admin-stat-caption">Koleksi buku terdaftar</span>
                <a href="{{ route('admin.buku.index') }}" class="admin-stat-link">
                    <span>Kelola</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Sedang Dipinjam -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Sedang Dipinjam</span>
                <div class="admin-stat-icon-circle admin-stat-icon-amber">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="admin-stat-middle">
                <div class="admin-stat-value">{{ $totalSedangDipinjam }}</div>
                <span class="admin-stat-unit">Buku</span>
            </div>
            <div class="admin-stat-bottom">
                <span class="admin-stat-caption">
                    @if(($totalMenunggu ?? 0) > 0)
                        <a href="{{ route('admin.transaksi.index', ['status' => 'Menunggu']) }}" class="text-decoration-none fw-bold" style="color: #8A5410;">{{ $totalMenunggu }} pengajuan baru</a>
                    @else
                        Buku dalam sirkulasi
                    @endif
                </span>
                <a href="{{ route('admin.transaksi.index', ['status' => 'Dipinjam']) }}" class="admin-stat-link">
                    <span>Lihat</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Anggota -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Total Anggota</span>
                <div class="admin-stat-icon-circle admin-stat-icon-cream">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="admin-stat-middle">
                <div class="admin-stat-value">{{ $totalAnggota }}</div>
                <span class="admin-stat-unit">Siswa</span>
            </div>
            <div class="admin-stat-bottom">
                <span class="admin-stat-caption">Peminjam aktif terdaftar</span>
                <a href="{{ route('admin.anggota.index') }}" class="admin-stat-link">
                    <span>Kelola</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Terlambat -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Jatuh Tempo</span>
                <div class="admin-stat-icon-circle admin-stat-icon-red">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
            </div>
            <div class="admin-stat-middle">
                <div class="admin-stat-value {{ $totalTerlambat > 0 ? 'danger' : '' }}">{{ $totalTerlambat }}</div>
                <span class="admin-stat-unit">Transaksi</span>
            </div>
            <div class="admin-stat-bottom">
                <span class="admin-stat-caption">Perlu pengembalian</span>
                <a href="{{ route('admin.transaksi.index', ['status' => 'Terlambat']) }}" class="admin-stat-link">
                    <span>Tinjau</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Dua Panel: Transaksi Terbaru & Buku Terpopuler -->
<div class="row g-4 align-items-start">
    <!-- Panel Kiri: Transaksi Peminjaman Terbaru (2/3) -->
    <div class="col-12 col-xl-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Transaksi Peminjaman Terbaru</h2>
                    <p class="admin-card-subtitle">Daftar sirkulasi peminjaman buku terakhir.</p>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="btn-admin-panel-link">
                    <span>Semua Transaksi</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($transaksiTerbaru->isEmpty())
                <div class="admin-empty-state m-3">
                    <div class="admin-empty-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="admin-empty-title">Belum Ada Sirkulasi Peminjaman</div>
                    <p class="admin-empty-text">Peminjaman mandiri siswa atau transaksi sirkulasi baru akan tercatat di sini.</p>
                    <div class="mt-3">
                        <a href="{{ route('admin.transaksi.create') }}" class="btn-admin-primary btn-sm px-3 py-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>Buat Transaksi Baru</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $t)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="admin-user-avatar" style="width: 28px; height: 28px; font-size: 11px;">
                                                {{ strtoupper(substr($t->user->NamaLengkap ?? 'P', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark lh-sm">{{ $t->user->NamaLengkap ?? 'Peminjam' }}</div>
                                                <div class="small" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);">{{ $t->user->Username ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 26px; height: 35px; border-color: var(--ps-sand, #E2D7C8) !important;">
                                                @if($t->buku && $t->buku->Cover && file_exists(public_path($t->buku->Cover)))
                                                    <img src="{{ asset($t->buku->Cover) }}" alt="{{ $t->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center h-100" style="background-color: var(--ps-cream-dark, #F2EADB); color: var(--ps-charcoal, #1F1F1D); font-size: 11px;">
                                                        <i class="bi bi-book"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="fw-semibold text-dark lh-sm">{{ Str::limit($t->buku->Judul ?? 'Buku', 32) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">
                                            {{ \Carbon\Carbon::parse($t->TanggalPeminjaman)->translatedFormat('d M Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($t->StatusPeminjaman === 'Menunggu')
                                            <span class="admin-badge admin-badge-neutral">
                                                <span class="admin-badge-dot"></span> Menunggu
                                            </span>
                                        @elseif($t->StatusPeminjaman === 'Ditolak')
                                            <span class="admin-badge admin-badge-red">
                                                <span class="admin-badge-dot"></span> Ditolak
                                            </span>
                                        @elseif($t->StatusPeminjaman === 'Dipinjam')
                                            @if($t->is_terlambat)
                                                <span class="admin-badge admin-badge-red">
                                                    <span class="admin-badge-dot"></span> Terlambat
                                                </span>
                                            @else
                                                <span class="admin-badge admin-badge-yellow">
                                                    <span class="admin-badge-dot"></span> Dipinjam
                                                </span>
                                            @endif
                                        @else
                                            <span class="admin-badge admin-badge-green">
                                                <span class="admin-badge-dot"></span> Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($t->StatusPeminjaman === 'Menunggu')
                                            <div class="d-inline-flex gap-1">
                                                <form action="{{ route('admin.transaksi.setujui', $t->PeminjamanID) }}" method="POST" class="d-inline"
                                                      data-confirm-title="Setujui Pengajuan?"
                                                      data-confirm-text="Setujui peminjaman '{{ addslashes($t->buku->Judul ?? 'ini') }}'?"
                                                      data-confirm-btn="Ya, Setujui">
                                                    @csrf
                                                    <button type="submit" class="admin-action-btn" title="Setujui Pengajuan" aria-label="Setujui Pengajuan">
                                                        <i class="bi bi-check-lg" style="color: #2F6B45;"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.transaksi.tolak', $t->PeminjamanID) }}" method="POST" class="d-inline"
                                                      data-confirm-title="Tolak Pengajuan?"
                                                      data-confirm-text="Tolak pengajuan '{{ addslashes($t->buku->Judul ?? 'ini') }}'?"
                                                      data-confirm-btn="Ya, Tolak">
                                                    @csrf
                                                    <button type="submit" class="admin-action-btn danger" title="Tolak Pengajuan" aria-label="Tolak Pengajuan">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif($t->StatusPeminjaman === 'Dipinjam')
                                            <form action="{{ route('admin.transaksi.kembalikan', $t->PeminjamanID) }}" method="POST" class="d-inline"
                                                  data-confirm-title="Konfirmasi Pengembalian"
                                                  data-confirm-text="Tandai buku '{{ addslashes($t->buku->Judul ?? 'ini') }}' telah dikembalikan oleh peminjam?"
                                                  data-confirm-btn="Ya, Selesai">
                                                @csrf
                                                <button type="submit" class="admin-action-btn" title="Tandai Dikembalikan" aria-label="Tandai Dikembalikan">
                                                    <i class="bi bi-check2-circle" style="color: var(--ps-green, #2F6B45);"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="small" style="color: var(--ps-warm-gray, #7C756C);">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Panel Kanan: Buku Terpopuler (1/3) -->
    <div class="col-12 col-xl-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Buku Terpopuler</h2>
                    <p class="admin-card-subtitle">Paling sering dipinjam siswa.</p>
                </div>
                <a href="{{ route('admin.buku.index') }}" class="btn-admin-panel-link">
                    <span>Semua Buku</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="admin-card-body p-3">
                @if($bukuPopuler->isEmpty())
                    <div class="admin-empty-state">
                        <div class="admin-empty-icon">
                            <i class="bi bi-journal-bookmark"></i>
                        </div>
                        <div class="admin-empty-title">Belum ada buku yang dipinjam.</div>
                        <p class="admin-empty-text">Buku yang paling sering dipinjam siswa akan otomatis masuk dalam daftar peringkat ini.</p>
                        <div class="mt-3">
                            <a href="{{ route('admin.buku.index') }}" class="btn-admin-outline btn-sm px-3 py-2">
                                <i class="bi bi-book"></i>
                                <span>Lihat Koleksi Buku</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach($bukuPopuler as $index => $bp)
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 gap-2 flex-wrap flex-sm-nowrap" style="background-color: var(--ps-cream, #FAF6EE); border: 1.5px solid var(--ps-sand, #E2D7C8); overflow: hidden;">
                                <div class="d-flex align-items-center gap-2" style="min-width: 0; flex: 1 1 0%; overflow: hidden;">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 fw-bold flex-shrink-0" style="width: 26px; height: 26px; background-color: #FFFFFF; border: 1px solid var(--ps-sand, #E2D7C8); font-size: 11px; color: var(--ps-charcoal, #1F1F1D);">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 32px; height: 44px; border-color: var(--ps-sand, #E2D7C8) !important;">
                                        @if($bp->Cover && file_exists(public_path($bp->Cover)))
                                            <img src="{{ asset($bp->Cover) }}" alt="{{ $bp->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100" style="background-color: var(--ps-cream-dark, #F2EADB); color: var(--ps-charcoal, #1F1F1D); font-size: 12px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div style="min-width: 0; flex: 1 1 0%; overflow: hidden;">
                                        <div class="fw-bold text-dark text-truncate" style="font-size: 13px;" title="{{ $bp->Judul }}">
                                            {{ $bp->Judul }}
                                        </div>
                                        <div class="small text-truncate" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);" title="{{ $bp->Penulis }}">
                                            {{ $bp->Penulis }}
                                        </div>
                                    </div>
                                </div>
                                <span class="admin-badge admin-badge-yellow flex-shrink-0" style="white-space: nowrap; font-size: 11px;">
                                    {{ $bp->peminjaman_count ?? $bp->total_dipinjam ?? 0 }} peminjaman
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
