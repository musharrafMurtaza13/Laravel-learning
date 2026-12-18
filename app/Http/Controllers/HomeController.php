<?php

namespace App\Http\Controllers;
use App\Http\Controllers\RecipeController;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Render the home page with the recipe list pulled from RecipeController.
    public function __invoke(): View
    {
        // Return the `home` Blade view and pass the recipes array under `recipes`.
        return view('home', ['recipes' => RecipeController::recipes()]);
    }
}