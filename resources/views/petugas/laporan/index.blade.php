<x-layouts::app.sidebar :title="__('Laporan Transaksi Peminjaman')">
    <flux:main class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Laporan Transaksi Peminjaman</h1>
                <p class="text-sm text-gray-500">Rekapitulasi sirkulasi alat, masa pinjam, denda, dan status pengembalian.</p>
            </div>
            <a href="{{ route('petugas.laporan.cetak', request()->query()) }}" target="_blank"
                class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition">
                <flux:icon.printer class="h-4 w-4" /> Cetak Laporan (PDF/Print)
            </a>
        </div>

        <!-- Filter Periode & Status Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('petugas.laporan.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-4 sm:items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Dari Tanggal Pinjam</label>
                    <input type="date" name="dari_tanggal" value="{{ $startDate }}"
                        class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Sampai Tanggal Pinjam</label>
                    <input type="date" name="sampai_tanggal" value="{{ $endDate }}"
                        class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Transaksi</label>
                    <div class="relative">
                        <select name="status" class="py-2 px-3 pe-8 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="dikembalikan" {{ $status === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="w-full py-2 px-4 inline-flex justify-center items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        <span>Terapkan Filter</span>
                    </button>
                    @if ($startDate || $endDate || $status)
                        <a href="{{ route('petugas.laporan.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Rekap Laporan Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Peminjam</th>
                            <th class="px-4 py-3 font-semibold">Alat yang Dipinjam</th>
                            <th class="px-4 py-3 font-semibold">Tgl Pinjam</th>
                            <th class="px-4 py-3 font-semibold">Batas Waktu</th>
                            <th class="px-4 py-3 font-semibold">Tgl Realisasi Kembali</th>
                            <th class="px-4 py-3 font-semibold">Denda</th>
                            <th class="px-4 py-3 font-semibold">Petugas</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($peminjamans as $index => $pinjam)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5 font-mono text-gray-400">{{ $peminjamans->firstItem() + $index }}</td>
                                <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $pinjam->peminjam->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-gray-700">
                                    @foreach ($pinjam->detailPeminjaman as $d)
                                        <div>• {{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }} unit)</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">{{ $pinjam->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">
                                    {{ $pinjam->pengembalian?->tanggal_dikembalikan ? $pinjam->pengembalian->tanggal_dikembalikan->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-3.5 font-mono">
                                    @if ($pinjam->pengembalian && $pinjam->pengembalian->denda > 0)
                                        <div class="flex flex-col gap-0.5">
                                            <span class="font-bold text-[#B3452C]">Rp {{ number_format($pinjam->pengembalian->denda, 0, ',', '.') }}</span>
                                            @if ($pinjam->pengembalian->status_pembayaran === 'lunas')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Lunas
                                                </span>
                                            @elseif ($pinjam->pengembalian->status_pembayaran === 'menunggu_verifikasi')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-amber-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600"></span> Verifikasi
                                                </span>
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
                                <td class="px-4 py-3.5 text-gray-600">{{ $pinjam->petugas->name ?? '-' }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($pinjam->status === 'menunggu')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]"><span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Menunggu</span>
                                    @elseif ($pinjam->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#2B5D63]"><span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Disetujui</span>
                                    @elseif ($pinjam->status === 'dikembalikan')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#3F7D53]"><span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Dikembalikan</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#B3452C]"><span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-400">Tidak ada data transaksi pada rentang filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Preline Button Style -->
            @if ($peminjamans->hasPages())
                <div class="border-t border-gray-200">
                    {{ $peminjamans->links() }}
                </div>
            @endif
        </div>
    </flux:main>
</x-layouts::app.sidebar>
