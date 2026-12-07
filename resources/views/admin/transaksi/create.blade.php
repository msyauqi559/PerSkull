@extends('layouts.admin')

@section('title', 'Catat Peminjaman Baru - PerSkull')
@section('page_title', 'Catat Peminjaman')

@section('breadcrumb')
    <a href="{{ route('admin.transaksi.index') }}">Transaksi</a>
    <i class="bi bi-chevron-right" style="font-size: 10px;"></i>
    <span class="active-crumb">Catat Peminjaman</span>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Formulir Peminjaman Manual</h2>
                    <p class="admin-card-subtitle">Catat transaksi peminjaman di meja layanan dengan lama pinjam maksimal 3 hari.</p>
                </div>
            </div>

            <div class="admin-card-body">
                @if($anggotaList->isEmpty() || $bukuTersedia->isEmpty())
                    <div class="mb-4 d-flex flex-column gap-3">
                        @if($bukuTersedia->isEmpty())
                            <div class="p-3 rounded-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="background-color: #F8DDD7; border: 1px solid rgba(166, 58, 43, 0.25);">
                                <div class="d-flex align-items-center gap-2" style="color: #A63A2B;">
                                    <i class="bi bi-journal-x fs-5"></i>
                                    <div>
                                        <div class="fw-bold small">Tidak ada buku dengan stok tersedia.</div>
                                        <div style="font-size: 12px;">Tambahkan stok buku terlebih dahulu untuk mencatat peminjaman baru.</div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.buku.index') }}" class="btn-admin-primary btn-sm flex-shrink-0">
                                    <i class="bi bi-journal-bookmark me-1"></i>Kelola Buku
                                </a>
                            </div>
                        @endif

                        @if($anggotaList->isEmpty())
                            <div class="p-3 rounded-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="background-color: #F8DDD7; border: 1px solid rgba(166, 58, 43, 0.25);">
                                <div class="d-flex align-items-center gap-2" style="color: #A63A2B;">
                                    <i class="bi bi-people fs-5"></i>
                                    <div>
                                        <div class="fw-bold small">Belum ada anggota peminjam yang terdaftar.</div>
                                        <div style="font-size: 12px;">Tambahkan anggota siswa baru terlebih dahulu sebelum mencatat transaksi.</div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.anggota.create') }}" class="btn-admin-primary btn-sm flex-shrink-0">
                                    <i class="bi bi-person-plus me-1"></i>Tambah Anggota
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <form action="{{ route('admin.transaksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="UserID" class="admin-label">Pilih Anggota Siswa <span style="color: #A63A2B;">*</span></label>
                        <select name="UserID" id="UserID" class="admin-select @error('UserID') is-invalid @enderror" required autofocus>
                            <option value="">-- Pilih Anggota Peminjam --</option>
                            @foreach($anggotaList as $a)
                                <option value="{{ $a->UserID }}" {{ old('UserID') == $a->UserID ? 'selected' : '' }}>
                                    {{ $a->NamaLengkap }} ({{ $a->Username }}) - {{ $a->pinjaman_berjalan_count ?? 0 }} / 3 Kuota
                                </option>
                            @endforeach
                        </select>
                        @error('UserID')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="BukuID" class="admin-label">Pilih Buku yang Tersedia <span style="color: #A63A2B;">*</span></label>
                        <select name="BukuID" id="BukuID" class="admin-select @error('BukuID') is-invalid @enderror" required>
                            <option value="">-- Pilih Buku yang Tersedia --</option>
                            @foreach($bukuTersedia as $b)
                                <option value="{{ $b->BukuID }}" {{ old('BukuID') == $b->BukuID ? 'selected' : '' }}>
                                    {{ $b->Judul }} ({{ $b->Penulis }}) - Stok tersedia: {{ $b->stok_tersedia }}
                                </option>
                            @endforeach
                        </select>
                        @error('BukuID')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="TanggalPeminjaman" class="admin-label">Tanggal Peminjaman <span style="color: #A63A2B;">*</span></label>
                            <input type="date" name="TanggalPeminjaman" id="TanggalPeminjaman"
                                   value="{{ old('TanggalPeminjaman', date('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="admin-input @error('TanggalPeminjaman') is-invalid @enderror" required>
                            <small class="small d-block mt-1" style="color: var(--ps-warm-gray, #7C756C);">Tanggal yang sudah berlalu tidak dapat dipilih.</small>
                            @error('TanggalPeminjaman')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="TanggalPengembalian" class="admin-label">Batas Rencana Kembali (Maks. 3 Hari) <span style="color: #A63A2B;">*</span></label>
                            <input type="date" name="TanggalPengembalian" id="TanggalPengembalian"
                                   value="{{ old('TanggalPengembalian', date('Y-m-d', strtotime('+3 days'))) }}"
                                   min="{{ date('Y-m-d') }}"
                                   max="{{ date('Y-m-d', strtotime('+3 days')) }}"
                                   class="admin-input @error('TanggalPengembalian') is-invalid @enderror" required>
                            <small class="small d-block mt-1" style="color: var(--ps-warm-gray, #7C756C);">Maksimal 3 hari sejak tanggal peminjaman.</small>
                            @error('TanggalPengembalian')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-admin-primary px-4" {{ ($anggotaList->isEmpty() || $bukuTersedia->isEmpty()) ? 'disabled' : '' }}>
                            <i class="bi bi-check2"></i> Simpan Transaksi
                        </button>
                        <a href="{{ route('admin.transaksi.index') }}" class="btn-admin-outline px-4">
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
document.addEventListener('DOMContentLoaded', function() {
    var startEl = document.getElementById('TanggalPeminjaman');
    var endEl = document.getElementById('TanggalPengembalian');
    if (!startEl || !endEl) return;

    function syncRange() {
        if (!startEl.value) return;
        var parts = startEl.value.split('-');
        var d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        var maxDate = new Date(d.getTime());
        maxDate.setDate(maxDate.getDate() + 3);
        var minStr = startEl.value;
        var maxStr = maxDate.getFullYear() + '-' + String(maxDate.getMonth() + 1).padStart(2, '0') + '-' + String(maxDate.getDate()).padStart(2, '0');
        endEl.min = minStr;
        endEl.max = maxStr;
        if (!endEl.value || endEl.value < minStr || endEl.value > maxStr) {
            endEl.value = maxStr;
        }
    }

    startEl.addEventListener('change', syncRange);
    syncRange();
});
</script>
@endpush
@endsection
