@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Article pages" class="mt-8 flex flex-wrap items-center justify-center gap-2 text-sm font-semibold">
        @if ($paginator->onFirstPage())
            <span class="rounded-lg px-3.5 py-1.5 text-slate-500 ring-1 ring-white/10" aria-disabled="true">← Newer</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg px-3.5 py-1.5 text-slate-200 ring-1 ring-amber-400/40 hover:bg-[#1b2c6b]">← Newer</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-slate-500">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="rounded-lg bg-gradient-to-r from-amber-600 to-amber-300 px-3.5 py-1.5 font-extrabold text-slate-900">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Go to page {{ $page }}" class="rounded-lg px-3.5 py-1.5 text-slate-200 ring-1 ring-amber-400/40 hover:bg-[#1b2c6b]">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg px-3.5 py-1.5 text-slate-200 ring-1 ring-amber-400/40 hover:bg-[#1b2c6b]">Older →</a>
        @else
            <span class="rounded-lg px-3.5 py-1.5 text-slate-500 ring-1 ring-white/10" aria-disabled="true">Older →</span>
        @endif
    </nav>
@endif
