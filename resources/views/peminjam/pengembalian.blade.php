@extends('layouts.peminjam')

@section('title', 'Pengembalian Buku - PerSkull')
@section('page_title', 'Pengembalian Buku')
@section('page_subtitle', 'Daftar buku perpustakaan yang sedang Anda pinjam beserta tanggal jatuh temponya.')

@section('content')

<div class="table-container-perskull">
    @if($daftarPinjaman->isEmpty())
        <div class="empty-state-box m-4">
            <div class="empty-state-icon">
                <i class="bi bi-check2-circle text-charcoal"></i>
            </div>
            <h4 class="fw-bold text-charcoal mb-1">Semua Buku Telah Dikembalikan</h4>
            <p class="text-warm-gray-dark small mb-3">Anda tidak memiliki tanggungan pinjaman buku saat ini. Anda dapat meminjam hingga maksimal 3 buku baru.</p>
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
                        <th>Tanggal Pinjam</th>
                        <th>Batas Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftarPinjaman as $index => $pinjam)
                        <tr>
                            <td class="text-warm-gray small">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 36px; height: 48px; border-color: var(--ps-sand) !important;">
                                        @if($pinjam->buku && $pinjam->buku->Cover && file_exists(public_path($pinjam->buku->Cover)))
                                            <img src="{{ asset($pinjam->buku->Cover) }}" alt="{{ $pinjam->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="lbc-placeholder ph-sand h-100 p-1">
                                                <i class="bi bi-book lbc-ph-icon" style="font-size: 14px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        @if($pinjam->buku)
                                            <a href="{{ route('public.buku.detail', $pinjam->buku->BukuID) }}" class="fw-bold text-charcoal text-decoration-none">{{ $pinjam->buku->Judul }}</a>
                                        @else
                                            <div class="fw-bold text-charcoal">Buku</div>
                                        @endif
                                        <div class="text-warm-gray small">{{ $pinjam->buku->Penulis ?? '-' }} &bull; {{ $pinjam->buku->Penerbit ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-warm-gray-dark small">{{ \Carbon\Carbon::parse($pinjam->TanggalPeminjaman)->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                <span class="small {{ $pinjam->is_terlambat ? 'text-danger fw-bold' : 'text-warm-gray-dark' }}">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                </span>
                                @if($pinjam->is_terlambat)
                                    <div class="small text-danger fw-semibold" style="font-size: 11px;">Terlambat {{ $pinjam->hari_terlambat }} hari</div>
                                @endif
                            </td>
                            <td>
                                @if($pinjam->is_terlambat)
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
                                    @if($pinjam->buku)
                                        <a href="{{ route('public.buku.detail', $pinjam->buku->BukuID) }}" class="btn-landing-outline py-1 px-2" style="font-size: 12.5px; white-space: nowrap;">
                                            Detail
                                        </a>
                                    @endif
                                    <form action="{{ route('peminjam.kembalikan', $pinjam->PeminjamanID) }}" method="POST"
                                          data-confirm-title="Kembalikan Buku?"
                                          data-confirm-text="Apakah Anda yakin ingin mengembalikan buku '{{ $pinjam->buku->Judul ?? 'buku ini' }}' sekarang?"
                                          data-confirm-btn="Ya, Kembalikan">
                                        @csrf
                                        <button type="submit" class="btn-landing-primary py-1 px-3" style="font-size: 12.5px; white-space: nowrap;">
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
