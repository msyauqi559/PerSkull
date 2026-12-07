@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $isPeminjam = auth()->check() && auth()->user()->isPeminjam();
    $layout = $isAdmin ? 'layouts.admin' : ($isPeminjam ? 'layouts.peminjam' : 'layouts.public');
    $homeUrl = $isAdmin ? route('admin.dashboard') : ($isPeminjam ? route('peminjam.beranda') : route('public.beranda'));
    $homeLabel = $isAdmin ? 'Kembali ke Dashboard' : ($isPeminjam ? 'Kembali ke Beranda Saya' : 'Kembali ke Beranda');
@endphp

@extends($layout)

@section('title', '404 - Halaman Tidak Ditemukan - PerSkull')
@if($isAdmin || $isPeminjam)
    @section('page_title', 'Halaman Tidak Ditemukan')
@endif

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6 text-center">
        <div class="{{ $isAdmin ? 'admin-card' : 'card-perskull' }} p-5">
            <div class="display-3 fw-bolder mb-3 text-warm-gray font-display" style="font-weight: 700;">404</div>
            <h3 class="fw-bold mb-2 text-charcoal font-display">Halaman Tidak Ditemukan</h3>
            <p class="text-warm-gray-dark mb-4" style="line-height: 1.6;">
                Halaman atau data buku yang Anda tuju tidak ditemukan atau mungkin telah dipindahkan.
            </p>
            <div>
                <a href="{{ $homeUrl }}" class="{{ $isAdmin ? 'btn-admin-primary' : 'btn-landing-primary' }}">
                    {{ $homeLabel }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
