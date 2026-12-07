@php
    $isPeminjamLayout = auth()->check() && auth()->user()->isPeminjam();
@endphp

@extends($isPeminjamLayout ? 'layouts.peminjam' : 'layouts.public')

@section('title', $buku->Judul . ' - Detail Buku')
@if($isPeminjamLayout)
    @section('page_title', 'Detail Buku')
    @section('page_subtitle', $buku->Judul)
@endif

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small">
        @unless($isPeminjamLayout)
            <li class="breadcrumb-item"><a href="{{ route('public.beranda') }}" class="text-warm-gray-dark text-decoration-none">Beranda</a></li>
        @endunless
        <li class="breadcrumb-item"><a href="{{ route('public.katalog') }}" class="text-warm-gray-dark text-decoration-none">Katalog</a></li>
        <li class="breadcrumb-item active text-charcoal fw-bold" aria-current="page">{{ Str::limit($buku->Judul, 40) }}</li>
    </ol>
</nav>

<div class="row g-4 mb-4">
    <!-- Kolom Sampul Buku & Tombol Aksi -->
    <div class="col-md-4 col-lg-3">
        <div class="card-perskull p-3 sticky-top" style="top: 88px;">
            <div class="landing-book-thumb-wrap rounded-3" style="aspect-ratio: 3/4;">
                @if($buku->Cover && file_exists(public_path($buku->Cover)))
                    <img src="{{ asset($buku->Cover) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $buku->Judul }}">
                @else
                    @php
                        $phThemes = ['ph-charcoal', 'ph-amber', 'ph-sand'];
                        $phTheme = $phThemes[$buku->BukuID % 3];
                    @endphp
                    <div class="lbc-placeholder {{ $phTheme }}">
                        <i class="bi bi-book lbc-ph-icon" style="font-size: 28px;"></i>
                        <div class="lbc-ph-initials" style="font-size: 38px;">{{ strtoupper(substr($buku->Judul, 0, 2)) }}</div>
                    </div>
                @endif
            </div>

            <div class="mt-3 text-center">
                <div class="mb-3 d-flex flex-column align-items-center gap-1">
                    @if($buku->is_tersedia)
                        <span class="badge-perskull badge-perskull-green px-3 py-1">
                            <span class="badge-dot"></span> Tersedia ({{ $buku->stok_tersedia }} / {{ (int)($buku->Stok ?? 0) }} eks.)
                        </span>
                    @else
                        <span class="badge-perskull badge-perskull-red px-3 py-1">
                            <span class="badge-dot"></span> Stok Habis (0 / {{ (int)($buku->Stok ?? 0) }} eks.)
                        </span>
                    @endif
                </div>

                @if(($punyaTerlambat ?? false))
                    <div class="p-2 rounded-3 mb-2 small text-start" style="background-color: #F8DDD7; color: #A63A2B; border: 1px solid rgba(166, 58, 43, 0.25);">
                        Pinjaman baru diblokir karena ada buku Anda yang melewati batas kembali (Terlambat).
                    </div>
                    <a href="{{ route('peminjam.pengembalian') }}" class="btn-landing-outline w-100 py-2">
                        Kembalikan Buku Dulu
                    </a>
                @elseif(($sudahDiajukanAtauDipinjam ?? false))
                    <button class="btn-landing-outline w-100 py-2" disabled>
                        Sudah Diajukan / Dipinjam
                    </button>
                    <small class="text-warm-gray-dark d-block mt-1" style="font-size: 11px;">Cek status di menu Pengajuan atau Pengembalian.</small>
                @elseif(($jumlahBerjalan ?? 0) >= 3)
                    <button class="btn-landing-outline w-100 py-2" disabled>
                        Kuota 3 Buku Penuh
                    </button>
                    <small class="text-warm-gray-dark d-block mt-1" style="font-size: 11px;">Maksimal 3 buku aktif atau menunggu konfirmasi.</small>
                @elseif($buku->is_tersedia)
                    <form action="{{ route('public.buku.pinjam', $buku->BukuID) }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-2">
                            <label for="detailTglPinjam" class="form-label small fw-bold text-charcoal mb-1">Tanggal Mulai Pinjam</label>
                            <input type="date" name="TanggalPeminjaman" id="detailTglPinjam"
                                   value="{{ old('TanggalPeminjaman', date('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label for="detailTglKembali" class="form-label small fw-bold text-charcoal mb-1">Rencana Kembali (Maks. 3 Hari)</label>
                            <input type="date" name="TanggalPengembalian" id="detailTglKembali"
                                   value="{{ old('TanggalPengembalian', date('Y-m-d', strtotime('+3 days'))) }}"
                                   min="{{ date('Y-m-d') }}"
                                   max="{{ date('Y-m-d', strtotime('+3 days')) }}"
                                   class="form-control form-control-sm" required>
                            <small class="text-warm-gray d-block mt-1" style="font-size: 11px;">Tanggal lalu tidak dapat dipilih. Pengajuan menunggu konfirmasi admin.</small>
                        </div>
                        <button type="submit" class="btn-landing-primary w-100" style="height: 40px; padding: 0 14px; font-size: 13.5px; white-space: nowrap;">
                            <i class="bi bi-box-arrow-up-right"></i> Ajukan Pinjam
                        </button>
                    </form>
                @else
                    <button class="btn-landing-outline w-100" style="height: 40px; padding: 0 14px; font-size: 13.5px; white-space: nowrap;" disabled>
                        Stok Habis
                    </button>
                    <small class="text-warm-gray-dark d-block mt-1" style="font-size: 11px;">Semua eksemplar sedang dipinjam atau menunggu persetujuan.</small>
                @endif

                @auth
                    @if(auth()->user()->isPeminjam())
                        <div class="mt-2">
                            @if($sudahDiKoleksi)
                                <form action="{{ route('peminjam.koleksi.hapus', $buku->BukuID) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-landing-outline text-danger w-100" style="height: 40px; padding: 0 14px; font-size: 13.5px; white-space: nowrap;">
                                        <i class="bi bi-bookmark-x"></i> Hapus Koleksi
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('peminjam.koleksi.tambah', $buku->BukuID) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-landing-outline w-100" style="height: 40px; padding: 0 14px; font-size: 13.5px; white-space: nowrap;">
                                        <i class="bi bi-bookmark-plus"></i> Simpan Koleksi
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Kolom Detail Metadata & Ulasan -->
    <div class="col-md-8 col-lg-9">
        <div class="card-perskull mb-4">
            <div class="card-perskull-body">
                <h2 class="fw-bolder mb-2 text-charcoal">{{ $buku->Judul }}</h2>
                
                <div class="d-flex flex-wrap gap-2 align-items-center mb-4">
                    @foreach($buku->kategoribuku as $kat)
                        <a href="{{ route('public.katalog', ['kategori' => $kat->KategoriID]) }}" class="badge-perskull badge-perskull-neutral text-decoration-none">
                            {{ $kat->NamaKategori }}
                        </a>
                    @endforeach
                    <span class="text-warm-gray-dark small ms-2 border-start ps-3">
                        Rating: <strong class="text-charcoal">{{ $buku->rating_rata_rata }}</strong> / 5.0 ({{ $buku->ulasanbuku->count() }} ulasan)
                    </span>
                </div>

                <!-- Detail Grid -->
                <div class="row g-3 p-3 rounded-3 mb-4" style="background-color: var(--ps-cream); border: 1.5px solid var(--ps-sand);">
                    <div class="col-sm-6 col-md-3">
                        <span class="text-warm-gray-dark small d-block">Penulis</span>
                        <strong class="text-charcoal">{{ $buku->Penulis }}</strong>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <span class="text-warm-gray-dark small d-block">Penerbit</span>
                        <strong class="text-charcoal">{{ $buku->Penerbit }}</strong>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <span class="text-warm-gray-dark small d-block">Tahun Terbit</span>
                        <strong class="text-charcoal">{{ $buku->TahunTerbit }}</strong>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <span class="text-warm-gray-dark small d-block">Frekuensi Pinjam</span>
                        <strong class="text-charcoal">{{ $buku->total_peminjaman }} kali</strong>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-charcoal mb-2">Sinopsis Buku</h5>
                    <p class="text-warm-gray-dark" style="line-height: 1.7; font-size: 14.5px;">
                        {{ $buku->Sinopsis ?? 'Belum ada sinopsis untuk buku ini.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Ulasan Pembaca -->
        <div class="card-perskull mb-4">
            <div class="card-perskull-header">
                <div>
                    <h5 class="fw-bold mb-0 text-charcoal">Ulasan & Rating Pembaca</h5>
                    <small class="text-warm-gray">Ulasan dari siswa yang telah meminjam buku ini.</small>
                </div>
            </div>
            <div class="card-perskull-body">
                @if($buku->ulasanbuku->isEmpty())
                    <p class="text-warm-gray-dark small mb-3">Belum ada ulasan untuk buku ini. Jadilah peminjam pertama yang memberikan ulasan!</p>
                @else
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach($buku->ulasanbuku as $u)
                            <div class="p-3 rounded-3" style="background-color: var(--ps-cream); border: 1.5px solid var(--ps-sand);">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-charcoal small">{{ $u->user->NamaLengkap ?? 'Peminjam' }}</span>
                                    <span class="badge-perskull badge-perskull-yellow" style="font-size: 11px;">
                                        <i class="bi bi-star-fill text-amber"></i> {{ $u->Rating }} / 5
                                    </span>
                                </div>
                                <p class="text-warm-gray-dark small mb-0">{{ $u->Ulasan }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @auth
                    @if(auth()->user()->isPeminjam())
                        <div class="pt-3 border-top">
                            <h6 class="fw-bold text-charcoal mb-2">Tulis Ulasan Anda</h6>
                            <form action="{{ route('peminjam.ulasan.kirim', $buku->BukuID) }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-sm-3">
                                        <label class="form-label small">Rating Nilai (1 - 5)</label>
                                        <select name="Rating" class="form-select" required>
                                            <option value="5">5 - Sangat Bagus</option>
                                            <option value="4">4 - Bagus</option>
                                            <option value="3">3 - Cukup</option>
                                            <option value="2">2 - Kurang</option>
                                            <option value="1">1 - Tidak Menarik</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-9">
                                        <label class="form-label small">Ulasan Singkat</label>
                                        <textarea name="Ulasan" rows="2" class="form-control" placeholder="Tulis pendapat atau manfaat membaca buku ini..." required></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn-landing-primary">
                                    Kirim Ulasan
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <div class="p-3 rounded-3 text-center small text-warm-gray-dark" style="background-color: var(--ps-cream); border: 1.5px solid var(--ps-sand);">
                        <a href="{{ route('login') }}" class="fw-bold text-amber">Masuk</a> untuk memberikan ulasan pada buku ini.
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var s = document.getElementById('detailTglPinjam');
    var e = document.getElementById('detailTglKembali');
    if (!s || !e) return;
    function syncDetailRange() {
        if (!s.value) return;
        var p = s.value.split('-');
        var d = new Date(Number(p[0]), Number(p[1]) - 1, Number(p[2]));
        d.setDate(d.getDate() + 3);
        var minStr = s.value;
        var maxStr = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        e.min = minStr;
        e.max = maxStr;
        if (!e.value || e.value < minStr || e.value > maxStr) {
            e.value = maxStr;
        }
    }
    s.addEventListener('change', syncDetailRange);
    syncDetailRange();
});
</script>
@endpush
@endsection
