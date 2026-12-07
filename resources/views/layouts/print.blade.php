<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Laporan - PerSkull')</title>

    <!-- Preload Font Lokal: Plus Jakarta Sans & Fraunces -->
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/fraunces-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!-- Bootstrap 5.3.3 CSS (Versi Terkunci) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Tema PerSkull & Gaya Cetak -->
    <link rel="stylesheet" href="{{ asset('css/perskull.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        body {
            font-family: var(--ps-font-body) !important;
            background-color: #FFFFFF;
            color: #1F1F1D;
            font-size: 11pt;
            line-height: 1.5;
        }

        .kop-surat {
            border-bottom: 3px double #1F1F1D;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }

        .kop-surat h4 {
            margin: 0;
            font-size: 16pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1F1F1D;
        }

        .kop-surat h5 {
            margin: 4px 0;
            font-size: 12pt;
            font-weight: 700;
            color: #1F1F1D;
        }

        .kop-surat p {
            margin: 0;
            font-size: 9.5pt;
            color: #5F594F;
        }

        .table-print {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        .table-print th, .table-print td {
            border: 1px solid #7C756C;
            padding: 8px 10px;
            font-size: 10pt;
            page-break-inside: avoid;
        }

        .table-print th {
            background-color: #F2EADB !important;
            color: #1F1F1D;
            font-weight: 700;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .ttd-box {
            margin-top: 36px;
            float: right;
            text-align: center;
            width: 240px;
            page-break-inside: avoid;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0 !important;
            }
            @page {
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body class="p-4">

    <!-- Tombol Cetak Browser (Hilang Saat Diprint) -->
    <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-white p-3 border rounded-3 shadow-sm" style="border-color: var(--ps-sand, #E2D7C8) !important;">
        <div>
            <strong class="text-dark">Pratinjau Dokumen Cetak Laporan PerSkull</strong>
            <p class="mb-0 text-secondary small">Dokumen siap dicetak ke printer fisik atau disimpan sebagai PDF (Kertas A4 / F4).</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn-admin-primary px-3">
                <i class="bi bi-printer"></i> Cetak Dokumen
            </button>
            <button onclick="window.close()" class="btn-admin-outline px-3">
                Tutup
            </button>
        </div>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat text-center">
        <h4>PerSkull Perpustakaan Sekolah</h4>
        <h5>{{ config('perskull.sekolah.nama') }} &bull; {{ config('perskull.sekolah.jurusan') }}</h5>
        <p>{{ config('perskull.sekolah.alamat') }} | Telp: {{ config('perskull.sekolah.telepon') }} | Email: {{ config('perskull.sekolah.email') }}</p>
    </div>

    <!-- Konten Laporan -->
    <main>
        @yield('content')
    </main>

    <!-- Tanda Tangan Dokumen Cetak -->
    <div class="ttd-box">
        <p class="mb-1 small text-secondary">Dicetak pada: {{ date('d/m/Y H:i') }} WIB</p>
        <p class="mb-5 small text-secondary">Petugas / Administrator,</p>
        <div style="height: 48px;"></div>
        <p class="fw-bold mb-0 text-dark text-decoration-underline">{{ auth()->user()->NamaLengkap ?? 'Administrator' }}</p>
        <small class="text-secondary">NIP/ID: {{ auth()->user()->Username ?? 'admin' }}</small>
    </div>

</body>
</html>
