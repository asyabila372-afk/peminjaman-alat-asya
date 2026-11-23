<flux:dropdown position="top" align="start" class="w-full">
    <button type="button" class="flex w-full items-center gap-2.5 rounded-lg border border-slate-200 bg-white p-2 text-start shadow-xs transition hover:bg-slate-50 focus:outline-none" data-test="sidebar-menu-button">
        <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#2B5D63] text-xs font-bold text-white shadow-xs">
            {{ auth()->user()->initials() }}
        </div>
        <div class="flex flex-1 flex-col min-w-0">
            <span class="truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</span>
            <span class="truncate text-[10px] text-slate-400 capitalize">{{ auth()->user()->role ?? 'User' }} • {{ auth()->user()->username }}</span>
        </div>
        <svg class="size-4 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .55.24l3.25 3.5a.75.75 0 1 1-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 0 1-1.1-1.02l3.25-3.5A.75.75 0 0 1 10 3Zm-3.75 9.24a.75.75 0 0 1 1.1 1.02L10 16.148l2.7-2.908a.75.75 0 1 1 1.1 1.02l-3.25 3.5a.75.75 0 0 1-1.1 0l-3.25-3.5a.75.75 0 0 1 0-1.02Z" clip-rule="evenodd" />
        </svg>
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
