<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

$recipes = [
    [
        'title' => 'Creamy Garlic Mushroom Pasta',
        'slug' => 'creamy-garlic-mushroom-pasta',
        'description' => 'Silky, garlicky and ready before the water stops boiling.',
        'minutes' => 25,
        'servings' => 2,
    ],
    [
        'title' => 'Crispy Chickpea Avocado Bowl',
        'slug' => 'crispy-chickpea-avocado-bowl',
        'description' => 'Crunchy spiced chickpeas over greens with a lemony tahini drizzle.',
        'minutes' => 20,
        'servings' => 2,
    ],
    [
        'title' => 'Smoky Tomato Shakshuka',
        'slug' => 'smoky-tomato-shakshuka',
        'description' => 'Eggs poached in a spiced pepper and tomato skillet with crusty bread.',
        'minutes' => 30,
        'servings' => 4,
    ],
    [
        'title' => 'Honey Ginger Salmon',
        'slug' => 'honey-ginger-salmon',
        'description' => 'Pan-seared fillets glazed with soy, garlic, ginger, and wild honey.',
        'minutes' => 18,
        'servings' => 2,
    ],
    [
        'title' => 'Thai Basil Tofu Stir-Fry',
        'slug' => 'thai-basil-tofu-stir-fry',
        'description' => 'Golden tofu tossed with chilies, garlic, and fragrant basil leaves.',
        'minutes' => 22,
        'servings' => 3,
    ],
];


Route::get('/', HomeController::class)->name('home');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

Route::get('/recipes/{slug}', [RecipeController::class, 'show'])->name('recipes.show');

// Route::get('/', function () use ($recipes) {
//     return view('home',['recipes' => $recipes]);
// }) ->name('home');

// Route::get('/recipes', function () use ($recipes) {
//     return view('recipes.index', ['recipes' => $recipes]);
// })->name('recipes.index');

// Route::get('/recipes/{slug}', function (string $slug) use ($recipes) {
//     $recipe = collect($recipes)->firstWhere('slug', $slug);

//     if (! $recipe) {
//         abort(404);
//     }

//     return view('recipes.show', ['recipe' => $recipe]);
// })->name('recipes.show');
