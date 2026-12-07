@extends('layouts.peminjam')

@section('title', 'Pengajuan Peminjaman - PerSkull')
@section('page_title', 'Pengajuan Peminjaman')
@section('page_subtitle', 'Daftar pengajuan peminjaman buku yang sedang menunggu konfirmasi petugas perpustakaan.')

@section('content')
<div class="table-container-perskull">
    @if($daftarPengajuan->isEmpty())
        <div class="empty-state-box m-4">
            <div class="empty-state-icon">
                <i class="bi bi-hourglass-split text-charcoal"></i>
            </div>
            <h4 class="fw-bold text-charcoal mb-1">Belum Ada Pengajuan</h4>
            <p class="text-warm-gray-dark small mb-3">Anda tidak memiliki pengajuan peminjaman yang menunggu konfirmasi. Jelajahi katalog untuk mengajukan peminjaman baru.</p>
            <a href="{{ route('public.katalog') }}" class="btn-landing-primary">
                Buka Katalog Buku
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-perskull">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul Buku & Penulis</th>
                        <th>Rencana Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftarPengajuan as $index => $ajuan)
                        <tr>
                            <td class="text-warm-gray small">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 36px; height: 48px; border-color: var(--ps-sand) !important;">
                                        @if($ajuan->buku && $ajuan->buku->Cover && file_exists(public_path($ajuan->buku->Cover)))
                                            <img src="{{ asset($ajuan->buku->Cover) }}" alt="{{ $ajuan->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="lbc-placeholder ph-sand h-100 p-1">
                                                <i class="bi bi-book lbc-ph-icon" style="font-size: 14px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        @if($ajuan->buku)
                                            <a href="{{ route('public.buku.detail', $ajuan->buku->BukuID) }}" class="fw-bold text-charcoal text-decoration-none">{{ $ajuan->buku->Judul }}</a>
                                        @else
                                            <div class="fw-bold text-charcoal">Buku</div>
                                        @endif
                                        <div class="text-warm-gray small">{{ $ajuan->buku->Penulis ?? '-' }} &bull; {{ $ajuan->buku->Penerbit ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($ajuan->TanggalPeminjaman)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($ajuan->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                @if($ajuan->StatusPeminjaman === 'Menunggu')
                                    <span class="badge-perskull" style="background-color: #F2EADB; color: #5F594F;">
                                        <span class="badge-dot"></span> Menunggu Konfirmasi
                                    </span>
                                @else
                                    <span class="badge-perskull badge-perskull-red">
                                        <span class="badge-dot"></span> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if($ajuan->buku)
                                        <a href="{{ route('public.buku.detail', $ajuan->buku->BukuID) }}" class="btn-landing-outline py-1 px-2" style="font-size: 12.5px; white-space: nowrap;">
                                            Detail
                                        </a>
                                    @endif
                                    @if($ajuan->StatusPeminjaman === 'Menunggu')
                                        <form action="{{ route('peminjam.pengajuan.batal', $ajuan->PeminjamanID) }}" method="POST"
                                              data-confirm-title="Batalkan Pengajuan?"
                                              data-confirm-text="Batalkan pengajuan peminjaman '{{ $ajuan->buku->Judul ?? 'buku ini' }}'?"
                                              data-confirm-btn="Ya, Batalkan">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-landing-outline py-1 px-2" style="font-size: 12.5px; white-space: nowrap; color: #A63A2B; border-color: #A63A2B;">
                                                <i class="bi bi-x-lg"></i> Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="small text-warm-gray ms-1">Ditolak</span>
                                    @endif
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

