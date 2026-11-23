<x-layouts::app.sidebar :title="__('Riwayat Peminjaman Alat')">
    <flux:main class="space-y-6" x-data="{
        openModal: false,
        formAction: '',
        dendaNominal: '',
        currentProofUrl: null,
        openUpload(action, denda, proofUrl = null) {
            this.formAction = action;
            this.dendaNominal = denda;
            this.currentProofUrl = proofUrl;
            this.openModal = true;
        }
    }">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
                {{ session('error') }}
            </div>
        @endif
        @if (session('info'))
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                {{ session('info') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Riwayat Peminjaman Saya</h1>
                <p class="text-xs text-gray-500">Pantau status pengajuan, tenggat pengembalian, dan denda.</p>
            </div>
            <a href="{{ route('peminjam.peminjaman.create') }}" class="inline-flex items-center gap-x-1.5 rounded-lg bg-[#2B5D63] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#224b50] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]">
                <flux:icon.plus class="h-4 w-4" /> Ajukan Pinjaman Baru
            </a>
        </div>

        <!-- Filter Status Preline UI Style -->
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('peminjam.peminjaman.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-64">
                    <select name="status" class="block w-full appearance-none rounded-lg border border-gray-200 bg-white px-3 py-2 pe-8 text-xs text-gray-700 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                        <option value="">Semua Status Peminjaman</option>
                        <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui (Sedang Dipinjam)</option>
                        <option value="dikembalikan" {{ $status === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 end-0 flex items-center pe-3">
                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-x-1.5 rounded-lg border border-transparent bg-[#2B5D63] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#224b50] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        Filter
                    </button>
                    @if ($status)
                        <a href="{{ route('peminjam.peminjaman.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-600 shadow-sm hover:bg-gray-50 focus:outline-none">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat Peminjaman -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50/75 text-gray-500">
                            <th class="px-4 py-3 font-medium">ID</th>
                            <th class="px-4 py-3 font-medium">Daftar Alat Dipinjam</th>
                            <th class="px-4 py-3 font-medium">Tgl Pinjam</th>
                            <th class="px-4 py-3 font-medium">Batas Waktu</th>
                            <th class="px-4 py-3 font-medium">Tgl Pengembalian</th>
                            <th class="px-4 py-3 font-medium">Denda</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($peminjamans as $pinjam)
                            <tr class="hover:bg-gray-50/50">
                                <td class="px-4 py-3 font-mono text-gray-400">#{{ $pinjam->id }}</td>
                                <td class="px-4 py-3 text-gray-700">
                                    <ul class="space-y-0.5">
                                        @foreach ($pinjam->detailPeminjaman as $d)
                                            <li>• {{ $d->alat->nama_alat ?? '-' }} <span class="font-mono text-gray-400">({{ $d->jumlah }} unit)</span></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-600">{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-mono text-gray-600">{{ $pinjam->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-mono text-gray-600">
                                    {{ $pinjam->pengembalian?->tanggal_dikembalikan ? $pinjam->pengembalian->tanggal_dikembalikan->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 font-mono">
                                    @if ($pinjam->pengembalian && $pinjam->pengembalian->denda > 0)
                                        <div class="flex flex-col gap-0.5">
                                            <span class="font-bold text-[#B3452C]">Rp {{ number_format($pinjam->pengembalian->denda, 0, ',', '.') }}</span>
                                            @if ($pinjam->pengembalian->status_pembayaran === 'lunas')
                                                <div class="flex items-center gap-1.5">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Lunas
                                                    </span>
                                                    @if ($pinjam->pengembalian->bukti_pembayaran)
                                                        <a href="{{ asset('storage/' . $pinjam->pengembalian->bukti_pembayaran) }}" target="_blank" class="text-[10px] font-medium text-[#2B5D63] hover:underline" title="Lihat bukti pembayaran">
                                                            (Bukti)
                                                        </a>
                                                    @endif
                                                </div>
                                            @elseif ($pinjam->pengembalian->status_pembayaran === 'menunggu_verifikasi')
                                                <div class="flex items-center gap-1.5">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-amber-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span> Verifikasi
                                                    </span>
                                                    @if ($pinjam->pengembalian->bukti_pembayaran)
                                                        <a href="{{ asset('storage/' . $pinjam->pengembalian->bukti_pembayaran) }}" target="_blank" class="text-[10px] font-medium text-amber-800 hover:underline" title="Lihat bukti yang diunggah">
                                                            (Bukti)
                                                        </a>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-rose-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span> Belum Bayar
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400">Rp 0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($pinjam->status === 'menunggu')
                                        <span class="inline-flex items-center gap-1.5 font-medium text-[#C98A2B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Menunggu
                                        </span>
                                    @elseif ($pinjam->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 font-medium text-[#2B5D63]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Disetujui
                                        </span>
                                    @elseif ($pinjam->status === 'dikembalikan')
                                        <span class="inline-flex items-center gap-1.5 font-medium text-[#3F7D53]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-medium text-[#B3452C]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($pinjam->status === 'disetujui')
                                        @if (! $pinjam->pengembalian)
                                            <form method="POST" action="{{ route('peminjam.peminjaman.ajukan-kembali', $pinjam) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan pengembalian untuk alat ini?');" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center rounded-lg bg-[#2B5D63] px-3 py-1 text-[11px] font-medium text-white shadow-xs hover:bg-[#224b50] transition cursor-pointer">
                                                    Ajukan Kembali
                                                </button>
                                            </form>
                                        @elseif ($pinjam->pengembalian->status === 'diajukan')
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#C98A2B]">
                                                <flux:icon.clock class="h-3.5 w-3.5" /> Menunggu Petugas
                                            </span>
                                        @endif
                                    @elseif ($pinjam->pengembalian && $pinjam->pengembalian->denda > 0)
                                        @if ($pinjam->pengembalian->status_pembayaran === 'belum_dibayar')
                                            <button @click="openUpload('{{ route('peminjam.pengembalian.upload-bukti', $pinjam->pengembalian) }}', '{{ number_format($pinjam->pengembalian->denda, 0, ',', '.') }}')" type="button" class="inline-flex items-center gap-1 rounded-lg bg-[#2B5D63] px-2.5 py-1 text-[11px] font-semibold text-white shadow-xs hover:bg-[#224b50] transition cursor-pointer">
                                                <flux:icon.arrow-up-tray class="h-3 w-3" /> Upload Bukti
                                            </button>
                                        @elseif ($pinjam->pengembalian->status_pembayaran === 'menunggu_verifikasi')
                                            <button @click="openUpload('{{ route('peminjam.pengembalian.upload-bukti', $pinjam->pengembalian) }}', '{{ number_format($pinjam->pengembalian->denda, 0, ',', '.') }}', '{{ asset('storage/' . $pinjam->pengembalian->bukti_pembayaran) }}')" type="button" class="inline-flex items-center gap-1 rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800 hover:bg-amber-100 transition cursor-pointer">
                                                Ganti Bukti
                                            </button>
                                        @else
                                            <span class="text-xs font-semibold text-emerald-600">Lunas</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat transaksi peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($peminjamans->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $peminjamans->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Upload Bukti Pembayaran Preline Modal Style -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900">Upload Bukti Pembayaran Denda</h3>
                    <button @click="openModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4 text-xs">
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                            <p class="text-gray-700">Total Tagihan Denda:</p>
                            <p class="mt-1 text-base font-bold text-[#B3452C]">Rp <span x-text="dendaNominal"></span></p>
                            <p class="mt-2 text-[11px] text-gray-600">
                                Silakan bayar tagihan denda ke rekening atau kasir lab sekolah, kemudian unggah foto/tangkapan layar (screenshot) bukti transfer di bawah ini.
                            </p>
                        </div>

                        <template x-if="currentProofUrl">
                            <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-3">
                                <p class="mb-1.5 font-medium text-gray-600">Bukti yang telah diunggah sebelumnya:</p>
                                <a :href="currentProofUrl" target="_blank" class="inline-flex items-center gap-1 font-semibold text-[#2B5D63] hover:underline">
                                    <flux:icon.eye class="h-3.5 w-3.5" /> Lihat Bukti Saat Ini
                                </a>
                            </div>
                        </template>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Pilih File Bukti Pembayaran (JPG, PNG, WebP maks 2MB)</label>
                            <input type="file" name="bukti_pembayaran" accept="image/jpeg,image/png,image/jpg,image/webp" required
                                class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2">
                        <button @click="openModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
