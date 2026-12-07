@extends('layouts.peminjam')

@section('title', 'Beranda Saya - PerSkull')
@section('page_title', 'Beranda Saya')
@section('page_subtitle', 'Ringkasan aktivitas pinjaman, jatuh tempo, dan koleksi pribadi Anda.')

@section('content')
<!-- Sambutan Anggota (Hero Card Peminjam) -->
<div class="card-perskull mb-4" style="border-radius: 20px; border: 1.5px solid var(--ps-sand, #E2D7C8); background-color: #FFFFFF; box-shadow: 0 2px 8px rgba(31, 31, 29, 0.03);">
    <div class="card-perskull-body p-4 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width: 0;">
            <div class="user-avatar-circle" style="width: 52px; height: 52px; font-size: 20px; font-weight: 800; background-color: var(--ps-amber-light, #F6E3C4); color: var(--ps-amber-dark, #8A5410); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                {{ strtoupper(substr(auth()->user()->NamaLengkap ?? 'P', 0, 1)) }}
            </div>
            <div style="min-width: 0;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="fw-bolder text-charcoal mb-0 font-display" style="letter-spacing: -0.015em;">Halo, {{ auth()->user()->NamaLengkap }}</h3>
                    <span class="badge-perskull badge-perskull-green" style="font-size: 11px;">
                        <i class="bi bi-patch-check-fill me-1"></i> Anggota Aktif
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 text-warm-gray small">
                    <span><i class="bi bi-at"></i>{{ auth()->user()->Username }}</span>
                    @if(auth()->user()->Email)
                        <span>&bull;</span>
                        <span><i class="bi bi-envelope me-1"></i>{{ auth()->user()->Email }}</span>
                    @endif
                    <span class="badge-perskull bg-cream text-charcoal border ms-sm-1" style="font-size: 11px;">
                        <i class="bi bi-clock-history text-amber me-1"></i> Maks. 3 Buku &bull; Maks. 3 Hari
                    </span>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap flex-sm-nowrap flex-shrink-0">
            <a href="{{ route('public.katalog') }}" class="btn-landing-primary" style="white-space: nowrap; font-size: 13.5px; padding: 8px 16px;">
                <i class="bi bi-search"></i> Cari Buku
            </a>
            <a href="{{ route('peminjam.pengajuan') }}" class="btn-landing-outline" style="white-space: nowrap; font-size: 13.5px; padding: 8px 16px;">
                <i class="bi bi-hourglass-split"></i> Pengajuan @if(($jumlahMenunggu ?? 0) > 0) ({{ $jumlahMenunggu }}) @endif
            </a>
            <a href="{{ route('peminjam.pengembalian') }}" class="btn-landing-outline" style="white-space: nowrap; font-size: 13.5px; padding: 8px 16px;">
                <i class="bi bi-arrow-return-left"></i> Pengembalian
            </a>
        </div>
    </div>
</div>

@if($jumlahTerlambat > 0)
    <div class="alert d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert" style="background-color: #F8DDD7; border: 1.5px solid #A63A2B; color: #A63A2B; border-radius: 14px;">
        <div class="d-flex align-items-center gap-2 small fw-semibold">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span>Anda memiliki {{ $jumlahTerlambat }} pinjaman yang melewati batas kembali (Terlambat). Pengajuan pinjaman baru diblokir sementara hingga buku dikembalikan.</span>
        </div>
        <a href="{{ route('peminjam.pengembalian') }}" class="btn-landing-outline py-1 px-3" style="font-size: 12.5px; color: #A63A2B; border-color: #A63A2B; background: #FFFFFF;">
            Kembalikan Sekarang
        </a>
    </div>
@endif

