<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\KoleksiPribadi;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::updateOrCreate(
            ['Username' => 'admin'],
            [
                'Password' => Hash::make('Admin123'),
                'Email' => 'admin@gmail.com',
                'NamaLengkap' => 'Administrator Perpustakaan',
                'Alamat' => 'Ruang Perpustakaan SMK Negeri 1',
                'role' => 'admin',
            ]
        );

        // 2. Tiga Akun Peminjam (Siswa)
        $siswa1 = User::updateOrCreate(
            ['Username' => 'fauzian'],
            [
                'Password' => Hash::make('password123'),
                'Email' => 'fauzi.ahmad@siswa.sch.id',
                'NamaLengkap' => 'Ahmad Fauzi',
                'Alamat' => 'Jl. Merpati No. 12, Kel. Sukamaju',
                'role' => 'peminjam',
            ]
        );

        $siswa2 = User::updateOrCreate(
            ['Email' => 'siti.rahma@siswa.sch.id'],
            [
                'Username' => 'siti_aisyah',
                'Password' => Hash::make('password123'),
                'NamaLengkap' => 'Siti Aisyah',
                'Alamat' => 'Jl. Mawar Indah Blok B3 No. 7',
                'role' => 'peminjam',
            ]
        );

        $siswa3 = User::updateOrCreate(
            ['Username' => 'budi_santoso'],
            [
                'Password' => Hash::make('password123'),
                'Email' => 'budi.santoso@siswa.sch.id',
                'NamaLengkap' => 'Budi Santoso',
                'Alamat' => 'Jl. Cendrawasih No. 45',
                'role' => 'peminjam',
            ]
        );

        // 3. Enam Kategori Buku
        $kategoriList = [
            'Teknologi & Komputer',
            'Sains & Matematika',
            'Fiksi & Sastra',
            'Sejarah & Budaya',
            'Pengembangan Diri',
            'Kewirausahaan & Bisnis',
        ];

        $kategoriModels = [];
        foreach ($kategoriList as $namaKategori) {
            $kategoriModels[$namaKategori] = KategoriBuku::updateOrCreate(
                ['NamaKategori' => $namaKategori]
            );
        }

        // 4. Enam Belas Buku Nyata dan Masuk Akal
        $bukuData = [
            [
                'Judul' => 'Dasar Pemrograman Web dengan PHP dan MySQL',
                'Penulis' => 'Budi Raharjo',
                'Penerbit' => 'Informatika Bandung',
                'TahunTerbit' => 2021,
                'Sinopsis' => 'Buku panduan praktis untuk memahami konsep pemrograman web sisi server, pengelolaan basis data relasional, dan pembuatan aplikasi dinamis bagi siswa kejuruan.',
                'kategori' => ['Teknologi & Komputer'],
            ],
            [
                'Judul' => 'Clean Code: Panduan Menulis Kode yang Rapi',
                'Penulis' => 'Robert C. Martin',
                'Penerbit' => 'Prentice Hall',
                'TahunTerbit' => 2019,
                'Sinopsis' => 'Prinsip, pola, dan praktik terbaik dalam rekayasa perangkat lunak agar kode mudah dibaca, diuji, dipelihara, dan dikembangkan secara tim.',
                'kategori' => ['Teknologi & Komputer'],
            ],
            [
                'Judul' => 'Laskar Pelangi',
                'Penulis' => 'Andrea Hirata',
                'Penerbit' => 'Bentang Pustaka',
                'TahunTerbit' => 2005,
                'Sinopsis' => 'Kisah perjuangan sepuluh anak di Belitung dalam menempuh pendidikan di tengah berbagai keterbatasan fasilitas dan tantangan hidup.',
                'kategori' => ['Fiksi & Sastra'],
            ],
            [
                'Judul' => 'Bumi Manusia',
                'Penulis' => 'Pramoedya Ananta Toer',
                'Penerbit' => 'Hasta Mitra',
                'TahunTerbit' => 2005,
                'Sinopsis' => 'Roman sejarah yang mengisahkan pergulatan Minke, seorang pemuda pribumi terpelajar, menghadapi ketidakadilan sistem kolonial Hindia Belanda.',
                'kategori' => ['Fiksi & Sastra', 'Sejarah & Budaya'],
            ],
            [
                'Judul' => 'Struktur Data dan Algoritma dengan Python',
                'Penulis' => 'Rinaldi Munir',
                'Penerbit' => 'Informatika',
                'TahunTerbit' => 2022,
                'Sinopsis' => 'Penjelasan sistematis mengenai konsep algoritma komputasi, analisis kompleksitas waktu, serta implementasi struktur data dasar hingga lanjut.',
                'kategori' => ['Teknologi & Komputer'],
            ],
            [
                'Judul' => 'Sejarah Nasional Indonesia: Zaman Pergerakan',
                'Penulis' => 'Sartono Kartodirdjo',
                'Penerbit' => 'Balai Pustaka',
                'TahunTerbit' => 2010,
                'Sinopsis' => 'Rekonstruksi mendalam mengenai lahirnya kesadaran kebangsaan, organisasi pergerakan awal, dan strategi perjuangan kemerdekaan Indonesia.',
                'kategori' => ['Sejarah & Budaya'],
            ],
            [
                'Judul' => 'Fisika Dasar untuk Sains dan Teknik',
                'Penulis' => 'Halliday & Resnick',
                'Penerbit' => 'Erlangga',
                'TahunTerbit' => 2018,
                'Sinopsis' => 'Buku teks standar yang mengupas mekanika, termodinamika, gelombang, dan elektromagnetisme dengan pendekatan pemecahan masalah ilmiah.',
                'kategori' => ['Sains & Matematika'],
            ],
            [
                'Judul' => 'Filosofi Teras',
                'Penulis' => 'Henry Manampiring',
                'Penerbit' => 'Kompas',
                'TahunTerbit' => 2019,
                'Sinopsis' => 'Penerapan filsafat Stoisisme kuno untuk melatih ketenangan mental, pengendalian emosi negatif, dan ketangguhan generasi muda masa kini.',
                'kategori' => ['Pengembangan Diri'],
            ],
            [
                'Judul' => 'Atomic Habits',
                'Penulis' => 'James Clear',
                'Penerbit' => 'Gramedia Pustaka Utama',
                'TahunTerbit' => 2020,
                'Sinopsis' => 'Metode teruji untuk membangun kebiasaan baik dan memutus kebiasaan buruk melalui perbaikan kecil yang konsisten setiap hari.',
                'kategori' => ['Pengembangan Diri'],
            ],
            [
                'Judul' => 'Rancang Bangun Jaringan Komputer',
                'Penulis' => 'Iwan Sofana',
                'Penerbit' => 'Informatika',
                'TahunTerbit' => 2020,
                'Sinopsis' => 'Konfigurasi perutean, manajemen alokasi bandwidth, keamanan jaringan nirkabel, dan implementasi firewall menggunakan RouterOS Mikrotik.',
                'kategori' => ['Teknologi & Komputer'],
            ],
            [
                'Judul' => 'Kalkulus Jilid 1',
                'Penulis' => 'Dale Varberg & Edwin Purcell',
                'Penerbit' => 'Erlangga',
                'TahunTerbit' => 2017,
                'Sinopsis' => 'Pembahasan materi fungsi, limit, turunan diferensial, serta aplikasi integral dalam sains dan permodelan matematika rekayasa.',
                'kategori' => ['Sains & Matematika'],
            ],
            [
                'Judul' => 'Nusantara: Sejarah Kerajaan dan Kepulauan',
                'Penulis' => 'Bernard H. M. Vlekke',
                'Penerbit' => 'Kepustakaan Populer Gramedia',
                'TahunTerbit' => 2016,
                'Sinopsis' => 'Tinjauan komprehensif mengenai dinamika politik, jalur perdagangan maritim rempah-rempah, dan interaksi masyarakat di kepulauan Nusantara.',
                'kategori' => ['Sejarah & Budaya'],
            ],
            [
                'Judul' => 'Seni Memulai Bisnis Rintisan',
                'Penulis' => 'Guy Kawasaki',
                'Penerbit' => 'Bentang Pustaka',
                'TahunTerbit' => 2021,
                'Sinopsis' => 'Langkah taktis memvalidasi ide produk, mencari pendanaan awal, merekrut anggota tim inti, dan meluncurkan layanan ke pasar nyata.',
                'kategori' => ['Kewirausahaan & Bisnis'],
            ],
            [
                'Judul' => 'Negeri 5 Menara',
                'Penulis' => 'Ahmad Fuadi',
                'Penerbit' => 'Gramedia Pustaka Utama',
                'TahunTerbit' => 2009,
                'Sinopsis' => 'Inspirasi semangat Man Jadda Wajada dari kehidupan santri di pondok pesantren yang bertekad menaklukkan impian ke penjuru dunia.',
                'kategori' => ['Fiksi & Sastra'],
            ],
            [
                'Judul' => 'Praktik Pembukuan dan Akuntansi Dasar',
                'Penulis' => 'Hery, S.E., M.Si.',
                'Penerbit' => 'Gava Media',
                'TahunTerbit' => 2021,
                'Sinopsis' => 'Panduan pencatatan transaksi jurnal, penyusunan neraca saldo, dan laporan arus kas yang mudah dipraktikkan untuk kegiatan usaha.',
                'kategori' => ['Kewirausahaan & Bisnis'],
            ],
            [
                'Judul' => 'Desain Antarmuka Pengguna untuk Aplikasi Mobile',
                'Penulis' => 'Wahana Komputer',
                'Penerbit' => 'Andi Publisher',
                'TahunTerbit' => 2022,
                'Sinopsis' => 'Prinsip desain berpusat pada pengguna, pembuatan wireframe, prototyping interaktif, dan pedoman aksesibilitas digital masa kini.',
                'kategori' => ['Teknologi & Komputer'],
            ],
        ];

        $bukuModels = [];
        foreach ($bukuData as $bIdx => $item) {
            $sampleCover = 'covers/cover_sample_' . ($bIdx + 1) . '.jpg';
            $coverVal = file_exists(public_path($sampleCover)) ? $sampleCover : null;

            $bukuExisting = Buku::where('Judul', $item['Judul'])->first();
            if ($bukuExisting) {
                $bukuExisting->update([
                    'Penulis' => $item['Penulis'],
                    'Penerbit' => $item['Penerbit'],
                    'TahunTerbit' => $item['TahunTerbit'],
                    'Sinopsis' => $item['Sinopsis'],
                    'Cover' => $bukuExisting->Cover ?: $coverVal,
                ]);
                $buku = $bukuExisting;
            } else {
                $buku = Buku::create([
                    'Judul' => $item['Judul'],
                    'Penulis' => $item['Penulis'],
                    'Penerbit' => $item['Penerbit'],
                    'TahunTerbit' => $item['TahunTerbit'],
                    'Sinopsis' => $item['Sinopsis'],
                    'Cover' => $coverVal,
                ]);
            }
            $bukuModels[$item['Judul']] = $buku;

            // Hubungkan relasi pivot kategoribuku_relasi
            foreach ($item['kategori'] as $katName) {
                if (isset($kategoriModels[$katName])) {
                    $kategoriId = $kategoriModels[$katName]->KategoriID;
                    $exists = DB::table('kategoribuku_relasi')
                        ->where('BukuID', $buku->BukuID)
                        ->where('KategoriID', $kategoriId)
                        ->exists();

                    if (!$exists) {
                        DB::table('kategoribuku_relasi')->insert([
                            'BukuID' => $buku->BukuID,
                            'KategoriID' => $kategoriId,
                        ]);
                    }
                }
            }
        }

        // 5. Data Peminjaman Contoh
        // Transaksi 1: Sedang dipinjam aktif (Ahmad Fauzi pinjam Dasar Pemrograman Web, pinjam 2 hari lalu)
        $buku1 = $bukuModels['Dasar Pemrograman Web dengan PHP dan MySQL'] ?? null;
        if ($buku1) {
            Peminjaman::updateOrCreate(
                [
                    'UserID' => $siswa1->UserID,
                    'BukuID' => $buku1->BukuID,
                    'StatusPeminjaman' => 'Dipinjam',
                ],
                [
                    'TanggalPeminjaman' => Carbon::now()->subDays(2)->format('Y-m-d'),
                    'TanggalPengembalian' => null,
                ]
            );
        }

        // Transaksi 2: Sedang dipinjam TERLAMBAT (Siti Rahmawati pinjam Laskar Pelangi, pinjam 10 hari lalu -> terlambat 3 hari)
        $buku2 = $bukuModels['Laskar Pelangi'] ?? null;
        if ($buku2) {
            Peminjaman::updateOrCreate(
                [
                    'UserID' => $siswa2->UserID,
                    'BukuID' => $buku2->BukuID,
                    'StatusPeminjaman' => 'Dipinjam',
                ],
                [
                    'TanggalPeminjaman' => Carbon::now()->subDays(10)->format('Y-m-d'),
                    'TanggalPengembalian' => null,
                ]
            );
        }

        // Transaksi 3: Sudah dikembalikan tepat waktu (Budi Santoso pinjam Atomic Habits)
        $buku3 = $bukuModels['Atomic Habits'] ?? null;
        if ($buku3) {
            Peminjaman::updateOrCreate(
                [
                    'UserID' => $siswa3->UserID,
                    'BukuID' => $buku3->BukuID,
                    'TanggalPeminjaman' => Carbon::now()->subDays(14)->format('Y-m-d'),
                ],
                [
                    'TanggalPengembalian' => Carbon::now()->subDays(8)->format('Y-m-d'),
                    'StatusPeminjaman' => 'Dikembalikan',
                ]
            );
        }

        // 6. Data Ulasan Contoh
        if ($buku3) {
            UlasanBuku::updateOrCreate(
                [
                    'UserID' => $siswa3->UserID,
                    'BukuID' => $buku3->BukuID,
                ],
                [
                    'Ulasan' => 'Buku yang sangat membuka wawasan mengenai pentingnya disiplin dan pembentukan rutinitas belajar yang konsisten.',
                    'Rating' => 5,
                ]
            );
        }

        $bukuCleanCode = $bukuModels['Clean Code: Panduan Menulis Kode yang Rapi'] ?? null;
        if ($bukuCleanCode) {
            UlasanBuku::updateOrCreate(
                [
                    'UserID' => $siswa1->UserID,
                    'BukuID' => $bukuCleanCode->BukuID,
                ],
                [
                    'Ulasan' => 'Penjelasannya sangat aplikatif untuk siswa jurusan RPL. Membuat kita sadar pentingnya menulis kode yang rapi dan terstruktur.',
                    'Rating' => 5,
                ]
            );
        }

        // 7. Koleksi Pribadi Contoh
        if ($bukuCleanCode) {
            KoleksiPribadi::updateOrCreate([
                'UserID' => $siswa1->UserID,
                'BukuID' => $bukuCleanCode->BukuID,
            ]);
        }

        $bukuStrukturData = $bukuModels['Struktur Data dan Algoritma dengan Python'] ?? null;
        if ($bukuStrukturData) {
            KoleksiPribadi::updateOrCreate([
                'UserID' => $siswa1->UserID,
                'BukuID' => $bukuStrukturData->BukuID,
            ]);
        }
    }
}
