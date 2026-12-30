<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeDetailController;

Route::get('/', [RecipeController::class, 'index'])->name('home');

Route::get('/resep/{slug}', [RecipeDetailController::class, 'show'])
    ->name('recipes.show');
