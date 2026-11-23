@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 py-3 px-4">
        <!-- Informasi Jumlah Data (Kiri) -->
        <div class="text-xs text-gray-600">
            @if ($paginator->firstItem())
                Menampilkan <span class="font-semibold text-gray-900 font-mono">{{ $paginator->firstItem() }}</span>
                sampai <span class="font-semibold text-gray-900 font-mono">{{ $paginator->lastItem() }}</span>
                dari total <span class="font-semibold text-gray-900 font-mono">{{ $paginator->total() }}</span> data
            @else
                {!! __('Showing') !!} <span class="font-semibold font-mono">{{ $paginator->count() }}</span> {!! __('results') !!}
            @endif
        </div>

        <!-- Tombol Pagination Preline UI Style (Kanan) -->
        <div class="inline-flex items-center gap-x-1">
            {{-- Tombol Sebelumnya (Previous) --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 text-xs font-medium rounded-lg border border-gray-200 bg-gray-50 text-gray-400 cursor-not-allowed select-none">
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-x-1.5 py-1.5 px-3 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 hover:text-gray-900 transition">
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor Halaman (Page Number Buttons) --}}
            <div class="hidden sm:inline-flex items-center gap-x-1">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="min-w-[32px] py-1.5 px-2 inline-flex justify-center items-center text-xs text-gray-400 font-medium">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-w-[32px] py-1.5 px-2.5 inline-flex justify-center items-center text-xs font-semibold rounded-lg border border-[#2B5D63] bg-[#2B5D63] text-white shadow-xs font-mono">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="min-w-[32px] py-1.5 px-2.5 inline-flex justify-center items-center text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 hover:text-gray-900 transition font-mono">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Tombol Selanjutnya (Next) --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-x-1.5 py-1.5 px-3 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-xs hover:bg-gray-50 hover:text-gray-900 transition">
                    <span>Selanjutnya</span>
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            @else
                <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 text-xs font-medium rounded-lg border border-gray-200 bg-gray-50 text-gray-400 cursor-not-allowed select-none">
                    <span>Selanjutnya</span>
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
