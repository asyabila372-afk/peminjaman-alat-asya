<x-layouts::app.sidebar :title="__('Kelola Pengembalian & Denda')">
    <flux:main class="space-y-6" x-data="{
        openModal: false,
        openVerifikasiModal: false,
        formAction: '',
        verifikasiAction: '',
        peminjamNama: '',
        verifikasiPeminjam: '',
        tglRencana: '',
        tglKembali: '{{ now()->toDateString() }}',
        denda: 0,
        verifikasiDendaNominal: '',
        verifikasiBuktiUrl: null,
        hitungDenda() {
            if (!this.tglRencana || !this.tglKembali) return;
            const rencana = new Date(this.tglRencana);
            const kembali = new Date(this.tglKembali);
            const diffTime = kembali - rencana;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            if (diffDays > 0) {
                this.denda = diffDays * 5000;
            } else {
                this.denda = 0;
            }
        },
        konfirmasi(pengembalian) {
            this.formAction = '/petugas/pengembalian/' + pengembalian.id + '/konfirmasi';
            this.peminjamNama = pengembalian.peminjaman?.peminjam?.name || '-';
            this.tglRencana = pengembalian.peminjaman.tanggal_kembali_rencana;
            this.tglKembali = '{{ now()->toDateString() }}';
            this.hitungDenda();
            this.openModal = true;
        },
        bukaVerifikasiModal(pengembalian) {
            this.verifikasiAction = '/petugas/pengembalian/' + pengembalian.id + '/verifikasi-denda';
            this.verifikasiPeminjam = pengembalian.peminjaman?.peminjam?.name || '-';
            this.verifikasiDendaNominal = new Intl.NumberFormat('id-ID').format(pengembalian.denda);
            this.verifikasiBuktiUrl = pengembalian.bukti_pembayaran ? ('/storage/' + pengembalian.bukti_pembayaran) : null;
            this.openVerifikasiModal = true;
        }
    }">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('info'))
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                {{ session('info') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Pengembalian Alat & Perhitungan Denda</h1>
                <p class="text-sm text-gray-500">Pemeriksaan fisik alat yang dikembalikan, konfirmasi pengembalian, dan pencatatan pelunasan denda.</p>
            </div>
        </div>

        <!-- Filter & Pencarian Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('petugas.pengembalian.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <!-- Search Input with Left Inset Icon -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama peminjam..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <!-- Select Status with Custom Chevron -->
                <div class="w-full sm:w-56 relative">
                    <select name="status" class="py-2 px-3 pe-8 block w-full border border-gray-200 rounded-lg text-xs text-gray-800 bg-white focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                        <option value="">Semua Status</option>
                        <option value="diajukan" {{ $status === 'diajukan' ? 'selected' : '' }}>Diajukan (Perlu Konfirmasi)</option>
                        <option value="dikonfirmasi" {{ $status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi (Selesai)</option>
                    </select>
                    <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        <span>Filter</span>
                    </button>
                    @if ($search || $status)
                        <a href="{{ route('petugas.pengembalian.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pengembalian -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead>
                        <tr class="bg-gray-50/75 text-gray-500">
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Peminjam</th>
                            <th class="px-4 py-3 font-semibold">Alat yang Dipinjam</th>
                            <th class="px-4 py-3 font-semibold">Batas Rencana</th>
                            <th class="px-4 py-3 font-semibold">Tgl Realisasi</th>
                            <th class="px-4 py-3 font-semibold">Denda & Status Bayar</th>
                            <th class="px-4 py-3 font-semibold">Petugas</th>
                            <th class="px-4 py-3 font-semibold">Status Kembali</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($pengembalians as $ret)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5 font-mono text-gray-400">#{{ $ret->id }}</td>
                                <td class="px-4 py-3.5 font-semibold text-gray-900">
                                    {{ $ret->peminjaman->peminjam->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-gray-700">
                                    <ul class="space-y-0.5">
                                        @foreach ($ret->peminjaman->detailPeminjaman as $d)
                                            <li>• @if ($d->alat && $d->alat->kode_alat)<span class="font-mono text-[11px] font-semibold text-[#2B5D63]">[{{ $d->alat->kode_alat }}]</span>@endif {{ $d->alat->nama_alat ?? '-' }} <span class="font-mono text-gray-400">({{ $d->jumlah }} unit)</span></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">
                                    {{ $ret->peminjaman->tanggal_kembali_rencana->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">
                                    {{ $ret->tanggal_dikembalikan ? $ret->tanggal_dikembalikan->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-3.5 font-mono">
                                    @if ($ret->denda > 0)
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-[#B3452C]">Rp {{ number_format($ret->denda, 0, ',', '.') }}</span>
                                            @if ($ret->status === 'dikonfirmasi')
                                                @if ($ret->status_pembayaran === 'lunas')
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Lunas
                                                        </span>
                                                        @if ($ret->bukti_pembayaran)
                                                            <a href="{{ asset('storage/' . $ret->bukti_pembayaran) }}" target="_blank" class="text-[10px] font-medium text-[#2B5D63] hover:underline" title="Lihat bukti pembayaran">
                                                                (Bukti)
                                                            </a>
                                                        @endif
                                                    </div>
                                                @elseif ($ret->status_pembayaran === 'menunggu_verifikasi')
                                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span> Perlu Verifikasi
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span> Belum Bayar
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400">Rp 0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-gray-600">{{ $ret->petugas->name ?? '-' }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($ret->status === 'diajukan')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Diajukan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#3F7D53]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Dikonfirmasi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    @if ($ret->status === 'diajukan')
                                        <button @click="konfirmasi({{ $ret->toJson() }})" type="button" class="py-1 px-3 text-xs font-semibold rounded-lg bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                                            Konfirmasi & Denda
                                        </button>
                                    @else
                                        <div class="inline-flex items-center justify-end gap-2">
                                            @if ($ret->denda > 0)
                                                @if ($ret->status_pembayaran === 'menunggu_verifikasi')
                                                    <button @click="bukaVerifikasiModal({{ $ret->toJson() }})" type="button" class="py-1 px-2.5 text-[11px] font-semibold rounded-lg bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                                                        Periksa Bukti
                                                    </button>
                                                @elseif ($ret->status_pembayaran === 'belum_dibayar')
                                                    <span class="text-[11px] text-gray-500 font-medium">Menunggu Bukti</span>
                                                @else
                                                    <span class="text-emerald-700 text-xs font-medium">Selesai</span>
                                                @endif
                                            @else
                                                <span class="text-gray-400 text-xs font-medium">Selesai</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-400">Tidak ada data pengembalian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Preline Button Style -->
            @if ($pengembalians->hasPages())
                <div class="border-t border-gray-200">
                    {{ $pengembalians->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Konfirmasi Pengembalian Preline Modal Style -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900">Konfirmasi Pengembalian Alat</h3>
                    <button @click="openModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <form :action="formAction" method="POST">
                    @csrf
                    <div class="space-y-4 text-xs">
                        <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-3.5">
                            <p class="text-gray-600">Peminjam: <strong class="text-gray-900 font-semibold" x-text="peminjamNama"></strong></p>
                            <p class="text-gray-600 mt-1">Batas Rencana Kembali: <strong class="font-mono text-gray-900 font-semibold" x-text="tglRencana"></strong></p>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Tanggal Barang Diterima Kembali</label>
                            <input type="date" name="tanggal_dikembalikan" x-model="tglKembali" @change="hitungDenda()" required
                                class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Denda Keterlambatan (Rp)</label>
                            <input type="number" name="denda" min="0" step="500" x-model="denda" required
                                class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs font-mono font-semibold text-gray-900 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                            <p class="mt-1 text-[11px] text-gray-400">Tarif standar: Rp 5.000 / hari keterlambatan. Nilai dapat disesuaikan jika ada dispensasi atau denda kerusakan.</p>
                        </div>

                        <div x-show="denda > 0" class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                            <p class="font-semibold text-amber-900 mb-1">Pemberitahuan Denda</p>
                            <p class="text-[11px] text-amber-800">
                                Pengembalian ini dikenakan denda. Status denda akan otomatis tercatat sebagai <strong>Belum Dibayar</strong>. Peminjam akan diminta mengunggah bukti pembayaran untuk Anda verifikasi.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2">
                        <button @click="openModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                            Konfirmasi & Kembalikan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Verifikasi Bukti Pembayaran Preline Modal Style -->
        <div x-show="openVerifikasiModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openVerifikasiModal = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900">Verifikasi Bukti Pembayaran Denda</h3>
                    <button @click="openVerifikasiModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-3.5">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Peminjam:</span>
                            <strong class="text-gray-900 font-semibold" x-text="verifikasiPeminjam"></strong>
                        </div>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-gray-600">Total Denda:</span>
                            <strong class="font-mono text-[#B3452C] font-bold">Rp <span x-text="verifikasiDendaNominal"></span></strong>
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Lampiran Bukti Transfer / Pembayaran</label>
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-2 text-center">
                            <template x-if="verifikasiBuktiUrl">
                                <div class="space-y-2">
                                    <a :href="verifikasiBuktiUrl" target="_blank" title="Klik untuk memperbesar gambar">
                                        <img :src="verifikasiBuktiUrl" alt="Bukti Transfer" class="max-h-72 w-full object-contain rounded-lg border border-gray-200 hover:opacity-90 transition">
                                    </a>
                                    <p class="text-[11px] text-gray-500">Klik gambar di atas untuk membuka ukuran penuh di tab baru.</p>
                                </div>
                            </template>
                            <template x-if="!verifikasiBuktiUrl">
                                <p class="py-8 text-gray-400">Tidak ada lampiran gambar.</p>
                            </template>
                        </div>
                    </div>

                    <form :action="verifikasiAction" method="POST" class="pt-2">
                        @csrf
                        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                            <button @click="openVerifikasiModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                                Tutup
                            </button>
                            <div class="flex gap-2">
                                <button type="submit" name="aksi" value="tolak" onclick="return confirm('Apakah Anda yakin ingin menolak bukti ini? Status denda akan kembali menjadi Belum Dibayar.');"
                                    class="py-2 px-3.5 text-xs font-semibold rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                    Tolak Bukti
                                </button>
                                <button type="submit" name="aksi" value="setujui"
                                    class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs transition cursor-pointer">
                                    Setujui (Lunas)
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
