<x-layouts::app.sidebar :title="__('Dashboard Petugas Lab')">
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
                <h1 class="text-xl font-bold text-gray-900">Dashboard Petugas Laboratorium</h1>
                <p class="text-sm text-gray-500">Kelola validasi persetujuan peminjaman dan konfirmasi pengembalian alat.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.peminjaman.index') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition">
                    Persetujuan Peminjaman
                </a>
                <a href="{{ route('petugas.pengembalian.index') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    Pengembalian & Denda
                </a>
            </div>
        </div>

        <!-- Metric Grid Preline UI Style -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Menunggu Persetujuan</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#C98A2B]">{{ $stats['menunggu_approval'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Pengembalian Diajukan</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#2B5D63]">{{ $stats['menunggu_kembali'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Sedang Dipinjam</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['sedang_dipinjam'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Total Alat Terdaftar</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['total_alat'] }}</span>
            </div>
        </div>

        <!-- 2 Kolom Antrean Kerja Petugas Preline Box -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Peminjaman Menunggu Persetujuan -->
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Antrean Persetujuan Peminjaman</h2>
                        <p class="text-xs text-gray-500">Permintaan pinjam baru dari siswa</p>
                    </div>
                    <a href="{{ route('petugas.peminjaman.index', ['status' => 'menunggu']) }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Lihat semua &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse ($pendingPeminjaman as $p)
                        <div class="rounded-lg border border-gray-200 bg-gray-50/50 p-3.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-gray-900">{{ $p->peminjam->name }}</span>
                                <span class="font-mono text-gray-400">#{{ $p->id }}</span>
                            </div>
                            <div class="mt-1.5 text-gray-700">
                                @foreach ($p->detailPeminjaman as $d)
                                    <div>• {{ $d->alat->nama_alat }} ({{ $d->jumlah }} unit, stok: {{ $d->alat->stok }})</div>
                                @endforeach
                            </div>
                            <div class="mt-2.5 flex items-center justify-between border-t border-gray-200 pt-2 text-[11px] text-gray-500">
                                <span>Batas: <strong class="font-mono text-gray-700">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}</strong></span>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('petugas.peminjaman.approve', $p) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="py-1 px-2.5 text-xs font-semibold rounded-md bg-[#2B5D63] text-white hover:bg-[#224b50] transition cursor-pointer">
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('petugas.peminjaman.reject', $p) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded-md border border-red-200 bg-white text-[#B3452C] hover:bg-red-50 transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400">Tidak ada antrean persetujuan baru.</p>
                    @endforelse
                </div>
            </div>

            <!-- Pengembalian Menunggu Konfirmasi -->
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Antrean Konfirmasi Pengembalian</h2>
                        <p class="text-xs text-gray-500">Pengajuan kembali dari peminjam</p>
                    </div>
                    <a href="{{ route('petugas.pengembalian.index', ['status' => 'diajukan']) }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Lihat semua &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse ($pendingPengembalian as $ret)
                        <div class="rounded-lg border border-gray-200 bg-gray-50/50 p-3.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-gray-900">{{ $ret->peminjaman->peminjam->name }}</span>
                                <span class="font-mono text-gray-400">#{{ $ret->id }}</span>
                            </div>
                            <div class="mt-1.5 text-gray-700">
                                @foreach ($ret->peminjaman->detailPeminjaman as $d)
                                    <div>• {{ $d->alat->nama_alat }} ({{ $d->jumlah }} unit)</div>
                                @endforeach
                            </div>
                            <div class="mt-2.5 flex items-center justify-between border-t border-gray-200 pt-2 text-[11px] text-gray-500">
                                <span>Batas: <strong class="font-mono text-gray-700">{{ $ret->peminjaman->tanggal_kembali_rencana->format('d/m/Y') }}</strong></span>
                                <a href="{{ route('petugas.pengembalian.index') }}" class="py-1 px-2.5 text-xs font-semibold rounded-md bg-[#2B5D63] text-white hover:bg-[#224b50] transition inline-flex items-center gap-1">
                                    Konfirmasi & Denda &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-gray-400">Tidak ada pengajuan pengembalian tertunda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
