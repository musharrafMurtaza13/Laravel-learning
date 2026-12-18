<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class RecipeController extends Controller
{
    /**
     * Provide an in-memory list of recipes until a database/Eloquent model is wired up.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function recipes(): array
    {
        // Return the static recipe records used by both the listing and detail views.
        return [
            [
                'slug' => 'garlic-butter-pasta',
                'emoji' => '🍝',
                'title' => 'Garlic Butter Pasta',
                'description' => 'Quick pantry pasta tossed with roasted garlic, butter, and herbs.',
                'minutes' => 20,
                'servings' => 2,
            ],
            [
                'slug' => 'crispy-chickpea-bowl',
                'emoji' => '🥗',
                'title' => 'Crispy Chickpea Bowl',
                'description' => 'Spiced roasted chickpeas over greens, grains, and lemon tahini.',
                'minutes' => 25,
                'servings' => 2,
            ],
            [
                'slug' => 'shakshuka-skillet',
                'emoji' => '🍳',
                'title' => 'Shakshuka Skillet',
                'description' => 'Eggs poached in a smoky tomato and bell pepper sauce.',
                'minutes' => 30,
                'servings' => 3,
            ],
        ];
    }

    // Render the recipes index page with all available recipes.
    public function index(): View
    {
        // Return the Blade view and pass the recipes array under the `recipes` key.
        return view('recipes.index', ['recipes' => self::recipes()]);
    }

    // Render a single recipe detail page matched by its URL slug.
    public function show(string $slug): View
    {
        // Wrap the array in a Laravel Collection and find the first item where `slug` matches.
        $recipe = collect(self::recipes())->firstWhere('slug', $slug);

        // Stop with a 404 response if no matching recipe exists.
        if (! $recipe) {
            abort(404);
        }

        // Return the detail view with the matched recipe payload.
        return view('recipes.show', ['recipe' => $recipe]);
    }
}