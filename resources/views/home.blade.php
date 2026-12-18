<x-layout title="Home">
    <section class="rounded-3xl bg-linear-to-br from-brand-500 to-brand-700 px-6 py-16 text-center text-white sm:px-12">
        <h1 class="font-display text-4xl font-bold sm:text-6xl">Cook something wonderful tonight.</h1>
        <p class="mx-auto mt-4 max-w-xl text-lg text-brand-100">
            Discover recipes from home cooks around the world, and share your own.
        </p>
        <a href="{{ route('recipes.index') }}"
            class="mt-8 inline-block rounded-full bg-white px-6 py-3 font-semibold text-brand-700 shadow hover:bg-brand-50">
            Browse recipes
        </a>
    </section>

    <section class="mt-14">
        <div class="flex items-end justify-between gap-4">
            <h2 class="font-display text-3xl font-semibold text-stone-900">Fresh recipes</h2>
            <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">
                View all &rarr;
            </a>
        </div>

        @if (!empty($recipes))
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($recipes as $recipe)
                    <x-recipe-card :recipe="$recipe" />
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-2xl bg-white p-8 text-center text-stone-500 ring-1 ring-stone-200">
                No recipes available yet.
            </div>
        @endif
    </section>
</x-layout>