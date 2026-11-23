<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light" data-theme="light">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#F8FAFC] text-slate-800 antialiased font-sans">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200 bg-white">
            <flux:sidebar.header class="border-b border-slate-100 pb-3">
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="space-y-4">
                @if (auth()->user()->role === 'admin')
                    <div>
                        <div class="px-3 pt-2 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Admin Panel
                        </div>
                        <div class="space-y-0.5">
                            <flux:sidebar.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Dashboard') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="users" :href="route('admin.user.index')" :current="request()->routeIs('admin.user.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Data User') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="tag" :href="route('admin.kategori.index')" :current="request()->routeIs('admin.kategori.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Data Kategori') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="wrench-screwdriver" :href="route('admin.alat.index')" :current="request()->routeIs('admin.alat.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Data Alat') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="clipboard-document-list" :href="route('admin.peminjaman.index')" :current="request()->routeIs('admin.peminjaman.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Peminjaman') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="clock" :href="route('admin.log-aktivitas.index')" :current="request()->routeIs('admin.log-aktivitas.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Log Aktivitas') }}
                            </flux:sidebar.item>
                        </div>
                    </div>
                @elseif (auth()->user()->role === 'petugas')
                    <div>
                        <div class="px-3 pt-2 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Petugas Lab
                        </div>
                        <div class="space-y-0.5">
                            <flux:sidebar.item icon="home" :href="route('petugas.dashboard')" :current="request()->routeIs('petugas.dashboard')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Dashboard') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="clipboard-document-check" :href="route('petugas.peminjaman.index')" :current="request()->routeIs('petugas.peminjaman.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Persetujuan Pinjam') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="arrow-path-rounded-square" :href="route('petugas.pengembalian.index')" :current="request()->routeIs('petugas.pengembalian.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Pengembalian & Denda') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="document-text" :href="route('petugas.laporan.index')" :current="request()->routeIs('petugas.laporan.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Laporan Transaksi') }}
                            </flux:sidebar.item>
                        </div>
                    </div>
                @else
                    <div>
                        <div class="px-3 pt-2 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Peminjam
                        </div>
                        <div class="space-y-0.5">
                            <flux:sidebar.item icon="home" :href="route('peminjam.dashboard')" :current="request()->routeIs('peminjam.dashboard')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Dashboard') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="squares-2x2" :href="route('peminjam.alat.index')" :current="request()->routeIs('peminjam.alat.*')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Katalog Alat') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="plus-circle" :href="route('peminjam.peminjaman.create')" :current="request()->routeIs('peminjam.peminjaman.create')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Ajukan Pinjam') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="clock" :href="route('peminjam.peminjaman.index')" :current="request()->routeIs('peminjam.peminjaman.index')" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 data-current:bg-[#E8F1F2]! data-current:text-[#2B5D63]! font-medium rounded-lg" wire:navigate>
                                {{ __('Riwayat Pinjaman') }}
                            </flux:sidebar.item>
                        </div>
                    </div>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="pt-3 border-t border-slate-100">
                <x-desktop-user-menu class="hidden lg:block" />
            </div>
        </flux:sidebar>

        <!-- Mobile Header Bar -->
        <flux:header class="lg:hidden border-b border-slate-200 bg-white">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <x-app-logo href="{{ route('dashboard') }}" class="lg:hidden" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <button type="button" class="flex size-8 items-center justify-center rounded-lg bg-[#2B5D63] text-xs font-bold text-white shadow-xs">
                    {{ auth()->user()->initials() }}
                </button>

                <flux:menu class="w-56 rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
                    <div class="px-3 py-2 text-start">
                        <div class="text-xs font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                    </div>
                    <flux:menu.separator />
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate class="text-slate-700 hover:bg-slate-100">
                        {{ __('Settings') }}
                    </flux:menu.item>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer text-red-600 hover:bg-red-50"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
