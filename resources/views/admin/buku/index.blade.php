@extends('layouts.admin')

@section('title', 'Data Buku - PerSkull')
@section('page_title', 'Data Buku')

@section('content')
<!-- Header & Filter Row -->
<div class="admin-page-header">
    <!-- Filter Pencarian & Kategori -->
    <form action="{{ route('admin.buku.index') }}" method="GET" class="d-flex flex-column flex-sm-row align-items-center gap-2 flex-grow-1" style="max-width: 680px;">
        <div class="filter-search-box flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="filter-search-input" placeholder="Cari judul, penulis, atau penerbit...">
        </div>

        <div style="min-width: 180px;">
            <select name="kategori" class="filter-select-pill w-100" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->KategoriID }}" {{ request('kategori') == $k->KategoriID ? 'selected' : '' }}>
                        {{ $k->NamaKategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-admin-primary px-3">
                Cari
            </button>
            @if(request()->hasAny(['q', 'kategori']))
                <a href="{{ route('admin.buku.index') }}" class="btn-admin-reset" title="Reset Filter" aria-label="Reset Filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>

    <!-- Tombol Aksi -->
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn-admin-outline" data-bs-toggle="collapse" data-bs-target="#heroCoverCollapse" aria-expanded="false" aria-controls="heroCoverCollapse">
            <i class="bi bi-images"></i>
            <span>Sampul Beranda ({{ count($selectedHeroIds ?? []) }}/4)</span>
        </button>
        <a href="{{ route('admin.buku.create') }}" class="btn-admin-primary">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Buku Baru</span>
        </a>
    </div>
</div>

<!-- Pengaturan Sampul Buku di Hero Beranda (Maksimal 4) - di Atas Tabel -->
<div class="collapse {{ !empty($selectedHeroIds) ? 'show' : '' }} mb-4" id="heroCoverCollapse">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Sampul Buku di Hero Beranda</h2>
                <p class="admin-card-subtitle">Pilih maksimal 4 buku bersampul untuk ditampilkan pada tumpukan beranda. Jika dikosongkan, sistem otomatis memakai 4 buku terbaru bersampul.</p>
            </div>
            <span class="admin-badge admin-badge-neutral" id="heroCoverCountBadge">
                {{ count($selectedHeroIds ?? []) }} / 4 dipilih
            </span>
        </div>
        <div class="admin-card-body">
            @if(($bukuBerkover ?? collect())->isEmpty())
                <p class="small mb-0" style="color: var(--ps-warm-gray-dark, #5F594F);">Belum ada buku yang memiliki file sampul. Unggah sampul pada buku terlebih dahulu.</p>
            @else
                <form action="{{ route('admin.buku.hero_covers') }}" method="POST" id="heroCoversForm">
                    @csrf
                    <div class="row g-2 mb-3">
                        @foreach($bukuBerkover as $bk)
                            @php $isPicked = in_array((int)$bk->BukuID, $selectedHeroIds ?? [], true); @endphp
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <label class="d-flex align-items-center gap-2 p-2 rounded-3 h-100" style="background-color: var(--ps-cream, #FAF6EE); border: 1.5px solid {{ $isPicked ? 'var(--ps-amber, #D88A22)' : 'var(--ps-sand, #E2D7C8)' }}; cursor: pointer;">
                                    <input type="checkbox" name="hero_books[]" value="{{ $bk->BukuID }}" class="admin-checkbox hero-cover-check" {{ $isPicked ? 'checked' : '' }}>
                                    @if(file_exists(public_path($bk->Cover)))
                                        <img src="{{ asset($bk->Cover) }}" alt="{{ $bk->Judul }}" class="rounded-2 flex-shrink-0 border" style="width: 30px; height: 40px; object-fit: cover; border-color: var(--ps-sand, #E2D7C8) !important;">
                                    @endif
                                    <span class="small fw-semibold text-dark text-truncate" title="{{ $bk->Judul }}">{{ $bk->Judul }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="submit" class="btn-admin-primary px-4">
                            <i class="bi bi-check2"></i>
                            <span>Simpan Pilihan Sampul</span>
                        </button>
                        <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);" id="heroCoverHint"></span>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

<!-- Table Container -->
<div class="admin-table-container">
    @if($bukuList->isEmpty())
        <div class="admin-empty-state">
            <div class="admin-empty-icon">
                <i class="bi bi-journal-x"></i>
            </div>
            <div class="admin-empty-title">Data Buku Tidak Ditemukan</div>
            <p class="admin-empty-text">Tidak ada data buku yang sesuai dengan kata kunci pencarian atau kategori yang dipilih.</p>
            <div class="mt-3">
                <a href="{{ route('admin.buku.index') }}" class="btn-admin-outline">
                    Kembali ke Semua Buku
                </a>
            </div>
        </div>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul & Penulis</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok Tersedia</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukuList as $index => $buku)
                        <tr>
                            <td class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $bukuList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($buku->Cover && file_exists(public_path($buku->Cover)))
                                        <img src="{{ asset($buku->Cover) }}" alt="{{ $buku->Judul }}" class="rounded-2 flex-shrink-0 border" style="width: 36px; height: 48px; object-fit: cover; border-color: var(--ps-sand, #E2D7C8) !important;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 border" style="width: 36px; height: 48px; background-color: var(--ps-cream-dark, #F2EADB); color: var(--ps-charcoal, #1F1F1D); font-size: 16px; border-color: var(--ps-sand, #E2D7C8) !important;">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark lh-sm mb-1">{{ $buku->Judul }}</div>
                                        <div class="small" style="color: var(--ps-warm-gray, #7C756C);">{{ $buku->Penulis }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse($buku->kategoribuku as $kat)
                                        <span class="admin-badge admin-badge-neutral">{{ $kat->NamaKategori }}</span>
                                    @empty
                                        <span class="small" style="color: var(--ps-warm-gray, #7C756C);">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $buku->Penerbit }}</span>
                            </td>
                            <td>
                                <span class="small" style="color: var(--ps-warm-gray-dark, #5F594F);">{{ $buku->TahunTerbit }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark tabular-nums">{{ $buku->stok_tersedia }}</span>
                                <span class="small" style="color: var(--ps-warm-gray, #7C756C);">/ {{ (int) ($buku->Stok ?? 0) }} eks.</span>
                            </td>
                            <td>
                                @if($buku->is_tersedia)
                                    <span class="admin-badge admin-badge-green">
                                        <span class="admin-badge-dot"></span> Tersedia
                                    </span>
                                @else
                                    <span class="admin-badge admin-badge-red">
                                        <span class="admin-badge-dot"></span> Habis
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.buku.edit', $buku->BukuID) }}" class="admin-action-btn" title="Edit Buku" aria-label="Edit Buku">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.buku.destroy', $buku->BukuID) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="admin-action-btn danger btn-trigger-delete" data-item-name="{{ $buku->Judul }}" title="Hapus Buku" aria-label="Hapus Buku">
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

        @if($bukuList->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-color: var(--ps-sand, #E2D7C8) !important;">
                <span class="small" style="color: var(--ps-warm-gray, #7C756C);">
                    Menampilkan {{ $bukuList->firstItem() }} - {{ $bukuList->lastItem() }} dari {{ $bukuList->total() }} buku
                </span>
                <div class="pagination-perskull">
                    {{ $bukuList->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checks = Array.from(document.querySelectorAll('.hero-cover-check'));
    const badge = document.getElementById('heroCoverCountBadge');
    const hint = document.getElementById('heroCoverHint');
    if (!checks.length) return;

    function syncCount(changed) {
        const checked = checks.filter(c => c.checked);
        if (checked.length > 4 && changed) {
            changed.checked = false;
            if (hint) {
                hint.textContent = 'Maksimal 4 buku yang dapat dipilih.';
                hint.style.color = '#A63A2B';
            }
            return;
        }
        if (badge) badge.textContent = checked.length + ' / 4 dipilih';
        if (hint && checked.length <= 4) {
            hint.textContent = checked.length === 0 ? 'Mode otomatis aktif (4 buku bersampul terbaru).' : '';
            hint.style.color = '#5F594F';
        }
    }

    checks.forEach(c => c.addEventListener('change', function() { syncCount(this); }));
    syncCount(null);
});
</script>
@endpush
@endsection
