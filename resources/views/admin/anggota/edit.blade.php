@extends('layouts.admin')

@section('title', 'Edit Data Anggota - PerSkull')
@section('page_title', 'Edit Anggota')

@section('breadcrumb')
    <a href="{{ route('admin.anggota.index') }}">Kelola Anggota</a>
    <i class="bi bi-chevron-right" style="font-size: 10px;"></i>
    <span class="active-crumb">Edit Anggota #{{ $anggota->UserID }}</span>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Edit Data Anggota #{{ $anggota->UserID }}</h2>
                    <p class="admin-card-subtitle">Perbarui informasi data siswa {{ $anggota->NamaLengkap }}.</p>
                </div>
            </div>

            <div class="admin-card-body">
                <form action="{{ route('admin.anggota.update', $anggota->UserID) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="NamaLengkap" class="admin-label">Nama Lengkap Siswa <span style="color: #A63A2B;">*</span></label>
                        <input type="text" name="NamaLengkap" id="NamaLengkap" value="{{ old('NamaLengkap', $anggota->NamaLengkap) }}" class="admin-input @error('NamaLengkap') is-invalid @enderror" required>
                        @error('NamaLengkap')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="Username" class="admin-label">Username <span style="color: #A63A2B;">*</span></label>
                            <input type="text" name="Username" id="Username" value="{{ old('Username', $anggota->Username) }}" class="admin-input @error('Username') is-invalid @enderror" required>
                            @error('Username')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="Email" class="admin-label">Email <span style="color: #A63A2B;">*</span></label>
                            <input type="email" name="Email" id="Email" value="{{ old('Email', $anggota->Email) }}" class="admin-input @error('Email') is-invalid @enderror" required>
                            @error('Email')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Password" class="admin-label">Ganti Password (Biarkan kosong jika tidak diubah)</label>
                        <input type="password" name="Password" id="Password" class="admin-input @error('Password') is-invalid @enderror" placeholder="Isi hanya jika ingin mereset password">
                        @error('Password')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="Alamat" class="admin-label">Alamat Lengkap <span style="color: #A63A2B;">*</span></label>
                        <textarea name="Alamat" id="Alamat" rows="3" class="admin-textarea @error('Alamat') is-invalid @enderror" required>{{ old('Alamat', $anggota->Alamat) }}</textarea>
                        @error('Alamat')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-admin-primary px-4">
                            <i class="bi bi-check2"></i> Perbarui Anggota
                        </button>
                        <a href="{{ route('admin.anggota.index') }}" class="btn-admin-outline px-4">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
