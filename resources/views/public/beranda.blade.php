@extends('layouts.landing')

@section('title', 'PerSkull - Perpustakaan Digital ' . config('perskull.sekolah.nama', 'SMK Negeri 1'))

@section('content')

<!-- ========================================================
     BAGIAN 1: BERANDA (Hero, Pita Kategori, Koleksi Terbaru)
     ======================================================== -->
<div id="beranda" class="landing-section-anchor">
    <section class="hero-section" id="hero">
        <!-- Lingkaran Dekoratif Terpotong Tepi Layar -->
        <div class="hero-deco-circle hero-circle-amber" aria-hidden="true"></div>
        <div class="hero-deco-circle hero-circle-gray" aria-hidden="true"></div>

        <div class="container position-relative z-2">
            <div class="row align-items-center g-5">
                <!-- Kolom Kiri: Headline & Pencarian -->
                <div class="col-lg-7">
                    <div class="hero-badge-pill mb-3" data-reveal>
                        <span class="badge-dot" aria-hidden="true"></span>
                        <span>Perpustakaan {{ config('perskull.sekolah.nama', 'SMK Negeri 1') }}</span>
                    </div>

                    <h1 class="hero-headline" tabindex="-1">
                        <span class="hero-word-wrap"><span class="hero-word">Pinjam</span></span>
                        <span class="hero-word-wrap"><span class="hero-word">buku</span></span>
                        <span class="hero-word-wrap"><span class="hero-word">sekolah,</span></span>
                        <span class="hero-word-wrap"><span class="hero-word hero-underline-span">tanpa antre.<span class="hero-amber-underline"></span></span></span>
                    </h1>

                    <p class="hero-subheadline">
                        Cari buku, pinjam, dan kembalikan dari satu tempat. Daftar dalam semenit.
                    </p>

                    <form action="{{ route('public.katalog') }}" method="GET" class="hero-search-pill mb-3">
                        <i class="bi bi-search text-warm-gray fs-5 ms-2" aria-hidden="true"></i>
                        <input type="text" name="q" class="hero-search-input" placeholder="Cari judul buku, penulis, atau penerbit..." aria-label="Cari buku" autocomplete="off">
                        <button type="submit" class="btn-landing-primary" data-magnetic>
                            Cari
                        </button>
                    </form>

                    @if(isset($bukuPopulerChips) && $bukuPopulerChips->isNotEmpty())
                        <div class="hero-chips-row">
                            <span class="hero-chip-label">Sedang banyak dipinjam:</span>
                            @foreach($bukuPopulerChips as $chipBuku)
                                <a href="{{ route('public.buku.detail', $chipBuku->BukuID) }}" class="hero-chip-pill" title="{{ $chipBuku->Judul }}">
                                    {{ \Illuminate\Support\Str::limit($chipBuku->Judul, 28) }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Tumpukan Sampul Buku Nyata dari Database -->
                <div class="col-lg-5">
                    <div class="hero-books-stage" id="heroBooksStage">
                        @if(($jumlahTersediaHero ?? 0) > 0)
                            <div class="hero-floating-pill">
                                <i class="bi bi-book text-amber me-1" aria-hidden="true"></i> {{ $jumlahTersediaHero }} buku tersedia
                            </div>
                        @endif

                        @if($bukuHero->isNotEmpty())
                            @php
                                $rotations = ['hero-book-1', 'hero-book-2', 'hero-book-3', 'hero-book-4'];
                                $paletteThemes = ['ph-charcoal', 'ph-amber', 'ph-sand', 'ph-cream'];
                            @endphp

                            @foreach($bukuHero->take(4) as $idx => $bukuItem)
                                @php
                                    $rotClass = $rotations[$idx % 4];
                                    $phTheme = $paletteThemes[$idx % 4];
                                @endphp

                                <div class="hero-book-slot {{ $rotClass }}">
                                    <div class="hero-book-item">
                                        @if($bukuItem->Cover && file_exists(public_path($bukuItem->Cover)))
                                            <a href="{{ route('public.buku.detail', $bukuItem->BukuID) }}" class="d-block w-100 h-100 text-decoration-none position-relative" aria-label="Lihat detail buku {{ $bukuItem->Judul }}">
                                                <img src="{{ asset($bukuItem->Cover) }}" alt="{{ $bukuItem->Judul }}" class="hero-book-cover-img">
                                                <span class="hero-book-status-pill {{ $bukuItem->isTersedia() ? 'bg-status-green text-status-green' : 'bg-status-red text-status-red' }}">
                                                    {{ $bukuItem->isTersedia() ? 'Tersedia' : 'Habis' }}
                                                </span>
                                            </a>
                                        @else
                                            <a href="{{ route('public.buku.detail', $bukuItem->BukuID) }}" class="hero-book-placeholder {{ $phTheme }} text-decoration-none" aria-label="Lihat detail buku {{ $bukuItem->Judul }}">
                                                <div>
                                                    <div class="fw-bolder fs-3 lh-1 opacity-50 mb-2">
                                                        {{ strtoupper(substr($bukuItem->Judul, 0, 2)) }}
                                                    </div>
                                                    <div class="fw-bold fs-6 lh-sm" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                                        {{ $bukuItem->Judul }}
                                                    </div>
                                                </div>
                                                <div class="small opacity-75 mb-4">
                                                    {{ $bukuItem->Penulis }}
                                                </div>
                                                <span class="hero-book-status-pill {{ $bukuItem->isTersedia() ? 'bg-status-green text-status-green' : 'bg-status-red text-status-red' }}">
                                                    {{ $bukuItem->isTersedia() ? 'Tersedia' : 'Habis' }}
                                                </span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="hero-stage-hint text-center mt-3">
                        <span class="badge-perskull bg-cream text-charcoal border" style="font-size: 12.5px; padding: 6px 14px;">
                            <i class="bi bi-cursor-fill text-amber me-1" aria-hidden="true"></i>Klik salah satu buku untuk melihat detail
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($kategoriList->isNotEmpty())
        <div class="marquee-ribbon-container">
            <section class="marquee-ribbon-wrap" aria-label="Kategori Koleksi">
                <div class="marquee-track">
                    <div class="marquee-content">
                        @foreach($kategoriList as $kat)
                            <a href="{{ route('public.katalog', ['kategori' => $kat->KategoriID]) }}" class="marquee-item">
                                {{ $kat->NamaKategori }}
                            </a>
                            <span class="marquee-dot" aria-hidden="true"></span>
                        @endforeach
                    </div>
                    <div class="marquee-content" aria-hidden="true">
                        @foreach($kategoriList as $kat)
                            <a href="{{ route('public.katalog', ['kategori' => $kat->KategoriID]) }}" class="marquee-item" tabindex="-1">
                                {{ $kat->NamaKategori }}
                            </a>
                            <span class="marquee-dot"></span>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    @endif
</div>

<!-- ========================================================
     BAGIAN 2: KOLEKSI TERBARU (Pratinjau di Beranda)
     ======================================================== -->
<section class="books-section-wrap landing-section-anchor" id="koleksi">
    <div class="container mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3" data-reveal>
            <div>
                <div class="hero-badge-pill mb-2">
                    <i class="bi bi-journal-bookmark text-amber me-1" aria-hidden="true"></i> Koleksi Terbaru
                </div>
                <h2 class="display-6 fw-bolder text-charcoal mb-1" tabindex="-1">
                    Koleksi Buku Terbaru
                </h2>
                <p class="text-warm-gray fs-6 mb-0">Daftar buku yang tersedia di katalog perpustakaan sekolah.</p>
            </div>
            <a href="{{ route('public.katalog') }}" class="animated-underline-link flex-shrink-0">
                Katalog Lengkap <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <div class="container">
        @if($bukuTerbaru->isEmpty())
            <div class="empty-state-box" data-reveal>
                <div class="empty-state-icon">
                    <i class="bi bi-journal-x"></i>
                </div>
                <h5 class="fw-bold text-charcoal mb-1 font-display">Belum ada buku di koleksi</h5>
                <p class="text-warm-gray-dark small mb-3">Koleksi buku perpustakaan belum tersedia saat ini.</p>
                <a href="{{ route('public.katalog') }}" class="btn-landing-outline py-2 px-4">Buka Katalog</a>
            </div>
        @else
            <div class="books-grid">
                @foreach($bukuTerbaru->take(8) as $buku)
                    <x-card-buku :buku="$buku" />
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- ========================================================
     BAGIAN 2: PANDUAN (Garis Waktu, Aturan Sirkulasi, Tanya Jawab)
     ======================================================== -->
<section class="steps-section-wrap landing-section-anchor" id="panduan">
    <div class="container position-relative z-2">
        <div class="text-center max-w-640 mx-auto mb-4" data-reveal>
            <div class="hero-badge-pill bg-charcoal-soft text-amber border-0 mb-3 mx-auto">
                <i class="bi bi-compass me-1" aria-hidden="true"></i> Panduan Alur
            </div>
            <h2 class="display-6 fw-bolder text-cream mb-3" tabindex="-1">
                Empat Langkah Mudah Meminjam
            </h2>
            <p class="text-warm-gray fs-6 mb-0">
                Dari mendaftar akun hingga mengembalikan buku, semua proses tercatat di PerSkull.
            </p>
        </div>

        <div class="timeline-sticky-wrap">
            <div class="timeline-sticky-chip" id="stepsStickyChip" aria-live="off">
                <i class="bi bi-clock-history text-amber me-1" id="stepsStickyIcon" aria-hidden="true"></i>
                <span id="stepsStickyText">Langkah 1 dari 4</span>
            </div>
        </div>

        <div class="timeline-container mt-4" id="stepsTimelineContainer">
            <div class="timeline-track-line" id="timelineTrackLine" aria-hidden="true">
                <div class="timeline-base-line"></div>
                <div class="timeline-fill-line" id="timelineFillLine"></div>
                <div class="timeline-tip-dot" id="timelineTipDot"></div>
            </div>

            <ol class="timeline-list list-unstyled m-0 p-0" id="stepsList">
                <!-- LANGKAH 1 -->
                <li class="timeline-item timeline-item-left" id="step-item-1" data-step="1">
                    <div class="timeline-node" aria-hidden="true">
                        <span class="timeline-node-num">1</span>
                        <span class="node-check-badge"><i class="bi bi-check-lg"></i></span>
                    </div>
                    <div class="timeline-content-card">
                        <span class="timeline-step-badge">Langkah 01</span>
                        <h3 class="timeline-step-title">Daftar atau Masuk</h3>
                        <p class="timeline-step-desc">
                            Buat akun dengan alamat @gmail.com dan password kuat (minimal 8 karakter, huruf besar, huruf kecil, angka, simbol). Akun langsung aktif setelah daftar.
                        </p>
                        <div class="timeline-step-chip">
                            <i class="bi bi-envelope-at me-1" aria-hidden="true"></i> Email Gmail
                        </div>
                    </div>
                    <div class="timeline-illu-card" aria-hidden="true">
                        <div class="mini-illu-form">
                            <div class="mini-form-header">
                                <div class="mini-dot"></div>
                                <div class="mini-line-short"></div>
                            </div>
                            <div class="mini-pill-input">
                                <i class="bi bi-person text-warm-gray"></i>
                                <span class="mini-input-bar"></span>
                            </div>
                            <div class="mini-pill-input">
                                <i class="bi bi-lock text-warm-gray"></i>
                                <span class="mini-input-bar mini-input-bar-sm"></span>
                            </div>
                            <div class="mini-pill-btn">
                                <span>Masuk</span>
                                <i class="bi bi-arrow-right ms-1"></i>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- LANGKAH 2 -->
                <li class="timeline-item timeline-item-right" id="step-item-2" data-step="2">
                    <div class="timeline-node" aria-hidden="true">
                        <span class="timeline-node-num">2</span>
                        <span class="node-check-badge"><i class="bi bi-check-lg"></i></span>
                    </div>
                    <div class="timeline-content-card">
                        <span class="timeline-step-badge">Langkah 02</span>
                        <h3 class="timeline-step-title">Cari Buku di Katalog</h3>
                        <p class="timeline-step-desc">
                            Cari koleksi berdasarkan judul, penulis, atau penerbit. Saring berdasarkan kategori atau aktifkan filter hanya yang tersedia.
                        </p>
                        <div class="timeline-step-chip">
                            <i class="bi bi-funnel me-1" aria-hidden="true"></i> Filter kategori
                        </div>
                    </div>
                    <div class="timeline-illu-card" aria-hidden="true">
                        <div class="mini-illu-search">
                            <div class="mini-pill-search">
                                <i class="bi bi-search text-warm-gray"></i>
                                <span class="mini-search-placeholder"></span>
                            </div>
                            <div class="mini-chips-row">
                                <span class="mini-chip active">Semua</span>
                                <span class="mini-chip">Fiksi</span>
                                <span class="mini-chip">Teknologi</span>
                            </div>
                            <div class="mini-book-card">
                                <div class="mini-book-cover"></div>
                                <div class="mini-book-meta">
                                    <div class="mini-line-title"></div>
                                    <div class="mini-line-sub"></div>
                                    <span class="mini-badge-avail">Tersedia</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- LANGKAH 3 -->
                <li class="timeline-item timeline-item-left" id="step-item-3" data-step="3">
                    <div class="timeline-node" aria-hidden="true">
                        <span class="timeline-node-num">3</span>
                        <span class="node-check-badge"><i class="bi bi-check-lg"></i></span>
                    </div>
                    <div class="timeline-content-card">
                        <span class="timeline-step-badge">Langkah 03</span>
                        <h3 class="timeline-step-title">Ajukan Pinjam Buku</h3>
                        <p class="timeline-step-desc">
                            Ajukan pinjaman dengan memilih tanggal mulai dan kembali maksimal 3 hari, lalu tunggu konfirmasi petugas. Setiap anggota maksimal 3 buku berjalan.
                        </p>
                        <div class="timeline-step-chip">
                            <i class="bi bi-collection me-1" aria-hidden="true"></i> Maks 3 buku
                        </div>
                    </div>
                    <div class="timeline-illu-card" aria-hidden="true">
                        <div class="mini-illu-borrow">
                            <div class="mini-borrow-card">
                                <div class="mini-book-spine"></div>
                                <div class="mini-borrow-info">
                                    <div class="mini-line-title"></div>
                                    <div class="mini-line-sub"></div>
                                    <div class="mini-action-zone">
                                        <span class="mini-status-tag" id="illu3Status">Tersedia</span>
                                        <div class="mini-btn-borrow" id="illu3Btn">
                                            <span class="btn-text">Pinjam</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- LANGKAH 4 -->
                <li class="timeline-item timeline-item-right" id="step-item-4" data-step="4">
                    <div class="timeline-node" aria-hidden="true">
                        <span class="timeline-node-num">4</span>
                        <span class="node-check-badge"><i class="bi bi-check-lg"></i></span>
                    </div>
                    <div class="timeline-content-card">
                        <span class="timeline-step-badge">Langkah 04</span>
                        <h3 class="timeline-step-title">Kembalikan Tepat Waktu</h3>
                        <p class="timeline-step-desc">
                            Kembalikan lewat menu Pengembalian setelah buku selesai dibaca. Apabila melewati batas kembali 3 hari, status menjadi Terlambat.
                        </p>
                        <div class="timeline-step-chip">
                            <i class="bi bi-calendar-event me-1" aria-hidden="true"></i> Maks. 3 hari
                        </div>
                    </div>
                    <div class="timeline-illu-card" aria-hidden="true">
                        <div class="mini-illu-return">
                            <div class="mini-return-row">
                                <div class="mini-return-icon">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div class="mini-return-detail">
                                    <div class="mini-line-title"></div>
                                    <div class="mini-line-sub"></div>
                                </div>
                                <div class="mini-return-badge" id="illu4Badge">
                                    <span class="badge-borrowed"><i class="bi bi-clock-history me-1"></i> Dipinjam</span>
                                    <span class="badge-returned"><i class="bi bi-check-circle me-1"></i> Dikembalikan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ol>

            <!-- Area Penutup Garis Waktu dengan Titik Akhir 28px -->
            <div class="timeline-closing-wrapper" id="timelineClosingWrapper">
                <div class="timeline-particles-container" id="timelineParticlesContainer" aria-hidden="true"></div>

                <div class="timeline-finish-node" id="timelineFinishNode" aria-hidden="true">
                    <i class="bi bi-check-lg finish-check-icon" id="finishCheckIcon"></i>
                    <div class="finish-pulse-ring ring-1" aria-hidden="true"></div>
                    <div class="finish-pulse-ring ring-2" aria-hidden="true"></div>
                </div>

                <div class="timeline-closing-card" id="timelineClosingCard">
                    <div class="closing-deco-wrap" aria-hidden="true">
                        <div class="closing-deco-circle deco-circle-1"></div>
                        <div class="closing-deco-circle deco-circle-2"></div>
                    </div>

                    <div class="closing-content-inner position-relative z-2">
                        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-center text-md-start">
                            <div class="closing-text-block">
                                <h3 class="fw-bold text-charcoal mb-1 closing-title font-display">Siap meminjam?</h3>
                                <p class="text-charcoal mb-0 small opacity-85 closing-subtitle">
                                    Buka katalog sekarang dan temukan buku yang ingin kamu pelajari.
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center closing-action-btns">
                                @guest
                                    <a href="{{ route('register') }}" class="btn-timeline-primary position-relative overflow-hidden">
                                        <span class="btn-text">Daftar</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        <span class="btn-light-sweep" aria-hidden="true"></span>
                                    </a>
                                    <a href="{{ route('public.katalog') }}" class="btn-timeline-secondary">
                                        <span>Lihat katalog</span>
                                    </a>
                                @else
                                    <a href="{{ route('public.katalog') }}" class="btn-timeline-primary position-relative overflow-hidden">
                                        <span class="btn-text">Lihat katalog</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        <span class="btn-light-sweep" aria-hidden="true"></span>
                                    </a>
                                    <a href="{{ route('peminjam.pengembalian') }}" class="btn-timeline-secondary">
                                        <span>Pengembalian</span>
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Aturan Sirkulasi Siswa -->
        <div class="step-bottom-summary-banner mt-5" data-reveal>
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-center text-md-start">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-summary-icon" aria-hidden="true">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-cream fs-6">Aturan Sirkulasi Siswa</div>
                        <div class="text-warm-gray small">
                            Maksimal 3 buku aktif/menunggu dengan masa pinjam maksimal 3 hari. Tidak diperbolehkan mengajukan judul yang sama dua kali sekaligus.
                        </div>
                    </div>
                </div>
                <a href="{{ route('public.katalog') }}" class="btn-step-action">
                    <span>Lihat katalog</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Tanya Jawab Aksesibel -->
        <div class="landing-faq-box mt-5" data-reveal>
            <h3 class="landing-faq-heading font-display text-cream mb-3">Pertanyaan yang Sering Diajukan</h3>
            <div class="landing-faq-list" id="panduanFaq">
                <div class="landing-faq-item">
                    <button type="button" class="landing-faq-trigger" aria-expanded="false" aria-controls="faq-panel-1" id="faq-btn-1">
                        <span>Bagaimana cara mendaftar akun anggota?</span>
                        <i class="bi bi-chevron-down landing-faq-icon" aria-hidden="true"></i>
                    </button>
                    <div class="landing-faq-panel" id="faq-panel-1" role="region" aria-labelledby="faq-btn-1" hidden>
                        Buka halaman Daftar, isi nama lengkap, alamat, username, email beralamat @gmail.com, dan password kuat minimal 8 karakter yang memuat huruf besar, huruf kecil, angka, serta karakter khusus. Akun langsung aktif setelah pendaftaran berhasil.
                    </div>
                </div>

                <div class="landing-faq-item">
                    <button type="button" class="landing-faq-trigger" aria-expanded="false" aria-controls="faq-panel-2" id="faq-btn-2">
                        <span>Berapa jumlah maksimal buku yang dapat dipinjam?</span>
                        <i class="bi bi-chevron-down landing-faq-icon" aria-hidden="true"></i>
                    </button>
                    <div class="landing-faq-panel" id="faq-panel-2" role="region" aria-labelledby="faq-btn-2" hidden>
                        Setiap anggota dapat memiliki maksimal 3 buku yang sedang dipinjam secara bersamaan, dan tidak dapat meminjam judul buku yang sama dua kali sekaligus.
                    </div>
                </div>

                <div class="landing-faq-item">
                    <button type="button" class="landing-faq-trigger" aria-expanded="false" aria-controls="faq-panel-3" id="faq-btn-3">
                        <span>Berapa lama jangka waktu peminjaman buku?</span>
                        <i class="bi bi-chevron-down landing-faq-icon" aria-hidden="true"></i>
                    </button>
                    <div class="landing-faq-panel" id="faq-panel-3" role="region" aria-labelledby="faq-btn-3" hidden>
                        Masa peminjaman berlaku maksimal 3 hari kalender sesuai rentang tanggal yang diajukan dan disetujui petugas. Batas tanggal kembali tampil di halaman Pengembalian dan Riwayat.
                    </div>
                </div>

                <div class="landing-faq-item">
                    <button type="button" class="landing-faq-trigger" aria-expanded="false" aria-controls="faq-panel-4" id="faq-btn-4">
                        <span>Apa yang terjadi jika terlambat mengembalikan buku?</span>
                        <i class="bi bi-chevron-down landing-faq-icon" aria-hidden="true"></i>
                    </button>
                    <div class="landing-faq-panel" id="faq-panel-4" role="region" aria-labelledby="faq-btn-4" hidden>
                        Apabila melewati batas kembali 3 hari, status pinjaman otomatis ditandai Terlambat beserta jumlah hari keterlambatan, dan pengajuan pinjaman baru diblokir sementara hingga buku tersebut dikembalikan.
                    </div>
                </div>

                <div class="landing-faq-item">
                    <button type="button" class="landing-faq-trigger" aria-expanded="false" aria-controls="faq-panel-5" id="faq-btn-5">
                        <span>Bagaimana cara mengembalikan buku yang dipinjam?</span>
                        <i class="bi bi-chevron-down landing-faq-icon" aria-hidden="true"></i>
                    </button>
                    <div class="landing-faq-panel" id="faq-panel-5" role="region" aria-labelledby="faq-btn-5" hidden>
                        Serahkan buku fisik ke perpustakaan, lalu buka menu Pengembalian di akun Anda dan klik tombol Kembalikan pada buku terkait (atau petugas menandai selesai di daftar transaksi).
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     BAGIAN 3: TENTANG (Profil, Statistik Database, Fitur Peminjam)
     ======================================================== -->
<section class="stats-section landing-section-anchor" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5 mb-5">
            <!-- Kolom Kiri: Profil Sekolah dari config/perskull.php -->
            <div class="col-lg-5" data-reveal>
                <div class="hero-badge-pill mb-3">
                    <i class="bi bi-building text-amber me-1" aria-hidden="true"></i> Tentang Perpustakaan
                </div>
                <h2 class="display-6 fw-bolder text-charcoal mb-3" tabindex="-1">
                    Tentang Perpustakaan PerSkull
                </h2>
                <p class="text-warm-gray fs-6 mb-3" style="line-height: 1.6;">
                    PerSkull adalah sistem informasi sirkulasi buku perpustakaan {{ config('perskull.sekolah.nama', 'SMK Negeri 1') }} jurusan {{ config('perskull.sekolah.jurusan', 'Rekayasa Perangkat Lunak') }}. Anggota dapat menelusuri koleksi, meminjam buku, memantau jatuh tempo, dan menulis ulasan pembaca.
                </p>

                <div class="stats-feature-pills d-flex flex-wrap gap-2 mt-3">
                    <span class="stats-mini-badge"><i class="bi bi-journal-check text-amber" aria-hidden="true"></i> Sirkulasi tercatat</span>
                    <span class="stats-mini-badge"><i class="bi bi-calendar-week text-amber" aria-hidden="true"></i> Masa pinjam maks. 3 hari</span>
                    <span class="stats-mini-badge"><i class="bi bi-bookmark-check text-amber" aria-hidden="true"></i> Simpan koleksi pribadi</span>
                </div>
            </div>

            <!-- Kolom Kanan: 3 Angka Nyata dari Database -->
            <div class="col-lg-7" data-reveal id="statsSection">
                <div class="stats-card-row" data-reveal-child>
                    <div class="stats-icon-circle" aria-hidden="true">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="stats-label">Total Judul Koleksi Buku ({{ $totalBuku }} eksemplar)</div>
                    <div class="stats-number" data-target="{{ $totalBuku }}">{{ $totalBuku }}</div>
                </div>

                <div class="stats-card-row" data-reveal-child>
                    <div class="stats-icon-circle" aria-hidden="true">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stats-label">Anggota Siswa Terdaftar</div>
                    <div class="stats-number" data-target="{{ $totalAnggota }}">{{ $totalAnggota }}</div>
                </div>

                <div class="stats-card-row" data-reveal-child>
                    <div class="stats-icon-circle" aria-hidden="true">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="stats-label">Transaksi Peminjaman Tercatat</div>
                    <div class="stats-number" data-target="{{ $totalPeminjaman }}">{{ $totalPeminjaman }}</div>
                </div>
            </div>
        </div>

        <!-- Yang Bisa Kamu Lakukan (Fitur Nyata Peminjam) -->
        <div class="pt-4 border-top" style="border-color: var(--ps-sand) !important;">
            <div class="text-center max-w-640 mx-auto mb-4" data-reveal>
                <h3 class="fw-bolder text-charcoal mb-2 font-display" style="font-size: 28px;">
                    Yang Bisa Kamu Lakukan
                </h3>
                <p class="text-warm-gray fs-6 mb-0">
                    Fitur yang tersedia setelah masuk sebagai anggota perpustakaan.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-reveal>
                    <div class="feature-pill-card">
                        <div class="feature-icon-bubble" aria-hidden="true">
                            <i class="bi bi-bookmark-heart"></i>
                        </div>
                        <h4 class="fw-bold text-charcoal mb-2" style="font-size: 18px;">Simpan ke Koleksi Saya</h4>
                        <p class="text-warm-gray small mb-3" style="line-height: 1.6;">
                            Simpan buku dari katalog atau halaman detail ke daftar Koleksi Saya agar mudah ditemukan lagi saat ingin dipinjam.
                        </p>
                        <div class="feature-card-footer mt-auto pt-3 border-top border-dashed d-flex align-items-center justify-content-between">
                            <span class="feature-meta-pill"><i class="bi bi-bookmark text-amber me-1" aria-hidden="true"></i> Daftar pribadi</span>
                            <span class="feature-badge-light">Koleksi Saya</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-reveal>
                    <div class="feature-pill-card">
                        <div class="feature-icon-bubble" aria-hidden="true">
                            <i class="bi bi-chat-square-quote"></i>
                        </div>
                        <h4 class="fw-bold text-charcoal mb-2" style="font-size: 18px;">Ulasan & Rating Pembaca</h4>
                        <p class="text-warm-gray small mb-3" style="line-height: 1.6;">
                            Tulis ulasan dan berikan nilai rating 1 hingga 5 bintang pada buku yang pernah Anda pinjam di halaman detail buku.
                        </p>
                        <div class="feature-card-footer mt-auto pt-3 border-top border-dashed d-flex align-items-center justify-content-between">
                            <div class="feature-stars d-flex gap-1" aria-label="Rating 1 sampai 5 bintang">
                                <i class="bi bi-star-fill text-amber" style="font-size: 13px;"></i>
                                <i class="bi bi-star-fill text-amber" style="font-size: 13px;"></i>
                                <i class="bi bi-star-fill text-amber" style="font-size: 13px;"></i>
                                <i class="bi bi-star-fill text-amber" style="font-size: 13px;"></i>
                                <i class="bi bi-star-fill" style="font-size: 13px; color: var(--ps-sand);"></i>
                            </div>
                            <span class="feature-badge-light">Bintang 1–5</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-reveal>
                    <div class="feature-pill-card">
                        <div class="feature-icon-bubble" aria-hidden="true">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="fw-bold text-charcoal mb-2" style="font-size: 18px;">Riwayat & Jatuh Tempo</h4>
                        <p class="text-warm-gray small mb-3" style="line-height: 1.6;">
                            Pantau pinjaman aktif, batas tanggal kembali maksimal 3 hari, status keterlambatan, serta arsip buku yang sudah dikembalikan.
                        </p>
                        <div class="feature-card-footer mt-auto pt-3 border-top border-dashed d-flex align-items-center justify-content-between">
                            <span class="feature-meta-pill"><i class="bi bi-hourglass-split text-amber me-1" aria-hidden="true"></i> Siklus 3 hari</span>
                            <span class="feature-badge-light">Riwayat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     BAGIAN 4: KONTAK & JAM LAYANAN (Dari config/perskull.php)
     ======================================================== -->
<section class="kontak-section-wrap landing-section-anchor" id="kontak">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4" data-reveal>
            <div>
                <div class="hero-badge-pill mb-2">
                    <i class="bi bi-geo-alt text-amber me-1" aria-hidden="true"></i> Kontak & Lokasi
                </div>
                <h2 class="display-6 fw-bolder text-charcoal mb-1" tabindex="-1">
                    Kontak & Jam Layanan
                </h2>
                <p class="text-warm-gray fs-6 mb-0">
                    Informasi resmi dan jam operasional layanan perpustakaan {{ config('perskull.sekolah.nama', 'SMK Negeri 1') }}.
                </p>
            </div>
            <a href="{{ route('public.katalog') }}" class="btn-landing-primary flex-shrink-0">
                <span>Lihat katalog</span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="row g-4" data-reveal>
            <div class="col-md-6">
                <div class="kontak-info-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="kontak-icon-circle" aria-hidden="true">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h3 class="fw-bold text-charcoal mb-0" style="font-size: 19px;">Informasi Sekolah</h3>
                    </div>

                    <dl class="kontak-dl mb-4">
                        <div class="kontak-dl-row">
                            <dt>Sekolah</dt>
                            <dd>{{ config('perskull.sekolah.nama') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Jurusan</dt>
                            <dd>{{ config('perskull.sekolah.jurusan') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Alamat</dt>
                            <dd>{{ config('perskull.sekolah.alamat') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Telepon</dt>
                            <dd>{{ config('perskull.sekolah.telepon') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Email</dt>
                            <dd id="schoolEmailText">{{ config('perskull.sekolah.email') }}</dd>
                        </div>
                    </dl>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="button"
                                class="btn-landing-outline py-2 px-3"
                                id="btnSalinEmail"
                                data-email="{{ config('perskull.sekolah.email') }}"
                                style="font-size: 13px;">
                            <i class="bi bi-clipboard me-1" aria-hidden="true"></i>
                            <span id="btnSalinEmailText">Salin email</span>
                        </button>
                        <span class="small fw-semibold" id="salinEmailFeedback" role="status" aria-live="polite" style="color: #2F6B45;"></span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="kontak-info-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="kontak-icon-circle" aria-hidden="true">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <h3 class="fw-bold text-charcoal mb-0" style="font-size: 19px;">Jam Buka Layanan</h3>
                    </div>

                    <dl class="kontak-dl mb-4">
                        <div class="kontak-dl-row">
                            <dt>Senin - Kamis</dt>
                            <dd>{{ config('perskull.jam_layanan.senin_kamis') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Jumat</dt>
                            <dd>{{ config('perskull.jam_layanan.jumat') }}</dd>
                        </div>
                        <div class="kontak-dl-row">
                            <dt>Sabtu - Minggu</dt>
                            <dd>{{ config('perskull.jam_layanan.sabtu_minggu') }}</dd>
                        </div>
                    </dl>

                    <div class="p-3 rounded-3 small text-warm-gray-dark" style="background-color: var(--ps-cream); border: 1.5px solid var(--ps-sand);">
                        Pelayanan peminjaman dan pengembalian buku fisik dilayani oleh petugas pada jam operasional di atas.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     AJAKAN BERGABUNG (CTA Panel Amber)
     ======================================================== -->
<section class="cta-section-wrap">
    <div class="container">
        <div class="cta-amber-panel" data-reveal>
            <div class="cta-deco-pulse cta-pulse-1" aria-hidden="true"></div>
            <div class="cta-deco-pulse cta-pulse-2" aria-hidden="true"></div>

            <div class="position-relative z-2 max-w-640 mx-auto">
                <h2 class="display-6 fw-bolder text-charcoal mb-3">
                    Mulai Pinjam Buku di PerSkull
                </h2>
                <p class="text-charcoal mb-4 fs-6 opacity-85" style="max-width: 520px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                    Daftarkan akun anggota dengan email @gmail.com atau masuk untuk meminjam koleksi buku perpustakaan sekolah.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn-landing-dark" data-magnetic>
                            Daftar Anggota Baru
                        </a>
                        <a href="{{ route('login') }}" class="btn-landing-outline border-charcoal text-charcoal" data-magnetic>
                            Masuk ke Akun
                        </a>
                    @else
                        <a href="{{ route('peminjam.beranda') }}" class="btn-landing-dark" data-magnetic>
                            Buka Beranda Saya
                        </a>
                        <a href="{{ route('public.katalog') }}" class="btn-landing-outline border-charcoal text-charcoal" data-magnetic>
                            Lihat Katalog
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
