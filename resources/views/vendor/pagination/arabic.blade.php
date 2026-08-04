@if ($paginator->hasPages())
    <nav dir="rtl" role="navigation" aria-label="ترقيم الصفحات"
         class="flex flex-col items-center justify-between gap-3 sm:flex-row">

        {{-- ملخّص النتائج --}}
        <p class="text-xs text-navy-500 sm:text-sm">
            عرض
            <span class="font-bold text-navy-800">{{ $paginator->firstItem() }}</span>
            إلى
            <span class="font-bold text-navy-800">{{ $paginator->lastItem() }}</span>
            من أصل
            <span class="font-bold text-navy-800">{{ $paginator->total() }}</span>
            سجل
        </p>

        {{-- الأزرار --}}
        <div class="flex items-center gap-1">

            {{-- السابق --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-navy-100 bg-navy-50 px-3 text-xs font-semibold text-navy-300">
                    <x-icon name="arrow-right" class="h-4 w-4" />
                    <span class="hidden sm:inline">السابق</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex h-9 items-center gap-1 rounded-lg border border-navy-200 bg-white px-3 text-xs font-semibold text-navy-700 transition hover:border-navy-300 hover:bg-navy-50">
                    <x-icon name="arrow-right" class="h-4 w-4" />
                    <span class="hidden sm:inline">السابق</span>
                </a>
            @endif

            {{-- أرقام الصفحات --}}
            <div class="flex items-center gap-1">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex h-9 w-9 items-center justify-center text-xs font-bold text-navy-400">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-navy-800 px-2 text-xs font-bold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-navy-200 bg-white px-2 text-xs font-bold text-navy-700 transition hover:border-gold-400 hover:bg-gold-50">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- التالي --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex h-9 items-center gap-1 rounded-lg border border-navy-200 bg-white px-3 text-xs font-semibold text-navy-700 transition hover:border-navy-300 hover:bg-navy-50">
                    <span class="hidden sm:inline">التالي</span>
                    <x-icon name="arrow-left" class="h-4 w-4" />
                </a>
            @else
                <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-navy-100 bg-navy-50 px-3 text-xs font-semibold text-navy-300">
                    <span class="hidden sm:inline">التالي</span>
                    <x-icon name="arrow-left" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
