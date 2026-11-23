@csrf
<div class="space-y-4">
    <div>
        <label for="kategori_id" class="block text-xs font-semibold text-gray-700 mb-1">Kategori Alat</label>
        <div class="relative">
            <select name="kategori_id" id="kategori_id" required
                class="py-2 px-3 pe-8 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                <option value="">Pilih Kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }} ({{ $kategori->kode_kategori ?? '-' }})</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </div>
        </div>
    </div>

    <div>
        <label for="kode_alat" class="block text-xs font-semibold text-gray-700 mb-1">Kode Alat / Barcode (Opsional)</label>
        <input type="text" name="kode_alat" id="kode_alat"
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs font-mono uppercase text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Contoh: ELK-01, KOM-01 (Kosongkan jika ingin dibuatkan otomatis)">
        <p class="mt-1 text-[11px] text-gray-400">Bisa diisi nomor barcode/stiker lab fisik. Jika kosong, sistem otomatis membuatkan kode.</p>
    </div>

    <div>
        <label for="nama_alat" class="block text-xs font-semibold text-gray-700 mb-1">Nama Alat</label>
        <input type="text" name="nama_alat" id="nama_alat" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Contoh: Komputer PC Lab, Multimeter Sanwa CD800a">
    </div>

    <div>
        <label for="stok" class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Stok</label>
        <input type="number" name="stok" id="stok" min="0" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs font-mono text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="10">
    </div>

    <div>
        <label for="kondisi" class="block text-xs font-semibold text-gray-700 mb-1">Kondisi Fisik</label>
        <div class="relative">
            <select name="kondisi" id="kondisi" required
                class="py-2 px-3 pe-8 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                <option value="baik">Baik (Layak Pakai)</option>
                <option value="perbaikan">Perbaikan (Sedang Diservis)</option>
                <option value="rusak">Rusak</option>
            </select>
            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </div>
        </div>
    </div>

    <div>
        <label for="foto" class="block text-xs font-semibold text-gray-700 mb-1">Foto Alat (Opsional, JPG/PNG/WebP maks 2MB)</label>
        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
        <template x-if="currentFotoUrl">
            <div class="mt-2.5 flex items-center gap-2.5 rounded-lg border border-gray-200 bg-gray-50/70 p-2">
                <img :src="currentFotoUrl" alt="Foto Alat" class="h-10 w-10 rounded-md object-cover border border-gray-200 shrink-0">
                <span class="text-[11px] text-gray-500">Foto tersimpan saat ini. Pilih file baru jika ingin mengganti foto.</span>
            </div>
        </template>
    </div>
</div>
