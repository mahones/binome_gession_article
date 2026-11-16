@extends('public.layout')

@section('title', 'Créer un article')

@section('main_class', 'bg-gray-100')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Créer un article</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @include('public.articles._form')
                    <div class="flex items-center gap-4">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Créer
                        </button>
                        <a href="{{ route('articles.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
