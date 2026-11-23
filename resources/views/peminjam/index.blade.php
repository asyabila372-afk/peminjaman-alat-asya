<x-layouts::app.sidebar :title="__('Dashboard Peminjam')">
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
        @if (session('info'))
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                {{ session('info') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Selamat Datang, {{ auth()->user()->name }}</h1>
                <p class="text-sm text-gray-500">Sistem informasi peminjaman dan pengelolaan inventaris alat laboratorium.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('peminjam.peminjaman.create') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition">
                    <flux:icon.plus class="h-4 w-4" /> Ajukan Pinjaman Baru
                </a>
                <a href="{{ route('peminjam.alat.index') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    Katalog Alat
                </a>
            </div>
        </div>

        <!-- Metric Grid Preline UI Style -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Sedang Dipinjam (Aktif)</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#2B5D63]">{{ $stats['aktif'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Menunggu Persetujuan</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#C98A2B]">{{ $stats['menunggu'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Riwayat Pengembalian</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#3F7D53]">{{ $stats['selesai'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Total Alat Tersedia</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['total_alat_tersedia'] }}</span>
            </div>
        </div>

        <!-- Peminjaman Aktif Saya Preline Box -->
        <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Pinjaman Berjalan</h2>
                    <p class="text-xs text-gray-500">Daftar alat yang sedang Anda pinjam atau masih menunggu persetujuan</p>
                </div>
                <a href="{{ route('peminjam.peminjaman.index') }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Riwayat Lengkap &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse ($pinjamanAktif as $p)
                    <div class="rounded-lg border border-gray-200 bg-gray-50/50 p-4 text-xs">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <span class="font-mono text-gray-400">Kode Pengajuan: #{{ $p->id }}</span>
                                <div class="mt-1 font-bold text-gray-900">
                                    @foreach ($p->detailPeminjaman as $d)
                                        <span class="inline-block mr-2">• {{ $d->alat->nama_alat }} ({{ $d->jumlah }} unit)</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                @if ($p->status === 'menunggu')
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]"><span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Menunggu Petugas</span>
                                @elseif ($p->status === 'disetujui')
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#2B5D63]"><span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Disetujui (Sedang Dipinjam)</span>
                                @endif

                                @if ($p->status === 'disetujui' && !$p->pengembalian)
                                    <form method="POST" action="{{ route('peminjam.peminjaman.ajukan-kembali', $p) }}">
                                        @csrf
                                        <button type="submit" class="py-1 px-3 text-xs font-semibold rounded-md bg-[#2B5D63] text-white hover:bg-[#224b50] transition cursor-pointer">
                                            Ajukan Pengembalian
                                        </button>
                                    </form>
                                @elseif ($p->pengembalian && $p->pengembalian->status === 'diajukan')
                                    <span class="text-xs text-amber-600 font-medium italic">Menunggu konfirmasi fisik petugas</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-4 text-[11px] text-gray-500 border-t border-gray-200 pt-2">
                            <span>Mulai: <strong class="font-mono text-gray-700">{{ $p->tanggal_pinjam->format('d/m/Y') }}</strong></span>
                            <span>Batas Kembali: <strong class="font-mono text-gray-900 font-semibold">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}</strong></span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-gray-400">Saat ini Anda tidak memiliki peminjaman aktif. Silakan ajukan pinjaman jika memerlukan alat praktik.</p>
                @endforelse
            </div>
        </div>

        <!-- Rekomendasi Alat Siap Pakai Preline Card Grid -->
        <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Katalog Alat Tersedia</h2>
                    <p class="text-xs text-gray-500">Pilihan alat dalam kondisi baik yang siap dipinjam</p>
                </div>
                <a href="{{ route('peminjam.alat.index') }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Lihat Semua Katalog &rarr;</a>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($katalogPopuler as $alat)
                    <div class="flex flex-col justify-between rounded-lg border border-gray-200 bg-gray-50/50 p-3.5 text-xs hover:bg-gray-50 transition">
                        <div>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">{{ $alat->kategori->nama_kategori }}</span>
                            <h3 class="mt-1 font-bold text-gray-900">{{ $alat->nama_alat }}</h3>
                        </div>
                        <div class="mt-3 flex items-center justify-between pt-2 border-t border-gray-200">
                            <span class="font-mono font-medium text-gray-600">Stok: {{ $alat->stok }} unit</span>
                            <a href="{{ route('peminjam.peminjaman.create') }}" class="font-semibold text-[#2B5D63] hover:underline">Pinjam &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
