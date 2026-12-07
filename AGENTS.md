# AGENTS.md - Aturan Proyek PerSkull

Aplikasi web perpustakaan sekolah "PerSkull" (Laravel + MySQL Laragon). Tugas Uji Kompetensi Keahlian SMK jurusan RPL. Kode harus sederhana, rapi, dan mudah dijelaskan oleh siswa.

## ATURAN KERAS (tidak boleh dilanggar)

1. Database `db_perskull` MAKSIMAL 7 tabel: user, buku, kategoribuku, kategoribuku_relasi, peminjaman, ulasanbuku, koleksipribadi. Dilarang membuat tabel baru.
2. DILARANG menjalankan `php artisan migrate`, `migrate:fresh`, `migrate:refresh`, `db:seed`, `php artisan test`, dan `phpunit` (migrate membuat tabel `migrations`; seed dan test bisa menimpa data). Perubahan struktur hanya lewat file .sql di folder `database/` yang dijalankan langsung di MySQL, hanya bila fase yang sedang aktif mengizinkan, dan SELALU didahului cadangan mysqldump.
3. Folder `database/migrations` harus kosong.
4. Driver Laravel berbasis file: `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`.
5. Hanya 2 role: `admin` dan `peminjam`.
6. Data di database milik pengguna. DILARANG mengubah, menghapus, atau mereset data dan akun yang ada. Pengecualian: data uji yang namanya berawalan "UJI-" atau emailnya `uji.<nama>@gmail.com`, dibuat sendiri untuk pengujian dan WAJIB dihapus semuanya di akhir fase (data, file unggahan, file sesi uji); lalu buktikan SELECT COUNT(*) semua tabel kembali sama dengan awal. Jangan menyentuh akun admin dan passwordnya.
7. DILARANG emoji di tampilan, kode, pesan, dan data.
8. Semua teks antarmuka berbahasa Indonesia.
9. Hanya kerjakan fase yang sedang aktif. Jika sebuah halaman atau fitur tidak disebut di fase itu, jangan diubah.

## ATURAN OPERASIONAL

