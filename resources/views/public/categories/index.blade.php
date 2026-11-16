@extends('public.layout')

@section('title', 'Catégories')

@section('main_class', 'bg-gray-100')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catégories</h2>
        @auth
            <a href="{{ route('categories.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Nouvelle catégorie
            </a>
        @endauth
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto p-6">
                    @if ($categories->isEmpty())
                        <p class="text-gray-600">Aucune catégorie n’a encore été créée.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-sm font-semibold text-gray-700">
                                    <th class="px-4 py-3">Nom</th>
                                    <th class="px-4 py-3">Slug</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Créée le</th>
                                    <th class="px-4 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($categories as $category)
                                    <tr class="text-sm text-gray-700">
                                        <td class="px-4 py-3">{{ $category->name }}</td>
                                        <td class="px-4 py-3">{{ $category->slug }}</td>
                                        <td class="px-4 py-3">{{ $category->description ?: '—' }}</td>
                                        <td class="px-4 py-3">{{ $category->created_at?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-3">
                                                <a href="{{ route('categories.show', $category) }}" class="rounded-md border border-gray-300 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50">Voir</a>
                                                @auth
                                                    <a href="{{ route('categories.edit', $category) }}" class="rounded-md bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-500">Modifier</a>
                                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="rounded-md border border-red-600 px-3 py-1 text-xs font-semibold text-red-600 hover:bg-red-600 hover:text-white">Supprimer</button>
                                                    </form>
                                                @endauth
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
