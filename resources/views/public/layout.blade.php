<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="bg-white text-gray-800 antialiased" style="font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif;">

        {{-- ============ Barre supérieure noire ============ --}}
        <div class="bg-black text-[11px] font-semibold text-white">
            <div class="mx-auto flex h-8 max-w-6xl items-center justify-between px-4">
                <span>{{ now()->locale('fr')->translatedFormat('l j F Y') }}</span>

                <div class="flex items-center gap-4">
                    @auth
                        <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        <a href="{{ route('dashboard') }}" class="hover:text-red-500">Tableau de bord</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-red-500">Se déconnecter</button>
                        </form>
                    @endauth
                    @guest
                        <span>
                            <a href="{{ route('login') }}" class="hover:text-red-500">Connexion</a>
                            @if (Route::has('register'))
                                / <a href="{{ route('register') }}" class="hover:text-red-500">Inscription</a>
                            @endif
                        </span>
                    @endguest
                </div>
            </div>
        </div>

        {{-- ============ En-tête : logo + navigation ============ --}}
        <header x-data="{ open: false }" class="border-b border-gray-200 bg-white shadow-sm">
            <div class="mx-auto flex h-20 max-w-6xl items-center justify-between px-4">
                <a href="{{ route('articles.index') }}" class="flex items-center text-3xl font-extrabold uppercase tracking-tight text-gray-900">
                    <span>{{ \Illuminate\Support\Str::before(config('app.name', 'News'), ' ') }}</span>
                    <svg class="mx-0.5 h-7 w-7 text-red-600" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg>
                </a>

                <nav class="hidden items-center gap-8 text-xs font-bold uppercase tracking-wide md:flex">
                    <a href="{{ route('articles.index') }}"
                       class="{{ request()->routeIs('articles.index') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }}">Accueil</a>
                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }}">Catégories</a>
                    @auth
                        <a href="{{ route('articles.create') }}"
                           class="{{ request()->routeIs('articles.create') ? 'text-red-600' : 'text-gray-900 hover:text-red-600' }}">Nouvel article</a>
                    @endauth
                </nav>

                <button type="button" @click="open = !open" class="md:hidden" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            {{-- Menu mobile --}}
            <nav x-show="open" x-cloak class="border-t border-gray-100 px-4 py-3 text-xs font-bold uppercase md:hidden">
                <a href="{{ route('articles.index') }}" class="block py-2">Accueil</a>
                <a href="{{ route('categories.index') }}" class="block py-2">Catégories</a>
                @auth
                    <a href="{{ route('articles.create') }}" class="block py-2">Nouvel article</a>
                @endauth
            </nav>
        </header>

        {{-- ============ En-tête de page optionnel (anciennes pages) ============ --}}
        @hasSection('header')
            <div class="border-b border-gray-200 bg-white">
                <div class="mx-auto max-w-6xl px-4 py-6">
                    @yield('header')
                </div>
            </div>
        @endif

        {{-- ============ Contenu ============ --}}
        <main class="@yield('main_class')">
            @yield('content')
        </main>

        {{-- ============ Pied de page ============ --}}
        <footer class="mt-16 bg-black text-white">
            <div class="mx-auto max-w-6xl px-4 py-12">
                @if ($footerCategories->isNotEmpty())
                    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                        @foreach ($footerCategories as $root)
                            <div>
                                <h4 class="mb-4 text-sm font-bold">
                                    <a href="{{ route('categories.show', $root) }}" class="hover:text-red-500">{{ $root->name }}</a>
                                </h4>
                                <ul class="space-y-2 text-[11px] font-semibold">
                                    @foreach ($root->children as $child)
                                        <li><a href="{{ route('categories.show', $child) }}" class="hover:text-red-500">{{ $child->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-10 flex items-center justify-between">
                    <a href="{{ route('articles.index') }}" class="flex items-center text-2xl font-extrabold uppercase tracking-tight">
                        <span>{{ \Illuminate\Support\Str::before(config('app.name', 'News'), ' ') }}</span>
                        <svg class="mx-0.5 h-6 w-6 text-red-600" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg>
                    </a>
                </div>

                <div class="mt-8 text-[11px] font-semibold">
                    <a href="{{ route('articles.index') }}" class="me-3 hover:text-red-500">Accueil</a>
                    <a href="{{ route('categories.index') }}" class="me-3 hover:text-red-500">Catégories</a>
                    <p class="mt-4 font-medium text-gray-400">© {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
