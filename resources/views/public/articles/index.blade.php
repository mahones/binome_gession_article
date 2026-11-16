@extends('public.layout')

@section('title', 'Articles')

@section('content')
    <div class="mx-auto max-w-6xl px-4">
        @include('public.partials.breadcrumb', ['items' => ['Articles' => null]])

        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            {{-- ============ Colonne principale ============ --}}
            <div class="lg:col-span-2">
                @include('public.partials.section-title', ['title' => 'Derniers articles'])

                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded bg-red-100 p-4 text-sm text-red-800" role="alert">{{ session('error') }}</div>
                @endif

                @if ($articles->isEmpty())
                    <p class="text-sm text-gray-600">Aucun article n’a encore été publié.</p>
                @else
                    <div class="space-y-8">
                        @foreach ($articles as $article)
                            <article class="flex flex-col gap-5 sm:flex-row">
                                {{-- Image --}}
                                <a href="{{ route('articles.show', $article) }}" class="block shrink-0 sm:w-2/5">
                                    @if ($article->image)
                                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="h-44 w-full object-cover sm:h-36">
                                    @else
                                        <div class="h-44 w-full bg-gray-100 sm:h-36"></div>
                                    @endif
                                </a>

                                {{-- Texte --}}
                                <div class="min-w-0 flex-1">
                                    @if ($article->categories->isNotEmpty())
                                        <a href="{{ route('categories.show', $article->categories->first()) }}"
                                           class="inline-block bg-red-600 px-2 py-0.5 text-[9px] font-bold uppercase text-white hover:bg-red-700">
                                            {{ $article->categories->first()->name }}
                                        </a>
                                        @if ($article->categories->count() > 1)
                                            <span class="ms-1 text-[10px] font-semibold text-gray-400">+{{ $article->categories->count() - 1 }}</span>
                                        @endif
                                    @endif

                                    <p class="mt-2 text-[10px] font-semibold">
                                        <span class="font-bold text-red-600">Par {{ $article->user?->name ?? 'Anonyme' }}</span>
                                        <span class="ms-2 text-gray-500">{{ $article->created_at?->locale('fr')->translatedFormat('d F Y') }}</span>
                                        @auth
                                            @unless ($article->is_published)
                                                <span class="ms-2 rounded bg-yellow-100 px-1.5 py-0.5 text-yellow-800">Brouillon</span>
                                            @endunless
                                        @endauth
                                    </p>

                                    <h3 class="mt-1 text-lg font-bold leading-snug text-gray-900">
                                        <a href="{{ route('articles.show', $article) }}" class="hover:text-red-600">{{ $article->title }}</a>
                                    </h3>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->body), 150) }}
                                    </p>

                                    @auth
                                        <div class="mt-3 flex items-center gap-2">
                                            <a href="{{ route('articles.edit', $article) }}" class="border border-gray-300 px-3 py-1 text-[10px] font-bold uppercase text-gray-700 hover:bg-gray-100">Modifier</a>
                                            <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="border border-red-600 px-3 py-1 text-[10px] font-bold uppercase text-red-600 hover:bg-red-600 hover:text-white">Supprimer</button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{ $articles->links('public.partials.pagination') }}
                @endif
            </div>

            {{-- ============ Barre latérale ============ --}}
            <div>
                @include('public.partials.sidebar')
            </div>
        </div>
    </div>
@endsection
