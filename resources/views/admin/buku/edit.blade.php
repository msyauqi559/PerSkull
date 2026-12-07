@extends('layouts.admin')

@section('title', 'Edit Data Buku - PerSkull')
@section('page_title', 'Edit Data Buku')

@section('breadcrumb')
    <a href="{{ route('admin.buku.index') }}">Data Buku</a>
    <i class="bi bi-chevron-right" style="font-size: 10px;"></i>
    <span class="active-crumb">Edit Buku #{{ $buku->BukuID }}</span>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Edit Data Buku #{{ $buku->BukuID }}</h2>
                    <p class="admin-card-subtitle">Perbarui informasi koleksi buku perpustakaan.</p>
                </div>
            </div>

            <div class="admin-card-body">
                <form action="{{ route('admin.buku.update', $buku->BukuID) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="Judul" class="admin-label">Judul Buku <span style="color: #A63A2B;">*</span></label>
                        <input type="text" name="Judul" id="Judul" value="{{ old('Judul', $buku->Judul) }}" class="admin-input @error('Judul') is-invalid @enderror" required>
                        @error('Judul')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="Penulis" class="admin-label">Nama Penulis <span style="color: #A63A2B;">*</span></label>
                            <input type="text" name="Penulis" id="Penulis" value="{{ old('Penulis', $buku->Penulis) }}" class="admin-input @error('Penulis') is-invalid @enderror" required>
                            @error('Penulis')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="Penerbit" class="admin-label">Nama Penerbit <span style="color: #A63A2B;">*</span></label>
                            <input type="text" name="Penerbit" id="Penerbit" value="{{ old('Penerbit', $buku->Penerbit) }}" class="admin-input @error('Penerbit') is-invalid @enderror" required>
                            @error('Penerbit')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="TahunTerbit" class="admin-label">Tahun Terbit <span style="color: #A63A2B;">*</span></label>
                            <input type="number" name="TahunTerbit" id="TahunTerbit" value="{{ old('TahunTerbit', $buku->TahunTerbit) }}" class="admin-input @error('TahunTerbit') is-invalid @enderror" min="1900" max="{{ date('Y') + 1 }}" required>
                            @error('TahunTerbit')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label for="Stok" class="admin-label">Jumlah Stok <span style="color: #A63A2B;">*</span></label>
                            <input type="number" name="Stok" id="Stok" value="{{ old('Stok', $buku->Stok ?? 3) }}" class="admin-input @error('Stok') is-invalid @enderror" min="0" max="999" required>
                            @error('Stok')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="admin-label">Kategori Buku <span style="color: #A63A2B;">*</span></label>
                            <div class="d-flex flex-wrap gap-3 p-3 rounded-3" style="background-color: var(--ps-cream, #FAF6EE); border: 1.5px solid var(--ps-sand, #E2D7C8);">
                                @foreach($kategoriList as $k)
                                    <div class="d-flex align-items-center gap-2">
                                        <input class="admin-checkbox" type="checkbox" name="kategori[]" value="{{ $k->KategoriID }}" id="kat_{{ $k->KategoriID }}" {{ in_array($k->KategoriID, old('kategori', $selectedKategori)) ? 'checked' : '' }}>
                                        <label class="small fw-semibold text-dark" for="kat_{{ $k->KategoriID }}" style="cursor: pointer; margin-bottom: 0;">
                                            {{ $k->NamaKategori }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('kategori')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Cover" class="admin-label">Ganti Sampul Buku (Biarkan kosong jika tidak ingin mengganti)</label>
                        <div class="mb-2 d-flex align-items-center gap-3">
                            @if($buku->Cover && file_exists(public_path($buku->Cover)))
                                <div>
                                    <img id="currentCoverImg" src="{{ asset($buku->Cover) }}" alt="Sampul saat ini" class="rounded-3 border shadow-sm" style="width: 72px; height: 96px; object-fit: cover; border-color: var(--ps-sand, #E2D7C8) !important;">
                                    <small class="small d-block mt-1" style="color: var(--ps-warm-gray, #7C756C);">Sampul Saat Ini</small>
                                </div>
                            @endif
                            <div id="coverPreviewWrap" class="d-none">
                                <img id="coverPreviewImg" src="#" alt="Pratinjau Sampul Baru" class="rounded-3 border shadow-sm" style="width: 72px; height: 96px; object-fit: cover; border-color: var(--ps-amber, #D88A22) !important;">
                                <small class="small fw-semibold d-block mt-1" style="color: var(--ps-amber-dark, #8A5410);">Sampul Baru</small>
                            </div>
                        </div>
                        <input type="file" name="Cover" id="Cover" class="admin-input" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewCover(this)">
                        <small class="small d-block mt-1" style="color: var(--ps-warm-gray, #7C756C);">Ukuran maksimal 2 MB. Format JPG, PNG, WEBP.</small>
                        @error('Cover')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="Sinopsis" class="admin-label">Sinopsis Buku</label>
                        <textarea name="Sinopsis" id="Sinopsis" rows="4" class="admin-textarea @error('Sinopsis') is-invalid @enderror">{{ old('Sinopsis', $buku->Sinopsis) }}</textarea>
                        @error('Sinopsis')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-admin-primary px-4">
                            <i class="bi bi-check2"></i> Perbarui Data Buku
                        </button>
                        <a href="{{ route('admin.buku.index') }}" class="btn-admin-outline px-4">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('coverPreviewImg').src = e.target.result;
            document.getElementById('coverPreviewWrap').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
