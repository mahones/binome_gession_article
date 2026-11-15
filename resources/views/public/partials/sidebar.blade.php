{{-- Variables fournies par le View Composer : $recentArticles, $tagCategories --}}
<aside class="space-y-10">
    <section>
        @include('public.partials.section-title', ['title' => 'Articles récents'])

        <div class="space-y-6">
            @forelse ($recentArticles as $recent)
                <a href="{{ route('articles.show', $recent) }}" class="group block">
                    @if ($recent->image)
                        <img src="{{ asset('storage/' . $recent->image) }}" alt="{{ $recent->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="h-44 w-full bg-gray-100"></div>
                    @endif
                    <p class="mt-2 text-[10px] font-semibold">
                        <span class="font-bold text-red-600">Par {{ $recent->user?->name ?? 'Anonyme' }}</span>
                        <span class="ms-2 text-gray-500">{{ $recent->created_at?->locale('fr')->translatedFormat('d F Y') }}</span>
                    </p>
                    <h3 class="mt-1 text-sm font-bold leading-snug text-gray-900 group-hover:text-red-600">{{ $recent->title }}</h3>
                </a>
            @empty
                <p class="text-sm text-gray-500">Aucun article récent.</p>
            @endforelse
        </div>
    </section>

    @if ($tagCategories->isNotEmpty())
        <section>
            @include('public.partials.section-title', ['title' => 'Catégories'])

            <div class="flex flex-wrap gap-2">
                @foreach ($tagCategories as $tag)
                    <a href="{{ route('categories.show', $tag) }}"
                       class="border border-gray-200 px-3 py-1.5 text-[10px] font-bold uppercase text-gray-700 hover:border-red-600 hover:bg-red-600 hover:text-white">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</aside>
