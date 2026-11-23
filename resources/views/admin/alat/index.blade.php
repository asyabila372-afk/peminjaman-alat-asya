    <x-layouts::app.sidebar :title="__('Kelola Data Alat')">
    <flux:main class="space-y-6" x-data="{
        openModal: false,
        modalTitle: 'Tambah Data Alat',
        formAction: '{{ route('admin.alat.store') }}',
        isEdit: false,
        currentFotoUrl: null,
        editAlat(alat) {
            this.isEdit = true;
            this.modalTitle = 'Edit Data Alat';
            this.formAction = '/admin/alat/' + alat.id;
            this.currentFotoUrl = alat.foto ? ('/storage/' + alat.foto) : null;
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('kategori_id').value = alat.kategori_id;
                document.getElementById('kode_alat').value = alat.kode_alat || '';
                document.getElementById('nama_alat').value = alat.nama_alat;
                document.getElementById('stok').value = alat.stok;
                document.getElementById('kondisi').value = alat.kondisi;
                const fotoInput = document.getElementById('foto');
                if (fotoInput) { fotoInput.value = ''; }
            });
        },
        createAlat() {
            this.isEdit = false;
            this.modalTitle = 'Tambah Data Alat';
            this.formAction = '{{ route('admin.alat.store') }}';
            this.currentFotoUrl = null;
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('kategori_id').value = '';
                document.getElementById('kode_alat').value = '';
                document.getElementById('nama_alat').value = '';
                document.getElementById('stok').value = '1';
                document.getElementById('kondisi').value = 'baik';
                const fotoInput = document.getElementById('foto');
                if (fotoInput) { fotoInput.value = ''; }
            });
        }
    }">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Data Alat Bengkel & Lab</h1>
                <p class="text-sm text-gray-500">Kelola inventaris fisik alat, kondisi teknis, dan jumlah ketersediaan stok.</p>
            </div>
            <button @click="createAlat()" type="button" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                <flux:icon.plus class="h-4 w-4" /> Tambah Alat
            </button>
        </div>

        <!-- Filter & Pencarian Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('admin.alat.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <!-- Search Input with Left Inset Icon -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama alat..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <!-- Select Kategori with Custom Chevron -->
                <div class="w-full sm:w-48 relative">
                    <select name="kategori_id" class="py-2 px-3 pe-8 block w-full border border-gray-200 rounded-lg text-xs text-gray-800 bg-white focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ $kategoriId == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>

                <!-- Select Kondisi with Custom Chevron -->
                <div class="w-full sm:w-40 relative">
                    <select name="kondisi" class="py-2 px-3 pe-8 block w-full border border-gray-200 rounded-lg text-xs text-gray-800 bg-white focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" {{ $kondisi === 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="perbaikan" {{ $kondisi === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="rusak" {{ $kondisi === 'rusak' ? 'selected' : '' }}>Rusak</option>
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
                    @if ($search || $kategoriId || $kondisi)
                        <a href="{{ route('admin.alat.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Alat Preline UI Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="px-4 py-3 font-semibold">Kode Alat</th>
                            <th class="px-4 py-3 font-semibold">Nama Alat</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Stok</th>
                            <th class="px-4 py-3 font-semibold">Kondisi</th>
                            <th class="px-4 py-3 font-semibold">Terakhir Diperbarui</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($alats as $alat)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5">
                                    <span class="font-mono text-xs font-bold text-[#2B5D63] bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                        {{ $alat->kode_alat ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($alat->foto)
                                            <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}" class="h-9 w-9 rounded-lg object-cover border border-gray-200">
                                        @else
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-400 border border-gray-200">
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <span class="font-semibold text-gray-900">{{ $alat->nama_alat }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-gray-600">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                                <td class="px-4 py-3.5 font-mono">
                                    @if ($alat->stok > 0)
                                        <span class="font-bold text-gray-900">{{ $alat->stok }} unit</span>
                                    @else
                                        <span class="font-bold text-[#B3452C]">Habis (0)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($alat->kondisi === 'baik')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#3F7D53]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#3F7D53]"></span> Baik
                                        </span>
                                    @elseif ($alat->kondisi === 'perbaikan')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Perbaikan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#B3452C]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#B3452C]"></span> Rusak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-500">{{ $alat->updated_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button @click="editAlat({{ $alat->toJson() }})" type="button" class="font-medium text-gray-600 hover:text-[#2B5D63] transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.alat.destroy', $alat) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus alat ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-[#B3452C] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data alat ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Preline Button Style -->
            @if ($alats->hasPages())
                <div class="border-t border-gray-200">
                    {{ $alats->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah/Edit Alat -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900" x-text="modalTitle"></h3>
                    <button @click="openModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data">
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    @include('admin.alat.modal-form')

                    <div class="mt-6 flex justify-end gap-2">
                        <button @click="openModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                            Simpan Alat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
