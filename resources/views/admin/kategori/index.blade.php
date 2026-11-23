<x-layouts::app.sidebar :title="__('Kelola Kategori Alat')">
    <flux:main class="space-y-6" x-data="{
        openModal: false,
        modalTitle: 'Tambah Kategori Baru',
        formAction: '{{ route('admin.kategori.store') }}',
        isEdit: false,
        editKategori(kat) {
            this.isEdit = true;
            this.modalTitle = 'Edit Kategori Alat';
            this.formAction = '/admin/kategori/' + kat.id;
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('nama_kategori').value = kat.nama_kategori;
                document.getElementById('kode_kategori').value = kat.kode_kategori || '';
            });
        },
        createKategori() {
            this.isEdit = false;
            this.modalTitle = 'Tambah Kategori Baru';
            this.formAction = '{{ route('admin.kategori.store') }}';
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('nama_kategori').value = '';
                document.getElementById('kode_kategori').value = '';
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
                <h1 class="text-xl font-bold text-gray-900">Kategori Alat</h1>
                <p class="text-sm text-gray-500">Kelompok klasifikasi alat bengkel dan laboratorium.</p>
            </div>
            <button @click="createKategori()" type="button" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                <flux:icon.plus class="h-4 w-4" /> Tambah Kategori
            </button>
        </div>

        <!-- Filter & Pencarian Preline UI -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('admin.kategori.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama kategori alat..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <span>Cari</span>
                    </button>
                    @if ($search)
                        <a href="{{ route('admin.kategori.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Kategori Preline UI -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="px-4 py-3 font-semibold">Kode Prefix</th>
                            <th class="px-4 py-3 font-semibold">Nama Kategori</th>
                            <th class="px-4 py-3 font-semibold">Jumlah Alat Terdaftar</th>
                            <th class="px-4 py-3 font-semibold">Tgl Dibuat</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($kategoris as $kategori)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5">
                                    <span class="font-mono text-xs font-bold text-[#2B5D63] bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                        {{ $kategori->kode_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $kategori->nama_kategori }}</td>
                                <td class="px-4 py-3.5 font-mono">
                                    <a href="{{ route('admin.alat.index', ['kategori_id' => $kategori->id]) }}" class="inline-flex items-center gap-1 font-semibold text-[#2B5D63] hover:underline" title="Klik untuk melihat daftar alat kategori {{ $kategori->nama_kategori }}">
                                        {{ $kategori->alat_count }} alat &rarr;
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-500">{{ $kategori->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button @click="editKategori({{ $kategori->toJson() }})" type="button" class="font-medium text-gray-600 hover:text-[#2B5D63] transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua alat dalam kategori ini akan terhapus.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-[#B3452C] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada kategori alat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($kategoris->hasPages())
                <div class="border-t border-gray-200">
                    {{ $kategoris->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah/Edit Kategori -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openModal = false" class="w-full max-w-sm rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900" x-text="modalTitle"></h3>
                    <button @click="openModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <form :action="formAction" method="POST">
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    @include('admin.kategori.modal-form')

                    <div class="mt-6 flex justify-end gap-2">
                        <button @click="openModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
