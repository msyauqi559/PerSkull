@extends('layouts.admin')

@section('title', 'Kategori Buku - PerSkull')
@section('page_title', 'Kategori Buku')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Form Tambah Kategori -->
    <div class="col-12 col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Tambah Kategori</h2>
                    <p class="admin-card-subtitle">Klasifikasi baru untuk koleksi buku.</p>
                </div>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="NamaKategori" class="admin-label">Nama Kategori <span style="color: #A63A2B;">*</span></label>
                        <input type="text" name="NamaKategori" id="NamaKategori" value="{{ old('NamaKategori') }}" class="admin-input @error('NamaKategori') is-invalid @enderror" placeholder="Contoh: Pemrograman & Web" required>
                        @error('NamaKategori')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-admin-primary w-100">
                        <i class="bi bi-plus-lg"></i>
                        <span>Simpan Kategori</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Kategori -->
    <div class="col-12 col-lg-8">
        <div class="admin-table-container">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Daftar Kategori Tersedia</h2>
                    <p class="admin-card-subtitle">Jumlah buku yang terhubung pada setiap kategori.</p>
                </div>
            </div>

            @if($kategoriList->isEmpty())
                <div class="admin-empty-state">
                    <div class="admin-empty-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div class="admin-empty-title">Belum Ada Kategori</div>
                    <p class="admin-empty-text">Belum ada kategori buku yang tersimpan di sistem.</p>
                </div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama Kategori</th>
                                <th style="width: 140px;">Jumlah Buku</th>
                                <th class="text-end" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoriList as $index => $kat)
                                <tr>
                                    <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $kategoriList->firstItem() + $index }}</td>
                                    <td>
                                        <form action="{{ route('admin.kategori.update', $kat->KategoriID) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="NamaKategori" value="{{ $kat->NamaKategori }}" class="admin-input py-1 px-2" style="max-width: 250px; height: 36px; font-size: 13px;" required>
                                            <button type="submit" class="btn-admin-outline px-3" style="height: 36px; font-size: 12px;" title="Simpan Perubahan Nama" aria-label="Simpan Perubahan Nama">
                                                Ubah
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <span class="admin-badge admin-badge-neutral">
                                            {{ $kat->buku_count }} Judul
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.kategori.destroy', $kat->KategoriID) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="admin-action-btn danger btn-trigger-delete" data-item-name="{{ $kat->NamaKategori }}" title="Hapus Kategori" aria-label="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($kategoriList->hasPages())
                    <div class="p-3 border-top d-flex justify-content-center" style="border-color: var(--ps-sand, #E2D7C8) !important;">
                        <div class="pagination-perskull">
                            {{ $kategoriList->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
