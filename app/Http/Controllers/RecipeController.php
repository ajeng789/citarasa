<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $categories = DB::table('categories')
            ->orderBy('id')
            ->get();

        $tastes = DB::table('tastes')
            ->orderBy('id')
            ->get();

        $selectedTastes = $request->input('tastes', []);

        if (!is_array($selectedTastes)) {
            $selectedTastes = [];
        }

        $selectedTastes = array_values(array_unique(array_filter(
            $selectedTastes,
            fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false
        )));

        $recipeQuery = DB::table('recipes')
            ->join('categories', 'recipes.category_id', '=', 'categories.id')
            ->select(
                'recipes.*',
                'categories.name as category_name'
            )
            ->where('recipes.is_published', true);

        if (count($selectedTastes) > 0) {
            $matchingRecipes = DB::table('recipe_taste')
                ->select('recipe_id')
                ->selectRaw('COUNT(DISTINCT taste_id) as matched_count')
                ->whereIn('taste_id', $selectedTastes)
                ->groupBy('recipe_id');

            $recipeQuery
                ->joinSub($matchingRecipes, 'matches', function ($join) {
                    $join->on('recipes.id', '=', 'matches.recipe_id');
                })
                ->orderByDesc('matches.matched_count');
        }

        $recipes = $recipeQuery
            ->orderBy('recipes.name')
            ->get();

        return view('home', compact(
            'categories',
            'tastes',
            'recipes',
            'selectedTastes'
        ));
    }
}