<!-- Baris 4 Kartu Statistik Anggota Modern -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Pinjaman Aktif -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-perskull">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-card-label">PINJAMAN AKTIF</span>
                <div class="stat-card-icon-box stat-card-icon-yellow">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <div class="stat-card-value">{{ $pinjamanAktif->count() }}</div>
                <span class="fs-6 text-warm-gray fw-semibold">/ 3 Buku</span>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 mt-2 border-top border-dashed">
                <span class="text-warm-gray small">Batas maksimal kuota</span>
                <a href="{{ route('peminjam.pengembalian') }}" class="small fw-bold text-charcoal text-decoration-none">Lihat &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Pinjaman Terlambat -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-perskull">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-card-label">PINJAMAN TERLAMBAT</span>
                <div class="stat-card-icon-box stat-card-icon-red">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <div class="stat-card-value" style="color: {{ $jumlahTerlambat > 0 ? 'var(--ps-status-red)' : 'var(--ps-text)' }};">
                    {{ $jumlahTerlambat }}
                </div>
                <span class="fs-6 text-warm-gray fw-semibold">Buku</span>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 mt-2 border-top border-dashed">
                <span class="text-warm-gray small">Perlu pengembalian</span>
                <a href="{{ route('peminjam.pengembalian') }}" class="small fw-bold text-charcoal text-decoration-none">Tinjau &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Riwayat -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-perskull">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-card-label">TOTAL RIWAYAT</span>
                <div class="stat-card-icon-box stat-card-icon-blue">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <div class="stat-card-value">{{ $totalPinjamSemua }}</div>
                <span class="fs-6 text-warm-gray fw-semibold">Transaksi</span>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 mt-2 border-top border-dashed">
                <span class="text-warm-gray small">Buku pernah dipinjam</span>
                <a href="{{ route('peminjam.riwayat') }}" class="small fw-bold text-charcoal text-decoration-none">Riwayat &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Koleksi Saya -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-perskull">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-card-label">KOLEKSI SAYA</span>
                <div class="stat-card-icon-box stat-card-icon-green">
                    <i class="bi bi-bookmark-star"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <div class="stat-card-value">{{ $totalKoleksi }}</div>
                <span class="fs-6 text-warm-gray fw-semibold">Favorit</span>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 mt-2 border-top border-dashed">
                <span class="text-warm-gray small">Koleksi tersimpan</span>
                <a href="{{ route('peminjam.koleksi') }}" class="small fw-bold text-charcoal text-decoration-none">Buka &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- Buku Sedang Dipinjam -->
<div class="table-container-perskull mb-4">
    <div class="card-perskull-header">
        <div>
            <h5 class="fw-bold mb-0 text-charcoal">Buku yang Sedang Anda Pinjam</h5>
            <small class="text-warm-gray">Daftar buku yang harus dikembalikan sebelum batas jatuh tempo.</small>
        </div>
        <a href="{{ route('peminjam.pengembalian') }}" class="btn-landing-outline py-1 px-3" style="font-size: 13px;">
            Kelola Pengembalian <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if($pinjamanAktif->isEmpty())
        <div class="empty-state-box m-4">
            <div class="empty-state-icon">
                <i class="bi bi-check-circle text-charcoal"></i>
            </div>
            <h5 class="fw-bold text-charcoal mb-1">Tidak Ada Pinjaman Aktif</h5>
            <p class="text-warm-gray-dark small mb-3">Anda tidak memiliki tanggungan peminjaman buku saat ini. Silakan jelajahi katalog.</p>
            <a href="{{ route('public.katalog') }}" class="btn-landing-primary">
                Jelajahi Katalog Buku
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-perskull">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pinjamanAktif as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 36px; height: 48px; border-color: var(--ps-sand) !important;">
                                        @if($item->buku && $item->buku->Cover && file_exists(public_path($item->buku->Cover)))
                                            <img src="{{ asset($item->buku->Cover) }}" alt="{{ $item->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="lbc-placeholder ph-sand h-100 p-1">
                                                <i class="bi bi-book lbc-ph-icon" style="font-size: 14px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        @if($item->buku)
                                            <a href="{{ route('public.buku.detail', $item->buku->BukuID) }}" class="fw-bold text-charcoal text-decoration-none">{{ $item->buku->Judul }}</a>
                                        @else
                                            <div class="fw-bold text-charcoal">Buku</div>
                                        @endif
                                        <div class="text-warm-gray small">{{ $item->buku->Penulis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($item->TanggalPeminjaman)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                <span class="small {{ $item->is_terlambat ? 'text-danger fw-bold' : 'text-warm-gray-dark' }}">
                                    {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                </span>
                                @if($item->is_terlambat)
                                    <div class="small text-danger fw-semibold" style="font-size: 11px;">Terlambat {{ $item->hari_terlambat }} hari</div>
                                @endif
                            </td>
                            <td>
                                @if($item->is_terlambat)
                                    <span class="badge-perskull badge-perskull-red">
                                        <span class="badge-dot"></span> Terlambat
                                    </span>
                                @else
                                    <span class="badge-perskull badge-perskull-yellow">
                                        <span class="badge-dot"></span> Dipinjam
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if($item->buku)
                                        <a href="{{ route('public.buku.detail', $item->buku->BukuID) }}" class="btn-landing-outline py-1 px-2" style="font-size: 12.5px; white-space: nowrap;">
                                            Detail
                                        </a>
                                    @endif
                                    <form action="{{ route('peminjam.kembalikan', $item->PeminjamanID) }}" method="POST"
                                          data-confirm-title="Kembalikan Buku?"
                                          data-confirm-text="Apakah Anda yakin ingin mengembalikan buku '{{ $item->buku->Judul ?? 'Buku' }}' sekarang?"
                                          data-confirm-btn="Ya, Kembalikan">
                                        @csrf
                                        <button type="submit" class="btn-landing-outline py-1 px-3" style="font-size: 12.5px; white-space: nowrap;">
                                            <i class="bi bi-box-arrow-in-left me-1"></i> Kembalikan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
