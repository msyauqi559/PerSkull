@extends('layouts.admin')

@section('title', 'Tambah Anggota Baru - PerSkull')
@section('page_title', 'Tambah Anggota')

@section('breadcrumb')
    <a href="{{ route('admin.anggota.index') }}">Kelola Anggota</a>
    <i class="bi bi-chevron-right" style="font-size: 10px;"></i>
    <span class="active-crumb">Tambah Anggota</span>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">Formulir Tambah Anggota</h2>
                    <p class="admin-card-subtitle">Daftarkan siswa baru sebagai anggota peminjam perpustakaan digital.</p>
                </div>
            </div>

            <div class="admin-card-body">
                <form action="{{ route('admin.anggota.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="NamaLengkap" class="admin-label">Nama Lengkap Siswa <span style="color: #A63A2B;">*</span></label>
                        <input type="text" name="NamaLengkap" id="NamaLengkap" value="{{ old('NamaLengkap') }}" class="admin-input @error('NamaLengkap') is-invalid @enderror" placeholder="Contoh: Muhammad Rizki" required autofocus>
                        @error('NamaLengkap')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="Username" class="admin-label">Username <span style="color: #A63A2B;">*</span></label>
                            <input type="text" name="Username" id="Username" value="{{ old('Username') }}" class="admin-input @error('Username') is-invalid @enderror" placeholder="Username anggota" required>
                            @error('Username')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="Email" class="admin-label">Email <span style="color: #A63A2B;">*</span></label>
                            <input type="email" name="Email" id="Email" value="{{ old('Email') }}" class="admin-input @error('Email') is-invalid @enderror" placeholder="nama@gmail.com" required>
                            @error('Email')
                                <div class="admin-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Password" class="admin-label">Password Awal (Min. 8 Karakter, Huruf Besar/Kecil, Angka & Simbol) <span style="color: #A63A2B;">*</span></label>
                        <input type="password" name="Password" id="Password" class="admin-input @error('Password') is-invalid @enderror" placeholder="Password akun siswa" required>
                        @error('Password')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="Alamat" class="admin-label">Alamat Lengkap <span style="color: #A63A2B;">*</span></label>
                        <textarea name="Alamat" id="Alamat" rows="3" class="admin-textarea @error('Alamat') is-invalid @enderror" placeholder="Alamat tinggal siswa..." required>{{ old('Alamat') }}</textarea>
                        @error('Alamat')
                            <div class="admin-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-admin-primary px-4">
                            <i class="bi bi-check2"></i> Simpan Anggota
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