- Hanya baca dan ubah file di dalam folder proyek. DILARANG membuka atau mencari file di luar proyek, kecuali fase menyebut path-nya secara eksplisit.
- DILARANG menyalakan, mematikan, atau mengutak-atik mysqld, Apache, dan layanan Laragon. Jika MySQL tidak aktif, berhenti dan minta pengguna menyalakannya lewat Laragon. Boleh menjalankan `php artisan serve` dan Chrome headless untuk pengujian; wajib mematikan keduanya sebelum melapor.
- Aset: font disimpan lokal di `public/fonts/`; SweetAlert2 11.14.5 disimpan lokal di `public/vendor/sweetalert2/`; Bootstrap Icons dan GSAP 3.12.5 plus ScrollTrigger boleh dari CDN dengan versi dikunci. Library lain tidak boleh ditambah.
- Skrip uji, screenshot, dan profil Chrome disimpan di `C:\Users\Asus\perskull_uji\`, bukan di folder proyek. Hapus skrip sementara setelah dipakai.
- Jangan menulis password atau hash di laporan. Jangan membuat atau mengubah akun di luar yang diminta fase.

## ATURAN LAPORAN

Setiap laporan WAJIB memuat: file dibuat, diubah, dihapus; hasil uji (diharapkan vs aktual); lokasi screenshot; tabel COUNT awal dan akhir semua tabel; proses yang dinyalakan dan dimatikan; file sementara yang dibuat dan dihapus; dan bagian "Belum diperiksa". Angka hasil ukur dilaporkan MENTAH beserta cara mengukurnya, tidak dibulatkan atau dihitung dari rumus. Dilarang mengklaim "selesai" atau "sesuai" tanpa bukti. Laporkan hanya yang diminta fase, tanpa pujian dan tanpa basa-basi. Jika perintah tidak jelas atau MySQL tidak aktif, berhenti dan laporkan; jangan menebak.

## DATABASE

- Host 127.0.0.1, port 3306, user root, password kosong, database `db_perskull`.
- Nama kolom berhuruf kapital di awal (UserID, Username, Password, NamaLengkap, BukuID, ...). Model Eloquent wajib set `$table`, `$primaryKey`, dan `public $timestamps = false`.
- Model `User`: `getAuthPassword()` membaca kolom `Password`; identitas login `Username` atau `Email`; tanpa fitur "ingat saya". Password selalu di-hash.
- Kolom tambahan yang sudah ada: `user.role`, `buku.Sinopsis`, `buku.Cover`. Kolom `buku.Stok` HANYA dibuat di Fase 5. Kolom lain tidak boleh ditambah.
- Data sekolah (nama, alamat, jam layanan, email, telepon) hanya dari satu file `config/perskull.php`, ditandai sebagai contoh, dan tidak boleh bertentangan antar halaman.
- Setelah mengubah database, tunjukkan `SHOW TABLES` (harus 7) dan DESCRIBE tabel yang diubah.

## ALUR APLIKASI

- SATU halaman login `/login` untuk semua pengguna; peran ditentukan dari kolom `role`: admin ke `/admin/dashboard`, peminjam ke `/beranda`. `/admin/login` hanya redirect ke `/login`. Tidak ada teks atau tautan "Login Admin", "Masuk sebagai admin", "Lihat Web", atau "Dashboard Admin" di tampilan pengguna. Pesan gagal login umum (tidak membocorkan peran). Login dan registrasi adalah dua halaman berbeda.
- Registrasi: email wajib @gmail.com, password kuat (minimal 8 karakter, huruf besar, huruf kecil, angka, karakter khusus, konfirmasi cocok), divalidasi di server dan klien. Akun langsung aktif tanpa persetujuan.
- Peminjaman (berlaku penuh setelah Fase 5; sebelum itu perilaku lama berlaku: langsung Dipinjam, satu judul satu eksemplar): peminjam mengajukan ("Ajukan pinjam") dengan status Menunggu; admin Setujui (Dipinjam, TanggalPeminjaman = hari persetujuan, jatuh tempo +7 hari) atau Tolak (Ditolak). Maksimal 3 (Menunggu + Dipinjam) per peminjam; tidak boleh mengajukan judul yang sama dua kali sekaligus. Peminjaman manual oleh admin langsung Dipinjam. Pengembalian oleh peminjam atau admin langsung Dikembalikan.
- Status tersimpan: Menunggu, Dipinjam, Dikembalikan, Ditolak. "Terlambat" dihitung (Dipinjam dan hari ini melewati jatuh tempo). Tersedia = Stok dikurangi jumlah Menunggu dan Dipinjam; dihitung dengan withCount atau subquery, tanpa N+1; pengajuan dan persetujuan memakai transaksi database dengan lockForUpdate.
- Klik "Ajukan pinjam" saat belum login: simpan BukuID di session, arahkan ke /login, proses otomatis setelah login peminjam berhasil (untuk admin pilihan dibuang).
- Admin: Dashboard, Data Buku (CRUD dan kategori), Transaksi, Kelola Anggota, Generate Laporan, Logout. Peminjam: Beranda Saya, Katalog, Pengajuan, Pengembalian, Riwayat, Koleksi Saya, Logout.
- Generate Laporan: jenis dan rentang tanggal, tampil di halaman, cetak lewat browser dengan kop "PerSkull Perpustakaan Sekolah", tanggal cetak, dan nama admin.

## PEMISAHAN ADMIN DAN PENGGUNA

Admin hanya melihat area admin; tamu dan peminjam hanya melihat antarmuka pengguna.
- Admin yang membuka halaman publik atau peminjam (termasuk /login dan /register) di-redirect ke /admin/dashboard.
- Peminjam yang membuka /admin/* mendapat 403; yang membuka /login atau /register diarahkan ke /beranda. Tamu yang membuka /admin/* atau halaman peminjam diarahkan ke /login.
- Navbar dan footer pengguna tidak memuat tautan admin; layout admin tidak memuat tautan ke halaman publik. Halaman 403 dan 404 memakai layout sesuai peran.
- Logout: admin ke /login dengan pesan sukses; peminjam ke /.

## STRUKTUR HALAMAN

- Halaman publik: Beranda (`/`, satu halaman panjang berisi bagian Beranda, Panduan, Tentang, Kontak), Katalog (`/katalog`), Detail Buku. Panduan, Tentang, Kontak BUKAN halaman terpisah; `/panduan`, `/tentang`, `/kontak` hanya redirect 301 ke `/#panduan`, `/#tentang`, `/#kontak`.
- Di `/`, menu Beranda, Panduan, Tentang, Kontak menggulir halus ke bagiannya (offset setinggi navbar melayang) dan penanda menu aktif mengikuti bagian yang terlihat (scrollspy). Katalog selalu menuju `/katalog`. Dari halaman lain tautan menuju `/#bagian`. Tanpa JavaScript tautan jangkar biasa tetap berfungsi; reduced-motion: gulir instan.
- Area peminjam memakai sidebar kiri (`layouts/peminjam`, terang). Katalog dan Detail Buku memakai layout sesuai peran: peminjam sidebar, tamu navbar atas. Beranda publik selalu navbar atas.

## DILARANG AI SLOP

- Tampilan: tanpa gradasi ungu-biru, glassmorphism, glow berwarna, gradasi buram, bayangan berlebihan. Ikon hanya bila membantu pemahaman. Jarak, ukuran, warna lewat variabel CSS.
- Konten: dilarang lorem ipsum, placeholder, kalimat promosi kosong, dan klaim tanpa dukungan kode atau data ("real-time", "terjadwal", "1-klik", "24 jam", "ratusan", "100%", QR, denda, jam layanan karangan, fasilitas karangan). Angka dan daftar (statistik, kategori, buku) dari database.
- Kode: tanpa over-engineering, komentar yang mengulang kode, kode mati, `dd()`, `dump()`, `console.log`, boilerplate yang tidak dipakai. Dilarang menambah fitur di luar fase.
- Teks antarmuka singkat dan lugas; label tombol berupa kata kerja; pesan error menjelaskan masalah dan solusinya.

