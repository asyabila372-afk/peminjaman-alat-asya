<x-layouts::app.sidebar :title="__('Persetujuan Peminjaman Alat')">
    <flux:main class="space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Kelola Persetujuan Peminjaman</h1>
                <p class="text-sm text-gray-500">Validasi dan berikan persetujuan untuk peminjaman alat laboratorium.</p>
            </div>
        </div>

        <!-- Filter & Pencarian Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('petugas.peminjaman.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <!-- Search Input with Left Inset Icon -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama peminjam atau username..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <!-- Select Status with Custom Chevron -->
                <div class="w-full sm:w-56 relative">
                    <select name="status" class="py-2 px-3 pe-8 block w-full border border-gray-200 rounded-lg text-xs text-gray-800 bg-white focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui (Aktif)</option>
                        <option value="dikembalikan" {{ $status === 'dikembalikan' ? 'selected' : '' }}>Selesai Dikembalikan</option>
                        <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>

                <!-- Action Buttons: Filter & Reset -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        <span>Filter</span>
                    </button>
                    @if ($search || $status)
                        <a href="{{ route('petugas.peminjaman.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Peminjaman Petugas Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Peminjam</th>
                            <th class="px-4 py-3 font-semibold">Item & Jumlah</th>
                            <th class="px-4 py-3 font-semibold">Tgl Pinjam</th>
                            <th class="px-4 py-3 font-semibold">Batas Waktu</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($peminjamans as $pinjam)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5 font-mono text-gray-400">#{{ $pinjam->id }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-gray-900">{{ $pinjam->peminjam->name ?? '-' }}</div>
                                    <div class="font-mono text-[11px] text-gray-400">{{ $pinjam->peminjam->email ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-gray-700">
                                    <ul class="space-y-1">
                                        @foreach ($pinjam->detailPeminjaman as $d)
                                            <li>
                                                • @if ($d->alat && $d->alat->kode_alat)<span class="font-mono text-[11px] font-semibold text-[#2B5D63]">[{{ $d->alat->kode_alat }}]</span>@endif {{ $d->alat->nama_alat ?? '-' }}
                                                <span class="font-mono text-gray-500 font-semibold">({{ $d->jumlah }} unit)</span>
                                                @if ($pinjam->status === 'menunggu')
                                                    <span class="text-[11px] {{ ($d->alat->stok ?? 0) >= $d->jumlah ? 'text-[#3F7D53] font-medium' : 'text-[#B3452C] font-bold' }}">
                                                        [Tersedia: {{ $d->alat->stok ?? 0 }}]
                                                    </span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">{{ $pinjam->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($pinjam->status === 'menunggu')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Menunggu
                                        </span>
                                    @elseif ($pinjam->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#2B5D63]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Disetujui
                                        </span>
                                    @elseif ($pinjam->status === 'dikembalikan')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#3F7D53]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Dikembalikan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#B3452C]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    @if ($pinjam->status === 'menunggu')
                                        <div class="inline-flex items-center gap-2">
                                            <form method="POST" action="{{ route('petugas.peminjaman.approve', $pinjam) }}" onsubmit="return confirm('Setujui peminjaman ini dan potong stok alat?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="py-1 px-3 text-xs font-semibold rounded-md bg-[#2B5D63] text-white hover:bg-[#224b50] transition cursor-pointer">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('petugas.peminjaman.reject', $pinjam) }}" onsubmit="return confirm('Tolak permohonan peminjaman ini?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="py-1 px-3 text-xs font-medium rounded-md border border-red-200 bg-white text-[#B3452C] hover:bg-red-50 transition cursor-pointer">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada pengajuan peminjaman ditemukan.</td>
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
