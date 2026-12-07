@extends('layouts.admin')

@section('title', 'Generate Laporan - PerSkull')
@section('page_title', 'Generate Laporan')

@section('content')
<!-- Filter Parameter Box -->
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Parameter Dokumen Laporan</h2>
            <p class="admin-card-subtitle">Pilih jenis laporan dan rentang tanggal untuk pratinjau dan cetak dokumen resmi.</p>
        </div>
    </div>
    <div class="admin-card-body py-3">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="admin-label">Jenis Laporan</label>
                <select name="jenis" class="filter-select-pill w-100" id="jenisLaporan">
                    <option value="peminjaman" {{ $jenis === 'peminjaman' ? 'selected' : '' }}>Seluruh Peminjaman</option>
                    <option value="pengembalian" {{ $jenis === 'pengembalian' ? 'selected' : '' }}>Buku yang Dikembalikan</option>
                    <option value="terlambat" {{ $jenis === 'terlambat' ? 'selected' : '' }}>Pinjaman Terlambat</option>
                    <option value="buku_populer" {{ $jenis === 'buku_populer' ? 'selected' : '' }}>Buku Terpopuler</option>
                    <option value="anggota" {{ $jenis === 'anggota' ? 'selected' : '' }}>Daftar Anggota</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="admin-label">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" value="{{ $tglMulai }}" class="admin-input" style="height: 42px;">
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label class="admin-label">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" value="{{ $tglSelesai }}" class="admin-input" style="height: 42px;">
            </div>
            <div class="col-12 col-sm-6 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn-admin-primary flex-grow-1">
                    <i class="bi bi-filter"></i> Tampilkan
                </button>
                <a href="{{ route('admin.laporan.cetak', ['jenis' => $jenis, 'tgl_mulai' => $tglMulai, 'tgl_selesai' => $tglSelesai]) }}" target="_blank" class="btn-admin-outline flex-shrink-0">
                    <i class="bi bi-printer"></i> Cetak
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Pratinjau Tabel Laporan -->
<div class="admin-table-container">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title d-flex align-items-center gap-2">
                <span>Pratinjau Data: {{ ucfirst(str_replace('_', ' ', $jenis)) }}</span>
                <span class="admin-badge admin-badge-neutral">{{ count($dataLaporan) }} Baris</span>
            </h2>
        </div>
        <small class="small" style="color: var(--ps-warm-gray, #7C756C);">
            Periode: {{ \Carbon\Carbon::parse($tglMulai)->translatedFormat('d M Y') }} s.d. {{ \Carbon\Carbon::parse($tglSelesai)->translatedFormat('d M Y') }}
        </small>
    </div>

    @if($dataLaporan->isEmpty())
        <div class="admin-empty-state">
            <div class="admin-empty-icon">
                <i class="bi bi-file-earmark-x"></i>
            </div>
            <div class="admin-empty-title">Tidak Ada Data untuk Laporan Ini</div>
            <p class="admin-empty-text">Tidak ada data pada periode ini.</p>
        </div>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    @if($jenis === 'buku_populer')
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Kategori</th>
                            <th class="text-center" style="width: 140px;">Frekuensi Pinjam</th>
                        </tr>
                    @elseif($jenis === 'anggota')
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th class="text-center" style="width: 140px;">Total Riwayat</th>
                        </tr>
                    @else
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Anggota Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    @endif
                </thead>
                <tbody>
                    @foreach($dataLaporan as $index => $item)
                        @if($jenis === 'buku_populer')
                            <tr>
                                <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $index + 1 }}</td>
                                <td><span class="fw-bold text-dark">{{ $item->Judul }}</span></td>
                                <td><span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $item->Penulis }}</span></td>
                                <td><span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $item->Penerbit }} ({{ $item->TahunTerbit }})</span></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($item->kategoribuku as $kat)
                                            <span class="admin-badge admin-badge-neutral">{{ $kat->NamaKategori }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="admin-badge admin-badge-yellow">{{ $item->total_dipinjam }}x Dipinjam</span>
                                </td>
                            </tr>
                        @elseif($jenis === 'anggota')
                            <tr>
                                <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $index + 1 }}</td>
                                <td><span class="fw-bold text-dark">{{ $item->NamaLengkap }}</span></td>
                                <td><span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $item->Username }}</span></td>
                                <td><span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $item->Email }}</span></td>
                                <td><span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $item->Alamat }}</span></td>
                                <td class="text-center">
                                    <span class="admin-badge admin-badge-neutral">{{ $item->peminjaman_count }}x Pinjam</span>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark lh-sm">{{ $item->user->NamaLengkap ?? 'Peminjam' }}</div>
                                    <div class="small" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);">{{ $item->user->Username ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $item->buku->Judul ?? 'Buku Dihapus' }}</span>
                                </td>
                                <td>
                                    <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ \Carbon\Carbon::parse($item->TanggalPeminjaman)->translatedFormat('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="small fw-semibold" style="color: {{ $item->is_terlambat ? '#A63A2B' : 'var(--ps-warm-gray-dark, #5F594F)' }};">
                                        {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->StatusPeminjaman === 'Dikembalikan' && $item->TanggalPengembalian)
                                        <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ \Carbon\Carbon::parse($item->TanggalPengembalian)->translatedFormat('d M Y') }}</span>
                                    @else
                                        <span class="small" style="color: var(--ps-warm-gray, #7C756C);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->StatusPeminjaman === 'Menunggu')
                                        <span class="admin-badge admin-badge-neutral">
                                            <span class="admin-badge-dot"></span> Menunggu
                                        </span>
                                    @elseif($item->StatusPeminjaman === 'Ditolak')
                                        <span class="admin-badge admin-badge-red">
                                            <span class="admin-badge-dot"></span> Ditolak
                                        </span>
                                    @elseif($item->StatusPeminjaman === 'Dikembalikan')
                                        <span class="admin-badge admin-badge-green">
                                            <span class="admin-badge-dot"></span> Dikembalikan
                                        </span>
                                    @elseif($item->is_terlambat)
                                        <span class="admin-badge admin-badge-red">
                                            <span class="admin-badge-dot"></span> Terlambat ({{ $item->hari_terlambat }} hari)
                                        </span>
                                    @else
                                        <span class="admin-badge admin-badge-yellow">
                                            <span class="admin-badge-dot"></span> Dipinjam
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