## DESAIN: WARM DASHBOARD

Variabel di `public/css/perskull.css`; gaya khusus di admin.css, peminjam.css, auth.css, landing.css yang hanya dimuat layout masing-masing.

Warna:
- Charcoal `#1F1F1D` (teks utama, sidebar admin, section gelap), Amber `#D88A22` (aksi utama; teks di atas amber wajib charcoal), Warm Gray `#7C756C` (teks sekunder 15px ke atas), Sand `#E2D7C8` (border, hover), Cream `#FAF6EE` (latar halaman).
- Turunan yang diizinkan: amber hover `#C27817`, amber muda `#F6E3C4`, amber tua `#8A5410` (tautan teks di atas terang), krem dalam `#F2EADB`, putih `#FFFFFF`, charcoal lembut `#2E2D2A`, teks di atas gelap `#F3EDE2` dan `#B9B1A5`, teks sekunder kecil `#5F594F`.
- Status (selalu teks dan ikon, bentuk pil): Tersedia/Dikembalikan teks `#2F6B45` di `#E1F0E6`; Dipinjam teks `#8A5410` di `#F6E3C4`; Menunggu teks `#5F594F` di `#F2EADB`; Terlambat/Habis/Ditolak teks `#A63A2B` di `#F8DDD7`. Tidak ada warna lain (biru, ungu, hijau terang).

Tipografi (dua font lokal di `public/fonts/`): Fraunces untuk judul 20px ke atas (judul landing dan auth, judul halaman publik, angka statistik, wordmark, sapaan); Plus Jakarta Sans untuk semua yang lain (menu, tombol, input, tabel, badge, dialog, toast, admin). Variabel `--ps-font-display` dan `--ps-font-body`; dilarang font lain. Fallback display: Georgia, serif; fallback isi: system-ui, sans-serif.

Komponen:
- Bentuk: pil 999px (tombol, input pencarian, badge, chip), kartu 16px, input 12px; kartu putih berborder sand, bayangan sangat tipis.
- Tombol utama amber berteks charcoal; sekunder outline charcoal; bahaya `#A63A2B` berteks putih; transisi 150ms. Input tinggi 44 sampai 52px, label di atas, ring fokus amber lembut, error `#A63A2B`; autofill tidak boleh berwarna biru.
- Tabel: header krem dalam, hover `#FAF6EE`, tanpa garis vertikal, aksi berupa tombol ikon ber-tooltip, gulir horizontal di dalam wadah.
- Kartu buku: sampul rasio 3:4, badge ketersediaan di pojok kanan atas, judul maksimal 2 baris, penulis, penerbit dan tahun, tombol aksi. Placeholder sampul charcoal, amber, atau sand dengan inisial.
- Sidebar admin 260px charcoal (item aktif amber muda berteks charcoal, Keluar di dasar); sidebar peminjam 260px putih berborder sand; offcanvas di HP.
- Dialog konfirmasi dan toast: satu implementasi (SweetAlert2 lokal) bergaya palet; pesan konfirmasi menyebut nama data yang terkena. DILARANG `alert()`, `confirm()`, `prompt()`, `onsubmit="return confirm"`. Handler tidak boleh memblokir form selamanya bila library gagal.
- Empty state: lingkaran ikon amber muda, satu kalimat, tombol aksi, border solid sand.
- Responsif penuh di 360, 390, 768, 1024, 1440px tanpa overflow horizontal; kontras teks minimal 4.5:1. Area admin dan peminjam: hover dan fokus halus saja, tanpa animasi masuk.

## LANDING PAGE (pengecualian animasi, hanya beranda `/`)

- GSAP dan ScrollTrigger, kode di `public/js/landing.js` dan `public/css/landing.css`, layout `layouts/landing.blade.php`; tidak dimuat di halaman lain.
- Hanya `transform` dan `opacity`. DILARANG pin dan scroll hijacking. Hover hanya untuk `(hover: hover) and (pointer: fine)`. `prefers-reduced-motion` mematikan SEMUA animasi dan menampilkan konten langsung. Konten tidak tersembunyi bila JS gagal (keadaan awal disembunyikan oleh JS lewat kelas `js` pada `<html>`).
- Garis waktu "Empat Langkah": garis isi linear terhadap gulir, langkah menyala saat ujung garis mencapai simpul, garis berakhir di titik akhir tanpa menembus kotak penutup.
- Isi hanya dari alur nyata aplikasi dan database; bila data kosong, bagian disembunyikan atau memakai empty state yang jujur.

## GAYA KODE

OOP: Model, Controller per fitur, Form Request, Middleware untuk peran, Service class (`PeminjamanService`). Blade layout terpisah: public, landing, peminjam, admin, auth, print; gunakan partial dan komponen yang dipakai ulang. Komentar hanya untuk alasan atau aturan bisnis. Nama domain berbahasa Indonesia.