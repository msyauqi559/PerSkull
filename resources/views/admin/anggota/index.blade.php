@extends('layouts.admin')

@section('title', 'Kelola Anggota - PerSkull')
@section('page_title', 'Kelola Anggota')

@section('content')
<!-- Header & Filter Row -->
<div class="admin-page-header">
    <!-- Search Bar -->
    <form action="{{ route('admin.anggota.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 520px;">
        <div class="filter-search-box flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="filter-search-input" placeholder="Cari nama anggota, username, atau email...">
        </div>
        <button type="submit" class="btn-admin-primary px-3">Cari</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.anggota.index') }}" class="btn-admin-reset" title="Reset Pencarian" aria-label="Reset Pencarian">
                <i class="bi bi-x-lg"></i>
            </a>
        @endif
    </form>

    <div>
        <a href="{{ route('admin.anggota.create') }}" class="btn-admin-primary">
            <i class="bi bi-person-plus"></i>
            <span>Tambah Anggota Baru</span>
        </a>
    </div>
</div>

<!-- Table Container -->
<div class="admin-table-container">
    @if($anggotaList->isEmpty())
        <div class="admin-empty-state">
            <div class="admin-empty-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="admin-empty-title">Anggota Tidak Ditemukan</div>
            <p class="admin-empty-text">Tidak ada data anggota peminjam yang cocok dengan kata kunci pencarian.</p>
            <div class="mt-3">
                <a href="{{ route('admin.anggota.index') }}" class="btn-admin-outline">
                    Kembali ke Semua Anggota
                </a>
            </div>
        </div>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Anggota</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Pinjaman Aktif</th>
                        <th>Total Sirkulasi</th>
                        <th class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggotaList as $index => $a)
                        <tr>
                            <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $anggotaList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="admin-user-avatar" style="width: 34px; height: 34px; font-size: 13px;">
                                        {{ strtoupper(substr($a->NamaLengkap, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark lh-sm">{{ $a->NamaLengkap }}</div>
                                        <div class="small" style="font-size: 11px; color: var(--ps-warm-gray, #7C756C);">{{ $a->Username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $a->Email }}</span>
                            </td>
                            <td>
                                <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ Str::limit($a->Alamat, 40) }}</span>
                            </td>
                            <td>
                                @if($a->pinjaman_aktif_count > 0)
                                    <span class="admin-badge admin-badge-yellow">
                                        <span class="admin-badge-dot"></span> {{ $a->pinjaman_aktif_count }} Buku
                                    </span>
                                @else
                                    <span class="admin-badge admin-badge-neutral">0 Buku</span>
                                @endif
                            </td>
                            <td>
                                <span class="admin-badge admin-badge-neutral">
                                    {{ $a->peminjaman_count }}x
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.anggota.edit', $a->UserID) }}" class="admin-action-btn" title="Edit Anggota" aria-label="Edit Anggota">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.anggota.destroy', $a->UserID) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="admin-action-btn danger btn-trigger-delete" data-item-name="{{ $a->NamaLengkap }}" title="Hapus Anggota" aria-label="Hapus Anggota">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($anggotaList->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-color: var(--ps-sand, #E2D7C8) !important;">
                <span class="small" style="color: var(--ps-warm-gray, #7C756C);">
                    Menampilkan {{ $anggotaList->firstItem() }} - {{ $anggotaList->lastItem() }} dari {{ $anggotaList->total() }} anggota
                </span>
                <div class="pagination-perskull">
                    {{ $anggotaList->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
