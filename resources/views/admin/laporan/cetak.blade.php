@extends('layouts.print')

@section('title', 'Laporan ' . ucfirst(str_replace('_', ' ', $jenis)) . ' - PerSkull')

@section('content')
<div class="mb-3 text-center">
    <h5 class="fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">
        LAPORAN {{ strtoupper(str_replace('_', ' ', $jenis)) }}
    </h5>
    @if($jenis !== 'anggota')
        <p class="mb-0 small text-secondary">
            Periode: {{ \Carbon\Carbon::parse($tglMulai)->translatedFormat('d F Y') }} sampai dengan {{ \Carbon\Carbon::parse($tglSelesai)->translatedFormat('d F Y') }}
        </p>
    @else
        <p class="mb-0 small text-secondary">
            Data Seluruh Anggota Terdaftar per Tanggal {{ $tanggalCetak }}
        </p>
    @endif
</div>

@if($dataLaporan->isEmpty())
    <div class="p-4 text-center border rounded-3 my-4" style="border-color: #7C756C !important; background-color: #FAF6EE;">
        <span class="small text-secondary">Tidak ada data pada periode ini.</span>
    </div>
@else
    <table class="table-print">
        <thead>
            @if($jenis === 'buku_populer')
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th style="width: 100px;">Frekuensi</th>
                </tr>
            @elseif($jenis === 'anggota')
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Anggota</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th style="width: 90px;">Total Pinjam</th>
                </tr>
            @else
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @foreach($dataLaporan as $index => $item)
                @if($jenis === 'buku_populer')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->Judul }}</strong></td>
                        <td>{{ $item->Penulis }}</td>
                        <td>{{ $item->Penerbit }}</td>
                        <td class="text-center">{{ $item->TahunTerbit }}</td>
                        <td>
                            {{ $item->kategoribuku->pluck('NamaKategori')->implode(', ') }}
                        </td>
                        <td class="text-center"><strong>{{ $item->peminjaman_count ?? $item->total_dipinjam }} kali</strong></td>
                    </tr>
                @elseif($jenis === 'anggota')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->NamaLengkap }}</strong></td>
                        <td>{{ $item->Username }}</td>
                        <td>{{ $item->Email }}</td>
                        <td>{{ $item->Alamat }}</td>
                        <td class="text-center">{{ $item->peminjaman_count }}x</td>
                    </tr>
                @else
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->user->NamaLengkap ?? 'Peminjam' }}</strong>
                            <div><small>({{ $item->user->Username ?? '-' }})</small></div>
                        </td>
                        <td>
                            {{ $item->buku->Judul ?? 'Buku Dihapus' }}
                        </td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->TanggalPeminjaman)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            {{ ($item->StatusPeminjaman === 'Dikembalikan' && $item->TanggalPengembalian) ? \Carbon\Carbon::parse($item->TanggalPengembalian)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            @if($item->StatusPeminjaman === 'Menunggu')
                                Menunggu
                            @elseif($item->StatusPeminjaman === 'Ditolak')
                                Ditolak
                            @elseif($item->StatusPeminjaman === 'Dikembalikan')
                                Dikembalikan
                            @elseif($item->is_terlambat)
                                Terlambat ({{ $item->hari_terlambat }} hari)
                            @else
                                Dipinjam
                            @endif
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
@endif
@endsection
