<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RecipeDetailController extends Controller
{
    public function show($slug)
    {
        // Mengambil informasi resep dan kategorinya.
        $recipe = DB::table('recipes')
            ->join('categories', 'recipes.category_id', '=', 'categories.id')
            ->select(
                'recipes.*',
                'categories.name as category_name'
            )
            ->where('recipes.slug', $slug)
            ->where('recipes.is_published', true)
            ->first();

        // Jika resep tidak ditemukan, tampilkan halaman 404.
        abort_if(!$recipe, 404);

        // Mengambil daftar bahan dan takarannya.
        $ingredients = DB::table('recipe_ingredients')
            ->join(
                'ingredients',
                'recipe_ingredients.ingredient_id',
                '=',
                'ingredients.id'
            )
            ->where('recipe_ingredients.recipe_id', $recipe->id)
            ->select(
                'ingredients.name',
                'recipe_ingredients.quantity'
            )
            ->get();

        // Mengambil langkah-langkah memasak.
        $steps = DB::table('recipe_steps')
            ->where('recipe_id', $recipe->id)
            ->orderBy('step_number')
            ->get();

        // Mengambil cita rasa resep.
        $recipeTastes = DB::table('recipe_taste')
            ->join(
                'tastes',
                'recipe_taste.taste_id',
                '=',
                'tastes.id'
            )
            ->where('recipe_taste.recipe_id', $recipe->id)
            ->pluck('tastes.name');

        return view('recipe-detail', compact(
            'recipe',
            'ingredients',
            'steps',
            'recipeTastes'
        ));
    }
}
