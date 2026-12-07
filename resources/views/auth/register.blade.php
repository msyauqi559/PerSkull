@extends('layouts.auth')

@section('title', 'Daftar - PerSkull')
@section('hide_global_header', 'true')

@section('content')
<div class="auth-page-wrapper auth-page-register">
    <!-- Kolom Kiri: Panel Charcoal Editorial Berinset (Jelas Berbeda dari Login) -->
    <div class="auth-col-panel">
        <div class="auth-charcoal-card">
            <!-- Lingkaran Dekoratif Tegas Terpotong Tepi Panel -->
            <div class="auth-circle-deco auth-circle-amber-bl" aria-hidden="true"></div>
            <div class="auth-circle-deco auth-circle-sand-tr" aria-hidden="true"></div>

            <div class="auth-charcoal-inner">
                <div>
                    <h2 class="auth-charcoal-heading font-display">Jadi anggota perpustakaan</h2>
                    <p class="auth-charcoal-subline">Tiga langkah cepat untuk mulai meminjam koleksi sekolah.</p>

                    <div class="auth-steps-list">
                        <div class="auth-step-row">
                            <span class="auth-step-circle">1</span>
                            <div>
                                <div class="auth-step-title">Daftar akun</div>
                                <div class="auth-step-desc">Gunakan email @gmail.com dan password kuat; akun langsung aktif.</div>
                            </div>
                        </div>
                        <div class="auth-step-row">
                            <span class="auth-step-circle">2</span>
                            <div>
                                <div class="auth-step-title">Pilih buku di katalog</div>
                                <div class="auth-step-desc">Cari berdasarkan judul, penulis, penerbit, atau saring kategori.</div>
                            </div>
                        </div>
                        <div class="auth-step-row">
                            <span class="auth-step-circle">3</span>
                            <div>
                                <div class="auth-step-title">Pinjam dan kembalikan</div>
                                <div class="auth-step-desc">Maksimal 3 buku aktif dengan batas waktu maksimal 3 hari kalender.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Anggota Real-Time (Mengikuti Ketikan Form) -->
                <div class="auth-member-card-preview" aria-hidden="true">
                    <div class="auth-card-preview-header">
                        <span class="auth-card-preview-brand font-display">Per<span style="color: var(--ps-amber);">Skull</span></span>
                        <span class="auth-card-preview-badge">KARTU ANGGOTA</span>
                    </div>
                    <div class="auth-card-preview-body">
                        <div class="auth-card-preview-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="auth-card-preview-name text-truncate" id="previewCardName">Nama anggota</div>
                            <div class="auth-card-preview-id text-truncate" id="previewCardUsername">@username</div>
                        </div>
                    </div>
                    <div class="auth-card-preview-barcode">
                        <svg class="auth-barcode-svg" viewBox="0 0 210 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="4" y="2" width="3" height="18" fill="#1F1F1D"/>
                            <rect x="10" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="16" y="2" width="5" height="18" fill="#1F1F1D"/>
                            <rect x="25" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="31" y="2" width="4" height="18" fill="#1F1F1D"/>
                            <rect x="39" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="45" y="2" width="6" height="18" fill="#1F1F1D"/>
                            <rect x="55" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="61" y="2" width="3" height="18" fill="#1F1F1D"/>
                            <rect x="68" y="2" width="5" height="18" fill="#1F1F1D"/>
                            <rect x="78" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="84" y="2" width="4" height="18" fill="#1F1F1D"/>
                            <rect x="92" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="99" y="2" width="5" height="18" fill="#1F1F1D"/>
                            <rect x="108" y="2" width="3" height="18" fill="#1F1F1D"/>
                            <rect x="116" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="122" y="2" width="4" height="18" fill="#1F1F1D"/>
                            <rect x="131" y="2" width="6" height="18" fill="#1F1F1D"/>
                            <rect x="141" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="148" y="2" width="3" height="18" fill="#1F1F1D"/>
                            <rect x="155" y="2" width="5" height="18" fill="#1F1F1D"/>
                            <rect x="164" y="2" width="2" height="18" fill="#1F1F1D"/>
                            <rect x="171" y="2" width="4" height="18" fill="#1F1F1D"/>
                            <rect x="180" y="2" width="3" height="18" fill="#1F1F1D"/>
                            <rect x="188" y="2" width="6" height="18" fill="#1F1F1D"/>
                            <rect x="198" y="2" width="4" height="18" fill="#1F1F1D"/>
                        </svg>
                    </div>
                    <div class="auth-card-preview-footer">
                        <span class="auth-card-status-pill">Aktif langsung</span>
                        <span class="auth-card-school-name">{{ config('perskull.sekolah.nama', 'SMK Negeri 1') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Registrasi Latar Krem -->
    <div class="auth-col-form">
        <div class="auth-form-center-box auth-form-wide">
            <div class="auth-col-topbar">
                <a href="{{ route('public.beranda') }}" class="auth-brand" aria-label="Beranda PerSkull">
                    <span class="auth-brand-icon-charcoal">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <span class="auth-brand-text">
                        <span class="text-charcoal">Per</span><span class="text-amber">Skull</span>
                    </span>
                </a>

                <a href="{{ route('public.beranda') }}" class="auth-back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke beranda</span>
                </a>
            </div>

            <h1 class="auth-title-large">Buat akun baru</h1>
            <p class="auth-subtitle-text">Lengkapi data diri dan informasi akun anggota.</p>

            <div class="auth-pill-switch" role="tablist" aria-label="Pilihan Autentikasi">
                <a href="{{ route('login') }}" class="auth-switch-tab" role="tab" aria-selected="false">Masuk</a>
                <a href="{{ route('register') }}" class="auth-switch-tab active" role="tab" aria-selected="true">Daftar</a>
            </div>

            @if($errors->any())
                <div class="auth-inline-alert auth-alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <div class="fw-bold mb-1">Periksa kembali data pendaftaran:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST" class="auth-form-body" id="registerForm" novalidate>
                @csrf

                <div class="auth-group-heading">Data diri</div>

                <div class="row g-3 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="NamaLengkap" class="auth-field-label">Nama lengkap</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-person auth-pill-icon"></i>
                                <input type="text"
                                       name="NamaLengkap"
                                       id="NamaLengkap"
                                       value="{{ old('NamaLengkap') }}"
                                       class="auth-input-pill @error('NamaLengkap') is-invalid @enderror"
                                       placeholder="Nama lengkap siswa"
                                       autocomplete="name"
                                       required
                                       autofocus>
                            </div>
                            @error('NamaLengkap')
                                <div class="auth-field-error-msg">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="Alamat" class="auth-field-label">Alamat</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-geo-alt auth-pill-icon"></i>
                                <input type="text"
                                       name="Alamat"
                                       id="Alamat"
                                       value="{{ old('Alamat') }}"
                                       class="auth-input-pill @error('Alamat') is-invalid @enderror"
                                       placeholder="Alamat tempat tinggal"
                                       required>
                            </div>
                            @error('Alamat')
                                <div class="auth-field-error-msg">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="auth-group-heading mt-3">Akun</div>

                <div class="row g-3 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="Username" class="auth-field-label">Username</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-at auth-pill-icon"></i>
                                <input type="text"
                                       name="Username"
                                       id="Username"
                                       value="{{ old('Username') }}"
                                       class="auth-input-pill @error('Username') is-invalid @enderror"
                                       placeholder="Username unik"
                                       autocomplete="username"
                                       required>
                            </div>
                            @error('Username')
                                <div class="auth-field-error-msg">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="Email" class="auth-field-label">Email Gmail</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-envelope auth-pill-icon"></i>
                                <input type="email"
                                       name="Email"
                                       id="Email"
                                       value="{{ old('Email') }}"
                                       class="auth-input-pill @error('Email') is-invalid @enderror"
                                       placeholder="nama@gmail.com"
                                       autocomplete="email"
                                       required>
                            </div>
                            @error('Email')
                                <div class="auth-field-error-msg">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="Password" class="auth-field-label">Password</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-lock auth-pill-icon"></i>
                                <input type="password"
                                       name="Password"
                                       id="Password"
                                       class="auth-input-pill auth-input-with-toggle @error('Password') is-invalid @enderror"
                                       placeholder="Password akun baru"
                                       autocomplete="new-password"
                                       required>
                                <button type="button"
                                        class="auth-password-toggle"
                                        aria-label="Tampilkan password"
                                        aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('Password')
                                <div class="auth-field-error-msg">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="auth-field-group">
                            <label for="Password_confirmation" class="auth-field-label">Konfirmasi password</label>
                            <div class="auth-pill-wrapper">
                                <i class="bi bi-shield-check auth-pill-icon"></i>
                                <input type="password"
                                       name="Password_confirmation"
                                       id="Password_confirmation"
                                       class="auth-input-pill auth-input-with-toggle"
                                       placeholder="Ulangi password"
                                       autocomplete="new-password"
                                       required>
                                <button type="button"
                                        class="auth-password-toggle"
                                        aria-label="Tampilkan konfirmasi password"
                                        aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="auth-match-hint" id="passwordMatchHint"></div>
                        </div>
                    </div>
                </div>

                @include('partials.password-requirements')

                <div class="auth-submit-btn-wrapper" id="btnSubmitWrapper">
                    <button type="submit" class="btn-auth-pill btn-auth-pill-amber is-disabled" id="btnRegisterSubmit">
                        <span>Buat akun</span>
                        <i class="bi bi-arrow-right btn-icon-arrow"></i>
                    </button>
                </div>

                <div class="auth-helper-text" id="btnHelperText">
                    Lengkapi syarat password dan email @gmail.com terlebih dahulu.
                </div>
            </form>

            <div class="auth-bottom-nav">
                <span>Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="auth-link-amber-underlined">Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
