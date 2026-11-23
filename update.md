# 📝 Catatan Pembaruan (Changelog / Update Log)
## Sistem Informasi Peminjaman Alat Laboratorium & Bengkel

Daftar catatan riwayat rilis dan pembaruan fitur sistem:

---

### [v1.2.0] - 2026-11-21
#### Ditambahkan
- **Fitur Unggah Foto Alat:**
  - Tambah kolom `foto` (nullable) pada tabel `alat`.
  - Dukungan upload file gambar (JPG, JPEG, PNG, WEBP, maks 2MB) pada formulir tambah & edit alat admin.
  - Hapus otomatis berkas foto lama saat data alat diperbarui atau dihapus (`Storage::disk('public')->delete()`).
  - Thumbnail gambar alat di tabel inventaris admin.
  - Kartu katalog alat peminjam dilengkapi foto alat fisik dengan fallback icon elegan.
- **Pembaruan Dokumentasi:**
  - Desain ulang struktur `README.md` dengan tata letak bernomor, ringkas, dan terstruktur sesuai referensi penguji.
  - Tambahan manual book dan cheat sheet pertanyaan sidang seputar penyimpanan file di Laravel (`storage:link`).

---

### [v1.1.0] - 2026-11-21
#### Ditambahkan
- **Generator Kode Alat Otomatis:**
  - Pembuatan otomatis format kode unik berbasis kategori (`ELK-01`, `KOM-01`) jika kolom barcode dikosongkan.
  - Validasi keunikan `kode_alat`.
- **Verifikasi Bukti Pembayaran Denda:**
  - Siswa dapat mengunggah screenshot bukti transfer pelunasan denda.
  - Petugas dapat meninjau gambar bukti dan memilih opsi *Setujui (Lunas)* atau *Tolak Bukti*.
- **Cetak Laporan & Audit Log:**
  - Halaman cetak laporan resmi sirkulasi alat siap cetak / PDF.
  - Riwayat audit log pencatatan aktivitas login, logout, dan transaksi.

---

### [v1.0.0] - 2026-11-20
#### Rilis Awal
- Autentikasi multi-role (Admin, Petugas, Peminjam) dengan dukungan login username/email.
- Manajemen master kategori dan data inventaris alat.
- Transaksi sirkulasi peminjaman multi-item dengan `DB::transaction()`.
- Pengembalian alat dan kalkulasi denda keterlambatan otomatis.
- UI modern berbasis Tailwind CSS v4, Flux, dan Alpine.js.
