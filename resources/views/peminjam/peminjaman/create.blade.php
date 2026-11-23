<x-layouts::app.sidebar :title="__('Form Pengajuan Peminjaman Alat')">
    <flux:main class="space-y-6" x-data="{
        items: [
            { alat_id: '', jumlah: 1, max_stok: 1 }
        ],
        alats: {{ $alats->toJson() }},
        addItem() {
            this.items.push({ alat_id: '', jumlah: 1, max_stok: 1 });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        updateMax(index) {
            const selectedId = this.items[index].alat_id;
            const alat = this.alats.find(a => a.id == selectedId);
            if (alat) {
                this.items[index].max_stok = alat.stok;
                if (this.items[index].jumlah > alat.stok) {
                    this.items[index].jumlah = alat.stok;
                }
            } else {
                this.items[index].max_stok = 1;
            }
        }
    }">
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Form Pengajuan Peminjaman Alat</h1>
                <p class="text-xs text-gray-500">Pilih alat-alat yang dibutuhkan untuk kegiatan praktikum laboratorium.</p>
            </div>
            <a href="{{ route('peminjam.peminjaman.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                &larr; Riwayat Pinjaman
            </a>
        </div>

        <form method="POST" action="{{ route('peminjam.peminjaman.store') }}" class="space-y-6">
            @csrf

            <!-- Informasi Waktu Peminjaman -->
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
                <h2 class="text-sm font-semibold text-gray-900">1. Jadwal Peminjaman</h2>
                <p class="mb-4 text-xs text-gray-500">Tentukan periode waktu peminjaman dan batas pengembalian alat.</p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal_pinjam" class="block text-xs font-medium text-gray-700">Tanggal Mulai Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required
                            class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                    </div>

                    <div>
                        <label for="tanggal_kembali_rencana" class="block text-xs font-medium text-gray-700">Rencana Tanggal Pengembalian</label>
                        <input type="date" name="tanggal_kembali_rencana" id="tanggal_kembali_rencana" value="{{ old('tanggal_kembali_rencana', now()->addDays(3)->toDateString()) }}" min="{{ now()->toDateString() }}" required
                            class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                        <p class="mt-1 text-[11px] text-gray-400">Pastikan alat dikembalikan tepat waktu agar tidak terkena denda keterlambatan.</p>
                    </div>
                </div>
            </div>

            <!-- Daftar Alat yang Dipinjam (Repeater Multi-Alat) -->
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">2. Daftar Alat yang Dipinjam</h2>
                        <p class="text-xs text-gray-500">Pilih satu atau beberapa jenis alat yang Anda butuhkan.</p>
                    </div>
                    <button type="button" @click="addItem()" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                        <flux:icon.plus class="h-3.5 w-3.5" /> Tambah Alat Lain
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex flex-col gap-3 rounded-lg border border-gray-200 bg-gray-50/50 p-4 sm:flex-row sm:items-center">
                            <div class="relative flex-1">
                                <label class="block text-xs font-medium text-gray-700" x-text="'Pilihan Alat #' + (index + 1)"></label>
                                <div class="relative mt-1">
                                    <select :name="'items[' + index + '][alat_id]'" x-model="item.alat_id" @change="updateMax(index)" required
                                        class="block w-full appearance-none rounded-lg border border-gray-200 bg-white px-3 py-2 pe-8 text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                                        <option value="">-- Pilih Alat Laboratorium --</option>
                                        @foreach ($alats as $alat)
                                            <option value="{{ $alat->id }}">[{{ $alat->kode_alat ?? 'ALAT' }}] {{ $alat->nama_alat }} (Tersedia: {{ $alat->stok }} unit - {{ $alat->kategori->nama_kategori ?? '-' }})</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 end-0 flex items-center pe-3">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full sm:w-36">
                                <label class="block text-xs font-medium text-gray-700">Jumlah Unit</label>
                                <input type="number" :name="'items[' + index + '][jumlah]'" x-model.number="item.jumlah" min="1" :max="item.max_stok" required
                                    class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-mono text-gray-800 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                            </div>

                            <div class="pt-2 sm:pt-6">
                                <button type="button" @click="removeItem(index)" :disabled="items.length === 1"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 disabled:opacity-30 disabled:hover:bg-red-50" title="Hapus baris">
                                    <flux:icon.trash class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('peminjam.peminjaman.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-600 shadow-sm hover:bg-gray-50 focus:outline-none">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#2B5D63] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#224b50] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]">
                    Kirim Pengajuan Peminjaman
                </button>
            </div>
        </form>
    </flux:main>
</x-layouts::app.sidebar>
