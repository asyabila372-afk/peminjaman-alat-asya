<x-layouts::app.sidebar :title="__('Katalog Alat Laboratorium')">
    <flux:main class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Katalog Alat Praktik</h1>
                <p class="text-xs text-gray-500">Daftar inventaris alat dan perkakas yang tersedia untuk dipinjam.</p>
            </div>
            <a href="{{ route('peminjam.peminjaman.create') }}" class="inline-flex items-center gap-x-1.5 rounded-lg bg-[#2B5D63] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#224b50] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]">
                <flux:icon.plus class="h-4 w-4" /> Buat Pengajuan Pinjam
            </a>
        </div>

        <!-- Filter & Pencarian Preline UI Style -->
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('peminjam.alat.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama alat laboratorium..."
                        class="block w-full rounded-lg border border-gray-200 bg-white ps-9 pe-3 py-2 text-xs text-gray-800 placeholder-gray-400 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                </div>
                <div class="relative w-full sm:w-56">
                    <select name="kategori_id" class="block w-full appearance-none rounded-lg border border-gray-200 bg-white px-3 py-2 pe-8 text-xs text-gray-700 focus:border-[#2B5D63] focus:ring-[#2B5D63] focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ $kategoriId == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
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
                    @if ($search || $kategoriId)
                        <a href="{{ route('peminjam.alat.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-600 shadow-sm hover:bg-gray-50 focus:outline-none">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Grid Katalog Alat -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($alats as $alat)
                <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xs transition hover:shadow-sm">
                    @if ($alat->foto)
                        <div class="h-44 w-full overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}" class="h-full w-full object-cover">
                        </div>
                    @else
                        <div class="flex h-36 w-full items-center justify-center border-b border-gray-100 bg-gray-50/70 text-gray-300">
                            <svg class="h-10 w-10 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif

                    <div class="flex flex-1 flex-col justify-between p-5">
                        <div>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span class="rounded bg-gray-100 px-2 py-0.5 font-medium text-gray-600">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                                @if ($alat->kondisi === 'baik')
                                    <span class="inline-flex items-center gap-1 font-medium text-[#3F7D53]"><span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Kondisi Baik</span>
                                @elseif ($alat->kondisi === 'perbaikan')
                                    <span class="inline-flex items-center gap-1 font-medium text-[#C98A2B]"><span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Sedang Perbaikan</span>
                                @else
                                    <span class="inline-flex items-center gap-1 font-medium text-[#B3452C]"><span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Rusak</span>
                                @endif
                            </div>
                            <div class="mt-2.5">
                                @if ($alat->kode_alat)
                                    <span class="font-mono text-[11px] font-bold text-[#2B5D63] bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                        {{ $alat->kode_alat }}
                                    </span>
                                @endif
                                <h3 class="mt-1 text-base font-semibold text-gray-900">
                                    {{ $alat->nama_alat }}
                                </h3>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-3 text-xs">
                            <span class="font-mono text-gray-600">
                                Stok: <strong class="text-gray-900">{{ $alat->stok }}</strong> unit
                            </span>
                            @if ($alat->stok > 0 && $alat->kondisi === 'baik')
                                <a href="{{ route('peminjam.peminjaman.create') }}" class="inline-flex items-center gap-1 rounded-lg bg-[#2B5D63] px-3 py-1.5 text-xs font-medium text-white transition hover:bg-[#224b50]">
                                    Pinjam Alat &rarr;
                                </a>
                            @else
                                <span class="rounded-lg bg-gray-100 px-2.5 py-1 text-xs text-gray-400">Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-gray-200 bg-white p-12 text-center text-xs text-gray-500 shadow-xs">
                    Tidak ada alat yang cocok dengan kriteria pencarian.
                </div>
            @endforelse
        </div>

        @if ($alats->hasPages())
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-xs">
                {{ $alats->links() }}
            </div>
        @endif
    </flux:main>
</x-layouts::app.sidebar>
