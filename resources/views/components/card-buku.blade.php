@props(['buku', 'extraAction' => null])

@php
    $phThemes = ['ph-charcoal', 'ph-amber', 'ph-sand'];
    $phTheme = $phThemes[$buku->BukuID % 3];
    $stokTersedia = $buku->stok_tersedia ?? 0;
    $tersedia = $stokTersedia > 0;
@endphp

<div class="landing-book-card h-100">
    <!-- Sampul Buku (3:4, dapat diklik ke detail) -->
    <a href="{{ route('public.buku.detail', $buku->BukuID) }}" class="landing-book-thumb-wrap d-block text-decoration-none" aria-label="Lihat detail {{ $buku->Judul }}">
        @if($buku->Cover && file_exists(public_path($buku->Cover)))
            <img src="{{ asset($buku->Cover) }}" alt="{{ $buku->Judul }}" loading="lazy">
        @else
            <div class="lbc-placeholder {{ $phTheme }}">
                <i class="bi bi-book lbc-ph-icon"></i>
                <div class="lbc-ph-initials">{{ strtoupper(substr($buku->Judul, 0, 2)) }}</div>
            </div>
        @endif

        <!-- Badge status di pojok kanan atas sampul -->
        <span class="lbc-badge {{ $tersedia ? 'lbc-badge-green' : 'lbc-badge-yellow' }}" style="{{ !$tersedia ? 'background-color: #F8DDD7; color: #A63A2B;' : '' }}">
            <span class="badge-dot"></span>
            {{ $tersedia ? 'Tersedia (' . $stokTersedia . ')' : 'Habis' }}
        </span>
    </a>

    <!-- Informasi Buku -->
    <div class="landing-book-body">
        <h3 class="landing-book-title" title="{{ $buku->Judul }}">
            <a href="{{ route('public.buku.detail', $buku->BukuID) }}" class="text-charcoal text-decoration-none">
                {{ $buku->Judul }}
            </a>
        </h3>
        <div class="landing-book-author">{{ $buku->Penulis }}</div>
        <div class="landing-book-meta">{{ $buku->Penerbit }} &middot; {{ $buku->TahunTerbit }}</div>

        <!-- Tombol Aksi (satu baris sejajar) -->
        <div class="landing-book-actions">
            @if($tersedia)
                <form action="{{ route('public.buku.pinjam', $buku->BukuID) }}" method="POST" class="flex-grow-1 m-0">
                    @csrf
                    <button type="submit" class="btn-landing-primary w-100" title="Ajukan peminjaman buku">Ajukan</button>
                </form>
            @else
                <button type="button" class="btn-landing-outline flex-grow-1" disabled>Habis</button>
            @endif
            <a href="{{ route('public.buku.detail', $buku->BukuID) }}" class="btn-landing-outline" title="Detail Buku">Detail</a>

            @if($extraAction)
                {!! $extraAction !!}
            @endif
        </div>
    </div>
</div>
