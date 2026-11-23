@csrf
<div class="space-y-4">
    <div>
        <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" name="name" id="name" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Contoh: Budi Santoso">
    </div>

    <div>
        <label for="username" class="block text-xs font-semibold text-gray-700 mb-1">Username</label>
        <input type="text" name="username" id="username" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="budisantoso">
    </div>

    <div>
        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
        <input type="email" name="email" id="email" required
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="budi@sekolah.sch.id">
    </div>

    <div>
        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
        <input type="password" name="password" id="password"
            class="py-2 px-3 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-900 placeholder:text-gray-400 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition"
            placeholder="Kosongkan jika tidak diubah (untuk edit)">
        <p id="password-hint" class="mt-1 hidden text-[11px] text-gray-400">Biarkan kosong bila tidak ingin mengganti password.</p>
    </div>

    <div>
        <label for="role" class="block text-xs font-semibold text-gray-700 mb-1">Peran / Role</label>
        <div class="relative">
            <select name="role" id="role" required
                class="py-2 px-3 pe-8 block w-full rounded-lg border border-gray-200 bg-white text-xs text-gray-800 focus:border-[#2B5D63] focus:ring-1 focus:ring-[#2B5D63] focus:outline-none transition appearance-none">
                <option value="peminjam">Peminjam</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3 text-gray-400">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </div>
        </div>
    </div>
</div>
