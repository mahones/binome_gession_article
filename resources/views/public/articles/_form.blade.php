@php
    // Ids des catégories cochées : ancienne saisie (en cas d'erreur) sinon celles de l'article
    $selectedCategories = old('categories', isset($article) ? $article->categories->pluck('id')->all() : []);
@endphp

<div>
    <label for="title" class="block text-sm font-medium text-gray-700">Titre</label>
    <input id="title" name="title" type="text" value="{{ old('title', $article->title ?? '') }}" required maxlength="255"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="slug" class="block text-sm font-medium text-gray-700">Slug (facultatif)</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $article->slug ?? '') }}" maxlength="255"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="body" class="block text-sm font-medium text-gray-700">Contenu</label>
    <textarea id="body" name="body" rows="10" required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('body', $article->body ?? '') }}</textarea>
    @error('body') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="image" class="block text-sm font-medium text-gray-700">Image (facultatif)</label>
    @if (!empty($article?->image))
        <img src="{{ asset('storage/' . $article->image) }}" alt="" class="mt-2 h-24 rounded-md object-cover">
    @endif
    <input id="image" name="image" type="file" accept="image/*"
        class="mt-2 block w-full text-sm text-gray-700 file:me-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-700 hover:file:bg-indigo-100">
    @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<fieldset>
    <legend class="block text-sm font-medium text-gray-700">Catégories</legend>
    @if ($categories->isEmpty())
        <p class="mt-2 text-sm text-gray-500">Aucune catégorie disponible. Créez-en une d'abord.</p>
    @else
        <div class="mt-2 grid gap-2 sm:grid-cols-2">
            @foreach ($categories as $category)
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                        @checked(in_array($category->id, $selectedCategories))
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    {{ $category->name }}
                </label>
            @endforeach
        </div>
    @endif
    @error('categories') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    @error('categories.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</fieldset>

<div>
    {{-- Valeur 0 envoyée si la case est décochée --}}
    <input type="hidden" name="is_published" value="0">
    <label class="flex items-center gap-2 text-sm text-gray-700">
        <input type="checkbox" name="is_published" value="1"
            @checked(old('is_published', $article->is_published ?? false))
            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
        Publier l'article
    </label>
    @error('is_published') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
