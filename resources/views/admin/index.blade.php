<x-layouts::app.sidebar :title="__('Dashboard Admin')">
    <flux:main class="space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Dashboard Administrator</h1>
                <p class="text-sm text-gray-500">Ringkasan inventaris alat, pengguna, dan aktivitas sistem.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.alat.index') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition">
                    <flux:icon.plus class="h-4 w-4" /> Kelola Alat
                </a>
                <a href="{{ route('admin.user.index') }}" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition">
                    <flux:icon.users class="h-4 w-4 text-gray-500" /> Data Pengguna
                </a>
            </div>
        </div>

        <!-- Metric Grid Preline UI Cards -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-6">
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Total Pengguna</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['total_user'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Jenis Alat</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['total_alat'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Total Unit Stok</span>
                <span class="mt-2 text-2xl font-bold font-mono text-gray-900">{{ $stats['total_stok'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Menunggu Verifikasi</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#C98A2B]">{{ $stats['pinjam_menunggu'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Sedang Dipinjam</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#2B5D63]">{{ $stats['pinjam_disetujui'] }}</span>
            </div>
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-4">
                <span class="text-xs font-medium text-gray-500">Telah Dikembalikan</span>
                <span class="mt-2 text-2xl font-bold font-mono text-[#3F7D53]">{{ $stats['pinjam_dikembalikan'] }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Peminjaman Terbaru Preline Table -->
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5 lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Peminjaman Terbaru</h2>
                        <p class="text-xs text-gray-500">Daftar transaksi pengajuan alat terkini</p>
                    </div>
                    <a href="{{ route('admin.peminjaman.index') }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Lihat semua &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                        <thead class="bg-gray-50/75">
                            <tr class="text-gray-500">
                                <th class="px-3 py-2.5 font-semibold">Peminjam</th>
                                <th class="px-3 py-2.5 font-semibold">Alat & Jumlah</th>
                                <th class="px-3 py-2.5 font-semibold">Tgl Pinjam</th>
                                <th class="px-3 py-2.5 font-semibold">Batas Kembali</th>
                                <th class="px-3 py-2.5 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($recentPeminjaman as $p)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-3 py-3 font-semibold text-gray-900">{{ $p->peminjam->name ?? '-' }}</td>
                                    <td class="px-3 py-3 text-gray-600">
                                        @foreach ($p->detailPeminjaman as $d)
                                            <div>{{ $d->alat->nama_alat ?? '-' }} <span class="font-mono text-gray-400">({{ $d->jumlah }})</span></div>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-3 font-mono text-gray-600">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td class="px-3 py-3 font-mono text-gray-600">{{ $p->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                                    <td class="px-3 py-3">
                                        @if ($p->status === 'menunggu')
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#C98A2B]"><span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Menunggu</span>
                                        @elseif ($p->status === 'disetujui')
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#2B5D63]"><span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Disetujui</span>
                                        @elseif ($p->status === 'dikembalikan')
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#3F7D53]"><span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Selesai</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#B3452C]"><span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-6 text-center text-gray-400">Belum ada transaksi peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Log Aktivitas Preline Box -->
            <div class="flex flex-col bg-white border border-gray-200 shadow-xs rounded-xl p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Log Aktivitas</h2>
                        <p class="text-xs text-gray-500">Jejak audit sistem terbaru</p>
                    </div>
                    <a href="{{ route('admin.log-aktivitas.index') }}" class="text-xs font-medium text-[#2B5D63] hover:underline">Semua &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse ($recentLogs as $log)
                        <div class="border-b border-gray-100 pb-2.5 text-xs last:border-b-0">
                            <p class="font-medium text-gray-800">{{ $log->aktivitas }}</p>
                            <div class="mt-1 flex items-center justify-between text-[11px] text-gray-500">
                                <span class="font-medium text-gray-600">{{ $log->user->name ?? 'Sistem' }}</span>
                                <span class="font-mono text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-gray-400">Belum ada log tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
