@props([
    'sidebar' => false,
])

<a href="{{ route('dashboard') }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 px-2 py-1']) }} wire:navigate>
    <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-[#2B5D63] text-white shadow-xs shrink-0">
        <x-app-logo-icon class="size-4.5 stroke-current text-white" />
    </div>
    <div class="flex flex-col min-w-0">
        <span class="text-sm font-bold tracking-tight text-slate-900 leading-tight truncate">Peminjaman Alat</span>
        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-wider leading-none">Laboratorium</span>
    </div>
</a>
