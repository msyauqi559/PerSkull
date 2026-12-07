<!-- Footer Charcoal (Komponen Bersama PerSkull) -->
<footer class="landing-footer" id="landingFooter">
    <div class="container py-5 position-relative z-2">
        <div class="row g-4 justify-content-between align-items-start {{ ($showWatermark ?? false) ? 'mb-5' : 'mb-3' }}">
            <!-- Info Brand & Sekolah -->
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="landing-brand-icon" style="background-color: var(--ps-amber); color: var(--ps-charcoal);">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <h4 class="fw-bolder text-white mb-0">Per<span class="text-amber">Skull</span></h4>
                </div>
                <p class="footer-desc mb-4">
                    Sistem informasi sirkulasi dan literasi digital sekolah. Peminjaman mandiri, transparan, dan teratur untuk siswa dan guru.
                </p>
                <div class="footer-contact-list">
                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <span>{{ config('perskull.sekolah.alamat', '9W37+WP6, Jl. Veteran, Bugul Lor, Kec. Panggungrejo, Kota Pasuruan, Jawa Timur 67122') }}</span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <span>{{ config('perskull.sekolah.telepon', '+62 813 5341 4445') }}</span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <span>{{ config('perskull.sekolah.email', 'smkn1pasuruan@yahoo.com') }}</span>
                    </div>
                </div>
            </div>

            <!-- Tautan Navigasi -->
            <div class="col-sm-6 col-lg-3">
                <h6 class="footer-heading">Navigasi Halaman</h6>
                <ul class="footer-links-list">
                    <li><a href="{{ url('/#beranda') }}">Beranda</a></li>
                    <li><a href="{{ url('/#koleksi') }}">Koleksi Terbaru</a></li>
                    <li><a href="{{ url('/#panduan') }}">Panduan</a></li>
                    <li><a href="{{ url('/#tentang') }}">Tentang</a></li>
                    <li><a href="{{ url('/#kontak') }}">Kontak</a></li>
                    <li><a href="{{ route('public.katalog') }}">Katalog Lengkap</a></li>
                </ul>
            </div>

            <!-- Layanan & Akses -->
            <div class="col-sm-6 col-lg-3">
                <h6 class="footer-heading">Layanan Pustaka</h6>
                <ul class="footer-links-list">
                    <li><a href="{{ route('login') }}">Masuk Portal</a></li>
                    <li><a href="{{ route('register') }}">Registrasi Anggota</a></li>
                    <li><a href="{{ url('/#panduan') }}">Aturan Sirkulasi</a></li>
                </ul>
                <div class="footer-hours-box mt-3">
                    <div class="hours-title">Jam Layanan:</div>
                    <div class="hours-time">Senin - Kamis: {{ config('perskull.jam_layanan.senin_kamis') }}</div>
                    <div class="hours-time">Jumat: {{ config('perskull.jam_layanan.jumat') }}</div>
                </div>
            </div>
        </div>

        <!-- Baris Bawah Hak Cipta -->
        <div class="footer-bottom-bar pt-4 border-top border-secondary-subtle d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span class="footer-copy">
                &copy; {{ date('Y') }} PerSkull Perpustakaan Sekolah. Seluruh hak cipta dilindungi.
            </span>
            <span class="footer-credit">
                Tugas Uji Kompetensi Keahlian SMK Jurusan RPL
            </span>
        </div>
    </div>

    @if($showWatermark ?? false)
        <!-- Tulisan Raksasa "PerSkull" Setengah Terpotong Khusus Beranda -->
        <div class="giant-perskull-cutout" aria-hidden="true" id="giantWatermark">
            PERSKULL
        </div>
    @endif
</footer>
