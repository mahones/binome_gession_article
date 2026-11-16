@extends('public.layout')

@section('title', $article->title)

@section('content')
    <div class="mx-auto max-w-6xl px-4">
        @include('public.partials.breadcrumb', [
            'items' => [
                'Articles' => route('articles.index'),
                \Illuminate\Support\Str::limit($article->title, 40) => null,
            ],
        ])

        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            {{-- ============ Colonne principale ============ --}}
            <article class="lg:col-span-2">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($article->categories as $category)
                        <a href="{{ route('categories.show', $category) }}"
                           class="bg-red-600 px-2 py-0.5 text-[9px] font-bold uppercase text-white hover:bg-red-700">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <h1 class="mt-3 text-3xl font-bold leading-tight text-gray-900">{{ $article->title }}</h1>

                <p class="mt-3 text-[11px] font-semibold">
                    <span class="font-bold text-red-600">Par {{ $article->user?->name ?? 'Anonyme' }}</span>
                    <span class="ms-2 text-gray-500">{{ $article->created_at?->locale('fr')->translatedFormat('d F Y') }}</span>
                    @auth
                        @unless ($article->is_published)
                            <span class="ms-2 rounded bg-yellow-100 px-1.5 py-0.5 text-yellow-800">Brouillon</span>
                        @endunless
                    @endauth
                </p>

                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="mt-6 max-h-[420px] w-full object-cover">
                @endif

                <div class="mt-6 whitespace-pre-line text-sm leading-7 text-gray-700">{{ $article->body }}</div>

                @auth
                    <div class="mt-8 flex gap-4 border-t border-gray-200 pt-5">
                        <a href="{{ route('articles.edit', $article) }}" class="bg-red-600 px-4 py-2 text-xs font-bold uppercase text-white hover:bg-red-700">Modifier</a>
                        <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-gray-900 px-4 py-2 text-xs font-bold uppercase text-white hover:bg-black">Supprimer</button>
                        </form>
                    </div>
                @endauth

                <a href="{{ route('articles.index') }}" class="mt-8 inline-block border border-gray-300 px-4 py-2 text-xs font-bold uppercase text-gray-700 hover:bg-gray-100">← Retour aux articles</a>
            </article>

            {{-- ============ Barre latérale ============ --}}
            <div>
                @include('public.partials.sidebar')
            </div>
        </div>
    </div>
@endsection
