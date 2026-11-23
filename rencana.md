# 📋 Rencana Pengembangan (Roadmap)
## Sistem Informasi Peminjaman Alat Laboratorium & Bengkel

Dokumen ini memuat catatan perencanaan, fitur yang telah diimplementasikan, serta ide pengembangan lanjutan.

---

### ✅ Milestone Selesai (Versi 1.0 — UKK RPL Paket 1)

1. **Autentikasi & Otorisasi Pengguna:**
   - [x] Multi-role: Administrator, Petugas Laboratorium, Peminjam (Siswa).
   - [x] Fleksibilitas login via `username` atau `email` (Laravel Fortify).
   - [x] Proteksi rute dengan `RoleMiddleware` (403 Forbidden).

2. **Manajemen Master Data:**
   - [x] Master Kategori Alat dengan generator prefix otomatis.
   - [x] Master Data Alat dengan kode alat unik / barcode otomatis (`ELK-01`, `KOM-01`).
   - [x] Dukungan unggah foto alat fisik (JPG/PNG/WebP maks 2MB).
   - [x] Manajemen stok dan status kondisi fisik (Baik, Perbaikan, Rusak).

3. **Sirkulasi Transaksi:**
   - [x] Katalog interaktif siswa dengan filter kategori & pencarian.
   - [x] Pengajuan pinjaman multi-item dalam satu formulir dengan `DB::transaction()`.
   - [x] Persetujuan peminjaman petugas dengan mekanisme auto-potong stok.
   - [x] Konfirmasi pengembalian alat dengan auto-tambah stok fisik kembali.
   - [x] Kalkulasi otomatis denda keterlambatan (Rp 5.000 / hari).
   - [x] Unggah bukti bayar denda (screenshot transfer) dan verifikasi petugas.

4. **Monitoring & Laporan:**
   - [x] Rekam jejak audit log seluruh aktivitas sistem.
   - [x] Cetak rekapitulasi sirkulasi alat siap cetak / PDF dengan filter tanggal & status.
   - [x] Tampilan modern, bersih, dan responsif menggunakan Preline UI & Tailwind CSS v4.

---

### 💡 Ide Pengembangan Mendatang (Backlog Opsional)

- [ ] Scan barcode / QR Code langsung menggunakan kamera smartphone/webcam untuk input alat cepat.
- [ ] Notifikasi pengingat H-1 batas pengembalian via WhatsApp Gateway / Email.
- [ ] Export rekapitulasi data peminjaman ke format spreadsheet Excel (.xlsx).
- [ ] Tanda tangan digital (digital signature pad) saat penyerahan fisik barang di lab.
