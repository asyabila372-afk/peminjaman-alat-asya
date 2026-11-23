# 📘 MANUAL BOOK & PANDUAN PENGEMBANGAN
## Sistem Informasi Peminjaman Alat Bengkel & Laboratorium (UKK RPL Paket 1)

Dokumen ini disusun sebagai **buku panduan resmi (manual book)** untuk operasional sistem, contekan penjelasan kode saat ujian/sidang UKK RPL, serta petunjuk praktis: **"Mau merubah apa, lokasinya di mana?"**.

---

## 📑 DAFTAR ISI

1. [Ringkasan Aplikasi & Akun Pengujian](#1-ringkasan-aplikasi--akun-pengujian)
2. [Peta Cepat: Mau Merubah Apa, di Mana Filenya?](#2-peta-cepat-mau-merubah-apa-di-mana-filenya)
3. [Arsitektur Kode & Penjelasan Logika Inti](#3-arsitektur-kode--penjelasan-logika-inti)
4. [Panduan Operasional per Role (User Guide)](#4-panduan-operasional-per-role-user-guide)
5. [Cheat Sheet Sidang: Cara Menjawab Pertanyaan Penguji UKK](#5-cheat-sheet-sidang-cara-menjawab-pertanyaan-penguji-ukk)

---

## 1. Ringkasan Aplikasi & Akun Pengujian

* **Framework:** Laravel 13 (PHP 8.3)
* **Frontend:** Blade Templating + Tailwind CSS v4 + Alpine.js + Preline UI Components
* **Database:** MySQL (`db-peminjaman`)
* **Autentikasi:** Laravel Fortify (Mendukung Login via `username` maupun `email`)

### 🔑 Akun Default untuk Pengujian / Sidang:

| Role | Username | Email | Password | Hak Akses Utama |
|---|---|---|---|---|
| **Admin** | `admin` | `admin@peminjaman.test` | `password` | Kelola User, Kategori, Alat, Monitoring Transaksi, Audit Log |
| **Petugas** | `petugas` | `petugas@peminjaman.test` | `password` | Persetujuan Pinjam, Konfirmasi Pengembalian, Verifikasi Denda, Cetak Laporan |
| **Peminjam** | `peminjam` | `peminjam@peminjaman.test` | `password` | Katalog Alat, Pengajuan Pinjam Multi-Item, Ajukan Kembali, Upload Bukti Denda |

---

## 2. Peta Cepat: Mau Merubah Apa, di Mana Filenya?

Gunakan tabel ini jika ingin mengubah pengaturan atau teks pada aplikasi:

| Kebutuhan Perubahan | File yang Harus Diedit | Baris / Bagian yang Diubah |
|---|---|---|
| **Tarif Denda Keterlambatan** *(saat ini Rp 5.000 / hari)* | [app/Http/Controllers/Petugas/PengembalianController.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/app/Http/Controllers/Petugas/PengembalianController.php#L35-L45) | Cari `$selisihHari * 5000` di method `konfirmasi()`. |
| **Teks Keterangan Tarif Denda di Modal Petugas** | [resources/views/petugas/pengembalian/index.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/petugas/pengembalian/index.blade.php) | Cari teks `"Tarif standar: Rp 5.000 / hari"`. |
| **Default Batas Hari Peminjaman** *(saat ini +3 hari)* | [resources/views/peminjam/peminjaman/create.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/peminjam/peminjaman/create.blade.php#L65-L75) | Cari `now()->addDays(3)->toDateString()`. |
| **Maksimal Ukuran Upload Bukti Bayar** *(saat ini 2MB)* | [app/Http/Controllers/Peminjam/PeminjamanController.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/app/Http/Controllers/Peminjam/PeminjamanController.php) | Cari rule validasi `'max:2048'` di method `uploadBukti()`. |
| **Upload & Validasi Foto Alat** *(saat ini 2MB, JPG/PNG/WebP)* | [app/Http/Controllers/Admin/AlatController.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/app/Http/Controllers/Admin/AlatController.php) | Method `store()` dan `update()` pada validasi `'foto'`. |
| **Lokasi Folder Penyimpanan Foto Alat** | `storage/app/public/alat/` | Diakses via URL browser `/storage/alat/namafile.jpg`. |
| **Nama Aplikasi / Brand Web** | [resources/views/components/app-logo.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/components/app-logo.blade.php) & `.env` (`APP_NAME`) | Teks brand header sidebar `"Peminjaman Alat"`. |
| **Ikon Logo Aplikasi (SVG)** | [resources/views/components/app-logo-icon.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/components/app-logo-icon.blade.php) | Kode SVG ikon kunci pas / alat. |
| **Menu Navigasi Sidebar** | [resources/views/layouts/app/sidebar.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/layouts/app/sidebar.blade.php) | Blok menu per role `@if(auth()->user()->isAdmin())`, dst. |
| **Template Header & Tanda Tangan Cetak Laporan** | [resources/views/petugas/laporan/cetak.blade.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/resources/views/petugas/laporan/cetak.blade.php) | Judul instansi, nama Kepala Laboratorium, dan layout print. |
| **Logika Login (Bisa Username / Email)** | [app/Providers/FortifyServiceProvider.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/app/Providers/FortifyServiceProvider.php#L20-L40) | Callback `Fortify::authenticateUsing()`. |
| **Routing & Middleware Hak Akses Role** | [routes/web.php](file:///d:/freelance%20motrack/coding/peminjaman-alat/routes/web.php) | Route group `admin`, `petugas`, dan `peminjam`. |

---

## 3. Arsitektur Kode & Penjelasan Logika Inti

### 3.1 Alur Transaksi Peminjaman (Pengajuan & Persetujuan)
```mermaid
sequenceDiagram
    autonumber
    actor Siswa as Siswa (Peminjam)
    participant Sys as Sistem Laravel
    actor Petugas as Petugas Lab
    actor DB as MySQL Database

    Siswa->>Sys: Pilih alat + jumlah & kirim form
    Note over Sys,DB: DB::transaction() memastikan data tersimpan utuh
    Sys->>DB: INSERT peminjaman (status='menunggu') + detail_peminjaman
    Sys->>DB: INSERT log_aktivitas
    Petugas->>Sys: Buka daftar pengajuan pinjam
    Petugas->>Sys: Klik tombol "Setujui"
    Sys->>DB: UPDATE peminjaman (status='disetujui', petugas_id=auth)
    Sys->>DB: DECREMENT alat.stok (Stok berkurang otomatis)
    Sys->>DB: INSERT log_aktivitas
```
* **Kunci Kodingan:**
  - `Peminjam\PeminjamanController::store()`: Membungkus insert multi-alat dengan `DB::transaction()`. Jika stok kurang atau ada error di tengah jalan, database otomatis di-*rollback* sehingga tidak ada data menggantung.
  - `Petugas\PeminjamanController::approve()`: Mengecek kembali stok fisik barang sebelum memotong stok (`$alat->decrement('stok', $jumlah)`).

---

### 3.2 Alur Transaksi Pengembalian & Denda Otomatis
```mermaid
sequenceDiagram
    autonumber
    actor Siswa as Siswa (Peminjam)
    participant Sys as Sistem Laravel
    actor Petugas as Petugas Lab
    actor DB as MySQL Database

    Siswa->>Sys: Klik "Ajukan Kembali" pada peminjaman aktif
    Sys->>DB: INSERT pengembalian (status='diajukan', denda=0)
    Petugas->>Sys: Klik "Konfirmasi & Denda"
    Note over Petugas,Sys: Sistem otomatis hitung denda jika tgl_kembali > rencana
    Sys->>DB: UPDATE pengembalian (status='dikonfirmasi', denda=X, status_pembayaran='belum_dibayar')
    Sys->>DB: UPDATE peminjaman (status='dikembalikan')
    Sys->>DB: INCREMENT alat.stok (Stok kembali ke inventaris)
```
* **Rumus Hitung Denda:**
  ```php
  $selisihHari = $tanggalRencana->diffInDays($tanggalDikembalikan);
  $denda = $selisihHari * 5000; // Rp 5.000 per hari keterlambatan
  ```
* Jika barang dikembalikan tepat waktu atau lebih awal: `$denda = 0` dan `status_pembayaran = 'lunas'`.

---

### 3.3 Alur Baru Pembayaran Denda (Upload Bukti & Verifikasi Petugas)
```mermaid
flowchart TD
    A["Pengembalian Dikonfirmasi dengan Denda > 0"] --> B["Status Denda: Belum Dibayar"]
    B --> C["Siswa membuka Riwayat Peminjaman"]
    C --> D["Siswa klik 'Upload Bukti' & pilih foto transfer (JPG/PNG)"]
    D --> E["File disimpan di storage/app/public/bukti-pembayaran/"]
    E --> F["Status Denda: Perlu Verifikasi"]
    F --> G["Petugas membuka menu Pengembalian"]
    G --> H["Petugas klik 'Periksa Bukti' & review gambar bukti"]
    H --> I{"Keputusan Petugas"}
    I -- "Bukti Tidak Valid / Palsu" --> J["Klik 'Tolak Bukti'\nFile dihapus & status kembali Belum Dibayar"]
    I -- "Bukti Asli / Sesuai" --> K["Klik 'Setujui (Lunas)'\nStatus Denda resmi LUNAS ✅"]
```
* **Kunci Kodingan:**
  - `Peminjam\PeminjamanController::uploadBukti()`: Menyimpan foto ke disk `public` dan mengubah `status_pembayaran` &rarr; `'menunggu_verifikasi'`.
  - `Petugas\PengembalianController::verifikasiDenda()`: Menerima parameter aksi `'setujui'` (menjadi `'lunas'`) atau `'tolak'` (menghapus file bukti fisik dan mengembalikan status ke `'belum_dibayar'`).

---

## 4. Panduan Operasional per Role (User Guide)

### A. Administrator
1. **Kelola Pengguna (`/admin/user`):** Tambah akun guru/petugas lab baru atau akun siswa baru.
2. **Kelola Kategori (`/admin/kategori`):** Tambah kategori (contoh: *Elektronika*, *Perkakas Mekanik*). Kolom *Jumlah Alat* memiliki link **"X alat &rarr;"** untuk langsung melompat ke daftar barang kategori tersebut.
3. **Kelola Data Alat (`/admin/alat`):**
   - Tambah alat baru: isi Kategori, Kode Alat (misal `ELK-01`), Nama Alat, Stok, dan Kondisi.
   - Filter alat berdasarkan Kategori atau Kondisi (*Baik*, *Perbaikan*, *Rusak*).
4. **Log Aktivitas (`/admin/log-aktivitas`):** Memantau rekam jejak siapa saja yang login, logout, mengubah data alat, menyetujui peminjaman, dll.

### B. Petugas Laboratorium
1. **Persetujuan Peminjaman (`/petugas/peminjaman`):** Melihat antrean pengajuan dari siswa. Klik **Setujui** untuk meminjamkan alat atau **Tolak** jika ada alasan tertentu.
2. **Pengembalian Alat & Denda (`/petugas/pengembalian`):**
   - Klik **Konfirmasi & Denda** saat siswa mengembalikan alat. Masukkan tanggal fisik diterima (denda terlambat terhitung otomatis).
   - Jika siswa memiliki denda dan sudah mengunggah bukti bayar, klik tombol **Periksa Bukti** &rarr; review fotonya &rarr; klik **Setujui (Lunas)**.
3. **Laporan & Cetak PDF (`/petugas/laporan`):** Filter transaksi berdasarkan rentang tanggal atau status, lalu klik **Cetak Dokumen Resmi** untuk print atau simpan sebagai PDF lengkap dengan tanda tangan.

### C. Peminjam (Siswa)
1. **Katalog Alat (`/peminjam/alat`):** Melihat alat lab yang tersedia. Alat berkondisi *Perbaikan* atau *Rusak* otomatis bertanda *Tidak Tersedia*.
2. **Ajukan Pinjaman (`/peminjam/peminjaman/create`):** Pilih tanggal pinjam, rencana pengembalian, dan pilih beberapa alat sekaligus menggunakan tombol **Tambah Alat Lain**.
3. **Riwayat & Pelunasan (`/peminjam/peminjaman`):**
   - Jika alat sudah selesai dipakai, klik **Ajukan Kembali**.
   - Jika terlambat dan terkena denda, klik tombol **Upload Bukti** lalu unggah foto struk/screenshot bukti transfer agar diverifikasi petugas lab.

---

## 5. Cheat Sheet Sidang: Cara Menjawab Pertanyaan Penguji UKK

Gunakan contekan ini saat ditanya oleh guru penguji UKK RPL:

#### ❓ Tanya: "Mengapa menggunakan `DB::transaction()` saat menyimpan peminjaman?"
> **Jawaban Siswa:** *"Karena dalam satu pengajuan terdapat 2 tabel yang harus diisi bersamaan, yaitu tabel master `peminjaman` dan tabel `detail_peminjaman` (bisa banyak barang sekaligus). Dengan `DB::transaction()`, jika terjadi error pada salah satu item, seluruh transaksi akan dibatalkan (rollback) secara otomatis sehingga tidak ada data sampah atau data gantung di database."*

#### ❓ Tanya: "Bagaimana cara stok alat berkurang dan bertambah kembali?"
> **Jawaban Siswa:** *"Stok berkurang otomatis di `Petugas\PeminjamanController` saat petugas menekan tombol **Setujui** dengan fungsi `$detail->alat->decrement('stok', $detail->jumlah)`. Dan stok otomatis dikembalikan bertambah di `Petugas\PengembalianController` saat petugas menekan tombol **Konfirmasi Pengembalian** dengan `$detail->alat->increment('stok', $detail->jumlah)`."*

#### ❓ Tanya: "Bagaimana sistem menghitung denda jika siswa terlambat mengembalikan alat?"
> **Jawaban Siswa:** *"Sistem membandingkan `tanggal_kembali_rencana` dengan `tanggal_dikembalikan` menggunakan Carbon `diffInDays()`. Jika tanggal realisasi pengembalian melewati tanggal rencana, selisih hari keterlambatan dikalikan dengan tarif denda standar yaitu Rp 5.000 per hari."*

#### ❓ Tanya: "Kenapa alur pembayaran denda memerlukan upload bukti pembayaran?"
> **Jawaban Siswa:** *"Untuk transparansi dan mencegah kecurangan. Siswa yang terkena denda wajib mengunggah foto bukti transfer atau kwitansi kasir. Status denda berubah menjadi 'Menunggu Verifikasi', lalu Petugas Lab memeriksa keaslian foto bukti tersebut sebelum mengesahkannya menjadi 'Lunas'."*

#### ❓ Tanya: "Bagaimana alur penyimpanan foto alat dan bukti transfer di Laravel?"
> **Jawaban Siswa:** *"File yang diunggah divalidasi terlebih dahulu tipe mime (gambar JPG/PNG/WebP) dan ukuran maksimalnya (2MB). Kemudian disimpan ke disk `public` menggunakan `Storage::disk('public')->putFile()`. Agar file di folder `storage/app/public` dapat diakses langsung oleh browser sebagai URL publik, dibuat symlink menggunakan perintah `php artisan storage:link` menuju `public/storage`."*

#### ❓ Tanya: "Bagaimana sistem mengamankan halaman agar siswa tidak bisa membuka menu admin?"
> **Jawaban Siswa:** *"Menggunakan custom middleware bernama `RoleMiddleware` yang didaftarkan di `bootstrap/app.php`. Pada setiap rute di `routes/web.php`, ditambahkan middleware `role:admin`, `role:petugas`, atau `role:peminjam`. Jika pengguna yang tidak berhak mencoba mengakses URL tersebut, sistem langsung mengembalikan respon HTTP 403 Forbidden."*

---
*Dokumen ini dibuat otomatis sebagai panduan resmi proyek Peminjaman Alat UKK RPL.*
