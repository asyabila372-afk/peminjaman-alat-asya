# 🛠️ Sistem Informasi Peminjaman Alat 
### Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak — Paket 1

Aplikasi web manajemen sirkulasi dan inventaris peminjaman peralatan laboratorium/bengkel sekolah terpadu berbasis **Laravel 13**, **Tailwind CSS v4**, dan **MySQL**. Dibangun sesuai standar penilaian LKPD UKK RPL dengan alur transaksi transparan, validasi ketersediaan stok, kalkulasi denda otomatis, dan verifikasi bukti transfer.

---

## 🚀 Fitur Unggulan

### 👨‍💼 1. Modul Administrator
* **Kelola Pengguna:** Manajemen akun 3 tingkatan peran (*Admin*, *Petugas Lab*, *Peminjam/Siswa*).
* **Kelola Kategori Alat:** Pengelompokan klasifikasi alat dengan kode prefix dan tautan langsung ke daftar inventaris alat terkait.
* **Kelola Data Alat (Inventaris):** Pencatatan kode alat otomatis (`ELK-01`, `KOM-01`) atau manual barcode, unggah foto fisik alat, stok barang, dan status kondisi (*Baik*, *Perbaikan/Servis*, *Rusak*).
* **Monitoring & Audit Log:** Pemantauan real-time riwayat aktivitas seluruh pengguna (login, logout, modifikasi master data, persetujuan transaksi).

### 👨‍🔬 2. Modul Petugas Laboratorium
* **Persetujuan Peminjaman:** Konfirmasi pengajuan alat dari siswa dengan mekanisme **auto-potong stok** secara otomatis.
* **Konfirmasi Pengembalian:** Pemeriksaan fisik barang kembali, mekanisme **auto-tambah stok**, dan **kalkulasi denda otomatis** (Rp 5.000 / hari keterlambatan).
* **Verifikasi Pembayaran Denda:** Peninjauan gambar struk/screenshot transfer dari siswa dengan opsi *Setujui (Lunas)* atau *Tolak Bukti*.
* **Cetak Laporan Sirkulasi:** Filter periode transaksi dan cetak dokumen laporan resmi (Print / PDF) lengkap dengan tanda tangan petugas dan kepala laboratorium.

### 👨‍🎓 3. Modul Peminjam (Siswa)
* **Katalog Alat Terpadu:** Eksplorasi ketersediaan alat lab lengkap dengan foto barang. Alat yang berkondisi *Perbaikan* atau *Rusak* otomatis terkunci dari peminjaman.
* **Form Pengajuan Multi-Alat:** Keranjang peminjaman beberapa alat sekaligus dalam 1 formulir dengan proteksi integritas `DB::transaction()`.
* **Riwayat & Pengembalian Mandiri:** Pelacakan status peminjaman, tombol ajukan pengembalian, dan formulir unggah bukti pembayaran denda (maks. 2MB).

---

## 💻 Tech Stack

* **Backend Framework:** Laravel 13 (PHP 8.3+)
* **Autentikasi:** Laravel Fortify (Dukungan fleksibel login via `username` atau `email`)
* **Frontend UI:** Blade Templating + Tailwind CSS v4 + Alpine.js + Preline UI Components
* **Database:** MySQL 8.x
* **Code Quality:** Laravel Pint (PSR-12 Standard)
* **Testing:** Pest PHP Feature & Unit Testing

---

## ⚙️ Panduan Instalasi & Menjalankan Proyek

Proyek ini didistribusikan dalam bentuk arsip **ZIP**. Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal:

### 1. Ekstrak Berkas ZIP & Buka Folder Proyek
Ekstrak berkas `peminjaman-alat.zip`, lalu buka folder proyek melalui Terminal / Command Prompt / VS Code Terminal:
```bash
cd peminjaman-alat
```

### 2. Pasang Dependensi PHP & JavaScript
Jalankan instalasi paket dependensi yang dibutuhkan:
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin berkas konfigurasi contoh dan buat application key baru:
```bash
cp .env.example .env
php artisan key:generate
```

Pastikan konfigurasi database di berkas `.env` sudah sesuai dengan database MySQL lokal Anda (misalnya melalui XAMPP/Laragon):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db-peminjaman
DB_USERNAME=root
DB_PASSWORD=
```
> **Catatan:** Buat database baru bernama `db-peminjaman` di phpMyAdmin atau DBMS Anda sebelum menjalankan migrasi.

### 4. Migrasi Database & Seeder Data Awal
Jalankan migrasi seluruh tabel database beserta akun default dan data master awal:
```bash
php artisan migrate --seed
```

### 5. Hubungkan Folder Penyimpanan Publik (Storage Link)
Perintah ini wajib dijalankan agar foto alat fisik dan bukti transfer pembayaran denda dapat diakses langsung oleh browser:
```bash
php artisan storage:link
```

### 6. Kompilasi Asset & Jalankan Web Server
Kompilasi asset Tailwind CSS/JavaScript dan jalankan server lokal aplikasi:
```bash
# Kompilasi asset frontend
npm run build

# Jalankan server lokal Laravel
php artisan serve
```

Aplikasi siap diakses melalui peramban (browser) di alamat: **`http://127.0.0.1:8000`**

---

## 🔑 Akun Default untuk Pengujian / Sidang

Gunakan kredensial berikut untuk masuk ke sistem sesuai level peran:

| Level Peran | Username | Email | Password | Hak Akses Utama |
|---|---|---|---|---|
| **Administrator** | `admin` | `admin@peminjaman.test` | `password` | Akses penuh master data, manajemen user, log aktivitas |
| **Petugas Lab** | `petugas` | `petugas@peminjaman.test` | `password` | Persetujuan transaksi, pengembalian, verifikasi denda, cetak laporan |
| **Peminjam (Siswa)** | `peminjam` | `peminjam@peminjaman.test` | `password` | Katalog alat, pengajuan multi-alat, riwayat & upload bukti denda |

---

## 📁 Struktur Direktori Utama

```text
peminjaman-alat/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/         # Controller User, Kategori, Alat, LogAktivitas
│   │   ├── Petugas/       # Controller Peminjaman, Pengembalian, Laporan
│   │   └── Peminjam/      # Controller Katalog Alat & Sirkulasi Peminjaman
│   ├── Models/            # Model User, Kategori, Alat, Peminjaman, Pengembalian, Log
│   └── Providers/         # FortifyServiceProvider & AppServiceProvider
├── database/
│   ├── migrations/        # Skema tabel database
│   └── seeders/           # Seeder akun default & data awal
├── resources/views/
│   ├── admin/             # View kelola master data & audit log
│   ├── petugas/           # View transaksi sirkulasi, pengembalian & cetak laporan
│   ├── peminjam/          # View katalog alat & pengajuan pinjam multi-item
│   └── components/        # Komponen UI bersama (logo, sidebar layout)
└── routes/
    └── web.php            # Routing dengan proteksi RoleMiddleware
```

---

## 📖 Dokumentasi Pendukung

- **Buku Panduan & Contekan Sidang UKK:** [MANUAL_BOOK.md](MANUAL_BOOK.md) *(Berisi peta file ubah kodingan & jawaban pertanyaan penguji)*
- **Rencana Kerja & Roadmap:** [rencana.md](rencana.md)
- **Riwayat Rilis & Update Log:** [update.md](update.md)

---

## 📄 Lisensi & Hak Cipta
Dikembangkan untuk keperluan **Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak (RPL)**. Bebas digunakan dan dimodifikasi untuk tujuan pembelajaran dan pendidikan.
