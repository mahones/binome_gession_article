<div>
    <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
    <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required maxlength="255"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug ?? '') }}" required maxlength="255"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="parent_id" class="block text-sm font-medium text-gray-700">Identifiant de la catégorie parente (facultatif)</label>
    <input id="parent_id" name="parent_id" type="number" min="1" value="{{ old('parent_id', $category->parent_id ?? '') }}"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('parent_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="user_id" class="block text-sm font-medium text-gray-700">Identifiant de l’utilisateur propriétaire</label>
    <input id="user_id" name="user_id" type="number" min="1" value="{{ old('user_id', $category->user_id ?? '') }}" required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('user_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
