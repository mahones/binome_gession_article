@extends('public.layout')

@section('title', $category->name)

@section('main_class', 'bg-gray-100')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $category->name }}</h2>
        <a href="{{ route('categories.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Retour aux catégories</a>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-5 bg-white p-6 shadow-sm sm:rounded-lg">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Slug</h3>
                    <p class="mt-1 text-gray-900">{{ $category->slug }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Description</h3>
                    <p class="mt-1 whitespace-pre-line text-gray-900">{{ $category->description ?: 'Aucune description.' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Catégorie parente</h3>
                    <p class="mt-1 text-gray-900">{{ $category->parent?->name ?: 'Aucune' }}</p>
                </div>
                @auth
                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('categories.edit', $category) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Modifier</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Supprimer</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection
