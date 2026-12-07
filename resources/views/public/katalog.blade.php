@php
    $isPeminjamLayout = auth()->check() && auth()->user()->isPeminjam();
    $hasActiveFilter = request()->filled('q') || request()->filled('kategori') || request()->boolean('hanya_tersedia');
@endphp

@extends($isPeminjamLayout ? 'layouts.peminjam' : 'layouts.public')

@section('title', 'Katalog Koleksi Buku - PerSkull')
@if($isPeminjamLayout)
    @section('page_title', 'Katalog Koleksi Buku')
    @section('page_subtitle', 'Jelajahi koleksi buku perpustakaan. Saring berdasarkan judul, kategori, atau ketersediaan.')
@endif

@section('content')
@unless($isPeminjamLayout)
    <!-- Header Halaman Standar (Mode Tamu) -->
    <div class="page-header-box">
        <div class="page-header-badge">
            <i class="bi bi-book"></i> Katalog Pustaka
        </div>
        <h1 class="page-header-title">Katalog Koleksi Buku</h1>
        <p class="page-header-subtitle">Jelajahi seluruh koleksi buku perpustakaan {{ config('perskull.sekolah.nama', 'SMK Negeri 1') }}. Saring berdasarkan judul, kategori, atau ketersediaan.</p>
    </div>
@endunless

