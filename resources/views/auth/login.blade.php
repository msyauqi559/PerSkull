@extends('layouts.auth')

@section('title', 'Masuk - PerSkull')
@section('hide_global_header', 'true')

@section('content')
<div class="auth-page-wrapper auth-page-login">
    <!-- Kolom Kiri: Form Masuk Latar Krem -->
    <div class="auth-col-form">
        <!-- Bagian Tengah: Form Masuk & Topbar Terpadu -->
        <div class="auth-form-center-box">
            <!-- Baris Atas Kolom: Logo & Tautan Kembali (Sejajar dengan Lebar Form) -->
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

            <!-- Kartu Judul Buku Tertunda (Bila Tamu Klik Pinjam dari Detail) -->
            @if(isset($pendingBuku) && $pendingBuku)
                <div class="auth-pending-card">
                    <div class="auth-pending-icon">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div class="auth-pending-info">
                        <div class="auth-pending-label">Buku yang akan dipinjam:</div>
                        <div class="auth-pending-title">{{ $pendingBuku->Judul }}</div>
                    </div>
                </div>
            @endif

            <!-- Judul & Subjudul -->
            <h1 class="auth-title-large">Masuk</h1>
            <p class="auth-subtitle-text">Pakai username atau email akunmu.</p>

            <!-- Pemilih Pil Dua Segmen: Masuk | Daftar (50/50 Full-Width) -->
            <div class="auth-pill-switch" role="tablist" aria-label="Pilihan Autentikasi">
                <a href="{{ route('login') }}" class="auth-switch-tab active" role="tab" aria-selected="true">Masuk</a>
                <a href="{{ route('register') }}" class="auth-switch-tab" role="tab" aria-selected="false">Daftar</a>
            </div>

            <!-- Pesan Error Server Inline -->
            @if($errors->has('Username') || $errors->has('Password'))
                <div class="auth-inline-alert auth-alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>{{ $errors->first('Username') ?: $errors->first('Password') }}</div>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="auth-form-body" novalidate>
                @csrf

                <!-- Kolom Pil: Username atau Email -->
                <div class="auth-field-group">
                    <label for="Username" class="auth-field-label">Username atau email</label>
                    <div class="auth-pill-wrapper">
                        <i class="bi bi-person auth-pill-icon"></i>
                        <input type="text"
                               name="Username"
                               id="Username"
                               value="{{ old('Username') }}"
                               class="auth-input-pill @error('Username') is-invalid @enderror"
                               placeholder="Contoh: budi_santoso"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                    @error('Username')
                        <div class="auth-field-error-msg">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Kolom Pil: Password dengan Toggle -->
                <div class="auth-field-group">
                    <label for="Password" class="auth-field-label">Password</label>
                    <div class="auth-pill-wrapper">
                        <i class="bi bi-lock auth-pill-icon"></i>
                        <input type="password"
                               name="Password"
                               id="Password"
                               class="auth-input-pill auth-input-with-toggle @error('Password') is-invalid @enderror"
                               placeholder="Masukkan password akunmu"
                               autocomplete="current-password"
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

                <!-- Tombol Submit Pil Amber -->
                <button type="submit" class="btn-auth-pill btn-auth-pill-amber">
                    <span>Masuk</span>
                    <i class="bi bi-arrow-right btn-icon-arrow"></i>
                </button>
            </form>

            <div class="auth-bottom-nav">
                <span>Belum punya akun?</span>
                <a href="{{ route('register') }}" class="auth-link-amber-underlined">Daftar</a>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Amber Editorial Berinset -->
    <div class="auth-col-panel auth-panel-amber-wrap">
        <div class="auth-amber-card">
            <!-- Lingkaran Dekoratif Tegas Terpotong Tepi Panel -->
            <div class="auth-circle-deco auth-circle-charcoal-tr" aria-hidden="true"></div>
            <div class="auth-circle-deco auth-circle-cream-bl" aria-hidden="true"></div>

            <!-- Ilustrasi Tiga Buku Bertumpuk Miring (Inline SVG) & Floating Chips -->
            <div class="auth-illustration-stage">
                <!-- Floating Chip 1: Tersedia -->
                <div class="auth-floating-chip auth-chip-tersedia" aria-hidden="true">
                    <i class="bi bi-check-circle-fill text-status-green"></i>
                    <span>Tersedia</span>
                </div>

                <!-- SVG Tiga Buku Tilted dengan ViewBox Luas & Overflow Visible -->
                <svg class="auth-books-svg" viewBox="-45 -25 410 315" preserveAspectRatio="xMidYMid meet" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi buku perpustakaan">
                    <!-- Bayangan Lembut Alas Buku -->
                    <ellipse cx="160" cy="255" rx="130" ry="14" fill="#000000" fill-opacity="0.12"/>

                    <!-- Buku 1: Kiri Miring (Charcoal #1F1F1D) -->
                    <g transform="translate(48, 42) rotate(-9 40 180)">
                        <g class="book-drift-left">
                            <rect x="0" y="0" width="62" height="196" rx="6" fill="#1F1F1D" stroke="#000000" stroke-width="2"/>
                            <rect x="10" y="24" width="42" height="6" rx="3" fill="#FAF6EE" fill-opacity="0.9"/>
                            <rect x="10" y="38" width="28" height="4" rx="2" fill="#D88A22"/>
                            <rect x="10" y="70" width="42" height="80" rx="4" fill="#2E2D2A"/>
                            <line x1="16" y1="90" x2="46" y2="90" stroke="#FAF6EE" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="104" x2="38" y2="104" stroke="#FAF6EE" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="118" x2="44" y2="118" stroke="#D88A22" stroke-width="2" stroke-linecap="round"/>
                            <line x1="6" y1="4" x2="6" y2="192" stroke="#FAF6EE" stroke-opacity="0.2" stroke-width="2"/>
                        </g>
                    </g>

                    <!-- Buku 2: Tengah Tegak (Krem #FAF6EE) -->
                    <g transform="translate(126, 26)">
                        <g class="book-drift-center">
                            <rect x="0" y="0" width="66" height="206" rx="6" fill="#FAF6EE" stroke="#E2D7C8" stroke-width="2"/>
                            <rect x="10" y="20" width="46" height="34" rx="4" fill="#D88A22"/>
                            <circle cx="33" cy="37" r="8" fill="#FAF6EE"/>
                            <rect x="10" y="68" width="46" height="5" rx="2.5" fill="#1F1F1D"/>
                            <rect x="10" y="80" width="32" height="4" rx="2" fill="#7C756C"/>
                            <rect x="10" y="110" width="46" height="60" rx="4" fill="#F2EADB"/>
                            <line x1="16" y1="130" x2="50" y2="130" stroke="#8A5410" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="144" x2="42" y2="144" stroke="#8A5410" stroke-width="2" stroke-linecap="round"/>
                            <line x1="6" y1="4" x2="6" y2="202" stroke="#D88A22" stroke-opacity="0.3" stroke-width="2"/>
                        </g>
                    </g>

                    <!-- Buku 3: Kanan Miring (Amber Tua #8A5410) -->
                    <g transform="translate(202, 54) rotate(11 30 180)">
                        <g class="book-drift-right">
                            <rect x="0" y="0" width="64" height="190" rx="6" fill="#8A5410" stroke="#5A3508" stroke-width="2"/>
                            <rect x="10" y="24" width="44" height="6" rx="3" fill="#F6E3C4"/>
                            <rect x="10" y="38" width="30" height="4" rx="2" fill="#FAF6EE"/>
                            <rect x="10" y="70" width="44" height="74" rx="4" fill="#5A3508" fill-opacity="0.4"/>
                            <line x1="16" y1="92" x2="48" y2="92" stroke="#F6E3C4" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="106" x2="40" y2="106" stroke="#F6E3C4" stroke-width="2" stroke-linecap="round"/>
                            <line x1="16" y1="120" x2="46" y2="120" stroke="#FAF6EE" stroke-width="2" stroke-linecap="round"/>
                        </g>
                    </g>
                </svg>

                <!-- Floating Chip 2: Pinjam Maks 3 Hari -->
                <div class="auth-floating-chip auth-chip-pinjam" aria-hidden="true">
                    <i class="bi bi-clock-fill text-amber-dark"></i>
                    <span>Pinjam 3 hari</span>
                </div>
            </div>

            <!-- Bagian Bawah Panel Amber -->
            <div class="auth-amber-footer-text">
                <h2 class="auth-amber-heading">Pinjam buku tanpa antre.</h2>
                <p class="auth-amber-subline">Maksimal 3 buku, 3 hari</p>
            </div>
        </div>
    </div>
</div>
@endsection
