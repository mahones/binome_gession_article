{{-- $items : tableau [libellé => url|null]. Le dernier élément est affiché en rouge. --}}
<nav class="mt-6 rounded bg-gray-100 px-4 py-3 text-[11px] font-semibold text-gray-700" aria-label="Fil d'Ariane">
    <ol class="flex flex-wrap items-center gap-2">
        <li class="flex items-center gap-1.5">
            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2 1 10h2v8h5v-5h4v5h5v-8h2z"/></svg>
            <a href="{{ route('articles.index') }}" class="hover:text-red-600">Accueil</a>
        </li>
        @foreach ($items as $label => $url)
            <li class="flex items-center gap-2">
                <span class="text-gray-400">›</span>
                @if ($loop->last || ! $url)
                    <span class="text-red-600">{{ $label }}</span>
                @else
                    <a href="{{ $url }}" class="hover:text-red-600">{{ $label }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
