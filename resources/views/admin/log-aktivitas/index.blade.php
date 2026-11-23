<x-layouts::app.sidebar :title="__('Log Aktivitas Sistem')">
    <flux:main class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Log Aktivitas Sistem</h1>
                <p class="text-sm text-gray-500">Jejak rekaman seluruh aksi penting yang terjadi di dalam aplikasi.</p>
            </div>
        </div>

        <!-- Filter & Pencarian Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('admin.log-aktivitas.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari aktivitas atau nama pengguna..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <span>Cari</span>
                    </button>
                    @if ($search)
                        <a href="{{ route('admin.log-aktivitas.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Log Aktivitas Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="w-16 px-4 py-3 font-semibold">ID</th>
                            <th class="w-48 px-4 py-3 font-semibold">Pengguna</th>
                            <th class="px-4 py-3 font-semibold">Deskripsi Aktivitas</th>
                            <th class="w-44 px-4 py-3 font-semibold">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5 font-mono text-gray-400">#{{ $log->id }}</td>
                                <td class="px-4 py-3.5 font-medium text-gray-900">
                                    @if ($log->user)
                                        <div class="font-semibold text-gray-900">{{ $log->user->name }}</div>
                                        <div class="font-mono text-[11px] text-gray-400">{{ $log->user->role }}</div>
                                    @else
                                        <span class="text-gray-400">Sistem</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-gray-700">{{ $log->aktivitas }}</td>
                                <td class="px-4 py-3.5 font-mono text-gray-500">
                                    <div class="font-medium text-gray-800">{{ $log->created_at->format('d/m/Y H:i:s') }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $log->created_at->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat aktivitas tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Preline Button Style -->
            @if ($logs->hasPages())
                <div class="border-t border-gray-200">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </flux:main>
</x-layouts::app.sidebar>
