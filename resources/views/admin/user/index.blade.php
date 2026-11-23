<x-layouts::app.sidebar :title="__('Kelola Pengguna')">
    <flux:main class="space-y-6" x-data="{
        openModal: false,
        modalTitle: 'Tambah Pengguna Baru',
        formAction: '{{ route('admin.user.store') }}',
        isEdit: false,
        name: '',
        username: '',
        email: '',
        role: 'peminjam',
        editUser(user) {
            this.isEdit = true;
            this.modalTitle = 'Edit Data Pengguna';
            this.formAction = '/admin/user/' + user.id;
            this.name = user.name;
            this.username = user.username;
            this.email = user.email;
            this.role = user.role;
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('name').value = user.name;
                document.getElementById('username').value = user.username;
                document.getElementById('email').value = user.email;
                document.getElementById('role').value = user.role;
                document.getElementById('password').value = '';
                document.getElementById('password').required = false;
                document.getElementById('password-hint').classList.remove('hidden');
            });
        },
        createUser() {
            this.isEdit = false;
            this.modalTitle = 'Tambah Pengguna Baru';
            this.formAction = '{{ route('admin.user.store') }}';
            this.openModal = true;
            this.$nextTick(() => {
                document.getElementById('name').value = '';
                document.getElementById('username').value = '';
                document.getElementById('email').value = '';
                document.getElementById('role').value = 'peminjam';
                document.getElementById('password').value = '';
                document.getElementById('password').required = true;
                document.getElementById('password-hint').classList.add('hidden');
            });
        }
    }">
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
                <h1 class="text-xl font-bold text-gray-900">Data Pengguna</h1>
                <p class="text-sm text-gray-500">Kelola akun pengguna, petugas laboratorium, dan administrator sistem.</p>
            </div>
            <button @click="createUser()" type="button" class="py-2 px-3.5 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                <flux:icon.plus class="h-4 w-4" /> Tambah Pengguna
            </button>
        </div>

        <!-- Filter & Pencarian Bergaya Preline UI -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl p-4">
            <form method="GET" action="{{ route('admin.user.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <!-- Search Input with Left Inset Icon -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama lengkap, username, atau email..."
                        class="py-2 ps-9 pe-4 block w-full border border-gray-200 rounded-lg text-xs text-gray-900 bg-white placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition">
                </div>

                <!-- Select Filter with Custom Chevron -->
                <div class="w-full sm:w-48 relative">
                    <select name="role" class="py-2 px-3 pe-8 block w-full border border-gray-200 rounded-lg text-xs text-gray-800 bg-white focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ $roleFilter === 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="peminjam" {{ $roleFilter === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                    </select>
                    <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs focus:outline-none transition cursor-pointer">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        <span>Filter</span>
                    </button>
                    @if ($search || $roleFilter)
                        <a href="{{ route('admin.user.index') }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 focus:outline-none transition">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Pengguna Preline Style -->
        <div class="bg-white border border-gray-200 shadow-xs rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                    <thead class="bg-gray-50/75">
                        <tr class="text-gray-500">
                            <th class="px-4 py-3 font-semibold">Nama</th>
                            <th class="px-4 py-3 font-semibold">Username</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Peran</th>
                            <th class="px-4 py-3 font-semibold">Tgl Terdaftar</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-3.5 font-mono text-gray-600">{{ $user->username }}</td>
                                <td class="px-4 py-3.5 text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#2B5D63]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#2B5D63]"></span> Admin
                                        </span>
                                    @elseif ($user->role === 'petugas')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#C98A2B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Petugas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span> Peminjam
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-mono text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button @click="editUser({{ $user->toJson() }})" type="button" class="font-medium text-gray-600 hover:text-[#2B5D63] transition">
                                            Edit
                                        </button>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.user.destroy', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-[#B3452C] hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">Tidak ada data pengguna ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Preline Button Style -->
            @if ($users->hasPages())
                <div class="border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah/Edit Pengguna -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs" style="display: none;" x-transition>
            <div @click.away="openModal = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900" x-text="modalTitle"></h3>
                    <button @click="openModal = false" type="button" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
                </div>

                <form :action="formAction" method="POST">
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    @include('admin.user.modal-form')

                    <div class="mt-6 flex justify-end gap-2">
                        <button @click="openModal = false" type="button" class="py-2 px-3.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="py-2 px-4 text-xs font-semibold rounded-lg border border-transparent bg-[#2B5D63] text-white hover:bg-[#224b50] shadow-xs transition cursor-pointer">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
