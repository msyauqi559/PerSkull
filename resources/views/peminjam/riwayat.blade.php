@extends('layouts.peminjam')

@section('title', 'Riwayat Peminjaman - PerSkull')
@section('page_title', 'Riwayat Peminjaman')
@section('page_subtitle', 'Catatan seluruh transaksi peminjaman buku yang pernah Anda lakukan di perpustakaan.')

@section('content')

<!-- Filter Pencarian Berbentuk Pil -->
<div class="card-perskull mb-4">
    <div class="card-perskull-body py-3">
        <form action="{{ route('peminjam.riwayat') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-lg-7 col-md-6">
                <div class="search-box-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul buku dalam riwayat...">
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <div class="filter-select-wrapper">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                        <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 d-flex gap-2">
                <button type="submit" class="btn-landing-primary flex-grow-1" style="font-size: 13px; padding: 8px 16px;">Filter</button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('peminjam.riwayat') }}" class="btn-landing-outline text-charcoal px-3 py-1" style="font-size: 13px;" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="table-container-perskull">
    @if($riwayatList->isEmpty())
        <div class="empty-state-box m-4">
            <div class="empty-state-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <h5 class="fw-bold text-charcoal mb-1">Belum Ada Riwayat</h5>
            <p class="text-warm-gray-dark small mb-0">Belum ada catatan peminjaman yang cocok dengan filter yang Anda gunakan.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-perskull">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul Buku & Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Dikembalikan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayatList as $index => $r)
                        <tr>
                            <td class="text-warm-gray small">{{ $riwayatList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 36px; height: 48px; border-color: var(--ps-sand) !important;">
                                        @if($r->buku && $r->buku->Cover && file_exists(public_path($r->buku->Cover)))
                                            <img src="{{ asset($r->buku->Cover) }}" alt="{{ $r->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="lbc-placeholder ph-sand h-100 p-1">
                                                <i class="bi bi-book lbc-ph-icon" style="font-size: 14px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        @if($r->buku)
                                            <a href="{{ route('public.buku.detail', $r->buku->BukuID) }}" class="fw-bold text-charcoal text-decoration-none">{{ $r->buku->Judul }}</a>
                                        @else
                                            <div class="fw-bold text-charcoal">Buku Dihapus</div>
                                        @endif
                                        <div class="text-warm-gray small">{{ $r->buku->Penulis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($r->TanggalPeminjaman)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($r->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                @if($r->StatusPeminjaman === 'Dikembalikan' && $r->TanggalPengembalian)
                                    <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($r->TanggalPengembalian)->translatedFormat('d M Y') }}</span>
                                @else
                                    <span class="text-warm-gray small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($r->StatusPeminjaman === 'Menunggu')
                                    <span class="badge-perskull" style="background-color: #F2EADB; color: #5F594F;">
                                        <span class="badge-dot"></span> Menunggu
                                    </span>
                                @elseif($r->StatusPeminjaman === 'Ditolak')
                                    <span class="badge-perskull badge-perskull-red">
                                        <span class="badge-dot"></span> Ditolak
                                    </span>
                                @elseif($r->StatusPeminjaman === 'Dikembalikan')
                                    <span class="badge-perskull badge-perskull-green">
                                        <span class="badge-dot"></span> Dikembalikan
                                    </span>
                                @elseif($r->is_terlambat)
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
                                @if($r->buku)
                                    <a href="{{ route('public.buku.detail', $r->buku->BukuID) }}" class="btn-landing-outline py-1 px-3" style="font-size: 12.5px; white-space: nowrap;">
                                        Detail
                                    </a>
                                @else
                                    <span class="small text-warm-gray">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($riwayatList->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $riwayatList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>
@endsection
