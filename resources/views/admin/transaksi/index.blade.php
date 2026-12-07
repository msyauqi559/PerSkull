@extends('layouts.admin')

@section('title', 'Transaksi Peminjaman - PerSkull')
@section('page_title', 'Transaksi Sirkulasi')

@section('content')
@if(($jumlahMenunggu ?? 0) > 0 && request('status') !== 'Menunggu')
    <div class="admin-card mb-3" style="background-color: #F6E3C4; border-color: var(--ps-amber, #D88A22);">
        <div class="admin-card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 small fw-semibold text-charcoal">
                <i class="bi bi-hourglass-split" style="color: #8A5410;"></i>
                <span>Ada <strong>{{ $jumlahMenunggu }}</strong> pengajuan peminjaman menunggu konfirmasi Anda.</span>
            </div>
            <a href="{{ route('admin.transaksi.index', ['status' => 'Menunggu']) }}" class="btn-admin-primary py-1 px-3" style="height: 32px; font-size: 12.5px;">
                Tinjau Pengajuan
            </a>
        </div>
    </div>
@endif

<!-- Filter Box -->
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form action="{{ route('admin.transaksi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="filter-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" value="{{ request('q') }}" class="filter-search-input" placeholder="Cari nama peminjam atau buku...">
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <select name="status" class="filter-select-pill w-100" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="admin-input py-1" style="height: 42px;" title="Tanggal Mulai">
            </div>

            <div class="col-12 col-md-3 d-flex justify-content-md-end gap-2">
                <button type="submit" class="btn-admin-primary px-3">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'status', 'tgl_mulai', 'tgl_selesai', 'user_id']))
                    <a href="{{ route('admin.transaksi.index') }}" class="btn-admin-reset" title="Reset Filter" aria-label="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
                <a href="{{ route('admin.transaksi.create') }}" class="btn-admin-primary flex-shrink-0">
                    <i class="bi bi-plus-lg"></i>
                    <span>Pinjam Baru</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table Container -->
<div class="admin-table-container">
    @if($transaksiList->isEmpty())
        <div class="admin-empty-state">
            <div class="admin-empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <div class="admin-empty-title">Data Transaksi Tidak Ditemukan</div>
            <p class="admin-empty-text">Tidak ada data transaksi yang cocok dengan kriteria filter yang Anda gunakan.</p>
            <div class="mt-3">
                <a href="{{ route('admin.transaksi.index') }}" class="btn-admin-outline">
                    Kembali ke Semua Transaksi
                </a>
            </div>
        </div>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Anggota Peminjam</th>
                        <th>Buku Dipinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiList as $index => $t)
                        <tr>
                            <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $transaksiList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="admin-user-avatar" style="width: 30px; height: 30px; font-size: 11px;">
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
                                    <div class="rounded-2 overflow-hidden border flex-shrink-0" style="width: 28px; height: 38px; border-color: var(--ps-sand, #E2D7C8) !important;">
                                        @if($t->buku && $t->buku->Cover && file_exists(public_path($t->buku->Cover)))
                                            <img src="{{ asset($t->buku->Cover) }}" alt="{{ $t->buku->Judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100" style="background-color: var(--ps-cream-dark, #F2EADB); color: var(--ps-charcoal, #1F1F1D); font-size: 11px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark lh-sm mb-0.5">{{ Str::limit($t->buku->Judul ?? 'Buku Dihapus', 35) }}</div>
                                        <div class="small" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);">{{ $t->buku->Penulis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">
                                    {{ \Carbon\Carbon::parse($t->TanggalPeminjaman)->translatedFormat('d M Y') }}
                                </span>
                            </td>
                            <td>
                                <span class="small fw-semibold" style="color: {{ $t->is_terlambat ? '#A63A2B' : 'var(--ps-warm-gray-dark, #5F594F)' }};">
                                    {{ \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                </span>
                                @if($t->is_terlambat)
                                    <div class="small fw-bold" style="font-size: 11px; color: #A63A2B;">Terlambat {{ $t->hari_terlambat }} hari</div>
                                @endif
                            </td>
                            <td>
                                @if($t->StatusPeminjaman === 'Dikembalikan' && $t->TanggalPengembalian)
                                    <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ \Carbon\Carbon::parse($t->TanggalPengembalian)->translatedFormat('d M Y') }}</span>
                                @else
                                    <span class="small" style="color: var(--ps-warm-gray, #7C756C);">-</span>
                                @endif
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
                                              data-confirm-text="Setujui peminjaman '{{ $t->buku->Judul ?? 'buku ini' }}' oleh {{ $t->user->NamaLengkap ?? 'peminjam' }}?"
                                              data-confirm-btn="Ya, Setujui">
                                            @csrf
                                            <button type="submit" class="btn-admin-outline py-1 px-2" style="height: 32px; font-size: 12px; border-color: #2F6B45; color: #2F6B45;" title="Setujui Peminjaman" aria-label="Setujui Peminjaman">
                                                <i class="bi bi-check2"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.transaksi.tolak', $t->PeminjamanID) }}" method="POST" class="d-inline"
                                              data-confirm-title="Tolak Pengajuan?"
                                              data-confirm-text="Tolak pengajuan '{{ $t->buku->Judul ?? 'buku ini' }}' oleh {{ $t->user->NamaLengkap ?? 'peminjam' }}?"
                                              data-confirm-btn="Ya, Tolak">
                                            @csrf
                                            <button type="submit" class="btn-admin-outline py-1 px-2" style="height: 32px; font-size: 12px; border-color: #A63A2B; color: #A63A2B;" title="Tolak Pengajuan" aria-label="Tolak Pengajuan">
                                                <i class="bi bi-x"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif($t->StatusPeminjaman === 'Dipinjam')
                                    <form action="{{ route('admin.transaksi.kembalikan', $t->PeminjamanID) }}" method="POST" class="d-inline"
                                          data-confirm-title="Konfirmasi Pengembalian"
                                          data-confirm-text="Tandai '{{ $t->buku->Judul ?? 'buku ini' }}' sebagai sudah dikembalikan oleh {{ $t->user->NamaLengkap ?? 'peminjam' }}?"
                                          data-confirm-btn="Ya, Kembalikan">
                                        @csrf
                                        <button type="submit" class="btn-admin-outline py-1 px-3" style="height: 32px; font-size: 12px;" title="Tandai Dikembalikan" aria-label="Tandai Dikembalikan">
                                            <i class="bi bi-check2-circle" style="color: var(--ps-green, #2F6B45);"></i> Kembali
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

        @if($transaksiList->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-color: var(--ps-sand, #E2D7C8) !important;">
                <span class="small" style="color: var(--ps-warm-gray, #7C756C);">
                    Menampilkan {{ $transaksiList->firstItem() }} - {{ $transaksiList->lastItem() }} dari {{ $transaksiList->total() }} transaksi
                </span>
                <div class="pagination-perskull">
                    {{ $transaksiList->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
