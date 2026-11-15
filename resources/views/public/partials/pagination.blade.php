@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-10 flex justify-center">
        <ul class="flex items-center gap-1.5 text-[11px] font-semibold">
            {{-- Précédent --}}
            @if ($paginator->onFirstPage())
                <li class="flex h-8 w-8 items-center justify-center border border-gray-200 text-gray-300" aria-disabled="true">«</li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-8 w-8 items-center justify-center border border-gray-200 hover:border-red-600 hover:text-red-600">«</a></li>
            @endif

            {{-- Numéros --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="flex h-8 w-8 items-center justify-center text-gray-400">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="flex h-8 w-8 items-center justify-center bg-red-600 text-white" aria-current="page">{{ $page }}</li>
                        @else
                            <li><a href="{{ $url }}" class="flex h-8 w-8 items-center justify-center border border-gray-200 hover:border-red-600 hover:text-red-600">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Suivant --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-8 w-8 items-center justify-center border border-gray-200 hover:border-red-600 hover:text-red-600">»</a></li>
            @else
                <li class="flex h-8 w-8 items-center justify-center border border-gray-200 text-gray-300" aria-disabled="true">»</li>
            @endif
        </ul>
    </nav>
@endif
