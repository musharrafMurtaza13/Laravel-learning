@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ? $title . ' · Savora' : 'Savora · Cook something wonderful' }}</title>

    @stack('fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="sticky top-0 z-10 border-b border-stone-200 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-brand-600">
                Savora
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="transition hover:text-brand-600">
                    Home
                </a>
                <a href="{{ route('recipes.index') }}" class="transition hover:text-brand-600">
                    Recipes
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-6 text-sm text-stone-500 sm:flex-row">
            <p class="font-display text-stone-700">Savora</p>
            <p>&copy; {{ date('Y') }}  Savora. All rights reserved.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>