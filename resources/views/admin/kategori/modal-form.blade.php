@csrf
<div class="space-y-4">
    <div>
        <label for="nama_kategori" class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
        <input type="text" name="nama_kategori" id="nama_kategori" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Contoh: Elektronika, Komputer & Jaringan">
    </div>

    <div>
        <label for="kode_kategori" class="block text-xs font-semibold text-gray-700 mb-1">Kode Prefix Kategori (Opsional)</label>
        <input type="text" name="kode_kategori" id="kode_kategori" maxlength="10"
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs font-mono uppercase text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Contoh: ELK, KOM, MEK (Kosongkan untuk otomatis)">
        <p class="mt-1 text-[11px] text-gray-400">Digunakan sebagai awalan kode alat, misal <strong>ELK</strong>1001. Jika kosong, sistem otomatis membuat 3 huruf singkatan.</p>
    </div>
</div>
