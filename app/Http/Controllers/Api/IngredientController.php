<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class IngredientController extends Controller
{
    /**
     * Display a listing of ingredients for a meal.
     */
    public function index(Meal $meal): JsonResponse
    {
        $ingredients = $meal->ingredients;

        return response()->json([
            'success' => true,
            'data' => $ingredients
        ]);
    }

    /**
     * Store a newly created ingredient for a meal.
     */
    public function store(Request $request, Meal $meal): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ingredient = $meal->ingredients()->create([
            'name' => $validated['name']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ingredience byla úspěšně přidána.',
            'data' => $ingredient
        ], 201);
    }

    /**
     * Update the specified ingredient.
     */
    public function update(Request $request, Ingredient $ingredient): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ingredient->update([
            'name' => $validated['name']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ingredience byla úspěšně aktualizována.',
            'data' => $ingredient
        ]);
    }

    /**
     * Remove the specified ingredient.
     */
    public function destroy(Ingredient $ingredient): JsonResponse
    {
        $ingredient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ingredience byla úspěšně smazána.'
        ]);
    }
}

