@extends('layouts.peminjam')

@section('title', 'Koleksi Saya - PerSkull')
@section('page_title', 'Koleksi Saya')
@section('page_subtitle', 'Daftar buku yang Anda simpan untuk dibaca atau dipinjam kemudian.')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('public.katalog') }}" class="btn-landing-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah dari Katalog
    </a>
</div>

@if($koleksiList->isEmpty())
    <div class="empty-state-box">
        <div class="empty-state-icon">
            <i class="bi bi-bookmark text-charcoal"></i>
        </div>
        <h4 class="fw-bold text-charcoal mb-1">Koleksi Pribadi Masih Kosong</h4>
        <p class="text-warm-gray-dark small mb-4">Anda belum menyimpan buku favorit. Jelajahi katalog buku dan klik "Simpan ke Koleksi".</p>
        <div>
            <a href="{{ route('public.katalog') }}" class="btn-landing-primary">
                Buka Katalog Buku
            </a>
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 g-md-4 mb-4">
        @foreach($koleksiList as $item)
            @if($item->buku)
                <div class="col">
                    @php
                        $deleteBtn = '<form action="' . route('peminjam.koleksi.hapus', $item->buku->BukuID) . '" method="POST" class="d-inline m-0" data-confirm-title="Hapus dari Koleksi?" data-confirm-text="Apakah Anda yakin ingin menghapus buku ini dari koleksi?" data-confirm-btn="Ya, Hapus" data-confirm-danger="true">'
                            . csrf_field()
                            . method_field('DELETE')
                            . '<button type="submit" class="btn-landing-outline text-danger px-2 py-1" style="font-size: 13px;" title="Hapus dari Koleksi">'
                            . '<i class="bi bi-trash"></i>'
                            . '</button>'
                            . '</form>';
                    @endphp
                    <x-card-buku :buku="$item->buku" :extraAction="$deleteBtn" />
                </div>
            @endif
        @endforeach
    </div>

    <!-- Pagination Bentuk Pil -->
    <div class="d-flex justify-content-center pt-2">
        {{ $koleksiList->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