<!-- Card Filter & Pencarian Warm Dashboard -->
<div class="card-perskull mb-4">
    <div class="card-perskull-body p-3 p-md-4">
        <form action="{{ route('public.katalog') }}#hasil-katalog" method="GET" id="katalogFilterForm">
            <div class="row g-2 align-items-center">
                <!-- Kolom Input Pencarian -->
                <div class="col-lg-5 col-md-5">
                    <div class="search-box-wrapper position-relative">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y text-warm-gray" style="left: 16px; font-size: 14px;" aria-hidden="true"></i>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               maxlength="100"
                               class="form-control ps-5"
                               aria-label="Cari buku"
                               placeholder="Cari judul, nama penulis, atau penerbit..."
                               style="height: 44px; border-radius: 12px; border: 1.5px solid var(--ps-sand); font-size: 14px; background-color: #FFFFFF;">
                    </div>
                </div>

                <!-- Dropdown Kategori -->
                <div class="col-lg-3 col-md-3">
                    <div class="filter-select-wrapper">
                        <select name="kategori" class="form-select" aria-label="Pilih Kategori" onchange="this.form.submit()" style="height: 44px; border-radius: 12px; border: 1.5px solid var(--ps-sand); font-size: 14px; background-color: #FFFFFF;">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->KategoriID }}" {{ request('kategori') == $kat->KategoriID ? 'selected' : '' }}>
                                    {{ $kat->NamaKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Checkbox Hanya Tersedia -->
                <div class="col-lg-2 col-md-2">
                    <div class="form-check pt-1 ms-1 d-flex align-items-center gap-2">
                        <input class="form-check-input"
                               type="checkbox"
                               name="hanya_tersedia"
                               value="1"
                               id="hanyaTersedia"
                               onchange="this.form.submit()"
                               {{ request()->boolean('hanya_tersedia') ? 'checked' : '' }}
                               style="cursor: pointer; width: 18px; height: 18px;">
                        <label class="form-check-label small fw-semibold text-charcoal mb-0" for="hanyaTersedia" style="cursor: pointer; font-size: 13.5px;">
                            Hanya Tersedia
                        </label>
                    </div>
                </div>

                <!-- Tombol Aksi Filter & Reset -->
                <div class="col-lg-2 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn-landing-primary flex-grow-1" style="height: 44px; font-size: 13.5px;">
                        <i class="bi bi-funnel me-1" aria-hidden="true"></i> Filter
                    </button>
                    @if($hasActiveFilter)
                        <a href="{{ route('public.katalog') }}" class="btn-landing-outline text-charcoal d-inline-flex align-items-center justify-content-center px-3" style="height: 44px;" title="Atur ulang" aria-label="Atur ulang">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Baris Filter Kategori Cepat (Maksimal 6 dari Database) -->
            @if(isset($kategoriChips) && $kategoriChips->isNotEmpty())
                <div class="d-flex flex-wrap align-items-center gap-2 pt-3 mt-3 border-top">
                    <span class="small text-warm-gray-dark fw-bold me-1" style="font-size: 12px;">Kategori Pilihan:</span>
                    <a href="{{ route('public.katalog', array_merge(request()->except(['kategori', 'page']))) }}#hasil-katalog"
                       class="badge-perskull text-decoration-none {{ !request()->filled('kategori') ? 'bg-charcoal text-white' : 'bg-cream text-charcoal border' }}"
                       style="font-size: 12px; padding: 5px 12px;">
                        Semua
                    </a>
                    @foreach($kategoriChips as $chipKat)
                        <a href="{{ route('public.katalog', array_merge(request()->except('page'), ['kategori' => $chipKat->KategoriID])) }}#hasil-katalog"
                           class="badge-perskull text-decoration-none {{ request('kategori') == $chipKat->KategoriID ? 'bg-amber text-charcoal fw-bold' : 'bg-cream text-charcoal border' }}"
                           style="font-size: 12px; padding: 5px 12px;">
                            {{ $chipKat->NamaKategori }}
                        </a>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Baris Informasi Hasil Pencarian / Jumlah Koleksi -->
<div id="hasil-katalog" style="scroll-margin-top: 90px;" class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 px-1">
    <div class="small text-warm-gray-dark" style="font-size: 13.5px;">
        @if($bukuList->total() > 0)
            Menampilkan <strong class="text-charcoal">{{ $bukuList->count() }}</strong> dari <strong class="text-charcoal">{{ $bukuList->total() }}</strong> buku
        @else
            Menampilkan <strong class="text-charcoal">0</strong> buku
        @endif
    </div>

    @if($hasActiveFilter)
        <div class="d-flex flex-wrap align-items-center gap-1">
            <span class="small text-warm-gray-dark me-1" style="font-size: 12px;">Filter aktif:</span>
            @if(request()->filled('q'))
                <a href="{{ route('public.katalog', request()->except(['q', 'page'])) }}#hasil-katalog" class="badge-perskull bg-cream text-charcoal border text-decoration-none small py-1 px-2" style="font-size: 11.5px;" title="Hapus kata kunci">
                    Kata kunci: "{{ request('q') }}" <i class="bi bi-x ms-1" aria-hidden="true"></i>
                </a>
            @endif
            @if(request()->filled('kategori'))
                @php
                    $activeKat = $kategoriList->firstWhere('KategoriID', request('kategori'));
                @endphp
                @if($activeKat)
                    <a href="{{ route('public.katalog', request()->except(['kategori', 'page'])) }}#hasil-katalog" class="badge-perskull bg-cream text-charcoal border text-decoration-none small py-1 px-2" style="font-size: 11.5px;" title="Hapus filter kategori">
                        Kategori: {{ $activeKat->NamaKategori }} <i class="bi bi-x ms-1" aria-hidden="true"></i>
                    </a>
                @endif
            @endif
            @if(request()->boolean('hanya_tersedia'))
                <a href="{{ route('public.katalog', request()->except(['hanya_tersedia', 'page'])) }}#hasil-katalog" class="badge-perskull bg-status-green text-status-green text-decoration-none small py-1 px-2" style="font-size: 11.5px;" title="Hapus filter tersedia">
                    Hanya Tersedia <i class="bi bi-x ms-1" aria-hidden="true"></i>
                </a>
            @endif
            <a href="{{ route('public.katalog') }}" class="small text-decoration-none ms-2 fw-bold" style="font-size: 12px; color: var(--ps-amber-dark);">Atur ulang</a>
        </div>
    @endif
</div>

<!-- Grid Buku -->
@if($bukuList->isEmpty())
    <div class="empty-state-box">
        <div class="empty-state-icon">
            <i class="bi bi-journal-x"></i>
        </div>
        <h4 class="fw-bold text-charcoal mb-1 font-display">
            {{ $hasActiveFilter ? 'Tidak ada buku yang cocok dengan filter ini' : 'Belum ada koleksi buku' }}
        </h4>
        <p class="text-warm-gray-dark small mb-4">
            {{ $hasActiveFilter
                ? 'Ubah kata kunci pencarian atau atur ulang filter untuk melihat buku lainnya.'
                : 'Saat ini belum ada koleksi buku yang terdaftar di perpustakaan.' }}
        </p>
        @if($hasActiveFilter)
            <div>
                <a href="{{ route('public.katalog') }}" class="btn-landing-primary px-4 py-2">
                    Atur ulang filter
                </a>
            </div>
        @endif
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-md-4 mb-4">
        @foreach($bukuList as $buku)
            <div class="col">
                <x-card-buku :buku="$buku" />
            </div>
        @endforeach
    </div>

    <!-- Pagination Bentuk Pil -->
    <div class="d-flex justify-content-center pt-3 pb-4">
        {{ $bukuList->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
