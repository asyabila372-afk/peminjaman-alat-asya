<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => 'Login Aplikasi'])
</head>
<body class="min-h-screen bg-[#F3F4F1] flex items-center justify-center p-4 sm:p-6 lg:p-8 antialiased font-sans text-[#23262B]">
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-[#DCDFE3] overflow-hidden grid grid-cols-1 md:grid-cols-2 min-h-[540px]">
        
        <!-- Kolom Kiri: Form Login -->
        <div class="p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="mb-6 text-center">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#23262B] tracking-tight">Login Aplikasi</h1>
                <p class="text-xs sm:text-sm text-[#6B7177] mt-1.5">Jika memiliki Akun, silahkan login</p>
            </div>

            <!-- Pesan Error / Status -->
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <!-- Input Username / Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#23262B] mb-1">Email address / Username</label>
                    <input 
                        type="text" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="Contoh: admin atau nama@sekolah.sch.id"
                        class="w-full rounded-xl border border-[#DCDFE3] bg-white px-4 py-2.5 text-sm text-[#23262B] placeholder:text-zinc-400 focus:border-[#2B5D63] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]/20 transition"
                    >
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-semibold text-[#23262B]">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] text-[#2B5D63] hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-[#DCDFE3] bg-white px-4 py-2.5 text-sm text-[#23262B] placeholder:text-zinc-400 focus:border-[#2B5D63] focus:outline-none focus:ring-2 focus:ring-[#2B5D63]/20 transition"
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#6B7177]">
                        <input type="checkbox" name="remember" class="rounded border-zinc-300 text-[#2B5D63] focus:ring-[#2B5D63]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Tombol Submit MASUK -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full rounded-xl bg-[#2B5D63] hover:bg-[#224b50] active:scale-[0.99] text-white font-bold py-3 text-sm tracking-wider uppercase shadow-md transition duration-150 flex items-center justify-center gap-2 cursor-pointer"
                    >
                        MASUK
                    </button>
                </div>
            </form>

            <!-- Akun Pengujian UKK -->
            <div class="mt-6 pt-5 border-t border-zinc-100 text-center">
                <p class="text-[11px] font-medium text-zinc-400 uppercase tracking-wider mb-2">Akun Pengujian Cepat</p>
                <div class="flex flex-wrap justify-center gap-1.5 text-[11px] font-mono">
                    <span class="rounded bg-zinc-100 px-2 py-0.5 text-zinc-600">admin</span>
                    <span class="rounded bg-zinc-100 px-2 py-0.5 text-zinc-600">petugas</span>
                    <span class="rounded bg-zinc-100 px-2 py-0.5 text-zinc-600">peminjam</span>
                    <span class="text-zinc-400 self-center">| password: password</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Banner Sambutan Bertema Petrol Teal -->
        <div class="bg-[#2B5D63] p-8 sm:p-12 flex flex-col justify-between items-center text-white relative overflow-hidden">
            <!-- Elemen Dekoratif Halus Latar Belakang -->
            <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/5 pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-56 h-56 rounded-full bg-white/5 pointer-events-none"></div>

            <!-- Header Sambutan -->
            <div class="relative z-10 text-center w-full">
                <h2 class="text-xl sm:text-2xl font-bold tracking-normal text-white/95">Selamat Datang di</h2>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-wider text-white mt-1 drop-shadow-sm uppercase">PEMINJAMAN ALAT</h3>
                <p class="text-xs text-teal-100/90 mt-2 max-w-xs mx-auto leading-relaxed">
                    Sistem Informasi Manajemen Sirkulasi & Inventaris Alat Praktik Bengkel / Laboratorium
                </p>
            </div>

            <!-- Ilustrasi Vektor Modern (Workstation, Dokumen & Badge Jam) -->
            <div class="relative z-10 my-6 flex items-center justify-center w-full">
                <div class="relative w-64 h-56 flex items-center justify-center">
                    
                    <!-- Floating Document Badge (Kiri) -->
                    <div class="absolute -left-2 top-6 bg-white p-2.5 rounded-xl shadow-lg border border-zinc-100 flex flex-col gap-1 w-20 z-10 animate-pulse">
                        <div class="h-4 w-6 bg-[#C98A2B] rounded-sm"></div>
                        <div class="h-1.5 w-12 bg-zinc-200 rounded"></div>
                        <div class="h-1.5 w-8 bg-zinc-200 rounded"></div>
                    </div>

                    <!-- Floating Timer Badge (Kanan) -->
                    <div class="absolute -right-2 top-10 bg-[#C98A2B] p-2.5 rounded-full shadow-lg text-white z-10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>

                    <!-- Floating Approval Badge (Kanan Atas) -->
                    <div class="absolute right-8 -top-1 bg-white/90 backdrop-blur p-2 rounded-full shadow-md text-[#3F7D53] z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>

                    <!-- Workstation & Operator Vector Center Graphic -->
                    <svg viewBox="0 0 220 180" class="w-full h-full drop-shadow-md">
                        <!-- Meja Kerja -->
                        <rect x="25" y="145" width="170" height="8" rx="4" fill="#1C3F43" />
                        
                        <!-- Monitor Komputer -->
                        <rect x="70" y="70" width="80" height="55" rx="6" fill="#1F2937" />
                        <rect x="74" y="74" width="72" height="47" rx="3" fill="#E5E7EB" />
                        <!-- Layar Tampilan Data / Grafik -->
                        <rect x="80" y="80" width="30" height="4" rx="2" fill="#2B5D63" />
                        <rect x="80" y="88" width="50" height="2" rx="1" fill="#9CA3AF" />
                        <rect x="80" y="93" width="40" height="2" rx="1" fill="#9CA3AF" />
                        <rect x="80" y="98" width="45" height="2" rx="1" fill="#9CA3AF" />
                        <circle cx="132" cy="98" r="8" fill="#C98A2B" opacity="0.8" />

                        <!-- Kaki Monitor -->
                        <rect x="105" y="125" width="10" height="15" fill="#374151" />
                        <rect x="95" y="140" width="30" height="4" rx="2" fill="#4B5563" />

                        <!-- Keyboard -->
                        <rect x="75" y="142" width="45" height="3" rx="1" fill="#D1D5DB" />

                        <!-- Karakter Petugas / Siswa -->
                        <!-- Badan / Baju -->
                        <path d="M 40 145 C 40 115, 65 110, 65 145 Z" fill="#E06A3B" />
                        <!-- Leher -->
                        <rect x="49" y="105" width="8" height="10" fill="#FCD34D" />
                        <!-- Kepala -->
                        <circle cx="53" cy="95" r="14" fill="#FCD34D" />
                        <!-- Rambut -->
                        <path d="M 40 92 C 40 80, 66 80, 66 92 C 63 85, 45 85, 40 92 Z" fill="#1F2937" />
                        <!-- Headphone -->
                        <path d="M 38 95 C 38 82, 68 82, 68 95" fill="none" stroke="#7C3AED" stroke-width="3" stroke-linecap="round" />
                        <circle cx="39" cy="95" r="4" fill="#7C3AED" />
                        <circle cx="67" cy="95" r="4" fill="#7C3AED" />

                        <!-- Alat Laboratorium / Obeng di Meja -->
                        <path d="M 160 142 L 180 138" stroke="#C98A2B" stroke-width="3" stroke-linecap="round" />
                        <path d="M 175 139 L 182 137" stroke="#4B5563" stroke-width="4" stroke-linecap="round" />
                    </svg>
                </div>
            </div>

            <!-- Footer Kanan -->
            <div class="relative z-10 text-center">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-teal-100/80">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C98A2B]"></span> Terpadu • Akurat • Transparan
                </span>
            </div>
        </div>

    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
